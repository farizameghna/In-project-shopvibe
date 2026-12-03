
/* =========================================
   SHOPVIBE FRONTEND
   Laravel-compatible JavaScript
========================================= */

/*
|--------------------------------------------------------------------------
| IMPORTANT
|--------------------------------------------------------------------------
| Laravel handles:
| - Customer registration and login
| - Customer logout
| - Customer-specific shopping carts
| - Cart quantity updates and removal
| - Checkout and order placement
| - Customer account information
| - Order history
|
| Do not use localStorage for authentication,
| cart data, checkout or customer orders.
|--------------------------------------------------------------------------
*/

/* ---------- PRODUCT DATA ---------- */

// Legacy product-detail fallback.
// Homepage and shop products are rendered by Laravel/MySQL.
// Replace this fallback with database-backed product details later.

const products = [
    {
        id: 1,
        name: "Fresh Red Tomatoes",
        category: "Vegetables",
        price: 65,
        oldPrice: 80,
        unit: "1 kg",
        image: "https://images.unsplash.com/photo-1546094096-0df4bcaaa337?auto=format&fit=crop&w=700&q=80",
        description: "Fresh, juicy tomatoes perfect for everyday cooking."
    },
    {
        id: 2,
        name: "Premium Bananas",
        category: "Fruits",
        price: 90,
        oldPrice: 110,
        unit: "1 dozen",
        image: "https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=600&q=80",
        description: "Naturally sweet bananas packed with goodness."
    },
    {
        id: 3,
        name: "Fresh Milk",
        category: "Dairy",
        price: 95,
        oldPrice: 110,
        unit: "1 litre",
        image: "https://images.unsplash.com/photo-1563636619-e9143da7973b?auto=format&fit=crop&w=700&q=80",
        description: "Fresh milk for your daily nutrition."
    },
    {
        id: 4,
        name: "Chicken Breast",
        category: "Meat",
        price: 320,
        oldPrice: 360,
        unit: "500 g",
        image: "https://images.unsplash.com/photo-1604503468506-a8da13d82791?auto=format&fit=crop&w=700&q=80",
        description: "Fresh chicken breast, ideal for healthy meals."
    },
    {
        id: 5,
        name: "Farm Fresh Eggs",
        category: "Dairy",
        price: 145,
        oldPrice: 160,
        unit: "12 pieces",
        image: "https://images.unsplash.com/photo-1506976785307-8732e854ad03?auto=format&fit=crop&w=700&q=80",
        description: "Fresh eggs for a healthy breakfast."
    },
    {
        id: 6,
        name: "Green Cucumbers",
        category: "Vegetables",
        price: 55,
        oldPrice: 70,
        unit: "1 kg",
        image: "https://images.unsplash.com/photo-1604977042946-1eecc30f269e?auto=format&fit=crop&w=700&q=80",
        description: "Crisp and refreshing cucumbers."
    },
    {
        id: 7,
        name: "Fresh Carrots",
        category: "Vegetables",
        price: 75,
        oldPrice: 90,
        unit: "1 kg",
        image: "https://images.unsplash.com/photo-1445282768818-728615cc910a?auto=format&fit=crop&w=700&q=80",
        description: "Sweet and crunchy carrots."
    },
    {
        id: 8,
        name: "Sweet Oranges",
        category: "Fruits",
        price: 180,
        oldPrice: 210,
        unit: "1 kg",
        image: "https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=700&q=80",
        description: "Juicy oranges rich in vitamin C."
    },
    {
        id: 9,
        name: "Potato Chips",
        category: "Snacks",
        price: 50,
        oldPrice: 60,
        unit: "150 g",
        image: "https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=700&q=80",
        description: "Crunchy potato chips for snack time."
    },
    {
        id: 10,
        name: "Whole Wheat Bread",
        category: "Bakery",
        price: 80,
        oldPrice: 95,
        unit: "1 loaf",
        image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=700&q=80",
        description: "Fresh bread for your everyday breakfast."
    },
    {
        id: 11,
        name: "Fresh Grapes",
        category: "Fruits",
        price: 220,
        oldPrice: 250,
        unit: "500 g",
        image: "https://images.unsplash.com/photo-1537640538966-79f369143f8f?auto=format&fit=crop&w=700&q=80",
        description: "Sweet, fresh and delicious grapes."
    },
    {
        id: 12,
        name: "Potatoes",
        category: "Vegetables",
        price: 50,
        oldPrice: 65,
        unit: "1 kg",
        image: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=700&q=80",
        description: "Quality potatoes for daily cooking."
    }
];

/* ---------- UTILITIES ---------- */

