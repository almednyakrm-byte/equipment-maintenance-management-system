<?php

// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Define a function to handle user registration
function registerUser($username, $email, $password) {
    // Prepare the SQL query to insert a new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // Hash the password using password_hash() for secure storage
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Bind the input parameters to the prepared statement
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    // Execute the query
    $stmt->execute();
    
    // Return the result of the query
    return $stmt->affected_rows;
}

// Define a function to handle user login
function loginUser($username, $password) {
    // Prepare the SQL query to select a user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    
    // Bind the input parameter to the prepared statement
    $stmt->bind_param("s", $username);
    
    // Execute the query
    $stmt->execute();
    
    // Get the result of the query
    $result = $stmt->get_result();
    
    // Fetch the user data from the result
    $user = $result->fetch_assoc();
    
    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Return the user data
        return $user;
    } else {
        // Return false if the user does not exist or the password is incorrect
        return false;
    }
}

// Define a function to check the current session status
function checkSessionStatus() {
    // Check if the user is logged in
    if (isset($_SESSION['username'])) {
        // Return the user data
        return $_SESSION['username'];
    } else {
        // Return false if the user is not logged in
        return false;
    }
}

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
    // Check the request method
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // Check the session status
        $response = array('status' => 'success', 'message' => 'You are logged in');
        if (checkSessionStatus()) {
            $response['username'] = $_SESSION['username'];
        } else {
            $response['message'] = 'You are not logged in';
        }
        echo json_encode($response);
    } elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check the action
        if (isset($_POST['action']) && $_POST['action'] == 'login') {
            // Check the input fields
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Login the user
                $user = loginUser($_POST['username'], $_POST['password']);
                if ($user) {
                    // Set the session variables
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $response = array('status' => 'success', 'message' => 'You are logged in');
                } else {
                    $response = array('status' => 'error', 'message' => 'Invalid username or password');
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Invalid input fields');
            }
        } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
            // Check the input fields
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Register the user
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                // Check for duplicate usernames
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $response = array('status' => 'error', 'message' => 'Username already exists');
                } else {
                    // Register the user
                    $user = registerUser($username, $email, $password);
                    if ($user) {
                        $response = array('status' => 'success', 'message' => 'You are registered');
                    } else {
                        $response = array('status' => 'error', 'message' => 'Registration failed');
                    }
                }
            } else {
                $response = array('status' => 'error', 'message' => 'Invalid input fields');
            }
        }
        echo json_encode($response);
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    // Destroy the session
    session_destroy();
    $response = array('status' => 'success', 'message' => 'You are logged out');
    echo json_encode($response);
}

?>