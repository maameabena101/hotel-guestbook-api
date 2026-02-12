<?php
require_once("../db.php");

$sql = "SELECT id, customer_name, phone, room_number, days_of_stay FROM guests ORDER BY id DESC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode(["success" => true, "data" => $data]);
?>
