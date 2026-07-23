document.querySelectorAll(".navTextList li").forEach(item => {
  item.addEventListener("mouseenter", () => {
    document.querySelector(".sidebar").style.left = "0";
  });
});

document.querySelector(".sidebar").addEventListener("mouseleave", () => {
  document.querySelector(".sidebar").style.left = "-50vw";
});



const sideBarImgUrls=[
    {name:"MULTIPACKS",url:"https://image.hm.com/content/dam/ind-local-assets/IN_NavCar_Mens-Multipacks.jpg?imwidth=396"},
    {name:"SHORTS",url:"https://image.hm.com/content/dam/regional-local-activities/ix-il/season-03-2026/men/ILM_SHORTS_W26.png?imwidth=396"},
    {name:"ACCESSORIES",url:"https://image.hm.com/content/dam/global_campaigns/season_02/men/start-page-assets/w46/ce/Accessories-CE-wk-46.jpg?imwidth=396"},
    {name:"SHOES",url:"https://image.hm.com/content/dam/global_campaigns/season_03/men/start-page-assets/wk26/Shoes-CE-Wk-26-30.jpg?imwidth=396"},

];



const sidebarContents1=[
    "NEW IN","MUST HAVE JEANS","AIRY SUMMER TOPS","MOST LOVED"
]
const sidebarContents2=[
  "CLOTHING","SHOES","LINGERIE","ACCESSORIES","SALE","NEW IN: PERFUMES","HOME","BEAUTY","SPORT"
]


const sidebarPhotoList=document.getElementById("sidebarPhotoList");
sideBarImgUrls.forEach(e => {
    const liElement = document.createElement('li');
    liElement.innerHTML = `<img src="${e.url}" alt="gallery image"> <p>${e.name}</p>`;
    sidebarPhotoList.appendChild(liElement);
});


const contentUl1 = document.getElementById("contentUl1");
const contentUl2 = document.getElementById("contentUl2");

sidebarContents1.forEach(e => {
    const liElement = document.createElement("li");
    liElement.innerHTML = `<p>${e}</p>`;
    contentUl1.appendChild(liElement);
});
sidebarContents2.forEach(e => {
    const liElement = document.createElement("li");
    liElement.innerHTML = `<p>${e}</p>`;
    contentUl2.appendChild(liElement);
});


