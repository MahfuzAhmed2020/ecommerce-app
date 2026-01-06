<?php
include '../../config/session.php';
include '../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$pid = $data['product_id'] ?? null;
$qty = $data['quantity'] ?? 1;

if(!$pid){
    echo json_encode(["error"=>"Product ID missing"]);
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Add or update quantity
if(isset($_SESSION['cart'][$pid])){
    $_SESSION['cart'][$pid] += $qty;
}else{
    $_SESSION['cart'][$pid] = $qty;
}

echo json_encode(["status"=>"Product added to cart", "cart"=>$_SESSION['cart']]);
?>
