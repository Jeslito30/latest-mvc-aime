// Tab functionality for "Popular Properties in Philippines"
const tabButtons = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabButtons?.forEach((button, index) => {
  button.addEventListener('click', () => {
    tabButtons.forEach(btn => btn.classList.remove('active'));
    tabContents.forEach(content => content.classList.remove('active'));
    button.classList.add('active');
    tabContents[index].classList.add('active');
  });
});

// ------------------------
// ICON MAPS FOR HIGHLIGHTS & AMENITIES
// ------------------------
const highlightIcons = {
    "Varied breakfast": "fa-solid fa-utensils",
    "Ideal location": "fa-solid fa-location-dot",
    "Lots to do": "fa-solid fa-city",
    "Beach access": "fa-solid fa-umbrella-beach",
    "Family friendly": "fa-solid fa-child",
    "Free Wi-Fi": "fa-solid fa-wifi",
    "Pet friendly": "fa-solid fa-dog",
    "Spa & Wellness": "fa-solid fa-spa"
};

const amenityIcons = {
    "Pool": "fa-solid fa-water-ladder",
    "Spa": "fa-solid fa-spa",
    "Priority airport pick-up": "fa-solid fa-car",
    "Bar": "fa-solid fa-martini-glass-citrus",
    "Gym": "fa-solid fa-dumbbell",
    "Restaurant": "fa-solid fa-utensils",
    "Airport shuttle": "fa-solid fa-van-shuttle"
};

// ------------------------
// URL PARAMETER HANDLING
// ------------------------
function getQueryParams() {
    const params = new URLSearchParams(window.location.search);
    return {
        name: params.get('name'),
        rating: params.get('rating'),
        reviews: params.get('reviews'),
        price_old: params.get('price_old'),
        price_new: params.get('price_new'),
        location: params.get('location'),
        // === FIX 1: Read 'image' and 'gallery' from home.html ===
        image_main: params.get('image'), // Now correctly reads the main image URL
        image_thumbs: params.get('gallery') // Now correctly reads the gallery URLs
            ? params.get('gallery').split('|').map(i => i.trim()) 
            : [],
        // ========================================================
        highlights: params.get('highlights') 
            ? params.get('highlights').split('|').map(h => h.trim()) 
            : [],
        amenities: params.get('amenities') 
            ? params.get('amenities').split('|').map(a => a.trim()) 
            : [],
        description: params.get('description')
    };
}

