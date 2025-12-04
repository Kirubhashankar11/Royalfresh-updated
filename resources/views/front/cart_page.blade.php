<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Shopping Cart</title>

    <style>
        /* ---------------- Base ---------------- */
        :root {
            --cream: #fff9f0;
            --brown: #62451c;
            --accent: #c8a97e;
            --purple: #6c3bb9;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--cream);
            font-family: "Poppins", sans-serif;
            color: #333;
        }

        /* ---------------- NAVBAR (Home look) ---------------- */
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
            font-size: 26px;
            font-weight: 700;
            color: #5a3d16;
            flex-shrink: 0;
        }

        .logo img {
            height: 55px;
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
            gap: 28px;
            align-items: center;
            flex-shrink: 0;
            margin-left: 8px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 18px;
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
            gap: 10px;
            margin-left: 12px;
            text-decoration: none;
        }

        .cart-icon-container i {
            font-size: 26px;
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

        /* ---------------- CART SIDEBAR ---------------- */
        .container {
            padding: 120px 40px;
            display: flex;
            justify-content: center;
        }

        .cart-sidebar {
            width: 350px;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #e8e1d5;
        }

        .cart-sidebar h3 {
            font-size: 22px;
            color: var(--brown);
            margin-bottom: 18px;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 10px;
        }

        .cart-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            padding: 12px;
            border: 1px solid #f0e6d5;
            border-radius: 12px;
            position: relative;
        }

        .cart-item img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 50%
        }

        .cart-title {
            font-size: 15px;
            font-weight: 600;
            color: #3d2b10
        }

        .cart-weight {
            font-size: 13px;
            color: var(--brown);
            font-style: italic
        }

        .cart-price {
            font-size: 14px;
            font-weight: 600;
            color: var(--brown);
            margin-top: 6px
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px
        }

        .qty-controls button {
            background: var(--brown);
            border: none;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px
        }

        .qty-controls input {
            width: 40px;
            text-align: center;
            border: 1px solid var(--accent);
            border-radius: 6px;
            padding: 3px 0;
            font-weight: 600
        }

        .remove-btn {
            position: absolute;
            right: 10px;
            top: 10px;
            background: #ff4d4d;
            color: white;
            border: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 12px
        }

        .cart-total {
            margin-top: 18px;
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: var(--brown);
            border-top: 2px solid var(--accent);
            padding-top: 12px
        }

        /* ---------------- Responsive ---------------- */
        @media (max-width:1024px) {
            .search-container {
                max-width: 42%
            }

            .nav-links a {
                font-size: 16px
            }
        }

        @media (max-width:768px) {
            .header-container {
                padding: 14px 18px;
                gap: 10px;
            }

            /* stack logo + search on small screens, hide full nav links */
            .logo {
                font-size: 20px
            }

            .logo img {
                height: 48px
            }

            .search-container {
                order: 3;
                width: 100%;
                max-width: 100%;
                flex: 1 1 100%
            }

            .nav-links {
                display: none;
                /* simple responsive: hide links */
            }

            .cart-icon-container {
                order: 2
            }

            .header-container {
                flex-wrap: wrap;
                align-items: center
            }

            .container {
                padding: 100px 18px
            }

            .cart-sidebar {
                width: 100%;
                max-width: 680px
            }
        }

        @media (max-width:480px) {
            .logo img {
                height: 42px
            }

            .logo {
                font-size: 18px
            }

            .search-input {
                padding: 12px 40px;
                font-size: 14px
            }

            .cart-badge {
                width: 18px;
                height: 18px;
                font-size: 12px;
                top: -6px;
                right: -8px
            }

            .cart-sidebar {
                padding: 18px
            }

            .cart-item {
                gap: 10px;
                padding: 10px
            }

            .cart-title {
                font-size: 14px
            }
        }
    </style>

    <!-- load FontAwesome from CDN (if not already present in your project) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" defer></script>
</head>

<body>

    <!-- NAVBAR (home-style) -->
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

    <!-- CART CONTENT -->
    <div class="container">
        <aside class="cart-sidebar" id="newCartSidebar">
            <h3>Shopping Cart</h3>
            <p>Your cart is empty</p>
        </aside>
    </div>

    <script>
        // ---------- Cart data + helpers ----------
        let cart = JSON.parse(localStorage.getItem("cartData") || "[]");

        function updateBadge() {
            const badge = document.getElementById("cartBadge");
            if (!badge) return;
            const count = cart.reduce((s, it) => s + (it.quantity || 0), 0);
            badge.innerText = count;
        }

        // safe number extractor for price
        function cleanPrice(rawPrice) {
            if (!rawPrice) return 0;
            const m = String(rawPrice).match(/(\d+(\.\d+)?)/);
            return m ? parseFloat(m[0]) : 0;
        }

        // ---------- render cart page ----------
        function renderCartPage() {
            const sidebar = document.getElementById("newCartSidebar");
            if (!sidebar) return;

            if (!cart || cart.length === 0) {
                sidebar.innerHTML = "<h3>Shopping Cart</h3><p>Your cart is empty</p>";
                updateBadge();
                return;
            }

            let html = "<h3>Shopping Cart</h3>";
            let total = 0;

            cart.forEach(item => {
                const weight = item.weight ? item.weight : "1";
                const price = cleanPrice(item.price);
                total += price * (item.quantity || 1);

                html += `
          <div class="cart-item">
            <img src="${item.image || '{{ asset("Assets/logo.png") }}'}" alt="img" />
            <div style="flex:1">
              <div class="cart-title">${item.title || "Product"}</div>
              <div class="cart-weight">${weight}</div>
              <div class="cart-price">AED ${price}</div>

              <div class="qty-controls">
                <button onclick="changeQty('${item.id}','${weight}', -1)">-</button>
                <input type="text" value="${item.quantity || 1}" readonly />
                <button onclick="changeQty('${item.id}','${weight}', 1)">+</button>
              </div>
            </div>

            <button class="remove-btn" onclick="removeItem('${item.id}','${weight}')">×</button>
          </div>
        `;
            });

            html += `<div class="cart-total">Total: AED ${total}</div>`;
            sidebar.innerHTML = html;

            updateBadge();
        }

        function changeQty(id, weight, delta) {
            const idx = cart.findIndex(i => i.id == id && (i.weight || "1") == weight);
            if (idx === -1) return;
            cart[idx].quantity = (cart[idx].quantity || 1) + delta;
            if (cart[idx].quantity < 1) {
                // remove
                cart.splice(idx, 1);
            }
            localStorage.setItem("cartData", JSON.stringify(cart));
            renderCartPage();
        }

        function removeItem(id, weight) {
            cart = cart.filter(i => !(i.id == id && (i.weight || "1") == weight));
            localStorage.setItem("cartData", JSON.stringify(cart));
            renderCartPage();
        }

        // storage event so if another tab changes cart we still update badge
        window.addEventListener("storage", (e) => {
            if (e.key === "cartData") {
                cart = JSON.parse(e.newValue || "[]");
                renderCartPage();
            }
        });

        // start
        updateBadge();
        renderCartPage();
    </script>
</body>

</html>