<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Checkout - Royal Fresh</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        :root {
            --bg-cream: #fff9f0;
            --card-bg: #ffffff;
            --brown: #62451c;
            --brown-soft: #8b6a3c;
            --accent: #c8a97e;
            --accent-soft: #f3e0c5;
            --purple: #6c3bb9;
            --danger: #ff4d4d;
            --shadow-soft: 0 12px 30px rgba(0, 0, 0, 0.08);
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

        /* =============== NAVBAR (same as cart) =============== */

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

        /* =============== LAYOUT =============== */

        .page-wrapper {
            max-width: 1200px;
            margin: 36px auto 60px;
            padding: 0 20px;
        }

        .page-breadcrumb {
            font-size: 13px;
            color: #8d7b65;
            margin-bottom: 10px;
        }

        .page-breadcrumb a {
            text-decoration: none;
            color: #8d7b65;
        }

        .page-breadcrumb span {
            color: #b09a7b;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--brown);
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #7a6a55;
            margin-bottom: 22px;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.6fr 1.1fr;
            gap: 24px;
            align-items: flex-start;
        }

        .card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 20px 22px;
            box-shadow: var(--shadow-soft);
            border: 1px solid #f1e4d4;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--brown);
            margin-bottom: 10px;
        }

        .card-subtitle {
            font-size: 13px;
            color: #9a8164;
            margin-bottom: 16px;
        }

        /* =============== FORM STYLES =============== */

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 12px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 12px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #745631;
        }

        .form-label span {
            color: #e05038;
        }

        .form-control,
        .form-select,
        .form-textarea {
            border-radius: 10px;
            border: 1px solid #e5d5c1;
            padding: 10px 11px;
            font-size: 14px;
            outline: none;
            font-family: inherit;
            background: #fffdf8;
        }

        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(200, 169, 126, 0.25);
        }

        .form-textarea {
            min-height: 70px;
            resize: vertical;
        }

        .field-hint {
            font-size: 11px;
            color: #af9474;
        }

        .error-text {
            font-size: 12px;
            color: var(--danger);
            margin-top: 4px;
            display: none;
        }

        /* =============== PAYMENT METHODS =============== */

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .payment-option {
            position: relative;
        }

        .payment-radio {
            display: none;
        }

        .payment-card {
            border-radius: 16px;
            border: 1px solid #ebddca;
            padding: 12px 14px;
            background: #fffdf8;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 6px;
            transition: all 0.15s ease;
            height: 100%;
        }

        .payment-card-header {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .payment-card-icon {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4e3cd;
            font-size: 15px;
            color: var(--brown);
        }

        .payment-card-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--brown);
        }

        .payment-card-desc {
            font-size: 11px;
            color: #a48a6c;
        }

        .payment-radio:checked+.payment-card {
            border-color: var(--accent);
            background: #fff7e8;
            box-shadow: 0 0 0 2px rgba(200, 169, 126, 0.35);
        }

        .payment-extra {
            margin-top: 14px;
            font-size: 12px;
            color: #8f7457;
            display: none;
        }

        .payment-extra.active {
            display: block;
        }

        .qr-box {
            margin-top: 10px;
            padding: 10px;
            border-radius: 12px;
            border: 1px dashed #d8c3a6;
            background: #fffaf1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .qr-code-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            background: repeating-linear-gradient(45deg,
                    #e8dcc8,
                    #e8dcc8 5px,
                    #f9f1e2 5px,
                    #f9f1e2 10px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            text-align: center;
            color: #7a654c;
        }

        /* =============== ORDER SUMMARY =============== */

        .summary-card {
            position: sticky;
            top: 100px;
        }

        .summary-items-list {
            margin-top: 12px;
            border-radius: 14px;
            border: 1px solid #f0e0cc;
            padding: 10px 12px;
            background: #fffdf8;
            max-height: 190px;
            overflow-y: auto;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 4px 0;
            font-size: 13px;
        }

        .summary-item-title {
            font-weight: 500;
            color: #59442a;
            max-width: 70%;
        }

        .summary-item-qty {
            font-size: 12px;
            color: #9a8164;
        }

        .summary-item-price {
            font-weight: 500;
            color: var(--brown);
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

        .summary-total-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin: 10px 0 4px;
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

        .summary-mini-text {
            font-size: 11px;
            color: #b09777;
        }

        .place-order-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 12px 0;
            margin-top: 12px;
            background: linear-gradient(135deg, #8c5b24, #d3a05b);
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .place-order-btn i {
            font-size: 15px;
        }

        .place-order-btn:disabled {
            background: #d2c4b0;
            cursor: not-allowed;
        }

        .summary-warning {
            font-size: 12px;
            color: var(--danger);
            margin-top: 6px;
            display: none;
        }

        /* =============== RESPONSIVE =============== */

        @media (max-width: 1024px) {
            .checkout-layout {
                grid-template-columns: 1.4fr 1.1fr;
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

            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .header-container {
                padding-inline: 14px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .payment-methods {
                grid-template-columns: 1fr;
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

        <div class="page-breadcrumb">
            <a href="/cart">Cart</a> <span>›</span> <span>Checkout</span>
        </div>

        <h1 class="page-title">Checkout</h1>
        <p class="page-subtitle">Fill in your delivery details and choose your preferred payment method.</p>

        <section class="checkout-layout">
            <!-- LEFT: FORM -->
            <section class="card">
                <h2 class="card-title">Delivery Details</h2>
                <p class="card-subtitle">We deliver fresh dairy products with care. Please make sure your address is
                    accurate.</p>

                <form id="checkoutForm" action="/place-order" method="POST">
                    @csrf

                    <!-- Hidden inputs for backend (cart + totals) -->
                    <input type="hidden" name="cart_items" id="cartItemsJson">
                    <input type="hidden" name="cart_subtotal" id="cartSubtotalValue">
                    <input type="hidden" name="cart_total" id="cartTotalValue">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name <span>*</span></label>
                            <input type="text" name="full_name" class="form-control" id="fullNameInput"
                                placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Mobile Number <span>*</span></label>
                            <input type="tel" name="mobile" class="form-control" id="mobileInput"
                                placeholder="+971 5x xxx xxxx">
                            <div class="field-hint">For delivery confirmation</div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="tel" name="whatsapp" class="form-control"
                                placeholder="Same as mobile or different">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">House / Flat No <span>*</span></label>
                            <input type="text" name="house" class="form-control" id="houseInput"
                                placeholder="Villa 10, Flat 2B">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Street <span>*</span></label>
                            <input type="text" name="street" class="form-control" id="streetInput"
                                placeholder="Street name">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Area <span>*</span></label>
                            <input type="text" name="area" class="form-control" id="areaInput"
                                placeholder="Area / Neighbourhood">
                        </div>
                        <div class="form-group">
                            <label class="form-label">City <span>*</span></label>
                            <input type="text" name="city" class="form-control" id="cityInput"
                                placeholder="Dubai, Abu Dhabi...">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Delivery Date <span>*</span></label>
                            <input type="date" name="delivery_date" class="form-control" id="deliveryDateInput">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Delivery Time Slot</label>
                            <select name="delivery_slot" class="form-select">
                                <option value="">Select a time slot</option>
                                <option value="6-9 AM">6:00 AM – 9:00 AM</option>
                                <option value="9-12 AM">9:00 AM – 12:00 PM</option>
                                <option value="4-7 PM">4:00 PM – 7:00 PM</option>
                                <option value="7-10 PM">7:00 PM – 10:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Additional Notes</label>
                        <textarea name="notes" class="form-textarea"
                            placeholder="E.g., Call before reaching the building, gate code, etc."></textarea>
                    </div>

                    <hr style="border: none; border-top: 1px dashed #e1cdb2; margin: 18px 0;">

                    <h2 class="card-title">Payment Method</h2>
                    <p class="card-subtitle">Choose how you would like to pay for your order.</p>

                    <div class="payment-methods">
                        <!-- COD -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" class="payment-radio" checked>
                            <div class="payment-card">
                                <div class="payment-card-header">
                                    <div class="payment-card-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div>
                                        <div class="payment-card-title">Cash on Delivery</div>
                                        <div class="payment-card-desc">Pay with cash when your order arrives.</div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- CARD -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card" class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-card-header">
                                    <div class="payment-card-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div>
                                        <div class="payment-card-title">Card Payment</div>
                                        <div class="payment-card-desc">Visa / MasterCard / Online payment.</div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- WALLET -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="wallet" class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-card-header">
                                    <div class="payment-card-icon">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div>
                                        <div class="payment-card-title">Wallet</div>
                                        <div class="payment-card-desc">Use your available wallet balance.</div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- QR -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="qr" class="payment-radio">
                            <div class="payment-card">
                                <div class="payment-card-header">
                                    <div class="payment-card-icon">
                                        <i class="fas fa-qrcode"></i>
                                    </div>
                                    <div>
                                        <div class="payment-card-title">QR Code Payment</div>
                                        <div class="payment-card-desc">Scan QR to pay using your banking app.</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Extra info under payment -->
                    <div id="extraCod" class="payment-extra active">
                        You will pay the total amount in cash to our delivery partner when your order arrives.
                    </div>

                    <div id="extraCard" class="payment-extra">
                        Card payment integration (e.g., Razorpay / Stripe) can be connected here. For now, we will
                        confirm your order and collect payment via a secure link.
                    </div>

                    <div id="extraWallet" class="payment-extra">
                        Wallet balance will be checked against your account. If the balance is insufficient, you may
                        choose another payment method.
                    </div>

                    <div id="extraQr" class="payment-extra">
                        <div class="qr-box">
                            <div class="qr-code-placeholder">
                                QR CODE<br>PLACEHOLDER
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:#715432;margin-bottom:4px;">
                                    Scan & Pay
                                </div>
                                <div style="font-size:12px;color:#8f7457;">
                                    Scan the QR with your mobile banking or payment app. Please upload payment
                                    reference or show proof to our delivery partner if required.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="error-text" id="formError">
                        Please fill all required fields and make sure your cart is not empty.
                    </div>
                </form>
            </section>

            <!-- RIGHT: ORDER SUMMARY -->
            <aside class="card summary-card">
                <h2 class="card-title">Order Summary</h2>
                <p class="card-subtitle">Review your items before placing the order.</p>

                <div class="summary-items-list" id="summaryItemsList">
                    <!-- JS will insert items here -->
                </div>

                <div class="summary-row" style="margin-top:12px;">
                    <span>Items</span>
                    <span id="summaryItemsCount">0</span>
                </div>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summarySubtotal">AED 0</span>
                </div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span id="summaryDelivery">To be calculated</span>
                </div>

                <hr style="border:none;border-top:1px dashed #e1cdb2;margin:10px 0;">

                <div class="summary-total-row">
                    <span class="summary-total-label">Total</span>
                    <span class="summary-total-value" id="summaryTotal">AED 0</span>
                </div>

                <p class="summary-mini-text">
                    * Taxes & delivery charges (if any) will be confirmed on your invoice.
                </p>

                <button id="placeOrderBtn" class="place-order-btn">
                    Place Order Securely
                    <i class="fas fa-lock"></i>
                </button>

                <div id="summaryWarning" class="summary-warning">
                    Your cart is empty. Please add items before placing the order.
                </div>
            </aside>
        </section>
    </main>

    <script>
        // ---------- Cart handling ----------
        let cart = JSON.parse(localStorage.getItem("cartData") || "[]");

        function saveCart() {
            localStorage.setItem("cartData", JSON.stringify(cart));
        }

        function updateBadge() {
            const badge = document.getElementById("cartBadge");
            if (!badge) return;
            const count = cart.reduce((s, i) => s + (i.quantity || 0), 0);
            badge.textContent = count;
        }

        function cleanPrice(rawPrice) {
            if (!rawPrice) return 0;
            const m = String(rawPrice).match(/(\d+(\.\d+)?)/);
            return m ? parseFloat(m[0]) : 0;
        }

        function renderSummary() {
            const list = document.getElementById("summaryItemsList");
            const itemsCountEl = document.getElementById("summaryItemsCount");
            const subtotalEl = document.getElementById("summarySubtotal");
            const totalEl = document.getElementById("summaryTotal");
            const warningEl = document.getElementById("summaryWarning");
            const placeOrderBtn = document.getElementById("placeOrderBtn");

            const cartItemsJson = document.getElementById("cartItemsJson");
            const cartSubtotalValue = document.getElementById("cartSubtotalValue");
            const cartTotalValue = document.getElementById("cartTotalValue");

            if (!cart || cart.length === 0) {
                list.innerHTML =
                    '<div style="font-size:13px;color:#8f7457;text-align:center;padding:10px 0;">Your cart is empty.</div>';
                itemsCountEl.textContent = "0";
                subtotalEl.textContent = "AED 0";
                totalEl.textContent = "AED 0";
                warningEl.style.display = "block";
                placeOrderBtn.disabled = true;

                if (cartItemsJson) cartItemsJson.value = "";
                if (cartSubtotalValue) cartSubtotalValue.value = 0;
                if (cartTotalValue) cartTotalValue.value = 0;

                updateBadge();
                return;
            }

            warningEl.style.display = "none";
            placeOrderBtn.disabled = false;

            let html = "";
            let subtotal = 0;
            let itemsCount = 0;

            cart.forEach(item => {
                const qty = item.quantity || 1;
                const price = cleanPrice(item.price);
                const lineTotal = price * qty;
                itemsCount += qty;
                subtotal += lineTotal;

                html += `
                    <div class="summary-item">
                        <div>
                            <div class="summary-item-title">${item.title || "Product"}</div>
                            <div class="summary-item-qty">x${qty} • ${item.weight || "1"}</div>
                        </div>
                        <div class="summary-item-price">AED ${lineTotal.toFixed(2)}</div>
                    </div>
                `;
            });

            list.innerHTML = html;
            itemsCountEl.textContent = itemsCount;
            subtotalEl.textContent = "AED " + subtotal.toFixed(2);
            totalEl.textContent = "AED " + subtotal.toFixed(2); // no delivery added yet

            if (cartItemsJson) cartItemsJson.value = JSON.stringify(cart);
            if (cartSubtotalValue) cartSubtotalValue.value = subtotal.toFixed(2);
            if (cartTotalValue) cartTotalValue.value = subtotal.toFixed(2);

            updateBadge();
        }

        // ---------- Payment method extra sections ----------
        function setupPaymentExtras() {
            const radios = document.querySelectorAll(".payment-radio");
            const extraCod = document.getElementById("extraCod");
            const extraCard = document.getElementById("extraCard");
            const extraWallet = document.getElementById("extraWallet");
            const extraQr = document.getElementById("extraQr");

            function updateExtras() {
                const selected = document.querySelector(".payment-radio:checked");
                [extraCod, extraCard, extraWallet, extraQr].forEach(el => {
                    if (!el) return;
                    el.classList.remove("active");
                });

                if (!selected) return;

                if (selected.value === "cod") extraCod.classList.add("active");
                if (selected.value === "card") extraCard.classList.add("active");
                if (selected.value === "wallet") extraWallet.classList.add("active");
                if (selected.value === "qr") extraQr.classList.add("active");
            }

            radios.forEach(r => r.addEventListener("change", updateExtras));
            updateExtras();
        }

        // ---------- Simple validation for required fields ----------
        function setupFormSubmission() {
            const form = document.getElementById("checkoutForm");
            const placeOrderBtn = document.getElementById("placeOrderBtn");
            const errorEl = document.getElementById("formError");

            if (!form || !placeOrderBtn) return;

            placeOrderBtn.addEventListener("click", function () {
                if (!cart || cart.length === 0) {
                    errorEl.textContent = "Your cart is empty. Please add items before placing the order.";
                    errorEl.style.display = "block";
                    return;
                }

                const fullName = document.getElementById("fullNameInput").value.trim();
                const mobile = document.getElementById("mobileInput").value.trim();
                const house = document.getElementById("houseInput").value.trim();
                const street = document.getElementById("streetInput").value.trim();
                const area = document.getElementById("areaInput").value.trim();
                const city = document.getElementById("cityInput").value.trim();
                const deliveryDate = document.getElementById("deliveryDateInput").value.trim();

                if (!fullName || !mobile || !house || !street || !area || !city || !deliveryDate) {
                    errorEl.textContent = "Please fill all required fields (marked with *).";
                    errorEl.style.display = "block";
                    return;
                }

                errorEl.style.display = "none";

                // 🔴 IMPORTANT:
                // For now we prevent real submit and just simulate success.
                // When your backend /place-order route is ready:
                //   1) REMOVE 'e.preventDefault()' and window.location line below,
                //   2) Call form.submit() directly.
                //
                form.addEventListener("submit", function (e) {
                    e.preventDefault();
                }, { once: true });

                // Simulate successful order and go to success page
                window.location.href = "/order-success";
            });
        }

        // ---------- Sync when cart changes in another tab ----------
        window.addEventListener("storage", function (e) {
            if (e.key === "cartData") {
                cart = JSON.parse(e.newValue || "[]");
                renderSummary();
            }
        });

        // ---------- Init ----------
        document.addEventListener("DOMContentLoaded", function () {
            updateBadge();
            renderSummary();
            setupPaymentExtras();
            setupFormSubmission();

            // set minimum date = today for delivery date
            const dateInput = document.getElementById("deliveryDateInput");
            if (dateInput) {
                const today = new Date().toISOString().split("T")[0];
                dateInput.min = today;
            }
        });
    </script>

</body>

</html>
