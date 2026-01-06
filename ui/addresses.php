<?php include 'components/header.php'; ?>
<h2>My Addresses</h2>
<div id="addrList"></div>

<h3>Add New Address</h3>
<form id="addrForm">
    Line: <input id="line"><br>
    City: <input id="city"><br>
    State: <input id="state"><br>
    ZIP: <input id="zip"><br>
    Country: <input id="country"><br>
    <button type="submit">Add Address</button>
</form>

<script>
async function loadAddresses(){
    let res = await fetch('../api/addresses/view.php');
    let addresses = await res.json();
    let html = '<ul>';
    addresses.forEach(a=>{
        html += `<li>${a.address_line}, ${a.city}, ${a.state} ${a.zip}, ${a.country} 
        <button onclick="deleteAddress(${a.id})">Delete</button></li>`;
    });
    html += '</ul>';
    document.getElementById('addrList').innerHTML = html;
}

document.getElementById('addrForm').addEventListener('submit', async function(e){
    e.preventDefault();
    let res = await fetch('../api/addresses/add.php',{
        method:'POST',
        body: JSON.stringify({
            address_line: document.getElementById('line').value,
            city: document.getElementById('city').value,
            state: document.getElementById('state').value,
            zip: document.getElementById('zip').value,
            country: document.getElementById('country').value
        })
    });
    await res.json();
    loadAddresses();
});

async function deleteAddress(id){
    await fetch('../api/addresses/delete.php',{
        method:'POST',
        body: JSON.stringify({id})
    });
    loadAddresses();
}

loadAddresses();
</script>

<?php include 'components/footer.php'; ?>