// ------------------------
// UPDATE HOTEL DETAILS
// ------------------------
// FIX 2: Pass the entire hotel object to easily access name, main image, and thumbs
document.addEventListener('DOMContentLoaded', function() {
    const isDetailPage = document.getElementById('hotel-details-container'); 
    
    if (isDetailPage) {
        const urlParams = new URLSearchParams(window.location.search);
        
        // 1. Set the Main Display Image
        const mainImageElement = document.getElementById('main-display-image');
        const mainImageUrl = urlParams.get('image'); // Gets 'image/seda.jpg' from the URL
        
        if (mainImageElement && mainImageUrl) {
            mainImageElement.src = mainImageUrl; // Sets the src: <img id="main-display-image" src="image/seda.jpg">
        }
        
        // ... (rest of the detail and gallery population logic) ...
    }
});
function updateGalleryImages(hotel) { 
    const mainImageSrc = hotel.image_main;
    const thumbImages = hotel.image_thumbs;
    const hotelName = hotel.name;
    
    const mainImageEl = document.getElementById('main-display-image');
    if (mainImageEl && mainImageSrc) {
        mainImageEl.src = mainImageSrc;
        mainImageEl.alt = `Main view of ${hotelName || 'the hotel'}`;
    }

    const morePhotosBgEl = document.getElementById('more-photos-bg');
    if (morePhotosBgEl && mainImageSrc) {
        // Use the main image as the background for 'See All Photos' overlay
        morePhotosBgEl.src = mainImageSrc;
    }

    const galleryThumbsContainer = document.querySelector('.gallery .thumbs');
    const existingThumbs = document.querySelectorAll('.gallery .thumbs .gallery-thumb');

    // Dynamically update thumbnails
    if (galleryThumbsContainer && thumbImages.length > 0) {
        
        // Remove existing thumbnail images (including the empty ones in the HTML)
        existingThumbs.forEach(thumb => thumb.remove());

        // Insert new dynamic thumbnail images before the 'more-photos' div
        const morePhotosDiv = document.querySelector('.gallery .thumbs .more-photos');
        
        thumbImages.forEach((src, index) => {
            const img = document.createElement('img');
            img.classList.add('gallery-thumb');
            img.src = src;
            img.alt = `${hotelName} Thumbnail ${index + 1}`;
            galleryThumbsContainer.insertBefore(img, morePhotosDiv);
        });
    }
    
    // FIX 3: Add the click-to-swap functionality
    const mainImage = document.getElementById('main-display-image');
    // Re-select ALL current thumbnails (static + dynamically created ones)
    const thumbnails = document.querySelectorAll('.gallery-thumb');
    
    // Define the swap function
    function swapMainImage() {
        mainImage.src = this.src;
        mainImage.alt = this.alt;
    }

    // Attach listener to every thumbnail
    thumbnails.forEach(thumbnail => {
        // Remove existing listener to prevent duplicates if update runs multiple times
        thumbnail.removeEventListener('click', swapMainImage); 
        thumbnail.addEventListener('click', swapMainImage);
    });
}


function updateHotelDetails() {
    const hotel = getQueryParams();

    // Pass the entire hotel object to the image update function
    updateGalleryImages(hotel);

    // Update hotel name
    const hotelNameEl = document.querySelector('.hotel-top h1');
    if (hotelNameEl) hotelNameEl.textContent = hotel.name;

    // Update rating, score, reviews
    const scoreEl = document.querySelector('.hotel-top .score');
    if (scoreEl) scoreEl.textContent = `${hotel.rating}/10 Very Good`;
    const reviewsEl = document.querySelector('.hotel-top .reviews');
    if (reviewsEl) reviewsEl.textContent = `· ${hotel.reviews} reviews`;

    // Update prices
    const oldPriceEl = document.querySelector('.price-box .old-price');
    if (oldPriceEl) oldPriceEl.textContent = `PHP ${hotel.price_old}`;
    const newPriceEl = document.querySelector('.price-box .new-price');
    if (newPriceEl) newPriceEl.textContent = `PHP ${hotel.price_new}`;

    // Update location
    const locationEl = document.querySelector('.hotel-location');
    if (locationEl) locationEl.innerHTML = `<i class="fa-solid fa-location-dot"></i> ${hotel.location}`;


    // -----------------------
    // UPDATE AMENITIES
    // -----------------------
    const amenitiesContainer = document.querySelector('.amenity-list');
    if (amenitiesContainer) {
        amenitiesContainer.innerHTML = '';
        hotel.amenities.forEach(a => {
            const icon = amenityIcons[a] || "fa-solid fa-circle-check";
            const span = document.createElement('span');
            span.innerHTML = `<i class="${icon}"></i> ${a}`;
            amenitiesContainer.appendChild(span);
        });
    }

    // Update property description
    const descEl = document.querySelector('.property-description p');
    if (descEl) descEl.textContent = hotel.description;

    // Update rating summary
    const summaryScoreEl = document.querySelector('.rating-summary .score-badge');
    if (summaryScoreEl) summaryScoreEl.textContent = hotel.rating;

    const summaryTextEl = document.querySelector('.rating-summary h3');
    if (summaryTextEl) summaryTextEl.innerHTML = `<span class="score-badge">${hotel.rating}</span> Very Good`;

    const summaryReviewsEl = document.querySelector('.rating-summary a.link');
    if (summaryReviewsEl) summaryReviewsEl.textContent = `All ${hotel.reviews} reviews`;
}

