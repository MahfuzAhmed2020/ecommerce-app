<?php
include '../../config/auth.php'; // protects API, requires login
include '../../config/db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT id, name, price FROM products");
$products = [];

while($row = $result->fetch_assoc()){
    $products[] = $row;
}

echo json_encode($products);
