<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/admen' => array('GET' => 'getAdmen', 'POST' => 'createAdmen'),
    '/admen/:id' => array('GET' => 'getAdmenById', 'PUT' => 'updateAdmen', 'DELETE' => 'deleteAdmen'),
);

// Route request
$match = false;
foreach ($routes as $route => $methods) {
    if (strpos($route, '/') === 0) {
        $route = substr($route, 1);
    }
    if (strpos($_SERVER['REQUEST_URI'], $route) === 0) {
        $method = $_SERVER['REQUEST_METHOD'];
        if (isset($methods[$method])) {
            $match = true;
            break;
        }
    }
}

// Handle request
if ($match) {
    $controller = new AdmenController();
    $response = $controller->$methods[$_SERVER['REQUEST_METHOD']]($inputData);
    http_response_code($response['status']);
    header('Content-Type: application/json');
    echo json_encode($response['data']);
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
}

class AdmenController {
    private $db;

    public function __construct() {
        $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getAdmen($inputData) {
        // Validate and sanitize input
        $limit = isset($inputData['limit']) ? (int)$inputData['limit'] : 10;
        $offset = isset($inputData['offset']) ? (int)$inputData['offset'] : 0;

        // SQL query
        $stmt = $this->db->prepare('SELECT * FROM admen LIMIT :limit OFFSET :offset');
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch data
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Output
        return array('status' => 200, 'data' => $data);
    }

    public function getAdmenById($inputData) {
        // Validate and sanitize input
        $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;

        // SQL query
        $stmt = $this->db->prepare('SELECT * FROM admen WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch data
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Output
        if ($data) {
            return array('status' => 200, 'data' => $data);
        } else {
            http_response_code(404);
            return array('status' => 404, 'data' => array('error' => 'Not Found'));
        }
    }

    public function createAdmen($inputData) {
        // Validate and sanitize input
        $name = isset($inputData['name']) ? trim($inputData['name']) : '';
        $email = isset($inputData['email']) ? trim($inputData['email']) : '';
        $password = isset($inputData['password']) ? trim($inputData['password']) : '';

        // SQL query
        $stmt = $this->db->prepare('INSERT INTO admen (name, email, password) VALUES (:name, :email, :password)');
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        // Output
        $id = $this->db->lastInsertId();
        return array('status' => 201, 'data' => array('id' => $id));
    }

    public function updateAdmen($inputData) {
        // Validate and sanitize input
        $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;
        $name = isset($inputData['name']) ? trim($inputData['name']) : '';
        $email = isset($inputData['email']) ? trim($inputData['email']) : '';
        $password = isset($inputData['password']) ? trim($inputData['password']) : '';

        // SQL query
        $stmt = $this->db->prepare('UPDATE admen SET name = :name, email = :email, password = :password WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->execute();

        // Output
        if ($stmt->rowCount() > 0) {
            return array('status' => 200, 'data' => array('message' => 'Updated successfully'));
        } else {
            http_response_code(404);
            return array('status' => 404, 'data' => array('error' => 'Not Found'));
        }
    }

    public function deleteAdmen($inputData) {
        // Validate and sanitize input
        $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;

        // SQL query
        $stmt = $this->db->prepare('DELETE FROM admen WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Output
        if ($stmt->rowCount() > 0) {
            return array('status' => 200, 'data' => array('message' => 'Deleted successfully'));
        } else {
            http_response_code(404);
            return array('status' => 404, 'data' => array('error' => 'Not Found'));
        }
    }
}