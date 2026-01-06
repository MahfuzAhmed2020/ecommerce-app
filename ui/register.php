<?php
include '../config/session.php';
if(isset($_SESSION['user_id'])){
    // Already logged in, redirect to products
    header("Location: products.php");
    exit;
}
include 'components/header.php';
?>

<h2>Register</h2>
<form id="registerForm">
    Name: <input type="text" id="name" maxlength="50" required><br>
    Email: <input type="email" id="email" maxlength="20" required><br>
    Password: <input type="password" id="password" required><br>
    <button type="submit">Register</button>
</form>
<div id="msg"></div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e){
    e.preventDefault();

    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;

    // Password validation: min 8 chars, 1 uppercase, 1 special
    if(password.length < 8 || !/[A-Z]/.test(password) || !/[!@#$%^&*]/.test(password)){
        document.getElementById('msg').innerText = "Password must be at least 8 chars, 1 uppercase, 1 special char";
        return;
    }

    let res = await fetch('../api/auth/register.php', {
        method: 'POST',
        body: JSON.stringify({name,email,password})
    });

    let data = await res.json();
    document.getElementById('msg').innerText = data.message || data.error;

    if(data.message){
        alert("User registered successfully! You can now login.");
        window.location.href = 'login.php';
    }
});
</script>

<?php include 'components/footer.php'; ?>
