
/* =========================================
   SHOPVIBE FRONTEND
   Demo data and localStorage functionality
========================================= */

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
    image: "/images/products/potato-chips.jpg",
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

/* ---------- STORAGE ---------- */

function readStorage(key, fallback = []) {
    try {
        const value = JSON.parse(localStorage.getItem(key));
        return value === null ? fallback : value;
    } catch {
        return fallback;
    }
}

function saveStorage(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
}

function getCart() {
    return readStorage("shopvibe_cart", []);
}

function saveCart(cart) {
    saveStorage("shopvibe_cart", cart);
}

function getOrders() {
    return readStorage("shopvibe_orders", []);
}

function getUser() {
    return readStorage("shopvibe_user", null);
}

function getProduct(id) {
    return products.find(product => product.id === Number(id));
}

function formatPrice(amount) {
    return "à§³" + Number(amount).toLocaleString("en-BD");
}

/* ---------- DEMO CART FUNCTIONS ---------- */
/* These functions are for the legacy demo cart.
   Laravel's actual cart is handled by the database. */

function addToCart(id, quantity = 1) {
    const product = getProduct(id);

    if (!product) return;

    const cart = getCart();
    const existing = cart.find(item => item.id === product.id);

    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            quantity: quantity
        });
    }

    saveCart(cart);

    alert(product.name + " added to cart!");
}

function changeCartQuantity(id, amount) {
    const cart = getCart();
    const item = cart.find(item => item.id === Number(id));

    if (!item) return;

    item.quantity += amount;

    if (item.quantity <= 0) {
        saveCart(cart.filter(item => item.id !== Number(id)));
    } else {
        saveCart(cart);
    }
}

function removeFromCart(id) {
    saveCart(getCart().filter(item => item.id !== Number(id)));
}

/* ---------- PRODUCT CARD ---------- */

function productCard(product) {
    return `
        <div class="product-card">

            <a href="/product/${product.id}" class="product-image">
                <img src="${product.image}"
                     alt="${product.name}"
                     loading="lazy">

                <span class="product-badge">SALE</span>
            </a>

            <div class="product-info">
                <p>${product.category}</p>

                <h3>
                    <a href="/product/${product.id}">
                        ${product.name}
                    </a>
                </h3>

                <div class="product-price">
                    ${formatPrice(product.price)}
                    <del>${formatPrice(product.oldPrice)}</del>
                </div>

                <p>${product.unit}</p>

                <button class="btn btn-primary"
                    onclick="addToCart(${product.id})">
                    + Add to cart
                </button>
            </div>

        </div>
    `;
}

/* ---------- HOMEPAGE ---------- */

function renderFeatured() {
    const container = document.getElementById("featured-products");

    if (!container) return;

    container.innerHTML = products
        .slice(0, 8)
        .map(product => productCard(product))
        .join("");
}

/* ---------- SHOP ---------- */

let activeCategory = "All";

function renderShop() {
    const container = document.getElementById("shop-products");

    if (!container) return;

    const categories = [
        "All",
        "Vegetables",
        "Fruits",
        "Dairy",
        "Meat",
        "Bakery",
        "Snacks"
    ];

    const filters = document.getElementById("shop-filters");

    if (filters && !filters.dataset.initialized) {
        filters.innerHTML = categories.map(category => `
            <button class="filter-btn ${category === activeCategory ? "active" : ""}"
                    onclick="selectCategory('${category}')">
                ${category}
            </button>
        `).join("");

        filters.dataset.initialized = "true";
    }

    const searchInput = document.getElementById("shop-search");
    const sortSelect = document.getElementById("sort-products");

    const search = searchInput ? searchInput.value.toLowerCase() : "";
    const sort = sortSelect ? sortSelect.value : "default";

    let filtered = products.filter(product => {
        const matchesCategory =
            activeCategory === "All" ||
            product.category === activeCategory;

        const matchesSearch =
            product.name.toLowerCase().includes(search) ||
            product.category.toLowerCase().includes(search);

        return matchesCategory && matchesSearch;
    });

    if (sort === "low") {
        filtered.sort((a, b) => a.price - b.price);
    }

    if (sort === "high") {
        filtered.sort((a, b) => b.price - a.price);
    }

    if (sort === "name") {
        filtered.sort((a, b) => a.name.localeCompare(b.name));
    }

    container.innerHTML = filtered.length
        ? filtered.map(product => productCard(product)).join("")
        : `<div class="empty-state">
            <h2>No products found</h2>
            <p>Try a different search or category.</p>
           </div>`;

    const count = document.getElementById("product-result-count");

    if (count) {
        count.textContent = filtered.length + " products found";
    }
}

