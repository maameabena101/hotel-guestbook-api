<?php
require_once("../db.php");

$customer_name = isset($_POST["customer_name"]) ? trim($_POST["customer_name"]) : "";
$phone         = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$room_number   = isset($_POST["room_number"]) ? trim($_POST["room_number"]) : "";
$days_of_stay  = isset($_POST["days_of_stay"]) ? intval($_POST["days_of_stay"]) : 0;

if ($customer_name === "" || $phone === "" || $room_number === "" || $days_of_stay <= 0) {
  echo json_encode(["success" => false, "error" => "customer_name, phone, room_number, days_of_stay required"]);
  exit;
}

$stmt = $conn->prepare("INSERT INTO guests (customer_name, phone, room_number, days_of_stay) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $customer_name, $phone, $room_number, $days_of_stay);

if (!$stmt->execute()) {
  echo json_encode(["success" => false, "error" => "insert failed"]);
  exit;
}

echo json_encode(["success" => true, "data" => ["id" => $conn->insert_id]]);
?>
