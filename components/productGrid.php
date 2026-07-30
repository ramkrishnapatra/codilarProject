<?php

$categoryId_grids = isset($_GET['category_id']) ? $_GET['category_id'] : 1;

$url_grids = "http://localhost/CodilarProject/api/getProducts.php?category_id=" . urlencode($categoryId_grids);

$product_grids = curl_init();
curl_setopt($product_grids, CURLOPT_URL, $url_grids);
curl_setopt($product_grids, CURLOPT_RETURNTRANSFER, true);
$res_grids = curl_exec($product_grids);
curl_close($product_grids);
$productData_grids = json_decode($res_grids, true);


?>

<script>
    const products = <?php echo json_encode($productData_grids['data']); ?>;

    const wrapImage1 = document.getElementById('wrapImage1');
    const wrapImage2 = document.getElementById('wrapImage2');
    const smallImage = document.getElementsByClassName('smallImage')[0];

    wrapImage1.src = products[0].image_url;
    wrapImage2.src = products[1].image_url;
    smallImage.src = products[2].image_url;






    const container = document.getElementById('gridItems');
    const ulElement = document.createElement('ul');
    ulElement.id = "list";


    for (let i = 3; i < 15; i++) {
        const liElement = document.createElement('li');
        liElement.innerHTML = `
        <img src="${products[i].image_url}"  width="200" height="300">
         `;
        ulElement.appendChild(liElement);
    }

    container.appendChild(ulElement);






    const cardContainer = document.getElementById('cardContainer');
    const ulCard = document.createElement('ul');
    ulCard.id = "card";




    for (let i = 12; i < 16; i++) {
        const liElement = document.createElement('li');
        liElement.innerHTML = `
        <img src="${products[i].image_url}"  width="200" height="300">
        <p class="underLine">${products[i].product_name}</p>
         `;
        ulCard.appendChild(liElement);
    }

    cardContainer.appendChild(ulCard);
</script>