<?php
header('Content-Type: application/json');
require_once '../Form/db.php';


$stmt = $conn->prepare("SELECT * FROM categories");
$stmt->execute();
$result = $stmt->get_result();

$categories = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $categories
]);

$stmt->close();