document.addEventListener('DOMContentLoaded', updateHotelDetails);


// ======= SWAP BUTTON FUNCTIONALITY =======
document.addEventListener("DOMContentLoaded", function () {
    const swapBtn = document.querySelector(".swap-button");
    const fromInput = document.querySelector('input[name="from"]');
    const toInput = document.querySelector('input[name="to"]');

    swapBtn.addEventListener("click", function () {
        const temp = fromInput.value;
        fromInput.value = toInput.value;
        toInput.value = temp;
    });
});



document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('passengerPopup');
    const selectorButton = document.getElementById('passengerSelectorButton');
    const confirmButton = document.getElementById('confirmButton');
    const cabinSelect = document.getElementById('cabinSelect');
    const counters = document.querySelectorAll('.counter button');

    // --- Function to update main button text ---
    function updatePassengerButtonText() {
        const adults = parseInt(document.getElementById('adultsCount').textContent);
        const children = parseInt(document.getElementById('childrenCount').textContent);
        const infants = parseInt(document.getElementById('infantsCount').textContent);
        const totalPassengers = adults + children + infants;

        // Use the displayed text of the selected option
        const cabinClass = cabinSelect.options[cabinSelect.selectedIndex].text;

        let passengerText = '';

        if (totalPassengers === 0) {
            passengerText = '0 passengers';
        } else if (totalPassengers === 1) {
            if (adults === 1) passengerText = '1 adult';
            else if (children === 1) passengerText = '1 child';
            else passengerText = '1 infant';
        } else {
            passengerText = `${totalPassengers} Passengers`;
        }

        selectorButton.textContent = `${passengerText} - ${cabinClass}`;
    }

    // --- 1. Toggle Popup Visibility ---
    selectorButton.addEventListener('click', () => {
        popup.classList.toggle('show');
    });

    // --- 2. Handle Plus/Minus Buttons ---
    counters.forEach(button => {
        button.addEventListener('click', (event) => {
            const btn = event.currentTarget;
            const type = btn.dataset.type;
            const countSpan = document.getElementById(type + 'Count');
            const minusBtn = document.querySelector(`.counter button.minus[data-type="${type}"]`);
            let count = parseInt(countSpan.textContent);

            if (btn.classList.contains('plus')) {
                count++;
            } else if (btn.classList.contains('minus') && count > 0) {
                count--;
            }

            // Update counter display
            countSpan.textContent = count;

            // Enable/disable minus button
            minusBtn.disabled = count === 0;

            // Update main button text
            updatePassengerButtonText();
        });
    });

    // --- 3. Handle Cabin Selection Change ---
    cabinSelect.addEventListener('change', () => {
        updatePassengerButtonText();
    });

    // --- 4. Confirm button closes popup ---
    confirmButton.addEventListener('click', () => {
        popup.classList.remove('show');
    });

    // --- 5. Close popup when clicking outside ---
    document.addEventListener('click', (event) => {
        if (!popup.contains(event.target) && !selectorButton.contains(event.target)) {
            popup.classList.remove('show');
        }
    });

    // --- Initialize main button text ---
    updatePassengerButtonText();
});


