<?php require_once '../app/views/inc/header.php'; ?>

<link rel="stylesheet" href="/css/tour.css">

<section class="search-hero">
        <div class="search-container-inner">
            <div class="breadcrumb">
                <?php if ($data['category']): ?>
                    Home &gt; <?php echo htmlspecialchars($data['category']); ?> &gt; Search results
                <?php else: ?>
                    Home &gt; Huizhou local experience &gt; Search results
                <?php endif; ?>
            </div>

            <div style="width: 700px; margin: 0 auto;" class="search-bar-inner">
                <!-- Live search: removed separate destination field per request -->
                <div class="search-input-group keywords">
                    <label>Search</label>
                    <input id="searchInput" type="text" placeholder="Type to search attractions and tours...">
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($data['category'] ?? ''); ?>">
                </div>
                <button class="search-btn"><i class="fas fa-search"></i></button>
            </div>
        </div>
    </section>

    <section class="category-tabs">
        <div class="tabs-wrapper" id="categoryTabs">
            <!-- Tabs will be rendered by JS -->
        </div>
    </section>

    <main class="content-layout">

        <aside class="sidebar">
            
            <div class="new-user-banner-small">
                <div class="banner-content">
                    <span class="discount-tag">5% off</span>
                    <span style="margin-left:5px;">For new User </span>
                </div>
                <button class="claim-btn-small">Claim</button>
            </div>

            <div class="filter-group">
                <h3>Attractions</h3>
                <div class="checkbox-list">
                    <label><input type="checkbox"> Huizhou West Lake</label>
                    <label><input type="checkbox"> Shenzhen Bay Park</label>
                    <label><input type="checkbox"> Dameisha Coastal Park</label>
                    <label><input type="checkbox"> Yangmeikeng</label>
                    <label><input type="checkbox"> Aotou Hot Spring Life</label>
                    <label><input type="checkbox"> Bay Glory Ferry Wheel</label>
                    <label><input type="checkbox"> Aiyudacha Beach</label>
                    <label><input type="checkbox"> Dapeng Ancient City</label>
                </div>
                <a href="#" class="more-link">More</a>
            </div>
            
            <div class="filter-group">
                <h3>Activity Location</h3>
                <div class="checkbox-list">
                    <label><input type="checkbox"> Huizhou</label>
                    <label><input type="checkbox"> Huidong</label>
                    <label><input type="checkbox"> Boluo</label>
                    <label><input type="checkbox"> Longmen</label>
                    <label><input type="checkbox"> Guangzhou</label>
                    <label><input type="checkbox"> Shenzhen</label>
                    <label><input type="checkbox"> Foshan</label>
                    <label><input type="checkbox"> Dongguan</label>
                </div>
                <a href="#" class="more-link">More</a>
            </div>

            <div class="filter-group">
                <h3>Departure Date</h3>
                <div class="radio-list">
                    <label><input type="radio" name="date" checked> Today</label>
                    <label><input type="radio" name="date"> Tomorrow</label>
                    <label><input type="radio" name="date"> Day after tomorrow</label>
                </div>
                <div class="date-picker-box">
                    <select><option>Select date</option></select>
                    <i class="fas fa-angle-down"></i>
                </div>
            </div>

        </aside>

        <section class="results-content" id="resultsContent">
            <!-- Content will be rendered by JS -->
        </section>
    </main>
    
    <script>
    const tabs = {
        'All': '',
        'Attractions': 'Attractions',
        'Day tours': 'Day Tours',
        'Travel photography': 'Travel photography',
        'Wi-Fi & SIM cards': 'Wi-Fi & SIM',
        'Experiences': 'Experiences',
        'Travel services': 'Travel Services',
    };

    const tours = <?php echo json_encode($data['tours']); ?>;
    
    const categoryContent = {
        'Attractions': {
            heading: 'Popular Attractions',
            description: 'Explore top-rated attractions and landmarks',
            items: []
        },
        'Day Tours': {
            heading: 'Day Tours & Experiences',
            description: 'Guided day tours with experienced guides',
            items: []
        },
        'Wi-Fi & SIM': {
            heading: 'Connectivity Services',
            description: 'Get instant access to Wi-Fi and mobile data',
            items: []
        },
        'Travel Services': {
            heading: 'Travel & Transportation Services',
            description: 'Book transportation and travel assistance',
            items: []
        },
        'Experiences': {
            heading: 'Unique Local Experiences',
            description: 'Immerse yourself in local culture and traditions',
            items: []
        },
        'Travel photography': {
            heading: 'Travel Photography Services',
            description: 'Professional photography during your travels',
            items: []
        },
    };

    for (const [id, tour] of Object.entries(tours)) {
        if(tour.services.includes('Beach Access')){
            categoryContent['Attractions'].items.push({
                id: id,
                title: tour.name,
                rating: tour.rating,
                reviews: tour.reviews,
                price: tour.price,
                image: tour.image
            });
        }
        if(tour.services.includes('Guided Tour')){
             categoryContent['Day Tours'].items.push({
                id: id,
                title: tour.name,
                rating: tour.rating,
                reviews: tour.reviews,
                price: tour.price,
                image: tour.image
            });
        }
    }
    

    // Get initial category from PHP
    const initialCategory = <?php echo json_encode($data['category']); ?>;

    // Live search: aggregate all items and filter while typing
    function getAllItems() {
        let all = [];
        Object.keys(categoryContent).forEach(key => {
            const c = categoryContent[key];
            if (c && Array.isArray(c.items)) {
                // keep category reference for potential future use
                c.items.forEach(it => all.push(Object.assign({ _category: key }, it)));
            }
        });
        return all;
    }

    function performSearch(query) {
        const q = String(query || '').trim().toLowerCase();
        const contentDiv = document.getElementById('resultsContent');
        let html = '';

        if (!q) {
            // restore normal view for the current/initial category
            renderTabs(initialCategory);
            renderContent(initialCategory);
            return;
        }

        // Ensure All tab is active
        renderTabs('');

        const allItems = getAllItems();
        const results = allItems.filter(i => (i.title || '').toLowerCase().includes(q));

        html += `<h2 class="results-heading">Search results for "${escapeHtml(query)}"</h2>`;
        html += `<p class="category-description">Showing matches across all categories</p>`;
        html += `<p class="activity-count"><strong>${results.length}</strong> activities found</p>`;
        html += `<div class="sort-tabs">
            <a href="#" class="sort-tab active">Recommended</a>
            <a href="#" class="sort-tab">Top-rated</a>
            <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
        </div>`;

        if (results.length > 0) {
            results.forEach(item => {
                const detailUrl = `/tours/details/${item.id}`;
                html += `<div class="result-card">
                    <a href="${detailUrl}">
                        <img src="/${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                    </a>
                    <div class="result-info">
                        <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                        <div class="rating">
                            <span class="score">${escapeHtml(item.rating)}</span>
                            <span>| ${escapeHtml(item.reviews)} reviews</span>
                        </div>
                        <p class="location-details">Category: ${escapeHtml(item._category || '')}</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">PHP ${escapeHtml(item.price)}</span>
                    </div>
                </div>`;
            });
        } else {
            html += `<div class="result-card">
                <img src="/image/placeholder.jpg" alt="No results" class="result-img">
                <div class="result-info">
                    <h3>No matches found</h3>
                    <p class="location-details">Try a different keyword or clear the search box to view all items.</p>
                </div>
            </div>`;
        }

        contentDiv.innerHTML = html;
    }

    // Attach input listener after DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        const si = document.getElementById('searchInput');
        if (si) {
            si.addEventListener('input', function(e) {
                performSearch(e.target.value);
            });
        }
    });

    // Render tabs
    function renderTabs(selectedCategory) {
        const tabsWrapper = document.getElementById('categoryTabs');
        tabsWrapper.innerHTML = '';
        Object.entries(tabs).forEach(([label, value]) => {
            const isActive = (value === '' && !selectedCategory) || (selectedCategory && selectedCategory.toLowerCase() === value.toLowerCase());
            const tab = document.createElement('a');
            tab.className = 'tab' + (isActive ? ' active' : '');
            tab.textContent = label;
            tab.href = '#';
            tab.onclick = (e) => {
                e.preventDefault();
                renderTabs(value);
                renderContent(value);
            };
            tabsWrapper.appendChild(tab);
        });
    }

    // Render content area
    function renderContent(category) {
        const contentDiv = document.getElementById('resultsContent');
        let html = '';

        // If category is falsy (empty string or null) treat as "All" and aggregate items
        if (!category) {
            // Gather all items from every category
            let allItems = [];
            Object.keys(categoryContent).forEach(key => {
                const c = categoryContent[key];
                if (c && Array.isArray(c.items)) {
                    allItems = allItems.concat(c.items);
                }
            });

            html += `<h2 class="results-heading">All Activities</h2>`;
            html += `<p class="category-description">Browse all available attractions and tours</p>`;
            html += `<p class="activity-count"><strong>${allItems.length}</strong> activities found</p>`;
            html += `<div class="sort-tabs">
                <a href="#" class="sort-tab active">Recommended</a>
                <a href="#" class="sort-tab">Top-rated</a>
                <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
            </div>`;

            if (allItems.length > 0) {
                allItems.forEach(item => {
                    const detailUrl = `/tours/details/${item.id}`;
                    html += `<div class="result-card">
                        <a href="${detailUrl}">
                            <img src="/${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                        </a>
                        <div class="result-info">
                            <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                            <div class="rating">
                                <span class="score">${escapeHtml(item.rating)}</span>
                                <span>| ${escapeHtml(item.reviews)} reviews</span>
                            </div>
                            <p class="location-details">Premium experience | Instant booking available</p>
                        </div>
                        <div class="result-price-box">
                            <span class="price-label">PHP ${escapeHtml(item.price)}</span>
                        </div>
                    </div>`;
                });
            } else {
                html += `<div class="result-card">
                    <img src="/image/placeholder.jpg" alt="Sample" class="result-img">
                    <div class="result-info">
                        <h3>Sample Experience</h3>
                        <div class="rating">
                            <span class="score">4.5</span> 
                            <span>| 1,234 reviews</span>
                        </div>
                        <p class="location-details">Explore more options available</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">PHP 1,000</span>
                    </div>
                </div>`;
            }

            contentDiv.innerHTML = html;
            return;
        }

        // Specific category rendering (unchanged behavior)
        let content = categoryContent[category] || null;
        let items = content ? content.items : [];

        if (category && content) {
            html += `<h2 class="results-heading">${escapeHtml(content.heading)}</h2>`;
            html += `<p class="category-description">${escapeHtml(content.description)}</p>`;
        } else if (category) {
            html += `<h2 class="results-heading">Showing: ${escapeHtml(category)}</h2>`;
        }

        html += `<p class="activity-count"><strong>${items.length > 0 ? items.length : '0'}</strong> activities found</p>`;
        html += `<div class="sort-tabs">
            <a href="#" class="sort-tab active">Recommended</a>
            <a href="#" class="sort-tab">Top-rated</a>
            <a href="#" class="sort-tab">Lowest price <i class="fas fa-arrow-down"></i></a>
        </div>`;

        if (items.length > 0) {
            items.forEach(item => {
                 const detailUrl = `/tours/details/${item.id}`;
                html += `<div class="result-card">
                    <a href="${detailUrl}">
                        <img src="/${escapeHtml(item.image || 'image/placeholder.jpg')}" alt="${escapeHtml(item.title)}" class="result-img">
                    </a>
                    <div class="result-info">
                        <h3><a href="${detailUrl}">${escapeHtml(item.title)}</a></h3>
                        <div class="rating">
                            <span class="score">${escapeHtml(item.rating)}</span>
                            <span>| ${escapeHtml(item.reviews)} reviews</span>
                        </div>
                        <p class="location-details">Premium experience | Instant booking available</p>
                    </div>
                    <div class="result-price-box">
                        <span class="price-label">PHP ${escapeHtml(item.price)}</span>
                    </div>
                </div>`;
            });
        } else {
            html += `<div class="result-card">
                <img src="/image/placeholder.jpg" alt="Sample" class="result-img">
                <div class="result-info">
                    <h3>No items in this category</h3>
                    <div class="rating">
                        <span class="score"></span> 
                        <span></span>
                    </div>
                    <p class="location-details"></p>
                </div>
                <div class="result-price-box">
                    <span class="price-label"></span>
                </div>
            </div>`;
        }
        contentDiv.innerHTML = html;
    }

    // Simple HTML escape
    function escapeHtml(str) {
        return String(str).replace(/[&<>"]/g, function(m) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]);
        });
    }

    // Initial render
    renderTabs(initialCategory);
    renderContent(initialCategory);
    </script>
<?php require_once '../app/views/inc/footer.php'; ?>
