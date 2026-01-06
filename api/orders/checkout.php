<?php
include '../../config/db.php';
include '../../config/session.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    echo json_encode(["error"=>"Unauthorized"]);
    exit;
}

// Get request data
$data = json_decode(file_get_contents("php://input"), true);

// Get selected address_id
$address_id = $data['address_id'] ?? null;
if(!$address_id){
    http_response_code(400);
    echo json_encode(["error"=>"Delivery address not provided"]);
    exit;
}

// Check if the address belongs to the logged-in user
$addr = $conn->query("SELECT * FROM addresses WHERE id=$address_id AND user_id=".$_SESSION['user_id'])->fetch_assoc();
if(!$addr){
    http_response_code(400);
    echo json_encode(["error"=>"Invalid delivery address"]);
    exit;
}

// Cart validation
if(empty($_SESSION['cart'])){
    http_response_code(400);
    echo json_encode(["error"=>"Cart is empty"]);
    exit;
}

$total = 0;
$order_items = [];

foreach($_SESSION['cart'] as $pid=>$qty){
    $p = $conn->query("SELECT id,name,price FROM products WHERE id=$pid")->fetch_assoc();
    if($p){
        $order_items[] = [
            "product_id"=>$p['id'],
            "quantity"=>$qty,
            "price"=>$p['price']
        ];
        $total += $p['price']*$qty;
    }
}

// Generate tracking number
$tracking_number = "TRK-".strtoupper(bin2hex(random_bytes(4)));
$status = "PLACED";

// Insert order with delivery address
$stmt = $conn->prepare("INSERT INTO orders(user_id,total,tracking_number,status,address_id) VALUES(?,?,?,?,?)");
$stmt->bind_param("idssi", $_SESSION['user_id'], $total, $tracking_number, $status, $address_id);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert order items
$stmt_item = $conn->prepare("INSERT INTO order_items(order_id,product_id,quantity,price) VALUES(?,?,?,?)");
foreach($order_items as $item){
    $stmt_item->bind_param("iiid",$order_id,$item['product_id'],$item['quantity'],$item['price']);
    $stmt_item->execute();
}

// Clear session cart
$_SESSION['cart'] = [];

// Send email with tracking number & delivery address (sandbox)
$email_body = "Your order #$order_id is placed.\nTracking Number: $tracking_number\nDelivery Address:\n";
$email_body .= $addr['address_line']."\n".$addr['city'].", ".$addr['state']." ".$addr['zip']."\n".$addr['country'];

mail("user@example.com","Order Placed",$email_body,"From:noreply@ecommerce.test");

// Respond to client
echo json_encode([
    "status"=>"ORDER_PLACED",
    "order_id"=>$order_id,
    "tracking_number"=>$tracking_number,
    "total"=>$total,
    "address"=>$addr
]);
