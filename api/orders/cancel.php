<?php
include '../../config/db.php';
include '../../config/session.php';
if(!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents("php://input"), true);
$order_id = $data['order_id'];

$order = $conn->query("SELECT total, status FROM orders WHERE id=$order_id AND user_id=".$_SESSION['user_id'])->fetch_assoc();

if(!$order){
    http_response_code(404); echo json_encode(["error"=>"Order not found"]); exit;
}

if($order['status'] != 'PLACED'){
    http_response_code(400); echo json_encode(["error"=>"Cannot cancel this order"]); exit;
}

// Update status & refund amount
$stmt = $conn->prepare("UPDATE orders SET status='CANCELLED', refund_amount=? WHERE id=?");
$stmt->bind_param("di",$order['total'],$order_id);
$stmt->execute();

// Send confirmation email (sandbox)
mail("user@example.com","Order Cancelled","Your order #$order_id is cancelled. Refund: $".$order['total'],"From:noreply@ecommerce.test");

echo json_encode(["status"=>"ORDER_CANCELLED","refund"=>$order['total']]);
