<?php
include '../config/session.php';
if(isset($_SESSION['user_id'])){
    // Already logged in, redirect to products
    header("Location: products.php");
    exit;
}
?>

<h2>Sign Up</h2>

<form id="signupForm">
    Name: <input type="text" id="name" maxlength="50" required><br>
    Email: <input type="email" id="email" maxlength="50" required><br>
    Password: <input type="password" id="password" required><br>
    <button type="submit">Sign Up</button>
</form>

<div id="msg"></div>
<div id="confirmation"></div> <!-- Success message here -->

<script>
document.getElementById('signupForm').addEventListener('submit', async function(e){
    e.preventDefault();
    
    let name = document.getElementById('name').value.trim();
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;

    // Simple password validation
    if(password.length < 8 || !/[A-Z]/.test(password) || !/[!@#$%^&*]/.test(password)){
        document.getElementById('msg').innerText = 
            "Password must be at least 8 chars, 1 uppercase, 1 special char";
        document.getElementById('msg').style.color = "red";
        return;
    }

    let res = await fetch('../api/auth/signup.php', {
        method:'POST',
        body: JSON.stringify({name,email,password})
    });

    let data = await res.json();

    if(data.message){
        // Show confirmation
        document.getElementById('confirmation').innerText = data.message;
        document.getElementById('confirmation').style.color = "green";
        document.getElementById('msg').innerText = "";

        // Redirect after 2 seconds
        setTimeout(()=>window.location.href='login.php', 2000);
    } else {
        document.getElementById('msg').innerText = data.error;
        document.getElementById('msg').style.color = "red";
        document.getElementById('confirmation').innerText = "";
    }
});
</script>
