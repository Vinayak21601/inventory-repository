<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'include/db_connection.php';

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Insert new warehouse
    $unique_id = $data['unique_id'] ?? '';
    $name = $data['name'] ?? '';
    $address = $data['address'] ?? '';
    $incharge_name = $data['incharge_name'] ?? '';

    if (empty($unique_id) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Unique ID and Name are required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO warehouses (unique_id, name, address, incharge_name) VALUES (?, ?, ?, ?)");
        $stmt->execute([$unique_id, $name, $address, $incharge_name]);

        echo json_encode(['success' => true, 'message' => 'Warehouse added successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to add warehouse: ' . $e->getMessage()]);
    }
}
else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch all warehouses
    try {
        $stmt = $pdo->query("SELECT * FROM warehouses ORDER BY created_at DESC");
        $warehouses = $stmt->fetchAll();

        echo json_encode(['success' => true, 'warehouses' => $warehouses]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Failed to fetch warehouses: ' . $e->getMessage()]);
    }
}
?>