function formatPrice(amount) {
    return "৳" + Number(amount).toLocaleString("en-BD");
}

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => {
        const replacements = {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        };

        return replacements[character];
    });
}

function getProduct(id) {
    return products.find(product => product.id === Number(id));
}

/* ---------- LEGACY PRODUCT CARD ---------- */

// Retained for compatibility.
// Laravel currently renders homepage and shop product cards.

function productCard(product) {
    return `
        <div class="product-card">
            <a href="/product/${product.id}" class="product-image">
                <img src="${product.image}"
                     alt="${escapeHTML(product.name)}"
                     loading="lazy">
                <span class="product-badge">SALE</span>
            </a>

            <div class="product-info">
                <p>${escapeHTML(product.category)}</p>

                <h3>
                    <a href="/product/${product.id}">
                        ${escapeHTML(product.name)}
                    </a>
                </h3>

                <div class="product-price">
                    ${formatPrice(product.price)}
                    <del>${formatPrice(product.oldPrice)}</del>
                </div>

                <p>${escapeHTML(product.unit)}</p>
            </div>
        </div>
    `;
}

/* ---------- HOMEPAGE ---------- */

// Laravel renders homepage featured products from MySQL.
// Do not call the legacy JavaScript featured-product renderer.

function renderFeatured() {
    return;
}

/* ---------- SHOP ---------- */

// Laravel handles:
// - Product listing
// - Product search
// - Category filtering
// - Sorting
// - Product pagination

function renderShop() {
    return;
}

/* ---------- PRODUCT DETAILS ---------- */

// Legacy product-detail fallback.
// This is not connected to the database yet.

let detailQuantity = 1;

function renderProductDetails() {
    const container = document.getElementById("product-details");

    if (!container) return;

    const id = window.shopvibeProductId;
    const product = getProduct(id);

    if (!product) {
        container.innerHTML = `
            <div class="empty-state">
                <h2>Product not found</h2>
                <a class="btn btn-primary" href="/shop">Back to shop</a>
            </div>
        `;
        return;
    }

    container.innerHTML = `
        <div class="product-detail-image">
            <img src="${product.image}" alt="${escapeHTML(product.name)}">
        </div>

        <div class="product-detail-info">
            <span class="eyebrow">${escapeHTML(product.category)}</span>

            <h1>${escapeHTML(product.name)}</h1>

            <div class="product-price">
                ${formatPrice(product.price)}
                <del>${formatPrice(product.oldPrice)}</del>
            </div>

            <p>${escapeHTML(product.description)}</p>
            <p>Unit: ${escapeHTML(product.unit)}</p>

            <p class="muted">
                Product information is being connected to the database.
            </p>
        </div>
    `;
}

function changeDetailQuantity(amount) {
    detailQuantity = Math.max(1, detailQuantity + amount);

    const element = document.getElementById("detail-quantity");

    if (element) {
        element.textContent = detailQuantity;
    }
}

function getDetailQuantity() {
    return detailQuantity;
}

/* ---------- AUTHENTICATION ---------- */

// Laravel AuthController handles login.
// Laravel AuthController handles registration.
// Laravel AuthController handles logout.

function renderLoginForm() {
    return;
}

function renderRegisterForm() {
    return;
}

function logoutDemo() {
    // Demo logout disabled.
    // Use the Laravel POST logout route instead.
    window.location.href = "/login";
}

/* ---------- CART ---------- */

// CartController handles all cart operations.
// Cart data must never be stored in localStorage.

function getCart() {
    return [];
}

function saveCart() {
    console.warn("Cart updates must be submitted to Laravel.");
}

function addToCart() {
    console.warn("Use the Laravel cart route to add products.");
}

function changeCartQuantity() {
    console.warn("Use the Laravel cart update route.");
}

function removeFromCart() {
    console.warn("Use the Laravel cart remove route.");
}

function renderCart() {
    // Laravel renders the customer-specific cart.
    return;
}

function updateCartCount() {
    // Laravel should render the cart count from database data.
    // This function intentionally does not read localStorage.
    return;
}

/* ---------- CHECKOUT ---------- */

// CheckoutController handles order placement and payment records.

function renderCheckout() {
    return;
}

/* ---------- ACCOUNT ---------- */

// Laravel renders authenticated customer account information.

function renderAccount() {
    return;
}

/* ---------- ORDER HISTORY ---------- */

// OrderController handles customer order history.

function renderOrders() {
    return;
}

/* ---------- INITIALIZATION ---------- */

document.addEventListener("DOMContentLoaded", function () {

    // Laravel handles authentication, registration and logout.
    // Laravel handles customer-specific cart, checkout and orders.
    // Laravel renders homepage and shop products from MySQL.

    // Retain the existing product detail fallback only.
    renderProductDetails();

});
