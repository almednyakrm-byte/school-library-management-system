<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Define database table name
$tableName = 'طلاب';

// Define PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define CRUD operations

// GET all students
if (isset($input['action']) && $input['action'] == 'get_all') {
    $stmt = $pdo->prepare("SELECT * FROM $tableName");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($students);
    exit;
}

// GET student by ID
if (isset($input['action']) && $input['action'] == 'get_by_id') {
    if (!isset($input['id']) || !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        http_response_code(404);
        echo json_encode(['error' => 'Student not found']);
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($student);
    exit;
}

// POST new student
if (isset($input['action']) && $input['action'] == 'create') {
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("INSERT INTO $tableName (name, email, phone) VALUES (:name, :email, :phone)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Student created successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create student']);
        exit;
    }
}

// PUT update student
if (isset($input['action']) && $input['action'] == 'update') {
    if (!isset($input['id']) || !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, email = :email, phone = :phone WHERE id = :id");
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Student updated successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update student']);
        exit;
    }
}

// DELETE student
if (isset($input['action']) && $input['action'] == 'delete') {
    if (!isset($input['id']) || !is_numeric($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $input['id']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Student deleted successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete student']);
        exit;
    }
}

http_response_code(404);
echo json_encode(['error' => 'Unknown action']);
exit;

?>