function selectCategory(category) {
    activeCategory = category;

    const filters = document.getElementById("shop-filters");

    if (filters) {
        filters.querySelectorAll(".filter-btn").forEach(button => {
            button.classList.toggle(
                "active",
                button.textContent.trim() === category
            );
        });
    }

    renderShop();
}

/* ---------- PRODUCT DETAILS ---------- */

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
            <img src="${product.image}" alt="${product.name}">
        </div>

        <div class="product-detail-info">
            <span class="eyebrow">${product.category}</span>

            <h1>${product.name}</h1>

            <div class="product-price">
                ${formatPrice(product.price)}
                <del>${formatPrice(product.oldPrice)}</del>
            </div>

            <p>${product.description}</p>
            <p>Unit: ${product.unit}</p>

            <div class="quantity-control">
                <button onclick="changeDetailQuantity(-1)">âˆ’</button>
                <span id="detail-quantity">1</span>
                <button onclick="changeDetailQuantity(1)">+</button>
            </div>

            <br>

            <button class="btn btn-primary"
                onclick="addToCart(${product.id}, getDetailQuantity())">
                Add to cart
            </button>

            <p class="muted">Demo product information.</p>
        </div>
    `;
}

let detailQuantity = 1;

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

/* ---------- LEGACY DEMO CART PAGE ---------- */

function cartSubtotal(cart) {
    return cart.reduce((sum, item) => {
        const product = getProduct(item.id);

        return product
            ? sum + product.price * item.quantity
            : sum;
    }, 0);
}

function renderCart() {
    const container = document.getElementById("cart-content");

    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <h2>Your cart is empty</h2>
                <p>Discover fresh products for your everyday needs.</p>
                <a href="/shop" class="btn btn-primary">Start shopping</a>
            </div>
        `;
        return;
    }

    const subtotal = cartSubtotal(cart);
    const delivery = 60;
    const total = subtotal + delivery;

    container.innerHTML = `
        <div class="cart-layout">

            <div class="cart-items">
                <h2>Your items (${cart.length})</h2>

                ${cart.map(item => {
                    const product = getProduct(item.id);

                    if (!product) return "";

                    return `
                        <div class="cart-item">

                            <img src="${product.image}" alt="${product.name}">

                            <div>
                                <h3>${product.name}</h3>
                                <p class="muted">${product.unit}</p>

                                <div class="quantity-control">
                                    <button onclick="changeCartQuantity(${product.id}, -1)">âˆ’</button>
                                    <span>${item.quantity}</span>
                                    <button onclick="changeCartQuantity(${product.id}, 1)">+</button>
                                </div>

                                <button class="remove-btn"
                                    onclick="removeFromCart(${product.id})">
                                    Remove
                                </button>
                            </div>

                            <div>
                                <strong>
                                    ${formatPrice(product.price * item.quantity)}
                                </strong>
                            </div>

                        </div>
                    `;
                }).join("")}

                <br>
                <a href="/shop" class="text-link">â† Continue shopping</a>
            </div>

            <div class="summary-card">
                <h2>Order summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>${formatPrice(subtotal)}</span>
                </div>

                <div class="summary-row">
                    <span>Delivery fee</span>
                    <span>${formatPrice(delivery)}</span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>${formatPrice(total)}</span>
                </div>

                <a href="/checkout" class="btn btn-primary">
                    Proceed to checkout
                </a>
            </div>

        </div>
    `;
}