function toggleDropdown() {
    const box = document.getElementById("dropdownMenu");
    box.style.display = box.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function(e) {
    const menu = document.getElementById("dropdownMenu");
    const avatar = document.getElementById("avatarBtn");

    if (!avatar.contains(e.target) && !menu.contains(e.target)) {
        menu.style.display = "none";
    }
});




        // Auto-reset search: when user clears the search input and the URL contains ?q=, go back to normal tours
        (function() {
            const searchInput = document.querySelector('.search-input');
            if (!searchInput) return;

            searchInput.addEventListener('input', function() {
                const val = this.value.trim();
                const params = new URLSearchParams(window.location.search);
                if (val === '' && params.has('q')) {
                    // remove 'q' param and reload to the base page
                    params.delete('q');
                    const newSearch = params.toString();
                    const newUrl = window.location.pathname + (newSearch ? ('?' + newSearch) : '');
                    // Use replace so back button doesn't create extra history entry
                    window.location.replace(newUrl);
                }
            });
        })();
    




    document.addEventListener('DOMContentLoaded', function() {
      const passwordInput = document.getElementById('password');
      const confirmPasswordInput = document.getElementById('confirm-password');
      const mobileInput = document.querySelector('input[name="mobile"]');
      const strengthBar = document.getElementById('password-strength');
      const requirements = document.querySelectorAll('.password-requirement');

      // Password strength validation
      if (passwordInput) {
        passwordInput.addEventListener('input', function() {
          const password = this.value;
          checkPasswordStrength(password);
        });
      }

      // Mobile number validation - only digits
      if (mobileInput) {
        let mobileError = document.querySelector('.mobile-error');
        if (!mobileError) {
          mobileError = document.createElement('div');
          mobileError.className = 'mobile-error';
          mobileError.textContent = 'Please input a valid number (11 digits)';
          mobileInput.parentNode.insertBefore(mobileError, mobileInput.nextSibling);
        }

        mobileInput.addEventListener('input', function() {
          this.value = this.value.replace(/[^0-9]/g, '');
          if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
          }
          
          // Show error if input exists but not 11 digits
          if (this.value.length > 0 && this.value.length !== 11) {
            mobileError.classList.add('show');
            this.style.borderColor = '#f44336';
          } else if (this.value.length === 11) {
            mobileError.classList.remove('show');
            this.style.borderColor = '';
          } else {
            mobileError.classList.remove('show');
            this.style.borderColor = '';
          }
        });

        mobileInput.addEventListener('blur', function() {
          if (this.value && this.value.length !== 11) {
            mobileError.classList.add('show');
            this.style.borderColor = '#f44336';
          } else {
            mobileError.classList.remove('show');
            this.style.borderColor = '';
          }
        });
      }

      function checkPasswordStrength(password) {
        const rules = {
          length: password.length >= 8,
          uppercase: /[A-Z]/.test(password),
          number: /\d/.test(password),
          special: /[@$!%*?&]/.test(password)
        };

        let strength = 0;
        Object.values(rules).forEach(rule => {
          if (rule) strength++;
        });

        // Update requirement indicators
        requirements.forEach(req => {
          const rule = req.dataset.rule;
          if (rules[rule]) {
            req.classList.add('met');
            req.classList.remove('unmet');
          } else {
            req.classList.remove('met');
          }
        });

        // Update strength text only
        if (password.length > 0) {
          strengthBar.classList.add('show');
          strengthBar.innerHTML = '<div class="password-strength-text"></div>';
          const text = strengthBar.querySelector('.password-strength-text');

          if (strength === 4) {
            text.className = 'password-strength-text strong';
            text.textContent = 'Strong Password';
          } else if (strength >= 2) {
            text.className = 'password-strength-text medium';
            text.textContent = 'Medium Password';
          } else {
            text.className = 'password-strength-text weak';
            text.textContent = 'Weak Password';
          }
        } else {
          strengthBar.classList.remove('show');
        }
      }

      // Form submission validation
      const form = document.getElementById('registrationForm');
      if (form) {
        form.addEventListener('submit', function(e) {
          const password = passwordInput.value;
          const mobile = mobileInput.value;
          
          // Check password requirements
          const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
          if (!passwordRegex.test(password)) {
            e.preventDefault();
            alert('Password must contain at least 8 characters, one uppercase letter, one number, and one special character.');
            return;
          }

          // Check mobile format
          if (mobile && !/^\d{11}$/.test(mobile)) {
            e.preventDefault();
            alert('Mobile number must be exactly 11 digits.');
            return;
          }
        });
      }
    });



