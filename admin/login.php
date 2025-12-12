<?php
session_start();
include "../db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username=? AND password=? AND role='admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->fetch_assoc()) {
    $_SESSION['admin'] = $username;
    header("Location: adminHome.php");
    exit();
} else {
    echo "<script>alert('Invalid username or password'); window.location.href='login.html';</script>";
}
?>