/* ---------- CHECKOUT ---------- */

function renderCheckout() {
    const container = document.getElementById("checkout-content");

    if (!container) return;

    const cart = getCart();

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <h2>Your cart is empty</h2>
                <a href="/shop" class="btn btn-primary">Shop now</a>
            </div>
        `;
        return;
    }

    const subtotal = cartSubtotal(cart);
    const delivery = 60;
    const total = subtotal + delivery;

    const user = getUser();

    container.innerHTML = `
        <div class="checkout-layout">

            <div class="checkout-form">
                <h2>Delivery information</h2>

                <form id="checkout-form">

                    <label>Full name</label>
                    <input name="name" required
                        value="${user ? escapeHTML(user.name) : ""}">

                    <label>Phone number</label>
                    <input name="phone" required
                        value="${user ? escapeHTML(user.phone || "") : ""}">

                    <label>Email address</label>
                    <input name="email" type="email"
                        value="${user ? escapeHTML(user.email) : ""}">

                    <label>Delivery address</label>
                    <textarea name="address" required rows="4"
                        placeholder="House, road, area, city"></textarea>

                    <label>Payment method</label>
                    <select name="payment">
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="Mobile Banking Demo">Mobile Banking (Demo)</option>
                    </select>

                    <button class="btn btn-primary btn-full" type="submit">
                        Place demo order
                    </button>

                </form>

            </div>

            <div class="summary-card">
                <h2>Your order</h2>

                ${cart.map(item => {
                    const product = getProduct(item.id);

                    return product ? `
                        <div class="summary-row">
                            <span>${product.name} Ã— ${item.quantity}</span>
                            <span>${formatPrice(product.price * item.quantity)}</span>
                        </div>
                    ` : "";
                }).join("")}

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>${formatPrice(subtotal)}</span>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <span>${formatPrice(delivery)}</span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>${formatPrice(total)}</span>
                </div>
            </div>

        </div>
    `;

    const form = document.getElementById("checkout-form");

    form.addEventListener("submit", function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        const order = {
            id: "SV-" + Date.now().toString().slice(-8),
            date: new Date().toLocaleDateString(),
            customer: formData.get("name"),
            phone: formData.get("phone"),
            email: formData.get("email"),
            address: formData.get("address"),
            payment: formData.get("payment"),
            items: cart,
            subtotal: subtotal,
            delivery: delivery,
            total: total,
            status: "Processing"
        };

        const orders = getOrders();

        orders.unshift(order);

        saveStorage("shopvibe_orders", orders);

        saveStorage("shopvibe_user", {
            name: formData.get("name"),
            phone: formData.get("phone"),
            email: formData.get("email"),
            address: formData.get("address")
        });

        saveCart([]);

        container.innerHTML = `
            <div class="empty-state">
                <h2>ðŸŽ‰ Order placed successfully!</h2>
                <p>Your demo order number is <strong>${order.id}</strong>.</p>
                <p>Total: <strong>${formatPrice(order.total)}</strong></p>
                <a href="/orders" class="btn btn-primary">View my orders</a>
                <a href="/shop" class="btn btn-outline">Continue shopping</a>
            </div>
        `;
    });
}

/* ---------- ACCOUNT ---------- */

function renderAccount() {
    const container = document.getElementById("account-content");

    if (!container) return;

    const user = getUser();

    if (!user) {
        container.innerHTML = `
            <div class="empty-state">
                <h2>Welcome to ShopVibe</h2>
                <p>Sign in or register to access your demo account.</p>
                <a href="/login" class="btn btn-primary">Login</a>
                <a href="/register" class="btn btn-outline">Register</a>
            </div>
        `;
        return;
    }

    container.innerHTML = `
        <div class="account-grid">

            <div class="account-card">
                <h2>Profile information</h2>

                <p><strong>Name:</strong> ${escapeHTML(user.name)}</p>
                <p><strong>Email:</strong> ${escapeHTML(user.email || "Not provided")}</p>
                <p><strong>Phone:</strong> ${escapeHTML(user.phone || "Not provided")}</p>
                <p><strong>Address:</strong> ${escapeHTML(user.address || "Not provided")}</p>

                <button class="btn btn-outline" onclick="logoutDemo()">
                    Logout
                </button>
            </div>

            <div class="account-card">
                <h2>Shopping</h2>

                <p><a href="/orders">View my orders â†’</a></p>
                <p><a href="/cart">View my cart â†’</a></p>
                <p><a href="/shop">Explore shop â†’</a></p>
            </div>

        </div>
    `;
}

function logoutDemo() {
    localStorage.removeItem("shopvibe_user");

    alert("You have logged out of the demo.");
}

/* ---------- ORDER HISTORY ---------- */

function renderOrders() {
    const container = document.getElementById("orders-content");

    if (!container) return;

    const orders = getOrders();

    if (orders.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <h2>No orders yet</h2>
                <p>Your order history will appear here.</p>
                <a href="/shop" class="btn btn-primary">Start shopping</a>
            </div>
        `;
        return;
    }

    container.innerHTML = orders.map(order => `
        <div class="order-card">

            <h3>Order ${escapeHTML(order.id)}</h3>

            <p class="muted">Date: ${escapeHTML(order.date)}</p>

            <p>Total: <strong>${formatPrice(order.total)}</strong></p>

            <span class="order-status">${escapeHTML(order.status)}</span>

            <details style="margin-top:15px">
                <summary>View order details</summary>

                <p style="margin-top:10px">
                    ${order.items.map(item => {
                        const product = getProduct(item.id);

                        return product
                            ? `${escapeHTML(product.name)} Ã— ${item.quantity}`
                            : "";
                    }).join("<br>")}
                </p>

                <p>Payment: ${escapeHTML(order.payment || "Demo")}</p>
                <p>Address: ${escapeHTML(order.address || "")}</p>
            </details>

        </div>
    `).join("");
}

