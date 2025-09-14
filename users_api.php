<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
require_once 'include/db_connection.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // Get all users (only for owners/admins)
            $stmt = $pdo->prepare("SELECT id, username, password, role, full_name, email, created_at FROM users");
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'users' => $users]);
            break;
            
        case 'POST':
            // Create new user
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validate input
            $required = ['username', 'password', 'role'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    throw new Exception("Missing required field: $field");
                }
            }
          
            // Validate role
            $allowedRoles = ['owner', 'manager', 'supervisor'];
            if (!in_array($data['role'], $allowedRoles)) {
                throw new Exception("Invalid role specified");
            }
           
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$data['username']]);
            if ($stmt->fetch()) {
                throw new Exception("Username already exists");
            }
               
            // Create user (in production, you should hash the password!)
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, email) VALUES (?, ?, ?, ?, ?)");

         
            $stmt->execute([
                $data['username'],
                $data['password'], // In production, use password_hash()
                $data['role'],
                $data['full_name'] ?? null,
                $data['email'] ?? null
            ]);
            
            echo json_encode(['success' => true, 'message' => 'User created successfully']);
            break;
            
        case 'DELETE':
            // Delete user (protected route - should verify admin/owner privileges)
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id'])) {
                throw new Exception("User ID is required");
            }
            
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$data['id']]);
            
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
            break;
            
        default:
            throw new Exception("Method not allowed");
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}