<?php
include '../../config/db.php';
include '../../config/session.php';
if(!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$result = $conn->query("SELECT o.*, a.address_line, a.city, a.state, a.zip, a.country 
                        FROM orders o 
                        LEFT JOIN addresses a ON o.address_id = a.id
                        WHERE o.user_id=".$_SESSION['user_id']);
$orders = [];
while($row = $result->fetch_assoc()){
    $orders[] = $row;
}
echo json_encode($orders);
