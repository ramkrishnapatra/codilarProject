<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

class getCategories
{
    private $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function category_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM categories");
        $stmt->execute();
        $result = $stmt->get_result();

        $categories = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $categories
        ]);

        $stmt->close();
    }
}
$category = new getCategories();
$category->category_fetch();
