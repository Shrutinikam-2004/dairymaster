<?php
// Database connection settings
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'dairyweb';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO contactus (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    // Execute the SQL statement
    if ($stmt->execute()) {
        // Send success response to the client
        $response = ['message' => 'Form submitted successfully'];
    } else {
        // Send error response to the client
        $response = ['error' => 'Error submitting form'];
    }

    echo json_encode($response);
    exit; // Terminate the script after sending the response
}

// If the request method is not POST, return an error
$response = ['error' => 'Invalid request method'];
echo json_encode($response);
$conn->close();
?>
