<?php

// Existing URL filters
$currentSubcategoryName = $_GET['subcategory_name'] ?? null;
$currentProductName = $_GET['product_name'] ?? null;

?>

<!-- Searchbar Drawer Component -->


<div class="filter" id="filterPanel">
    <div class="closeBtnDiv">
        <p>FILTER</p>
        <span class="close-icon" id="closeFilterBtn">&times;</span>
    </div>
    <div class="allFilterSection">
        <!-- PRICE RANGE SECTION -->
        <div class="price-section">
            <div class="section-title">
                <span>PRICE RANGE</span>
            </div>

            <div class="price-labels">
                <span id="rangeValue">0 Rs</span>
                <span id="maxPriceLabel">100 Rs</span>
            </div>

            <input type="range" min="0" max="100" value="0" class="price-slider" id="priceRange">
        </div>

        <!-- CATEGORY LIST -->
        <div class="filter-list">
            <div class="filter-item" id="size">
                <span>SIZE</span>
                <span>&rarr;</span>
            </div>
            <div class="filter-item">
                <span>SORT BY</span>
                <span>&rarr;</span>
            </div>
            <div class="filter-item">
                <span>COLOUR</span>
                <span>&rarr;</span>
            </div>

            <div class="filter-item">
                <span>PRODUCT TYPE</span>
                <span>&rarr;</span>
            </div>
            <div class="filter-item">
                <span>MATERIAL</span>
                <span>&rarr;</span>
            </div>
            <div class="filter-item">
                <span>PATTERN</span>
                <span>&rarr;</span>
            </div>
            <div class="filter-item">
                <span>HOMEWARESTYLES</span>
                <span>&rarr;</span>
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="buttons">
            <button class="btn-clear">CLEAR</button>
            <button class="btn-view">VIEW </button>
        </div>
    </div>

    <form class="size_form">
        <div class="sizeSelectHeader">
            <span id="size_back">&larr;</span>
            <legend>Select Size</legend>
        </div>

        <div class="sizeOption">
            <input type="radio" id="size-s" name="size" value="S">
            <label for="size-s">S</label>
        </div>

        <div class="sizeOption">
            <input type="radio" id="size-m" name="size" value="M">
            <label for="size-m">M</label>
        </div>

        <div class="sizeOption">
            <input type="radio" id="size-l" name="size" value="L">
            <label for="size-l">L</label>
        </div>

        <div class="sizeOption">
            <input type="radio" id="size-xl" name="size" value="XL">
            <label for="size-xl">XL</label>
        </div>

    </form>

</div>



<script>
    let selectedSize = "";
    let selectedPrice = "";



    const closeFilterBtn = document.getElementById("closeFilterBtn");
    const filterPanel = document.getElementById("filterPanel");
    // here i am closing filter bar 
    if (closeFilterBtn) {
        closeFilterBtn.addEventListener('click', () => {
            filterPanel.classList.remove('active');
        });
    }
    //    here i am converting php array to js array 
    const jsArray = <?php echo json_encode($productData['data']); ?>;
    // using map i am creting an allprice array and taking max and min price to show on filter bar
    const allPrices = jsArray.map(p => Number(p.price));
    const maxPrice = Math.max(...allPrices);
    const minPrice = Math.min(...allPrices);

    const value = document.getElementById("rangeValue");
    const maxPriceLabel = document.getElementById("maxPriceLabel");

    const range = document.getElementById("priceRange");
    //  here i am seting range input min max and value 
    range.min = minPrice;
    range.max = maxPrice;
    range.value = minPrice;
    // here i seting text content taht showing max nad min price 
    value.textContent = minPrice + " Rs";
    maxPriceLabel.textContent = maxPrice + " Rs";
    //  this is the function that updating text content to show and selected price that will be sent in get request 
    range.addEventListener("input", function() {
        selectedPrice = this.value;
        value.textContent = this.value + " Rs";
    });


    const size = document.getElementById("size");
    const sizeForm = document.querySelector(".size_form");
    const allFilterSection = document.querySelector(".allFilterSection");
    const size_back = document.getElementById("size_back");
    // it is opening size section 
    size.addEventListener("click", function() {
        sizeForm.style.display = "block";
        allFilterSection.style.display = "none";
    });
    // closing size section 
    size_back.addEventListener("click", function() {
        sizeForm.style.display = "none";
        allFilterSection.style.display = "block";
    });

    // here i am seting size to slectedsize that will send as parameter 

    document.querySelectorAll('input[name="size"]').forEach(function(input) {

        input.addEventListener("change", function() {

            selectedSize = this.value;

        });

    });



    document.querySelector(".btn-view").addEventListener("click", function(e) {

        e.preventDefault();
        // URLSearchParams is a buil in function that will create an url based on params 
        let params = new URLSearchParams();

        // checking if that current page param is currentSubcategoryName? then it will add to next params 
        <?php if ($currentSubcategoryName) { ?>

            params.append(
                "subcategory_name",
                <?php echo json_encode($currentSubcategoryName); ?>
            );

        <?php } ?>

        // checking if that current page param is currentProductName? then it will add to next params 
        <?php if ($currentProductName) { ?>

            params.append(
                "product_name",
                <?php echo json_encode($currentProductName); ?>
            );

        <?php } ?>
        // checking if user has selected size? then it will add  as params 
        if (selectedSize) {

            params.append("size", selectedSize);

        }

        // checking if user has selected price? then it will add  as params 
        if (selectedPrice) {

            params.append("price", selectedPrice);

        }

        // finally it will go to plp page with params 

        window.location.href = "plp.php?" + params.toString();

    })
</script>