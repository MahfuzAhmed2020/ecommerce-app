<?php
include '../../config/db.php';
include '../../config/session.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(401); exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$product_id = $data['product_id'] ?? 0;

if(isset($_SESSION['cart'][$product_id])){
    unset($_SESSION['cart'][$product_id]);
    echo json_encode(["status"=>"Removed", "cart"=>$_SESSION['cart']]);
} else {
    http_response_code(404);
    echo json_encode(["error"=>"Product not in cart"]);
}
