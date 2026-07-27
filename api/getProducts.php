<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $subcategory_id=$_GET['subcategory_id'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE subcategory_id= ?");
    $stmt->bind_param("i", $subcategory_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $products
    ]);
    
    $stmt->close();
}
?>