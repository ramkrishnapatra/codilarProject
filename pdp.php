<?php
$product_id = $_GET['product_id'];
$mainData = null;

$url = "http://localhost/CodilarProject/api/getSubProduct.php?product_id=$product_id";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$productData = json_decode($response, true);

if (isset($_GET['subproduct_id'])) {
    $subproduct_id = $_GET['subproduct_id'];
    $url_mainData = "http://localhost/CodilarProject/api/getSubProduct.php?product_id=$product_id&subproduct_id=$subproduct_id";
    $ch2 = curl_init();
    curl_setopt($ch2, CURLOPT_URL, $url_mainData);
    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
    $response2 = curl_exec($ch2);
    curl_close($ch2);
    $result = json_decode($response2, true);
    $mainData = $result['data'][0] ?? null;
} else {
    $mainData = $productData['data'][0];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="navBar_svgs/logo.png">
    <title>Product description page </title>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/mobileSideBar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/searchbar.css">
    <link rel="stylesheet" href="css/pdp.css">
</head>

<body>
    <?php
    include 'components/navBar.php';
    ?>

    <div class="main-section">
        <div class="image-section">
            <img src="<?php echo $mainData['image_url'] ?>" alt="">
        </div>

        <div class="description-section">
            <div class="description-heading">
                <div>
                    <p><?php echo $mainData['subproduct_name'] ?></p>
                    <p><?php echo $mainData['price'] ?></p>
                    <p>Discount : <?php echo $mainData['discount'] ?> %</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 1 0-7.1 7.1L12 21.5l8.8-8.8a5 5 0 0 0 0-7.1z" />
                </svg>

            </div>

            <p class="color">Colour:<?php echo $mainData['colour'] ?></p>
            <ul class="different-img">
                <?php foreach ($productData['data'] as $pd) { ?>
                    <a href="pdp.php?product_id=<?php echo $product_id ?>&subproduct_id=<?php echo $pd['subproduct_id'] ?>">
                        <li class="diff-color" data-color="<?php echo $pd['colour']; ?>">
                            <img src="<?php echo $pd['image_url']; ?>" alt="">
                        </li>
                    </a>
                <?php } ?>
            </ul>

            <button class="addToBag">ADD TO BAG</button>

            <div class="faq">
                <div class="faq-item">
                    <span>DESCRIPTION & FIT</span>
                    <span class="plus-icon">+</span>
                </div>

                <div class="faq-item">
                    <span>MATERIALS</span>
                    <span class="plus-icon">+</span>
                </div>

                <div class="faq-item">
                    <span>DELIVERY AND PAYMENT</span>
                    <span class="plus-icon">+</span>
                </div>
            </div>

        </div>

    </div>

    <?php
    require_once 'components/sideBar.php';
    require_once 'components/footer.php';
    require_once 'components/mobileSideBar.php';
    include 'components/searchbar.php';
    ?>

    <script>
        const diffColors = document.querySelectorAll(".diff-color");
        const color = document.querySelector(".color");

        diffColors.forEach(item => {
            item.addEventListener("mouseenter", function() {
                color.textContent = "Colour: " + this.getAttribute("data-color");
            });
        });
    </script>

</body>

</html>