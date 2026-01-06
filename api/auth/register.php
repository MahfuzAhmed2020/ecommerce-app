<?php
header('Content-Type: application/json');
include '../../../config/db.php';  // Adjust path if needed

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

// Basic validation
if(!$name || !$email || !$password){
    echo json_encode(['error'=>'All fields are required']);
    exit;
}

// Email length limit
if(strlen($email) > 20){
    echo json_encode(['error'=>'Email cannot exceed 20 characters']);
    exit;
}

// Password validation: min 8 chars, 1 uppercase, 1 special
if(strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[!@#$%^&*]/', $password)){
    echo json_encode(['error'=>'Password must be at least 8 characters, contain 1 uppercase and 1 special character']);
    exit;
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    echo json_encode(['error'=>'Email already registered']);
    exit;
}

// Hash the password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$email,$hash);

if($stmt->execute()){
    echo json_encode(['message'=>'User registered successfully']);
} else {
    echo json_encode(['error'=>'Failed to register user']);
}
