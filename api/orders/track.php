<?php
include '../../config/auth.php';
include '../../config/db.php';

$tracking = $_GET['tracking'] ?? '';

$stmt = $conn->prepare("
    SELECT o.id, o.status, o.total, o.tracking_number,
           a.address_line, a.city, a.state, a.zip
    FROM orders o
    LEFT JOIN addresses a ON o.address_id = a.id
    WHERE o.tracking_number = ? AND o.user_id = ?
");

$stmt->bind_param("si", $tracking, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if($order){
    echo json_encode($order);
} else {
    echo json_encode(["error"=>"Order not found"]);
}
?>
