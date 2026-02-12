<?php
require_once("../db.php");

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
if ($id <= 0) {
  echo json_encode(["success" => false, "error" => "missing or invalid id"]);
  exit;
}

$stmt = $conn->prepare("DELETE FROM guests WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows === 0) {
  echo json_encode(["success" => false, "error" => "not found"]);
  exit;
}

echo json_encode(["success" => true]);
?>
