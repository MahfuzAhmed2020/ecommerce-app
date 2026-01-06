<?php
header('Content-Type: application/json');
include '../../../config/db.php';  // Adjust path if needed

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

// Validation
if(!$name || !$email || !$password){
    echo json_encode(['error'=>'All fields are required']);
    exit;
}

if(strlen($email) > 50){
    echo json_encode(['error'=>'Email cannot exceed 50 characters']);
    exit;
}

// Password validation
if(strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[!@#$%^&*]/', $password)){
    echo json_encode(['error'=>'Password must be at least 8 chars, 1 uppercase, 1 special char']);
    exit;
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    echo json_encode(['error'=>'Email already registered']);
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$email,$hash);

if($stmt->execute()){
    echo json_encode(['message'=>'User registered successfully']);
} else {
    echo json_encode(['error'=>'Failed to register user']);
}
?>
