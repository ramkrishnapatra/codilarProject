<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

class getSubProduct_By_Product_id
{
    private $db;
    private $product_id;

    public function __construct($product_id)
    {
        global $conn;
        $this->db = $conn;
        $this->product_id = $product_id;
    }

    public function subProduct_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM subproducts WHERE product_id = ?");
        $stmt->bind_param("i", $this->product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $subProduct = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $subProduct
        ]);

        $stmt->close();
    }
}
class getSubProduct_By_subproduct_id
{
    private $db;
    private $subproduct_id;

    public function __construct($subproduct_id)
    {
        global $conn;
        $this->db = $conn;
        $this->subproduct_id = $subproduct_id;
    }

    public function subProduct_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM subproducts WHERE subproduct_id = ?");
        $stmt->bind_param("i", $this->subproduct_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $subProduct = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $subProduct
        ]);

        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    if (isset($_GET['subproduct_id']) && !empty($_GET['subproduct_id'])) {
        $subproduct_id = intval($_GET['subproduct_id']);

        $getSubProduct = new getSubProduct_By_subproduct_id($subproduct_id);
        $getSubProduct->subProduct_fetch();
    } else  if (isset($_GET['product_id']) && !empty($_GET['product_id'])) {
        $product_id = intval($_GET['product_id']);

        $getSubProduct = new getSubProduct_By_Product_id($product_id);
        $getSubProduct->subProduct_fetch();
    } else {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Missing or invalid product_id parameter."
        ]);
    }
}
