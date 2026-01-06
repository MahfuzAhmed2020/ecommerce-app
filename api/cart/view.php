<?php
include '../../config/db.php';
include '../../config/session.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(401); exit;
}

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

// Insert order
$stmt = $conn->prepare("INSERT INTO orders(user_id,total,tracking_number,status) VALUES(?,?,?,?)");
$status = "PLACED";
$stmt->bind_param("idss", $_SESSION['user_id'], $total, $tracking_number, $status);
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

// Send email with tracking number (sandbox MailHog)
mail("user@example.com","Order Placed","Your tracking number is $tracking_number","From:noreply@ecommerce.test");

echo json_encode([
    "status"=>"ORDER_PLACED",
    "order_id"=>$order_id,
    "tracking_number"=>$tracking_number,
    "total"=>$total
]);
