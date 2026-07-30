<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    // Get the typed search string from URL parameter 'q'
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';

    if (!empty($query)) {

        // Add wildcard '%' at the end so it matches items STARTING with the typed letters
        $searchParam = $query . "%";

        // 1. Query Subcategories (Limit 5 results)
        $stmt1 = $conn->prepare("SELECT subcategory_name FROM subcategories WHERE subcategory_name LIKE ? LIMIT 5");
        $stmt1->bind_param("s", $searchParam);
        $stmt1->execute();
        $subResults = $stmt1->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt1->close();

        // 2. Query Products (Limit 10 results)
        $stmt2 = $conn->prepare("SELECT product_id, product_name FROM products WHERE product_name LIKE ? LIMIT 10");
        $stmt2->bind_param("s", $searchParam);
        $stmt2->execute();
        $prodResults = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt2->close();

        // Return matched subcategories and products
        echo json_encode([
            "success" => true,
            "subcategories" => $subResults,
            "products" => $prodResults
        ]);

    } else {
        // Return empty arrays if no search term was provided
        echo json_encode([
            "success" => true,
            "subcategories" => [],
            "products" => []
        ]);
    }

} else {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Only GET requests are allowed."
    ]);
}
?>