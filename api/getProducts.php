<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $sql = "SELECT p.* 
                FROM products p 
                INNER JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE s.category_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $products
        ]);

        $stmt->close();
    } 


else if (isset($_GET['subcategory_id'])) {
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
else {
        echo json_encode([
            "success" => false,
            "message" => "category_id parameter is required."
        ]);
    }

}

?>