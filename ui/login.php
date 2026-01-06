<?php include 'components/header.php'; ?>

<h2>Login</h2>
<form id="loginForm">
    Email: <input type="email" id="email" maxlength="50" required><br>
    Password: <input type="password" id="password" required><br>
    <button type="submit">Login</button>
</form>
<div id="msg" style="color:red;"></div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e){
    e.preventDefault();
    let email = document.getElementById('email').value;
    let password = document.getElementById('password').value;

    let res = await fetch('../api/auth/login.php', {
        method:'POST',
        body: JSON.stringify({email, password})
    });
    let data = await res.json();
    if(data.message){
        alert("Login successful!");
        window.location.href = 'products.php';
    } else {
        document.getElementById('msg').innerText = data.error;
    }
});
</script>

<?php include 'components/footer.php'; ?>
