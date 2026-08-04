<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

class search
{
    private $db;
    private $q;

    public function __construct($q)
    {
        global $conn;
        $this->db = $conn;
        $this->q = $q;
    }

    public function search_results()
    {
        // i am searchin in both table subcategories and products 
        $stmt1 = $this->db->prepare("SELECT subcategory_name FROM subcategories WHERE subcategory_name LIKE ? LIMIT 5");
        $stmt1->bind_param("s", $this->q);
        $stmt1->execute();
        $subResults = $stmt1->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt1->close();

        $stmt2 = $this->db->prepare("SELECT product_id, product_name FROM products WHERE product_name LIKE ? LIMIT 10");
        $stmt2->bind_param("s", $this->q);
        $stmt2->execute();
        $prodResults = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt2->close();

        echo json_encode([
            "success" => true,
            "subcategories" => $subResults,
            "products" => $prodResults
        ]);
    }
}


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $query = isset($_GET['q']) ? trim($_GET['q']) : '';

    if (!empty($query)) {
        $q = $query . "%";
        $search = new search($q);
        $search->search_results();
    } else {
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
