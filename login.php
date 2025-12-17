<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dairyweb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Set session variables
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $user['name']; // Assuming the user table has a 'name' column
        $_SESSION['user_details'] = $user;

        echo json_encode(["success" => true]);
        exit();
    } else {
        echo json_encode(["success" => false, "message" => "Invalid email or password"]);
    }
}

$conn->close();
?>
