<!-- whene index.php loading fetching all category data  to show on navbar -->
<?php
$url = "http://localhost/CodilarProject/api/getCategories.php";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);

// here i am checking which category page it is if there is no category id then it is 1 or women
$selectedCategoryId = isset($_GET['category_id']) ? $_GET['category_id'] : 1;

$categoryImage = "";  //it is a global variable that setting bigImage based on category id

//this is the logic where i am cheking what should be bigImage
foreach ($data['data'] as $category) {
    if ($category['category_id'] == $selectedCategoryId) {
        $categoryImage = $category['image_url'];
        break;
    }
}



?>

<nav class="navbar" style="padding: 12px 25px;">
    <div>
        <!-- it is h&m logo if i click it, it will redirect to the index.php file  -->
        <img style="height: 32px;" class="logo" src="navBar_svgs/hAndM.svg" alt="" onclick="window.location.href='index.php'">

        <ul class="navTextList">
            <?php foreach ($data['data'] as $category) {
                $n = strtolower($category['category_name']);
            ?>
                <!-- here i created  <a> that will redirect to index.php with category id and i set an atribute category id to each li  -->
                <a href="index.php?category_id=<?php echo $category['category_id']; ?>">
                    <li class="nav_category_item" category_id="<?php echo $category['category_id']; ?>">
                        <?php echo $category['category_name']; ?></li>
                </a>
            <?php } ?>
        </ul>
    </div>
    <ul class="navIconList">
        <!-- if click on search icon it will open serch bar  -->
        <li onclick="openSearchbar()"><img src="navBar_svgs/search.svg" alt="Search Icon"></li>
        <li id="openLogin"><img src="navBar_svgs/userIcon.svg" alt="User Icon"></li>
        <li><img src="navBar_svgs/heartIcon.svg" alt="Heart Icon"></li>
        <li><img src="navBar_svgs/bagIcon.svg" alt="Bag Icon"></li>
        <li class="hamburger"><img src="footer_svgs/hamburger.svg" alt="Hamburger"></li>

    </ul>
</nav>
<script>
    // this is the opensearchbar function that openig the serchbar 
    function openSearchbar() {
        const searchPanel = document.getElementById('searchPanel');
        const searchInput = document.getElementById('searchInput');
        if (searchPanel) {
            searchPanel.classList.add('active');
            if (searchInput) searchInput.focus();
        }
    }
</script>