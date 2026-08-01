<?php
header('Content-Type: application/json');
require_once '../Form/db.php';

class getProduct_by_categoryID
{
    private $db;
    private $category_id;

    public function __construct($category_id)
    {
        global $conn;
        $this->db = $conn;
        $this->category_id = $category_id;
    }

    public function products_fetch()
    {

        $sql = "SELECT p.* 
                FROM products p 
                INNER JOIN subcategories s ON p.subcategory_id = s.subcategory_id
                WHERE s.category_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $this->category_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $products
        ]);

        $stmt->close();
    }
}
class getProduct_by_subCategoryID
{
    private $db;
    private $subcategory_id;

    public function __construct($subcategory_id)
    {
        global $conn;
        $this->db = $conn;
        $this->subcategory_id = $subcategory_id;
    }

    public function products_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE subcategory_id= ?");
        $stmt->bind_param("i", $this->subcategory_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $products
        ]);

        $stmt->close();
    }
}
class getProduct_by_subCategoryName
{
    private $db;
    private $subcategory_name;

    public function __construct($subcategory_name)
    {
        global $conn;
        $this->db = $conn;
        $this->subcategory_name = $subcategory_name;
    }

    public function products_fetch()
    {
        $stmt1 = $this->db->prepare("SELECT subcategory_id FROM subcategories WHERE subcategory_name = ?");
        $stmt1->bind_param("s", $this->subcategory_name);
        $stmt1->execute();
        $subResult = $stmt1->get_result()->fetch_assoc();
        $stmt1->close();

        if ($subResult) {
            $subcategory_id = $subResult['subcategory_id'];

            $stmt2 = $this->db->prepare("SELECT * FROM products WHERE subcategory_id = ?");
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
            echo json_encode([
                "success" => true,
                "data" => []
            ]);
        }
    }
}

class getProduct_by_productName
{
    private $db;
    private $product_name;

    public function __construct($product_name)
    {
        global $conn;
        $this->db = $conn;
        $this->product_name = $product_name;
    }

    public function products_fetch()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE product_name = ?");
        $stmt->bind_param("s", $this->product_name);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $products
        ]);

        $stmt->close();
    }
}




class ProductFilter
{
    private $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function filterProducts()
    {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        $types = "";

        // Product Name
        if (!empty($_GET['product_name'])) {
            $sql .= " AND product_name LIKE ?";
            $params[] = "%" . $_GET['product_name'] . "%";
            $types .= "s";
        }

        // Subcategory Name
        if (!empty($_GET['subcategory_name'])) {

            $stmt = $this->db->prepare("SELECT subcategory_id FROM subcategories WHERE subcategory_name = ?");
            $stmt->bind_param("s", $_GET['subcategory_name']);
            $stmt->execute();
            $subcategory = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($subcategory) {
                $sql .= " AND subcategory_id = ?";
                $params[] = $subcategory['subcategory_id'];
                $types .= "i";
            } else {
                echo json_encode([
                    "success" => true,
                    "data" => []
                ]);
                return;
            }
        }

        // Size
        if (!empty($_GET['size'])) {
            $sql .= " AND size = ?";
            $params[] = $_GET['size'];
            $types .= "s";
        }

        // Maximum Price
        if (!empty($_GET['price'])) {
            $sql .= " AND price <= ?";
            $params[] = $_GET['price'];
            $types .= "d";
        }

        $stmt = $this->db->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        echo json_encode([
            "success" => true,
            "data" => $result->fetch_all(MYSQLI_ASSOC)
        ]);

        $stmt->close();
    }
}



if ($_SERVER["REQUEST_METHOD"] === "GET") {

    if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $getProduct_by_categoryID = new getProduct_by_categoryID($category_id);
        $getProduct_by_categoryID->products_fetch();
    } else if (isset($_GET['subcategory_id'])) {
        $subcategory_id = $_GET['subcategory_id'];
        $getProduct_by_subCategoryID = new getProduct_by_subCategoryID($subcategory_id);
        $getProduct_by_subCategoryID->products_fetch();
    } else if (isset($_GET['subcategory_name']) && !empty($_GET['subcategory_name'])) {

        if (isset($_GET['size']) || isset($_GET['price'])) {
            $filter = new ProductFilter();
            $filter->filterProducts();
        } else {
            $subcategory_name = $_GET['subcategory_name'];
            $getProduct_by_subCategoryName = new getProduct_by_subCategoryName($subcategory_name);
            $getProduct_by_subCategoryName->products_fetch();
        }
    } else if (isset($_GET['product_name']) && !empty($_GET['product_name'])) {
        if (isset($_GET['size']) || isset($_GET['price'])) {
            $filter = new ProductFilter();
            $filter->filterProducts();
        } else {
            $product_name = $_GET['product_name'];
            $getProduct_by_productName = new getProduct_by_productName($product_name);
            $getProduct_by_productName->products_fetch();
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "category_id parameter is required."
        ]);
    }
}
