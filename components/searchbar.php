<!-- Searchbar Drawer Component -->

<div class="searchbar" id="searchPanel">

  <!-- Search Input Header -->
  <div class="searchbar-header">
    <span class="search-icon">🔍</span>
    <input type="text" id="searchInput" placeholder="Search" autocomplete="off" />
    <span class="close-icon" id="closeSearchBtn">&times;</span>
  </div>

  <!-- Dynamic Live Search Results -->
  <div class="searchbar-results" id="searchResults"></div>

  <!-- Default Static Sections (Shown when input is empty) -->
  <div id="defaultSearchSections">
    <!-- Search History -->
    <div class="searchbar-section">
      <div class="searchbar-title-row">
        <p class="searchbar-heading">SEARCH HISTORY</p>
        <button class="searchbar-clear-btn" id="clearHistoryBtn">CLEAR</button>
      </div>
      <div id="historyList">
        <p class="searchbar-item">KID SHOES</p>
        <p class="searchbar-item">MEN SHIRT</p>
        <p class="searchbar-item">SHIRT</p>
      </div>
    </div>

    <!-- Popular Searches -->
    <div class="searchbar-section">
      <p class="searchbar-heading">POPULAR SEARCHES</p>
      <p class="searchbar-item">SUMMER SHORTS</p>
      <p class="searchbar-item">SHIRT MEN</p>
      <p class="searchbar-item">TOPS & T-SHIRTS KIDS</p>
    </div>
  </div>

</div>

<script>
  (function() {
    const searchPanel = document.getElementById('searchPanel');
    const closeSearchBtn = document.getElementById('closeSearchBtn');
    const searchInput = document.getElementById('searchInput');
    const clearHistoryBtn = document.getElementById('clearHistoryBtn');
    const historyList = document.getElementById('historyList');
    const searchResults = document.getElementById('searchResults');
    const defaultSearchSections = document.getElementById('defaultSearchSections');

    // Close Panel Event
    if (closeSearchBtn) {
      closeSearchBtn.addEventListener('click', () => {
        searchPanel.classList.remove('active');
      });
    }

    // Clear Search History
    if (clearHistoryBtn) {
      clearHistoryBtn.addEventListener('click', () => {
        if (historyList) historyList.innerHTML = '';
      });
    }

    // Auto-search logic on keyup
    let debounceTimer;
    if (searchInput) {
      searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(debounceTimer);
        // if in input section tehere is no input then default search section will show and nothing will happen 
        if (query.length === 0) {
          searchResults.innerHTML = '';
          defaultSearchSections.style.display = 'block';
          return;
        }
        // else default serch section will disappear and actual serch section wil open 
        defaultSearchSections.style.display = 'none';
        // fatchin data based on input with 0.25  seccond interval
        debounceTimer = setTimeout(() => {
          fetch(`http://localhost/CodilarProject/api/search.php?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                renderSearchResults(data.subcategories, data.products);
              }
            })
            .catch(err => console.error(err));
        }, 250);
      });
    }
    // here checking both sub and product 
    function renderSearchResults(subcategories, products) {
      searchResults.innerHTML = '';

      if (subcategories.length === 0 && products.length === 0) {
        searchResults.innerHTML = '<p class="searchbar-item">No results found.</p>';
        return;
      }



      if (subcategories.length > 0) {
        subcategories.forEach(sub => {
          const item = document.createElement('a');
          item.className = 'searchbar-item';
          item.href = `plp.php?subcategory_name=${encodeURIComponent(sub.subcategory_name)}`;

          item.innerText = sub.subcategory_name;
          searchResults.appendChild(item);
        });
      }


      if (products.length > 0) {

        products.forEach(prod => {
          const item = document.createElement('a');
          item.className = 'searchbar-item';
          item.href = `plp.php?product_name=${encodeURIComponent(prod.product_name)}`;
          item.innerText = prod.product_name;
          searchResults.appendChild(item);
        });
      }
    }
  })();
</script>