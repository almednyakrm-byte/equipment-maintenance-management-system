<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Sanitize input data
$inputData['name'] = trim($inputData['name'] ?? '');
$inputData['description'] = trim($inputData['description'] ?? '');

// Define PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all materials
        $stmt = $pdo->prepare('SELECT * FROM materials');
        $stmt->execute();
        $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($materials);
        break;

    case 'POST':
        // Create new material
        $stmt = $pdo->prepare('INSERT INTO materials (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        http_response_code(201);
        echo json_encode(['message' => 'Material created successfully']);
        break;

    case 'PUT':
        // Update existing material
        if (!isset($inputData['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request data']);
            exit;
        }
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden access']);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE materials SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Material updated successfully']);
        break;

    case 'DELETE':
        // Delete existing material
        if (!isset($inputData['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request data']);
            exit;
        }
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden access']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM materials WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Material deleted successfully']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Close PDO connection
$pdo = null;