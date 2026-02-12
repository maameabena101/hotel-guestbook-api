<?php
require_once("../db.php");

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($id <= 0) {
  echo json_encode(["success" => false, "error" => "missing or invalid id"]);
  exit;
}

$stmt = $conn->prepare("SELECT id, customer_name, phone, room_number, days_of_stay FROM guests WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  echo json_encode(["success" => false, "error" => "not found"]);
  exit;
}

echo json_encode(["success" => true, "data" => $res->fetch_assoc()]);
?>
