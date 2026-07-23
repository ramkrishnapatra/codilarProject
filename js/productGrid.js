const productUrls = [
    "https://image.hm.com/assets/hm/89/6d/896d27c1b482f93527a3d1d1323ac652ab48564d.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/16/98/16980659f4dddea28c070f567b5ebbb19b2de7d1.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/cf/d9/cfd9277faeed1d2ad427f295345b23ed12be1bca.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/99/a3/99a33c13bc11c55fb655f1bf4ce4e3885affafd1.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/e0/3f/e03f69697f9926cc1ae576e7e45ee620a1e67634.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/26/ef/26ef0801f678c7af2ff1ca381c662694a99b786b.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/b3/fa/b3fa0ed6e82284f50f7db428675a188ac3c4469e.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/ff/98/ff988e18a7eb67be772a455928274a751c79c167.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/38/66/3866d3dd4d5b6deb1fe75bf06a15d5710d9a7ebf.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/02/0f/020f47cfe740e0e81b720309b79c2800936330c5.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/f5/1b/f51b9c4939dabe68c3510d9d5c13ac4e5b558e9e.jpg?imwidth=384",
    "https://image.hm.com/assets/hm/bc/a4/bca47264fe9ca75ab8c1a2242c81bdc38f7e0619.jpg?imwidth=384",

];



const cards = [
    { name: "DRESSES", url: "https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/CE=Dresses-WCE-wk29.jpg?imwidth=1536" },
    { name: "SHIRTS & BLOUSES", url: "https://image.hm.com/content/dam/ind-local-assets/IN_Wk29_CE_Shirtsblouse.jpg?imwidth=1536" },
    { name: "TROUSERS", url: "https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/CE=Trousers-WCE-wk29.jpg?imwidth=1536" },
    { name: "TOPS", url: "https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/CE=Tops-WCE-wk29.jpg?imwidth=1536" }
]



const container = document.getElementById('gridItems');
const ulElement = document.createElement('ul');
ulElement.id = "list";
productUrls.forEach(url => {
    const liElement = document.createElement('li');
    liElement.innerHTML = `<img src="${url}" alt="gallery image">`;
    ulElement.appendChild(liElement);
});
container.appendChild(ulElement);




const cardContainer = document.getElementById('cardContainer');
const ulCard = document.createElement('ul');
ulCard.id = "card";
cards.forEach(e => {
    const cardLi = document.createElement('li');
    cardLi.innerHTML = `
    <img src="${e.url}" alt="CARD image">
    <p class="underLine">${e.name}</p>
    <p>EXPLORE</p>
    `;
   
    ulCard.appendChild(cardLi);
});
cardContainer.appendChild(ulCard);






/*<div>
    <img src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/CE=Dresses-WCE-wk29.jpg?imwidth=1536" alt="">
        <div>
            <p style="color: white;">TROUSERS</p>
            <p>EXPLORE</p>
        </div>
</div>*/


