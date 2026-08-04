<!-- fetching all category data beacuse in side bar all ctegory data present  -->
<?php
$apiUrl = "http://localhost/CodilarProject/api/getCategories.php";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$categoriesData = json_decode($response, true);
$categories =  $categoriesData['data'];
?>



<aside class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <button type="button" id="mobileCloseBtn" class="close-btn" aria-label="Close Menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="mobile-sidebar-body">

        <nav class="mobile-categories">
            <ul class="mobile-nav-list">
                <!-- here  also i am seting attribute because i want data based on category id  -->
                <?php foreach ($categories as $category) { ?>
                    <li class="mobile-category-item" data-category-id="<?php echo htmlspecialchars($category['category_id']); ?>">
                        <span><?php echo htmlspecialchars($category['category_name']); ?></span>

                    </li>
                <?php } ?>
            </ul>
        </nav>





        <ul id="mobileContentUl1" class="mobile-text-list highlight-list">
            <li>
                <p>NEW IN</p>
            </li>
            <li>
                <p>MUST HAVE JEANS</p>
            </li>
            <li>
                <p>AIRY SUMMER TOPS</p>
            </li>
            <li>
                <p>MOST LOVED</p>
            </li>
        </ul>

        <ul id="mobileContentUl2" class="mobile-text-list standard-list">
            <li>
                <p>CLOTHING</p>
            </li>
            <li>
                <p>SHOES</p>
            </li>
            <li>
                <p>LINGERIE</p>
            </li>
            <li>
                <p>ACCESSORIES</p>
            </li>
            <li>
                <p>SALE</p>
            </li>
            <li>
                <p>NEW IN: PERFUMES</p>
            </li>
            <li>
                <p>HOME</p>
            </li>
            <li>
                <p>BEAUTY</p>
            </li>
            <li>
                <p>SPORT</p>
            </li>
        </ul>


        <div class="mobile-subcategories-wrapper">
            <ul id="mobileSidebarPhotoList" class="subcategories-list">

            </ul>
        </div>



        <div class="mobile-sidebar-fix-div">
            <p>SUSTAINABILITY</p>
            <p>CUSTOMER SERVICE</p>
            <p>NEWSLETTER</p>
            <p>FIND A STORE</p>
            <p>DOWNLOAD ANDROID</p>
            <p>DOWNLOAD IOS</p>
        </div>
    </div>
</aside>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const mobileSidebar = document.getElementById("mobileSidebar");
        const mobileCloseBtn = document.getElementById("mobileCloseBtn");
        const hamburgerBtn = document.querySelector(".hamburger");
        const subcategoryContainer = document.getElementById("mobileSidebarPhotoList");

        // here i am fetching subcategory data first time so category id =1 

        fetch(`http://localhost/CodilarProject/api/getSubcategories.php?category_id=1`)
            .then(res => res.json())
            .then(resData => {
                subcategoryContainer.innerHTML = "";
                resData.data.forEach(sub => {
                    const li = document.createElement("li");
                    li.className = "subcategory-item";
                    // here i am creating <a> tag that will redirect to the plp page based on subcategory id and  subcategory name 
                    li.innerHTML = `
                                <a href="plp.php?subcategory_id=${sub.subcategory_id}&subcategory_name=${encodeURIComponent(sub.subcategory_name)}">
                                    <img src="${sub.image_url}" alt="${sub.subcategory_name}" loading="lazy">
                                    <span>${sub.subcategory_name}</span>
                                </a>
                            `;
                    subcategoryContainer.appendChild(li);
                })
            })




        // Open Mobile Drawer
        if (hamburgerBtn) {
            hamburgerBtn.addEventListener("click", () => {
                mobileSidebar.classList.add("active");

            });
        }

        // Close Mobile Drawer function
        const closeDrawer = () => {
            mobileSidebar.classList.remove("active");
        };

        if (mobileCloseBtn) mobileCloseBtn.addEventListener("click", closeDrawer);

        // Fetch Subcategories on Category Tap
        const categoryItems = document.querySelectorAll(".mobile-category-item");
        categoryItems.forEach(item => {
            item.addEventListener("click", (e) => {
                const categoryId = item.getAttribute("data-category-id");

                // here i am fetching second time based on categoryId and getting this category id from navbar where i was set it
                fetch(`http://localhost/CodilarProject/api/getSubcategories.php?category_id=${categoryId}`)
                    .then(res => res.json())
                    .then(resData => {
                        subcategoryContainer.innerHTML = "";
                        if (resData.data && resData.data.length > 0) {
                            resData.data.forEach(sub => {
                                const li = document.createElement("li");
                                li.className = "subcategory-item";

                                // it is also redirecting to the plp page 
                                li.innerHTML = `
                                <a href="plp.php?subcategory_id=${sub.subcategory_id}&subcategory_name=${encodeURIComponent(sub.subcategory_name)}">
                                    <img src="${sub.image_url}" alt="${sub.subcategory_name}" loading="lazy">
                                    <span>${sub.subcategory_name}</span>
                                </a>
                            `;
                                subcategoryContainer.appendChild(li);
                            });
                        } else {
                            subcategoryContainer.innerHTML = '<li class="empty-state">No subcategories found.</li>';
                        }
                    })
                    .catch(err => {
                        console.error("Fetch subcategories error:", err);
                        subcategoryContainer.innerHTML = '<li class="error-state">Failed to load items.</li>';
                    });
            });
        });
    });
</script>