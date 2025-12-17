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
    $phone_no = $_POST['phone_no'];
    $aadhar = $_POST['aadhar'];
    $account = $_POST['account'];
    $bankname = $_POST['bankname'];
    $taluka = $_POST['taluka'];
    $village = $_POST['village'];
    $address = $_POST['address'];

    // SQL query to insert data into the table
    $sql = "INSERT INTO userform (name, email, phone_no, aadhar, account, bankname, taluka, village, address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssssssss', $name, $email, $phone_no, $aadhar, $account, $bankname, $taluka, $village, $address);

    if ($stmt->execute()) {
        // Send success response to the client
        $response = ['message' => 'Form Submitted'];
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
?>
