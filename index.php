<?php
// 1. Check if POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// 2. Sanitize input
$username = htmlspecialchars(trim($_POST["username"]));
$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
$password = trim($_POST["password"]);
$confirm_password = trim($_POST["confirm_password"]);

$errors = [];

// 3. Validation
if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
    $errors[] = "All fields are required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters.";
}

if (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Password must contain at least one number.";
}

if (!preg_match("/[\W]/", $password)) {
    $errors[] = "Password must contain at least one special character.";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}

// 4. Display errors or success
if (!empty($errors)) {
    echo "<h3>Registration Failed:</h3>";
    foreach ($errors as $error) {
        echo "<p style='color:red;'>• $error</p>";
    }
    echo "<a href='index.html'>Go Back</a>";
    exit;
}

// (Normally password would be hashed)
// $password = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Registration Successful!</h3>";
echo "<p>Welcome, $username</p>";
?>
