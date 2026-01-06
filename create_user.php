<?php
include 'config/db.php';

// Example user
$name = "Tom Uber";
$email = "tomt@gmail.com";
$password_plain = "TestTest@123!"; // Must meet your 8+ chars, uppercase, special

$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->bind_param("sss", $name, $email, $password_hash);
$stmt->execute();

echo "User created successfully!";
?>
