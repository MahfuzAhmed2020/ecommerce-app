<?php
include '../../config/db.php';
include '../../config/session.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(["message" => "Login successful"]);
} else {
    echo json_encode(["error" => "Invalid credentials"]);
}
?>