/* ---------- LOGIN ---------- */

function renderLoginForm() {
    // Laravel handles login.
}

/* ---------- REGISTRATION ---------- */

function renderRegisterForm() {
    // Laravel handles registration.
}

/* ---------- UTILITIES ---------- */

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

/* ---------- INITIALIZATION ---------- */

document.addEventListener("DOMContentLoaded", function() {

    // The old localStorage cart counter has been removed.
    // Laravel now controls the header cart count.

    renderFeatured();
    renderShop();
    renderProductDetails();
    const search = document.getElementById("shop-search");

    if (search) {
        search.addEventListener("input", renderShop);
    }

    const sort = document.getElementById("sort-products");

    if (sort) {
        sort.addEventListener("change", renderShop);
    }

    /* URL category support */
    const urlParams = new URLSearchParams(window.location.search);
    const requestedCategory = urlParams.get("category");
    const requestedSearch = urlParams.get("search");

    if (requestedCategory) {
        activeCategory = requestedCategory;

        const filters = document.getElementById("shop-filters");

        if (filters) {
            filters.innerHTML = [
                "All",
                "Vegetables",
                "Fruits",
                "Dairy",
                "Meat",
                "Bakery",
                "Snacks"
            ].map(category => `
                <button class="filter-btn ${category === activeCategory ? "active" : ""}"
                        onclick="selectCategory('${category}')">
                    ${category}
                </button>
            `).join("");

            filters.dataset.initialized = "true";
        }
    }

    if (requestedSearch && search) {
        search.value = requestedSearch;
    }

    renderShop();
});

