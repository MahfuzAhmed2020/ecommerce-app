<?php
include '../config/auth.php';  // checks session
include '../config/db.php';
include 'components/header.php';
?>

<h2>Products</h2>
<div id="productList">Loading products...</div>

<script>
async function loadProducts() {
    let res = await fetch('../api/products/list.php');
    let products = await res.json();

    if (!products || products.length === 0) {
        document.getElementById('productList').innerText = "No products available";
        return;
    }

    let html = '<ul>';
    products.forEach(p => {
        html += `<li>${p.name} - $${p.price.toFixed(2)} 
        <button onclick="addToCart(${p.id})">Add to Cart</button></li>`;
    });
    html += '</ul>';

    document.getElementById('productList').innerHTML = html;
}

async function addToCart(id) {
    let res = await fetch('../api/cart/add.php', {
        method: 'POST',
        body: JSON.stringify({ product_id: id, quantity: 1 })
    });

    let data = await res.json();
    if (data.message) {
        alert(data.message);
    } else {
        alert(data.error || "Error adding to cart");
    }
}

loadProducts();
</script>

<?php include 'components/footer.php'; ?>
