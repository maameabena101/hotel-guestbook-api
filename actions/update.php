<?php
require_once("../db.php");

$id            = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
$customer_name = isset($_POST["customer_name"]) ? trim($_POST["customer_name"]) : "";
$phone         = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$room_number   = isset($_POST["room_number"]) ? trim($_POST["room_number"]) : "";
$days_of_stay  = isset($_POST["days_of_stay"]) ? intval($_POST["days_of_stay"]) : 0;

if ($id <= 0 || $customer_name === "" || $phone === "" || $room_number === "" || $days_of_stay <= 0) {
  echo json_encode(["success" => false, "error" => "id, customer_name, phone, room_number, days_of_stay required"]);
  exit;
}

$stmt = $conn->prepare("UPDATE guests SET customer_name = ?, phone = ?, room_number = ?, days_of_stay = ? WHERE id = ?");
$stmt->bind_param("sssii", $customer_name, $phone, $room_number, $days_of_stay, $id);
$stmt->execute();

// check if the record exists
$check = $conn->prepare("SELECT id FROM guests WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$r = $check->get_result();

if ($r->num_rows === 0) {
  echo json_encode(["success" => false, "error" => "not found"]);
  exit;
}

echo json_encode(["success" => true]);
?>
