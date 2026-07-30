<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

// if ($_SERVER["REQUEST_METHOD"] === "GET") {

//  if (isset($_GET['category_id'])) {
//     $category_id=$_GET['category_id'];
    
//     $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id=?");
//     $stmt->bind_param("i", $category_id);
//     $stmt->execute();
//     $result = $stmt->get_result();

//     $categories = $result->fetch_all(MYSQLI_ASSOC);

//     echo json_encode([
//         "success" => true,
//         "data" => $categories
//     ]);
    
//     $stmt->close();
//  }
//  else{

    $stmt = $conn->prepare("SELECT * FROM categories");
    $stmt->execute();
    $result = $stmt->get_result();

    $categories = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $categories
    ]);
    
    $stmt->close();
// }
// }
?>