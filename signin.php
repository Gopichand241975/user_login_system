<?php
session_start();

$conn = new mysqli("localhost", "root", "", "user_system");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$email = $_POST['email_user'];
$password = $_POST['user_pass'];

$sql = "SELECT * FROM accounts WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['passkey'])) {
        $_SESSION['login_name'] = $user['fullname'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<h3>Incorrect Password ❌</h3>";
    }
} else {
    echo "<h3>No user found ❌</h3>";
}

$conn->close();
?>
