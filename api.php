<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

// Database connection
$host = "localhost";
$dbname = "api_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

// Handle HTTP requests
$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/'));

// Resource routing
if (isset($request[0]) && $request[0] === 'users') {
    switch ($method) {
        case 'GET':
            // Get all users or single user
            if (isset($request[1])) {
                // Get single user
                $id = $request[1];
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    echo json_encode($user);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "User not found"]);
                }
            } else {
                // Get all users
                $stmt = $pdo->query("SELECT * FROM users");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($users);
            }
            break;

        case 'POST':
            // Create new user
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['name']) || !isset($data['email'])) {
                http_response_code(400);
                echo json_encode(["error" => "Name and email are required"]);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            try {
                $stmt->execute([$data['name'], $data['email']]);
                http_response_code(201);
                echo json_encode([
                    "id" => $pdo->lastInsertId(),
                    "name" => $data['name'],
                    "email" => $data['email']
                ]);
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(["error" => "Error creating user: " . $e->getMessage()]);
            }
            break;

        case 'PUT':
            // Update user
            if (!isset($request[1])) {
                http_response_code(400);
                echo json_encode(["error" => "User ID is required"]);
                exit;
            }
            
            $id = $request[1];
            $data = json_decode(file_get_contents("php://input"), true);
            
            if (!isset($data['name']) || !isset($data['email'])) {
                http_response_code(400);
                echo json_encode(["error" => "Name and email are required"]);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            try {
                $stmt->execute([$data['name'], $data['email'], $id]);
                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        "id" => $id,
                        "name" => $data['name'],
                        "email" => $data['email']
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "User not found"]);
                }
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(["error" => "Error updating user: " . $e->getMessage()]);
            }
            break;

        case 'DELETE':
            // Delete user
            if (!isset($request[1])) {
                http_response_code(400);
                echo json_encode(["error" => "User ID is required"]);
                exit;
            }
            
            $id = $request[1];
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            try {
                $stmt->execute([$id]);
                if ($stmt->rowCount() > 0) {
                    http_response_code(204);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "User not found"]);
                }
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(["error" => "Error deleting user: " . $e->getMessage()]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(["error" => "Method not allowed"]);
            break;
    }
} else {
    http_response_code(404);
    echo json_encode(["error" => "Resource not found"]);
}
?>