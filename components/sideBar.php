


 <div class="sidebar">
            <div class="sidebar-content">
                <ul id="contentUl1">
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
                    
            
            
            </ul>
            </div>
        </div>







<script>
document.querySelectorAll(".navTextList li").forEach(item => {
  item.addEventListener("mouseenter", () => {
    document.querySelector(".sidebar").style.left = "0";
  });
});

document.querySelector(".sidebar").addEventListener("mouseleave", () => {
  document.querySelector(".sidebar").style.left = "-50vw";
});










document.querySelectorAll('.nav_category_item').forEach(item => {
    item.addEventListener('mouseenter', (e) => {
        const category_id = e.target.getAttribute('category_id');

     fetch(`http://localhost/CodilarProject/api/getSubcategories.php?category_id=${category_id}`)
            .then(r =>
             r.json()
            )
            .then(d => {
                const sidebarPhotoList = document.getElementById("sidebarPhotoList");
                const contentUl1=document.getElementById('contentUl1');
                // console.log(d.data);
                
                sidebarPhotoList.innerHTML = "";
                contentUl1.innerHTML="";


                    d.data.forEach(sub => {
                        const liElement = document.createElement('li');
                        const liElement_name = document.createElement('li');

                        liElement_name.innerHTML = `
                            <a href="plp.php?subcategory_id=${sub.subcategory_id}&subcategory_name=${encodeURIComponent(sub.subcategory_name)}"> 
                                <p>${sub.subcategory_name}</p>
                            </a>
                        `;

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


    
    







    
    
    
    
    
   
    const sidebarContents2=[
      "CLOTHING","SHOES","LINGERIE","ACCESSORIES","SALE","NEW IN: PERFUMES","HOME","BEAUTY","SPORT"
    ]

const contentUl2 = document.getElementById("contentUl2");


sidebarContents2.forEach(e => {
    const liElement = document.createElement("li");
    liElement.innerHTML = `<p>${e}</p>`;
    contentUl2.appendChild(liElement);
});
</script>


