<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $category_id=$_GET['category_id'];

    $stmt = $conn->prepare("SELECT * FROM subcategories WHERE category_id= ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $subcategories = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $subcategories
    ]);
    
    $stmt->close();
}
?>