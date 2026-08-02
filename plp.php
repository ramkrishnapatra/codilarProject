<?php

$productData = null;
$product_name = '';
$params = [];

if (isset($_GET['subcategory_id'])) {
    $params['subcategory_id'] = $_GET['subcategory_id'];
    $product_name = $_GET['subcategory_name'];
}

if (isset($_GET['subcategory_name'])) {
    $params['subcategory_name'] = $_GET['subcategory_name'];
    $product_name = $_GET['subcategory_name'];
}

if (isset($_GET['product_name'])) {
    $params['product_name'] = $_GET['product_name'];
    $product_name = $_GET['product_name'];
}

if (!empty($_GET['size'])) {
    $params['size'] = $_GET['size'];
}

if (!empty($_GET['price'])) {
    $params['price'] = $_GET['price'];
}


$url = "http://localhost/CodilarProject/api/getProducts.php?" . http_build_query($params);


$productCh = curl_init();

curl_setopt($productCh, CURLOPT_URL, $url);
curl_setopt($productCh, CURLOPT_RETURNTRANSFER, true);

$res = curl_exec($productCh);

curl_close($productCh);

$productData = json_decode($res, true);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="navBar_svgs/logo.png">
    <title>Products Listing Page</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/mobileSideBar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/searchbar.css">
    <link rel="stylesheet" href="css/plp.css">
    <link rel="stylesheet" href="css/filter.css">


</head>

<body>
    <?php
    include 'components/navBar.php';
    include 'components/filter.php';
    ?>



    <div class="subCategory_name">

        <h1>
            <?php
            echo htmlspecialchars(
                $product_name
            );
            ?>
        </h1>
        <div class="filter_div">
            <button id="filter" onclick="openFilter()">
                <p>FILTER</p>
                <img src="navBar_svgs/filter.svg" alt="">
            </button>
        </div>
    </div>





    <div class="subCategory_images">
        <?php foreach ($productData['data'] as $product) { ?>

            <div class="subCategory_card">
                <a href="pdp.php?product_id=<?php echo $product['product_id'] ?? ''; ?>">
                    <img src="<?php echo $product['image_url'] ?? ''; ?>">
                </a>
                <p><?php echo $product['product_name'] ?? ''; ?></p>
                <p><?php echo "₹" . $product['price'] ?? ''; ?></p>
            </div>

        <?php } ?>
    </div>


    <?php
    require_once 'components/sideBar.php';
    require_once 'components/footer.php';
    require_once 'components/mobileSideBar.php';
    include 'components/searchbar.php';
    ?>

    <script>
        function openFilter() {
            const filterPanel = document.getElementById('filterPanel');
            if (filterPanel) {
                filterPanel.classList.add('active');
            }
        }
    </script>

</body>

</html>