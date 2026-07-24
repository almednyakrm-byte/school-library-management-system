<?php
// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the form fields are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and email are unique
        $query = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
        $query->bindParam(':username', $username);
        $query->bindParam(':email', $email);
        $query->execute();
        if ($query->rowCount() > 0) {
            // If the username or email is already taken, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Username or email is already taken'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the user into the database
        $query = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $query->bindParam(':username', $username);
        $query->bindParam(':email', $email);
        $query->bindParam(':password', $hashed_password);
        $query->execute();

        // Return a success response
        $response = array(
            'status' => 'success',
            'message' => 'User created successfully'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        // If the form fields are not set, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form data'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Check if the user is trying to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the form fields are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username and password are valid
        $query = $db->prepare("SELECT * FROM users WHERE username = :username");
        $query->bindParam(':username', $username);
        $query->execute();
        $user = $query->fetch();
        if ($user && password_verify($password, $user['password'])) {
            // If the username and password are valid, log the user in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $response = array(
                'status' => 'logged_in',
                'user_id' => $user['id'],
                'username' => $username
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        } else {
            // If the username or password is invalid, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or password'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    } else {
        // If the form fields are not set, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Invalid form data'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Check if the user is trying to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// If none of the above conditions are met, return a JSON response with a status of 'error'
$response = array(
    'status' => 'error',
    'message' => 'Invalid request'
);
header('Content-Type: application/json');
echo json_encode($response);
exit;