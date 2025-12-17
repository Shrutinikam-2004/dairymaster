<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dairyweb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // SQL query to insert data into the table
    $sql = "INSERT INTO users (name, email, password)
    VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $name, $email, $password);

    if ($stmt->execute()) {
        // Send success response to the client
        $response = ['message' => 'Registration successful. Now you can Login'];
        echo json_encode($response);
        exit; // Ensure that code execution stops here
    } else {
        // Send error response to the client
        $response = ['error' => 'Error: ' . $stmt->error];
        echo json_encode($response);
        exit; // Ensure that code execution stops here
    }
}

// If the request method is not POST, return an error
$response = ['error' => 'Invalid request method'];
echo json_encode($response);

$conn->close();
