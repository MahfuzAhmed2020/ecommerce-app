<?php include 'components/header.php'; ?>
<h2>My Orders</h2>
<div id="orderList"></div>

<script>
async function loadOrders(){
    let res = await fetch('../api/orders/view.php');
    let orders = await res.json();
    let html = '<ul>';
    orders.forEach(o=>{
        html += `<li>Order #${o.id} - Total $${o.total} - Status: ${o.status} - Tracking: ${o.tracking_number} 
        <button onclick="cancelOrder(${o.id})">Cancel</button></li>`;
    });
    html += '</ul>';
    document.getElementById('orderList').innerHTML = html;
}

async function cancelOrder(id){
    if(confirm("Are you sure to cancel this order?")){
        let res = await fetch('../api/orders/cancel.php',{
            method:'POST',
            body: JSON.stringify({order_id:id})
        });
        let data = await res.json();
        alert(data.status || data.error);
        loadOrders();
    }
}

loadOrders();
</script>

<?php include 'components/footer.php'; ?>
