

//SHOP PAGE FILTER and  SORT LOGIC//

// Get elements
const filterButtons = document.querySelectorAll('.filter-pill');
const sortSelect = document.getElementById('sort-select');
const productGrid = document.querySelector('.product-grid');
const productCards = Array.from(document.querySelectorAll('.product-card'));

//FILTERING//
function applyFilters() {
    const activeFilter = document.querySelector('.filter-pill.active')?.dataset.filter || 'all';

    productCards.forEach(card => {
        const category = card.dataset.category;

        if (activeFilter === 'all' || category === activeFilter) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

//SORTING//
function applySort() {
    const value = sortSelect.value;
    const visibleCards = productCards.filter(card => card.style.display !== 'none');

    visibleCards.sort((a, b) => {
        const availOrder = { 'available': 0, 'low-stock': 1, 'out-of-stock': 2 };

        switch (value) {
            case 'available':
                return availOrder[a.dataset.availability] - availOrder[b.dataset.availability];

            case 'low-stock-first':
                return (a.dataset.availability === 'low-stock') ? -1 : 1;

            case 'out-of-stock-last':
                return (a.dataset.availability === 'out-of-stock') ? 1 : -1;

            case 'price-asc':
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);

            case 'price-desc':
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);

            case 'name-asc':
                return a.dataset.name.localeCompare(b.dataset.name);

            case 'name-desc':
                return b.dataset.name.localeCompare(a.dataset.name);

            case 'newest':
                return parseInt(b.dataset.newest) - parseInt(a.dataset.newest);

            default:
                return 0;
        }
    });

    // Re-append sorted cards
    visibleCards.forEach(card => productGrid.appendChild(card));
}

// EVENT LISTENERS// 
filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        applyFilters();
        applySort();
    });
});

sortSelect.addEventListener('change', () => {
    applyFilters();
    applySort();
});

// Initial load
applyFilters();
applySort();




// ADD TO CART FUNCTIONALITY //

const cartButtons = document.querySelectorAll('.add-to-cart-btn');

cartButtons.forEach((btn, index) => {
    btn.addEventListener('click', () => {
        const card = btn.closest('.product-card');

        const item = {
            name: card.dataset.name,
            price: parseFloat(card.dataset.price),
            image: card.querySelector('img').src,
            quantity: 1
        };

        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // Check if item already exists
        const existing = cart.find(i => i.name === item.name);

        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push(item);
        }

        localStorage.setItem('cart', JSON.stringify(cart));

        alert(`${item.name} added to cart`);
    });
});

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badge = document.getElementById('cart-count');
    if (badge) badge.textContent = count;
}

updateCartCount();

document.querySelectorAll(".product-card").forEach(card => {
    const producer = card.dataset.producer;
    if (!producer) return;

    const info = card.querySelector(".product-info");

    const label = document.createElement("span");
    label.className = "product-producer-label";

    // Convert slug to readable text
    label.textContent = "By " + producer
        .replace(/-/g, " ")
        .replace(/\b\w/g, c => c.toUpperCase());

    info.insertBefore(label, info.querySelector("h3"));
});



