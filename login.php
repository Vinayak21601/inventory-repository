<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow all origins
// or be more specific: header("Access-Control-Allow-Origin: https://yourfrontenddomain.com");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
require_once 'include/db_connection.php';

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$role = $data['role'] ?? '';

try {
    // Validate input
    if (empty($username) || empty($password)) {
        throw new Exception('Username and password are required');
    }

    // Prepare SQL to prevent SQL injection
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND role = :role");
    $stmt->execute([':username' => $username, ':role' => $role]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception('Invalid username or role');
    }

    // Verify password
    if ($password !== $user['password']) {
        throw new Exception('Invalid password');
    }

    // Successful login
    unset($user['password']); // Don't send password back
    $token = bin2hex(random_bytes(32)); // Simple token generation
    echo json_encode([
        'success' => true,
        'user' => $user,
        'token' => $token
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}