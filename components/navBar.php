<?php
$url="http://localhost/CodilarProject/api/getCategories.php";
$ch=curl_init();
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response=curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
?>

 <nav class="navbar" style="padding: 12px 25px;">
        <div>

            <img style="height: 32px;" class="logo" src="navBar_svgs/hAndM.svg" alt="" onclick="window.location.href='index.php'">

            <ul class="navTextList">
                <?php foreach ($data['data'] as $category){ 
                 $n=strtolower($category['category_name'] );  
                    ?>
                
                <a href="<?php echo urlencode($n); ?>.php?category_id=<?php echo $category['category_id']; ?>"><li class="nav_category_item" category_id="<?php echo $category['category_id']; ?>">
                    <?php echo $category['category_name'];?></li></a>
            <?php } ?>
            </ul>
        </div>
        <ul class="navIconList">
            <li><img src="navBar_svgs/search.svg" alt="Search Icon"></li>
            <li id="openLogin"><img  src="navBar_svgs/userIcon.svg" alt="User Icon"></li>
            <li><img src="navBar_svgs/heartIcon.svg" alt="Heart Icon"></li>
            <li><img src="navBar_svgs/bagIcon.svg" alt="Bag Icon"></li>
            <li class="hamburger"><img src="footer_svgs/hamburger.svg" alt="Hamburger"></li>

        </ul>
    </nav>

