<?php
include '../../config/db.php';
include '../../config/session.php';

if(!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("INSERT INTO addresses(user_id,address_line,city,state,zip,country) VALUES(?,?,?,?,?,?)");
$stmt->bind_param("isssss", $_SESSION['user_id'],$data['address_line'],$data['city'],$data['state'],$data['zip'],$data['country']);
$stmt->execute();

echo json_encode(["status"=>"ADDRESS_ADDED","id"=>$stmt->insert_id]);
