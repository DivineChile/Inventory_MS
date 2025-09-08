<?php
header('Content-Type: application/json');
require_once "../config/db.php";

$response = ["success" => false, "transactions" => [], "message" => ""];

try {
    // Fetch filters from GET
    $from = $_GET['from'] ?? '';
    $to = $_GET['to'] ?? '';
    $type = $_GET['type'] ?? '';

    $params = [];
    $types = "";

    // Init queries
    $stockInQuery = "";
    $stockOutQuery = "";
    $paramsIn = $paramsOut = [];
    $typesIn = $typesOut = "";

    // Build Stock In query
    if ($type === 'stock_in' || $type === '') {
        $conditions = [];
        $paramsIn = [];
        $typesIn = "";

        if ($from) {
            $conditions[] = "si.date_received >= ?";
            $paramsIn[] = $from;
            $typesIn .= "s";
        }
        if ($to) {
            $conditions[] = "si.date_received <= ?";
            $paramsIn[] = $to;
            $typesIn .= "s";
        }

        $stockInQuery = "
            SELECT 
                si.date_received AS date,
                p.name AS product_name,
                'Stock In' AS type,
                si.quantity,
                si.cost_price AS unit_price,
                '' AS party,
                u.full_name AS handled_by
            FROM stock_in si
            JOIN products p ON si.product_id = p.id
            JOIN users u ON si.received_by = u.id
        ";

        if ($conditions) {
            $stockInQuery .= " WHERE " . implode(" AND ", $conditions);
        }
    }

    // Build Stock Out query
    if ($type === 'stock_out' || $type === '') {
        $conditions = [];
        $paramsOut = [];
        $typesOut = "";

        if ($from) {
            $conditions[] = "so.date_sold >= ?";
            $paramsOut[] = $from;
            $typesOut .= "s";
        }
        if ($to) {
            $conditions[] = "so.date_sold <= ?";
            $paramsOut[] = $to;
            $typesOut .= "s";
        }

       
        $stockOutQuery = "
            SELECT 
                so.date_sold AS date,
                p.name AS product_name,
                'Stock Out' AS type,
                so.quantity,
                so.sold_price AS unit_price,
                so.customer_name AS party,
                u.full_name AS handled_by
            FROM stock_out so
            JOIN products p ON so.product_id = p.id
            JOIN users u ON so.sold_by = u.id
        ";


        if ($conditions) {
            $stockOutQuery .= " WHERE " . implode(" AND ", $conditions);
        }
    }

    // Combine queries
    if ($stockInQuery && $stockOutQuery) {
        $finalQuery = "($stockInQuery) UNION ALL ($stockOutQuery) ORDER BY date DESC";
        $params = array_merge($paramsIn, $paramsOut);
        $types  = $typesIn . $typesOut;
    } elseif ($stockInQuery) {
        $finalQuery = $stockInQuery . " ORDER BY date DESC";
        $params = $paramsIn;
        $types  = $typesIn;
    } elseif ($stockOutQuery) {
        $finalQuery = $stockOutQuery . " ORDER BY date DESC";
        $params = $paramsOut;
        $types  = $typesOut;
    }

    // Prepare and execute
    $stmt = $conn->prepare($finalQuery);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }

    $response['success'] = true;
    $response['transactions'] = $transactions;

} catch (Exception $e) {
    $response['message'] = "Error fetching transactions: " . $e->getMessage();
}

echo json_encode($response);
$conn->close();
?>
