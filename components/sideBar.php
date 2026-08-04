<div class="sidebar">
    <div class="sidebar-content">
        <ul id="contentUl1">
            <!-- here sidebar text will came dynamically  -->
        </ul>
        <ul id="contentUl2">
        </ul>
        <p>H&M&RIO</p>

        <div class="sidebarFixDiv">
            <p>SUSTAINABILITY</p>
            <p>CUSTOMER SERVICE</p>
            <p>NEWSLETTER</p>
            <p>FIND A STORE</p>
            <p>DOWNLOAD ANDROID</p>
            <p>DOWNLOAD IOS</p>
        </div>
    </div>
    <div class="sidebarImg">
        <ul id="sidebarPhotoList">

            <!-- here sidebar image will came dynamically basedd on category id  -->

        </ul>
    </div>
</div>







<script>
    // it is opening sidebar 
    document.querySelectorAll(".navTextList li").forEach(item => {
        item.addEventListener("mouseenter", () => {
            document.querySelector(".sidebar").style.left = "0";
        });
    });
    //   it is cloesing side bar 
    document.querySelector(".sidebar").addEventListener("mouseleave", () => {
        document.querySelector(".sidebar").style.left = "-50vw";
    });









    // it is getting side bar data dynamically 
    document.querySelectorAll('.nav_category_item').forEach(item => {
        item.addEventListener('mouseenter', (e) => {
            // getting attribute that was set in navbar category 
            const category_id = e.target.getAttribute('category_id');

            fetch(`http://localhost/CodilarProject/api/getSubcategories.php?category_id=${category_id}`)
                .then(r =>
                    r.json()
                )
                .then(d => {
                    const sidebarPhotoList = document.getElementById("sidebarPhotoList");
                    const contentUl1 = document.getElementById('contentUl1');

                    //    before seting sidebar data just clearign all sidebar data 
                    sidebarPhotoList.innerHTML = "";
                    contentUl1.innerHTML = "";


                    d.data.forEach(sub => {
                        const liElement = document.createElement('li');
                        const liElement_name = document.createElement('li');
                        //   it is dynamic text here i redirecting to plp page with subcategory id and sub name 
                        liElement_name.innerHTML = `
                            <a href="plp.php?subcategory_id=${sub.subcategory_id}&subcategory_name=${encodeURIComponent(sub.subcategory_name)}"> 
                                <p>${sub.subcategory_name}</p>
                            </a>
                        `;
                        //   it is dynamic image  here i redirecting to plp page with subcategory id and sub name 
                        liElement.innerHTML = `
                            <a href="plp.php?subcategory_id=${sub.subcategory_id}&subcategory_name=${encodeURIComponent(sub.subcategory_name)}">
                                <img src="${sub.image_url}" alt="gallery image"> 
                                <p>${sub.subcategory_name}</p>
                            </a>
                        `;

                        sidebarPhotoList.appendChild(liElement);
                        contentUl1.appendChild(liElement_name);
                    });
                })
                .catch(err => console.error("Error:", err));
        });
    });

















    const sidebarContents2 = [
        "CLOTHING", "SHOES", "LINGERIE", "ACCESSORIES", "SALE", "NEW IN: PERFUMES", "HOME", "BEAUTY", "SPORT"
    ]

    const contentUl2 = document.getElementById("contentUl2");


    sidebarContents2.forEach(e => {
        const liElement = document.createElement("li");
        liElement.innerHTML = `<p>${e}</p>`;
        contentUl2.appendChild(liElement);
    });
</script>