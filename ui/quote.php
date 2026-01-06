<?php include 'components/header.php'; ?>
<h2>Request a Quote</h2>
<form id="quoteForm">
    Full Name: <input id="name"><br>
    Email: <input id="email"><br>
    Training: <input id="training"><br>
    Phone: <input id="phone"><br>
    Message: <textarea id="message"></textarea><br>
    <button type="submit">Send</button>
</form>
<div id="msg"></div>

<script>
document.getElementById('quoteForm').addEventListener('submit', async function(e){
    e.preventDefault();
    let res = await fetch('../api/quote.php',{
        method:'POST',
        body: JSON.stringify({
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            training: document.getElementById('training').value,
            phone: document.getElementById('phone').value,
            message: document.getElementById('message').value
        })
    });
    let data = await res.json();
    document.getElementById('msg').innerText = data.status || data.error;
});
</script>
<?php include 'components/footer.php'; ?>
