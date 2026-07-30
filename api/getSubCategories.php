<?php
header('Content-Type: application/json');
require_once '../Form/db.php';


class getSubCategories
{
    private $db;
    private $category_id;

    public function __construct($category_id)
    {
        global $conn;
        $this->db = $conn;
        $this->category_id = $category_id;
    }

    public function subCategory_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM subcategories WHERE category_id= ?");
        $stmt->bind_param("i", $this->category_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $subcategories = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $subcategories
        ]);

        $stmt->close();
    }
}


if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $category_id = $_GET['category_id'];
    $getallSubCategories = new getSubCategories($category_id);
    $getallSubCategories->subCategory_fetch();
}
