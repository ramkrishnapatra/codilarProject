<?php
$productData = null;
$url = null;
if (isset($_GET['subcategory_id'])) {
    $subcategoryId = $_GET['subcategory_id'];
    $subcategoryName = $_GET['subcategory_name'];

    $url = "http://localhost/CodilarProject/api/getProducts.php?subcategory_id=" . urlencode($subcategoryId);

    $productCh = curl_init();
    curl_setopt($productCh, CURLOPT_URL, $url);
    curl_setopt($productCh, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($productCh);
    curl_close($productCh);
    $productData = json_decode($res, true);
} else if (isset($_GET['subcategory_name'])) {
    $subcategoryName = $_GET['subcategory_name'];

    $url = "http://localhost/CodilarProject/api/getProducts.php?subcategory_name=" . rawurlencode($subcategoryName);

    $productCh = curl_init();
    curl_setopt($productCh, CURLOPT_URL, $url);
    curl_setopt($productCh, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($productCh);
    curl_close($productCh);
    $productData = json_decode($res, true);
} else if (isset($_GET['product_name'])) {
    $productName = $_GET['product_name'];

    $url = "http://localhost/CodilarProject/api/getProducts.php?product_name=" . rawurlencode($productName);

    $productCh = curl_init();
    curl_setopt($productCh, CURLOPT_URL, $url);
    curl_setopt($productCh, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($productCh);
    curl_close($productCh);
    $productData = json_decode($res, true);
}







?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Listing Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .subCategory_name {
            width: 100%;
            background-color: black;
            padding: 70px 40px;
        }

        .subCategory_name h1 {
            color: white;
            font-size: 50px;
        }

        .subCategory_images {
            width: 100%;
            height: 200vh;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 1fr);
            overflow: hidden;
            background-color: black;

        }

        .subCategory_card {
            width: 100%;
            display: flex;
            flex-direction: column;
        }


        .subCategory_card img {
            width: 100%;
            height: 80%;
            display: block;
            object-fit: cover;
        }

        .subCategory_card {
            color: white;
        }

        .subCategory_card p {
            font-size: 20px;
            margin-left: 20px;
            margin-top: 5px;
        }

        @media (max-width:768px) {
            .subCategory_images {
                width: 100vw;
                height: 300vh;
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(4, 1fr);

            }
        }
    </style>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/mobileSideBar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/searchbar.css">

</head>

<body>
    <?php
    include 'components/navBar.php';
    ?>



    <div class="subCategory_name">

        <h1>
            <?php
            echo htmlspecialchars(
                $subcategoryName ?? $productName ?? 'Products'
            );
            ?>
        </h1>

    </div>


    <div class="subCategory_images">
        <?php foreach ($productData['data'] as $product) { ?>
            <div class="subCategory_card">
                <img src="<?php echo $product['image_url'] ?? ''; ?>">
                <p><?php echo $product['product_name'] ?? ''; ?></p>
                <p><?php echo "₹" . $product['price'] ?? ''; ?></p>
            </div>
        <?php } ?>
    </div>


    <?php
    require_once 'components/sideBar.php';
    require_once 'components/footer.php';
    require_once 'components/mobileSideBar.php';
    include 'components/searchbar.php'

    ?>
</body>

</html>