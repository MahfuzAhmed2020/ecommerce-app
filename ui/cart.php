<?php
include '../config/auth.php';
include '../config/db.php';
include 'components/header.php';
?>

<h2>My Cart</h2>
<div id="cartList"></div>
<button onclick="checkout()">Checkout</button>

<script>
async function loadCart(){
    let res = await fetch('../api/cart/view.php');
    let data = await res.json();
    let html = '<ul>';
    data.cart.forEach(item=>{
        html += `<li>${item.name} x ${item.quantity} = $${item.subtotal} 
        <button onclick="remove(${item.id})">Remove</button></li>`;
    });
    html += `</ul><p>Total: $${data.total}</p>`;
    document.getElementById('cartList').innerHTML = html;
}

async function remove(id){
    await fetch('../api/cart/remove.php',{
        method:'POST',
        body: JSON.stringify({product_id:id})
    });
    loadCart();
}

async function checkout(){
    let address_id = prompt("Enter your delivery address ID:");
    let res = await fetch('../api/orders/checkout.php',{
        method:'POST',
        body: JSON.stringify({address_id})
    });
    let data = await res.json();
    if(data.status) alert(`Order Placed. Tracking Number: ${data.tracking_number}`);
    loadCart();
}

loadCart();
</script>

<?php include 'components/footer.php'; ?>
