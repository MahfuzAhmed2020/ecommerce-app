<?php
include '../../config/db.php';
include '../../config/session.php';
if(!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$data = json_decode(file_get_contents("php://input"), true);
$stmt = $conn->prepare("DELETE FROM addresses WHERE id=? AND user_id=?");
$stmt->bind_param("ii",$data['id'],$_SESSION['user_id']);
$stmt->execute();

echo json_encode(["status"=>"ADDRESS_DELETED"]);
