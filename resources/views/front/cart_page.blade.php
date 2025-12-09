<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Shopping Cart - Royal Fresh</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        :root {
            --bg-cream: #fff9f0;
            --card-bg: #ffffff;
            --brown: #62451c;
            --brown-soft: #8b6a3c;
            --accent: #c8a97e;
            --accent-soft: #f3e0c5;
            --danger: #ff4d4d;
            --purple: #6c3bb9;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: var(--bg-cream);
            color: #333;
        }

        /* ================= NAVBAR ================= */

        .header-container {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: space-between;
            padding: 18px 40px;
            background: #fdf7ef;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #5a3d16;
            flex-shrink: 0;
        }

        .logo img {
            height: 52px;
            display: block;
        }

        .search-container {
            position: relative;
            width: 420px;
            flex: 1 1 420px;
            max-width: 48%;
        }

        .search-input {
            width: 100%;
            padding: 14px 45px;
            border-radius: 35px;
            border: 1px solid #e3d4c2;
            font-size: 15px;
            outline: none;
            background: white;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #7b613d;
            font-size: 18px;
            pointer-events: none;
        }

        .nav-links {
            display: flex;
            gap: 26px;
            align-items: center;
            flex-shrink: 0;
            margin-left: 10px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 16px;
            color: #4b3418;
            font-weight: 600;
            transition: color .15s;
        }

        .nav-links a:hover {
            color: #a47026;
        }

        .cart-icon-container {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 12px;
            text-decoration: none;
        }

        .cart-icon-container i {
            font-size: 24px;
            color: var(--purple);
            display: block;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--purple);
            color: white;
            font-size: 13px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border: 2px solid white;
        }

        /* ================= CART LAYOUT ================= */

        .page-wrapper {
            max-width: 1200px;
            margin: 40px auto 60px;
            padding: 0 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--brown);
            margin-bottom: 10px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #7a6a55;
            margin-bottom: 24px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 2fr 1.1fr;
            gap: 24px;
            align-items: flex-start;
        }

        /* Left: items */

        .cart-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 20px;
            box-shadow: var(--shadow-soft);
            border: 1px solid #f1e4d4;
        }

        .cart-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .cart-card-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--brown);
        }

        .cart-card-count {
            font-size: 14px;
            color: #7a6a55;
        }

        .cart-item {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid #f0e0cc;
            align-items: center;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-img-wrap {
            width: 68px;
            height: 68px;
            border-radius: 16px;
            overflow: hidden;
            background: #f7efe4;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .cart-item-title {
            font-size: 15px;
            font-weight: 600;
            color: #3d2b10;
        }

        .cart-item-meta {
            font-size: 13px;
            color: #8b6a3c;
        }

        .cart-price-row {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-top: 4px;
        }

        .cart-item-price {
            font-size: 14px;
            font-weight: 600;
            color: var(--brown);
        }

        .cart-item-subtotal {
            font-size: 13px;
            color: #7a6a55;
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-btn {
            background: var(--brown);
            border: none;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qty-value {
            min-width: 32px;
            text-align: center;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid var(--accent-soft);
            padding: 4px 0;
            font-size: 14px;
            background: #fffaf4;
        }

        .remove-btn {
            border: none;
            background: transparent;
            color: var(--danger);
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .remove-btn i {
            font-size: 13px;
        }

        .empty-cart {
            text-align: center;
            padding: 30px 10px;
            color: #7a6a55;
            font-size: 14px;
        }

        .empty-cart-icon {
            font-size: 42px;
            margin-bottom: 10px;
            color: #d2b48c;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid var(--brown);
            background: transparent;
            color: var(--brown);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            margin-top: 10px;
        }

        /* Right: summary */

        .summary-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 20px 18px;
            box-shadow: var(--shadow-soft);
            border: 1px solid #f1e4d4;
            position: sticky;
            top: 100px;
        }

        .summary-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--brown);
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0;
            font-size: 14px;
        }

        .summary-row span:first-child {
            color: #7a6a55;
        }

        .summary-row span:last-child {
            font-weight: 500;
        }

        .summary-divider {
            border-top: 1px dashed #e1cdb2;
            margin: 12px 0;
        }

        .summary-total-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-top: 4px;
            margin-bottom: 16px;
        }

        .summary-total-label {
            font-size: 15px;
            font-weight: 600;
            color: var(--brown);
        }

        .summary-total-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--brown);
        }

        .summary-note {
            font-size: 12px;
            color: #9a8164;
            margin-bottom: 14px;
        }

        .checkout-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 12px 0;
            background: linear-gradient(135deg, #8c5b24, #d3a05b);
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .checkout-btn i {
            font-size: 15px;
        }

        .checkout-btn:disabled,
        .checkout-btn.disabled {
            background: #d2c4b0;
            cursor: not-allowed;
        }

        .summary-mini-text {
            font-size: 11px;
            color: #b19776;
            margin-top: 6px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1024px) {
            .cart-layout {
                grid-template-columns: 1.7fr 1.1fr;
            }

            .search-container {
                max-width: 42%;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                padding: 14px 18px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .logo {
                font-size: 20px;
            }

            .logo img {
                height: 46px;
            }

            .search-container {
                order: 3;
                width: 100%;
                max-width: 100%;
                flex: 1 1 100%;
            }

            .nav-links {
                display: none;
            }

            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }

            .page-wrapper {
                margin-top: 24px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .cart-item {
                grid-template-columns: auto 1fr;
                grid-template-rows: auto auto;
                align-items: flex-start;
            }

            .cart-item-actions {
                grid-column: 1 / span 2;
                flex-direction: row;
                justify-content: space-between;
                margin-top: 4px;
            }

            .header-container {
                padding-inline: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="header-container">
        <div class="logo">
            <img src="{{ asset('Assets/logo.png') }}" alt="Royal Fresh Logo" />
            Royal Fresh
        </div>

        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input class="search-input" type="text" placeholder="Search products..." />
        </div>

        <nav class="nav-links">
            <a href="/home">Home</a>
            <a href="/all-products">Products</a>
            <a href="/subscription">Subscription</a>
            <a href="#features">Features</a>
            <a href="#testimonials">Testimonials</a>
            <a href="#contact">Contact</a>
        </nav>

        <a href="/cart" class="cart-icon-container" aria-label="Open cart">
            <i class="fas fa-shopping-cart"></i>
            <span id="cartBadge" class="cart-badge">0</span>
        </a>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-wrapper">
        <h1 class="page-title">Shopping Cart</h1>
        <p class="page-subtitle">Review the items in your basket before you proceed to checkout.</p>

        <section class="cart-layout">
            <!-- LEFT: CART ITEMS -->
            <section class="cart-card">
                <div class="cart-card-header">
                    <div class="cart-card-title">Your Items</div>
                    <div class="cart-card-count"><span id="itemsCount">0</span> item(s)</div>
                </div>

                <div id="cartItemsContainer">
                    <!-- JS will inject items or empty-state message -->
                </div>
            </section>

            <!-- RIGHT: ORDER SUMMARY -->
            <aside class="summary-card">
                <div class="summary-title">Order Summary</div>

                <div class="summary-row">
                    <span>Items</span>
                    <span id="summaryItemsCount">0</span>
                </div>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summarySubtotal">AED 0</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <span>To be calculated</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total-row">
                    <span class="summary-total-label">Total</span>
                    <span class="summary-total-value" id="summaryTotal">AED 0</span>
                </div>

                <p class="summary-note">* Taxes & delivery charges (if any) will be shown on the checkout page.</p>

                <button id="checkoutBtn" class="checkout-btn disabled" disabled>
                    Proceed to Checkout
                    <i class="fas fa-arrow-right"></i>
                </button>

                <p class="summary-mini-text">
                    By continuing, you agree to our terms & conditions.
                </p>
            </aside>
        </section>
    </main>

    <!-- SAFE PHP -> JS value for default image -->
    <script>
        const DEFAULT_IMAGE = @json(asset('Assets/logo.png'));
    </script>

    <script>
        // ======== HELPER: read cart from localStorage ========
        let cart = JSON.parse(localStorage.getItem("cartData") || "[]");

        function saveCart() {
            localStorage.setItem("cartData", JSON.stringify(cart));
        }

        function cleanPrice(rawPrice) {
            if (!rawPrice) return 0;
            const m = String(rawPrice).match(/(\d+(\.\d+)?)/);
            return m ? parseFloat(m[0]) : 0;
        }

        function updateBadge() {
            const badge = document.getElementById("cartBadge");
            if (!badge) return;
            const count = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            badge.textContent = count;
        }

        // ======== RENDER CART ITEMS + SUMMARY ========
        function renderCartPage() {
            const container = document.getElementById("cartItemsContainer");
            const itemsCountEl = document.getElementById("itemsCount");
            const summaryItemsCountEl = document.getElementById("summaryItemsCount");
            const summarySubtotalEl = document.getElementById("summarySubtotal");
            const summaryTotalEl = document.getElementById("summaryTotal");
            const checkoutBtn = document.getElementById("checkoutBtn");

            if (!container) return;

            if (!cart || cart.length === 0) {
                container.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <p>Your cart is currently empty.</p>
                        <a href="/all-products" class="btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                    </div>
                `;
                itemsCountEl.textContent = "0";
                summaryItemsCountEl.textContent = "0";
                summarySubtotalEl.textContent = "AED 0";
                summaryTotalEl.textContent = "AED 0";
                checkoutBtn.classList.add("disabled");
                checkoutBtn.disabled = true;

                updateBadge();
                return;
            }

            let html = "";
            let itemCount = 0;
            let subtotal = 0;

            cart.forEach(item => {
                const quantity = item.quantity || 1;
                const price = cleanPrice(item.price);
                const lineTotal = price * quantity;
                const weight = item.weight || "1";

                itemCount += quantity;
                subtotal += lineTotal;

                html += `
                    <article class="cart-item">
                        <div class="cart-item-img-wrap">
                            <img src="${item.image || DEFAULT_IMAGE}" alt="Product image" />
                        </div>

                        <div class="cart-item-info">
                            <div class="cart-item-title">${item.title || "Product"}</div>
                            <div class="cart-item-meta">${weight}</div>
                            <div class="cart-price-row">
                                <div class="cart-item-price">AED ${price.toFixed(2)}</div>
                                <div class="cart-item-subtotal">• Subtotal: AED ${lineTotal.toFixed(2)}</div>
                            </div>
                        </div>

                        <div class="cart-item-actions">
                            <div class="qty-controls">
                                <button class="qty-btn" onclick="changeQty('${item.id}', '${weight}', -1)">−</button>
                                <div class="qty-value">${quantity}</div>
                                <button class="qty-btn" onclick="changeQty('${item.id}', '${weight}', 1)">+</button>
                            </div>
                            <button class="remove-btn" onclick="removeItem('${item.id}', '${weight}')">
                                <i class="fas fa-trash-alt"></i>
                                Remove
                            </button>
                        </div>
                    </article>
                `;
            });

            container.innerHTML = html;

            itemsCountEl.textContent = itemCount;
            summaryItemsCountEl.textContent = itemCount;
            summarySubtotalEl.textContent = "AED " + subtotal.toFixed(2);
            summaryTotalEl.textContent = "AED " + subtotal.toFixed(2);

            checkoutBtn.classList.remove("disabled");
            checkoutBtn.disabled = false;

            updateBadge();
        }

        // ======== CHANGE QUANTITY ========
        function changeQty(id, weight, delta) {
            const index = cart.findIndex(
                item => item.id == id && (item.weight || "1") == weight
            );
            if (index === -1) return;

            const currentQty = cart[index].quantity || 1;
            const newQty = currentQty + delta;

            if (newQty <= 0) {
                cart.splice(index, 1);
            } else {
                cart[index].quantity = newQty;
            }

            saveCart();
            renderCartPage();
        }

        // ======== REMOVE ITEM ========
        function removeItem(id, weight) {
            cart = cart.filter(
                item => !(item.id == id && (item.weight || "1") == weight)
            );
            saveCart();
            renderCartPage();
        }

        // ======== CHECKOUT BUTTON CLICK ========
        document.addEventListener("DOMContentLoaded", function () {
            const checkoutBtn = document.getElementById("checkoutBtn");
            if (checkoutBtn) {
                checkoutBtn.addEventListener("click", function () {
                    if (!cart || cart.length === 0) return;
                    // later we will create /checkout page
                    window.location.href = "/checkout";
                });
            }
        });

        // ======== SYNC WHEN OTHER PAGE UPDATES CART ========
        window.addEventListener("storage", function (e) {
            if (e.key === "cartData") {
                cart = JSON.parse(e.newValue || "[]");
                renderCartPage();
            }
        });

        // ======== INITIAL RENDER ========
        updateBadge();
        renderCartPage();
    </script>

</body>

</html>