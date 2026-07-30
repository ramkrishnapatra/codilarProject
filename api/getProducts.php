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
    } else if (isset($_GET['subcategory_id'])) {
        $subcategory_id = $_GET['subcategory_id'];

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
    } else if (isset($_GET['subcategory_name']) && !empty($_GET['subcategory_name'])) {

        $subcategory_name = $_GET['subcategory_name'];

        // Step A: Get the subcategory_id from the subcategories table
        $stmt1 = $conn->prepare("SELECT subcategory_id FROM subcategories WHERE subcategory_name = ?");
        $stmt1->bind_param("s", $subcategory_name);
        $stmt1->execute();
        $subResult = $stmt1->get_result()->fetch_assoc();
        $stmt1->close();

        if ($subResult) {
            $subcategory_id = $subResult['subcategory_id'];

            // Step B: Get products matching that subcategory_id
            $stmt2 = $conn->prepare("SELECT * FROM products WHERE subcategory_id = ?");
            $stmt2->bind_param("i", $subcategory_id);
            $stmt2->execute();
            $result = $stmt2->get_result();

            $products = $result->fetch_all(MYSQLI_ASSOC);
            $stmt2->close();

            echo json_encode([
                "success" => true,
                "data" => $products
            ]);
        } else {
            // Subcategory name doesn't exist in subcategories table
            echo json_encode([
                "success" => true,
                "data" => []
            ]);
        }
    } else if (isset($_GET['product_name']) && !empty($_GET['product_name'])) {

        $product_name = $_GET['product_name'];

        $stmt = $conn->prepare("SELECT * FROM products WHERE product_name = ?");
        $stmt->bind_param("s", $product_name);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $products
        ]);

        $stmt->close();
    } else {
        echo json_encode([
            "success" => false,
            "message" => "category_id parameter is required."
        ]);
    }
}
