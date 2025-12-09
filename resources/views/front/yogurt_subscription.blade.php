<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Royal Fresh – Yogurt Subscription</title>

  <!-- Fonts & Icons -->
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

  <style>
    :root {
      --primary-brown: #62451c;
      --light-brown: #f7ecdc;
      --accent-brown: #baa0683b;
      --dark-brown: #3d2b10;
      --cream: #fff9f0;
      --gold: #c8a97e;
      --shadow-sm: 0 2px 12px rgba(98, 69, 28, 0.08);
      --shadow-md: 0 4px 20px rgba(98, 69, 28, 0.12);
      --shadow-lg: 0 8px 30px rgba(98, 69, 28, 0.15);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--cream);
      color: var(--dark-brown);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* === Premium Header === */
    header {
      background: rgba(255, 249, 240, 0.95);
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: var(--shadow-sm);
      padding: 1rem 4vw;
      transition: all 0.3s ease;
    }

    header.scrolled {
      padding: 0.7rem 4vw;
      background: rgba(255, 249, 240, 0.98);
      backdrop-filter: blur(10px);
    }

    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1.5rem;
    }

    .logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--primary-brown);
      font-size: 1.6rem;
      font-family: 'Playfair Display', serif;
    }

    .logo img {
      height: 42px;
      margin-right: 12px;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }

    .logo-text {
      display: inline;
    }

    .nav-links {
      display: flex;
      gap: 2rem;
      align-items: center;
      flex-wrap: wrap;
      justify-content: center;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--dark-brown);
      font-size: 1.05rem;
      font-weight: 500;
      transition: all 0.3s;
      padding: 0.5rem 0;
      position: relative;
    }

    .nav-links a:hover {
      color: var(--primary-brown);
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--primary-brown);
      transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    /* Dropdown */
    .dropdown {
      position: relative;
      display: inline-flex;
      align-items: center;
    }

    .dropdown-toggle {
      text-decoration: none;
      color: var(--dark-brown);
      font-size: 1.05rem;
      font-weight: 500;
      transition: all 0.3s;
      padding: 0.5rem 0;
      position: relative;
      cursor: pointer;
      line-height: 1.2;
      white-space: nowrap;
    }

    .dropdown-toggle:hover {
      color: var(--primary-brown);
    }

    .dropdown-toggle::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--primary-brown);
      transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .dropdown-toggle:hover::after {
      width: 100%;
    }

    .dropdown-menu {
      position: absolute;
      top: 100%;
      left: 50%;
      transform: translateX(-50%);
      background: white;
      min-width: 200px;
      border-radius: 10px;
      box-shadow: var(--shadow-lg);
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
      z-index: 1001;
      border: 1px solid var(--light-brown);
      margin-top: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .dropdown:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
    }

    .dropdown-menu a {
      display: block;
      padding: 0.8rem 1.2rem;
      text-decoration: none;
      color: var(--dark-brown);
      font-size: 0.95rem;
      font-weight: 500;
      transition: all 0.3s;
      white-space: nowrap;
    }

    .dropdown-menu a:hover {
      background: var(--light-brown);
      color: var(--primary-brown);
      padding-left: 1.5rem;
    }

    /* Search */
    .search-container {
      flex: 1;
      min-width: 240px;
      max-width: 360px;
      margin: 0 1.5rem;
      position: relative;
    }

    #searchInput {
      width: 100%;
      padding: 0.8rem 1.2rem 0.8rem 3rem;
      border-radius: 30px;
      border: 1px solid var(--light-brown);
      font-size: 1rem;
      outline: none;
      transition: all 0.3s;
      box-shadow: var(--shadow-sm);
      background: white;
    }

    #searchInput:focus {
      border-color: var(--gold);
      box-shadow: 0 4px 15px rgba(200, 169, 126, 0.2);
    }

    .search-icon {
      position: absolute;
      left: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary-brown);
      font-size: 1.1rem;
    }

    /* Mobile Menu */
    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 1.5rem;
      color: var(--primary-brown);
      cursor: pointer;
      padding: 0.5rem;
      z-index: 1001;
    }

    .side-nav {
      position: fixed;
      top: 0;
      right: -100%;
      left: auto;
      width: 280px;
      height: 100vh;
      background: var(--cream);
      z-index: 1001;
      transition: right 0.3s ease;
      box-shadow: var(--shadow-lg);
      display: flex;
      flex-direction: column;
      padding: 5rem 2rem 2rem;
    }

    .side-nav.open {
      right: 0;
    }

    .side-nav-header {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid var(--light-brown);
    }

    .close-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      color: var(--primary-brown);
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 50%;
      transition: background 0.3s;
    }

    .close-btn:hover {
      background: var(--light-brown);
    }

    .side-nav-links {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .side-nav-links a {
      text-decoration: none;
      color: var(--dark-brown);
      font-size: 1.1rem;
      font-weight: 500;
      padding: 0.8rem 0;
      position: relative;
      transition: color 0.3s;
    }

    .side-nav-links a:hover {
      color: var(--primary-brown);
    }

    .side-nav-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--primary-brown);
      transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .side-nav-links a:hover::after {
      width: 100%;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .overlay.active {
      opacity: 1;
      visibility: visible;
    }

    /* === Subscription Page === */
    .subscription-container {
      max-width: 1400px;
      margin: 100px auto 6rem;
      padding: 0 4vw;
      display: grid;
      grid-template-columns: 1fr 350px;
      gap: 3rem;
      align-items: start;
    }

    .steps-section {
      display: flex;
      flex-direction: column;
      gap: 3rem;
    }

    .step {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid rgba(232, 225, 213, 0.5);
    }

    .step-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .step-number {
      width: 40px;
      height: 40px;
      background: var(--primary-brown);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .step-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--primary-brown);
      font-family: 'Playfair Display', serif;
    }

    .step-subtitle {
      color: #666;
      margin-bottom: 1.5rem;
      font-size: 1rem;
    }

    .city-select select {
      width: 100%;
      padding: 1rem 1.5rem;
      border: 1px solid var(--light-brown);
      border-radius: 10px;
      font-size: 1rem;
      background: white;
      outline: none;
      transition: all 0.3s;
      box-shadow: var(--shadow-sm);
    }

    .city-select select:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(200, 169, 126, 0.2);
    }

    /* Yogurt options */
    .yogurt-options {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }

    .yogurt-option {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 1.5rem;
      border: 2px solid transparent;
      border-radius: 15px;
      cursor: pointer;
      transition: all 0.3s;
      background: var(--cream);
    }

    .yogurt-option:hover {
      border-color: var(--gold);
      box-shadow: var(--shadow-md);
    }

    .yogurt-option.selected {
      border-color: var(--primary-brown);
      background: var(--light-brown);
      box-shadow: var(--shadow-md);
    }

    .yogurt-option img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin-bottom: 1rem;
      filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
    }

    .yogurt-option input[type="radio"] {
      display: none;
    }

    .yogurt-desc {
      font-size: 0.85rem;
      color: #666;
      line-height: 1.4;
    }

    /* Unit options */
    .unit-options {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
    }

    .unit-option {
      flex: 1;
      max-width: 200px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      padding: 1.5rem;
      border: 2px solid transparent;
      border-radius: 15px;
      cursor: pointer;
      transition: all 0.3s;
      background: var(--cream);
    }

    .unit-option:hover {
      border-color: var(--gold);
      box-shadow: var(--shadow-md);
    }

    .unit-option.selected {
      border-color: var(--primary-brown);
      background: var(--light-brown);
      box-shadow: var(--shadow-md);
    }

    .unit-option input[type="radio"] {
      display: none;
    }

    .unit-icon {
      font-size: 3rem;
      color: var(--primary-brown);
      margin-bottom: 0.5rem;
      display: block;
    }

    .unit-label {
      font-weight: 600;
      color: var(--dark-brown);
      margin-bottom: 0.25rem;
      font-size: 1rem;
    }

    .unit-size-type {
      font-size: 0.85rem;
      color: #666;
      line-height: 1.4;
    }

    /* Quantity */
    .quantity-section {
      margin-bottom: 1.5rem;
    }

    .quantity-section label {
      font-weight: 600;
      color: var(--dark-brown);
      margin-bottom: 0.8rem;
      display: block;
    }

    .quantity-counter {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      background: var(--cream);
      padding: 1rem;
      border-radius: 10px;
      border: 1px solid var(--light-brown);
    }

    .qty-btn {
      background: var(--primary-brown);
      color: white;
      border: none;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      font-size: 1.2rem;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .qty-btn:hover {
      background: var(--dark-brown);
    }

    .qty-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    #qtyDisplay {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--primary-brown);
      min-width: 30px;
      text-align: center;
    }

    /* Order Summary */
    .order-summary {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid rgba(232, 225, 213, 0.5);
      height: fit-content;
      position: sticky;
      top: 120px;
    }

    .summary-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--primary-brown);
      margin-bottom: 1rem;
      font-family: 'Playfair Display', serif;
      text-align: center;
    }

    .summary-subtitle {
      text-align: center;
      color: #666;
      margin-bottom: 2rem;
      font-size: 0.95rem;
    }

    .subscription-details {
      margin-bottom: 1.5rem;
      padding: 1rem;
      background: var(--light-brown);
      border-radius: 10px;
      border-left: 4px solid var(--primary-brown);
    }

    .subscription-details h4 {
      color: var(--primary-brown);
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .subscription-details p {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 0.75rem;
    }

    .subscription-details p:last-child {
      margin-bottom: 0;
    }

    #monthsSelect {
      width: 100%;
      padding: 0.5rem 0.75rem;
      border: 1px solid var(--light-brown);
      border-radius: 5px;
      font-size: 0.9rem;
      background: white;
      outline: none;
      transition: all 0.3s;
      margin-top: 0.25rem;
      display: block;
    }

    #monthsSelect:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 2px rgba(200, 169, 126, 0.2);
    }

    .price-box {
      background: var(--primary-brown);
      color: white;
      text-align: center;
      padding: 1rem;
      border-radius: 10px;
      margin: 1.5rem 0;
      font-size: 1.5rem;
      font-weight: bold;
    }

    .warning {
      background: #fff5f5;
      border: 1px solid #fecaca;
      border-radius: 10px;
      padding: 1rem;
      text-align: center;
      color: #dc2626;
      font-weight: 500;
      margin-bottom: 1rem;
    }

    .add-to-cart-btn {
      background: var(--primary-brown);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 1rem 2rem;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      width: 100%;
      margin-top: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      box-shadow: var(--shadow-sm);
    }

    .add-to-cart-btn:hover:not(:disabled) {
      background: var(--dark-brown);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .add-to-cart-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
    }

    .flex-note {
      background: var(--light-brown);
      border-radius: 10px;
      padding: 1rem;
      text-align: center;
      color: #666;
      font-size: 0.9rem;
      margin-top: 1rem;
    }

    .time-radio:hover {
      background: var(--light-brown);
      border-color: var(--gold);
    }

    .time-radio input[type="radio"]:checked+span {
      color: var(--primary-brown);
      font-weight: 600;
    }

    /* Calendar container */
    #calendar {
      background: white;
      padding: 15px;
      border-radius: 12px;
      border: 1px solid #e8e1d5;
    }

    @media (max-width: 1024px) {
      .subscription-container {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .order-summary {
        order: 2;
        position: static;
      }
    }

    @media (max-width: 768px) {
      .yogurt-options {
        grid-template-columns: repeat(2, 1fr);
      }

      .unit-options {
        flex-direction: column;
        align-items: center;
      }

      .header-container {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
      }

      .logo-text {
        display: none;
      }

      .nav-links {
        display: none;
      }

      .search-container {
        display: none;
      }

      .mobile-menu-btn {
        display: block;
      }
    }

    @media (max-width: 480px) {
      .step {
        padding: 1.5rem;
      }

      .yogurt-options {
        grid-template-columns: 1fr;
      }

      .unit-options {
        gap: 1rem;
      }
    }
  </style>
</head>

<body>
  <!-- === Premium Header === -->
  <header id="mainHeader">
    <div class="header-container">
      <div class="logo">
        <img src="Assets/logo.png" alt="Royal Fresh Logo" />
      </div>
      <div class="search-container">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="searchInput" placeholder="Search products..." />
      </div>
      <nav class="nav-links">
        <a href="/home">Home</a>
        <a href="/all-products">Products</a>
        <div class="dropdown">
          <a href="/subscription" class="dropdown-toggle">Subscription</a>
          <div class="dropdown-menu">
            <a href="/milk-subscription">Milk Subscription</a>
            <a href="/yogurt-subscription">Yogurt Subscription</a>
          </div>
        </div>
        <a href="#features">Features</a>
        <a href="#testimonials">Testimonials</a>
        <a href="#bags">Premium Bags</a>
        <a href="#contact">Contact</a>
      </nav>

      <a href="/cart" class="cart-icon-container" aria-label="Open cart">
        <div class="cart-icon-bg">
          <i class="fas fa-shopping-cart"></i>
          <span id="cartBadge" class="cart-badge">0</span>
        </div>
      </a>

      <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </header>

  <!-- Mobile Side Nav Overlay -->
  <div class="overlay" id="overlay"></div>

  <!-- Mobile Side Nav Panel -->
  <nav class="side-nav" id="sideNav">
    <div class="side-nav-header">
      <button class="close-btn" id="closeBtn">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <ul class="side-nav-links">
      <li><a href="/home">Home</a></li>
      <li><a href="/all-products">Products</a></li>
      <li class="dropdown-mobile">
        <a href="/subscription" class="dropdown-toggle">Subscription <i class="fas fa-chevron-down"></i></a>
        <ul class="dropdown-menu-mobile">
          <li><a href="/milk-subscription">Milk Subscription</a></li>
          <li><a href="/yogurt-subscription">Yogurt Subscription</a></li>
        </ul>
      </li>
      <li><a href="#features">Features</a></li>
      <li><a href="#testimonials">Testimonials</a></li>
      <li><a href="#bags">Premium Bags</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <!-- === Subscription Content === -->
  <div class="subscription-container">
    <div class="steps-section">

      <!-- Step 1: City -->
      <div class="step">
        <div class="step-header">
          <div class="step-number">1</div>
          <h3 class="step-title">Confirm Your Delivery City</h3>
        </div>
        <p class="step-subtitle">This helps us show you accurate plans and delivery availability.</p>
        <div class="city-select">
          <select id="citySelect">
            <option value="">— Select Your City —</option>
            <option value="Dubai">Dubai</option>
            <option value="Sharjah">Sharjah</option>
            <option value="Ajman">Ajman</option>
            <option value="Abu Dhabi">Abu Dhabi</option>
            <option value="Al Ain">Al Ain</option>
            <option value="Ras Al Khaimah">Ras Al Khaimah</option>
            <option value="Fujairah">Fujairah</option>
            <option value="Umm Al Quwain">Umm Al Quwain</option>
          </select>
        </div>
      </div>

      <!-- Step 2: Yogurt Variety -->
      <div class="step">
        <div class="step-header">
          <div class="step-number">2</div>
          <h3 class="step-title">Select Your Preferred Yogurt Variety</h3>
        </div>
        <p class="step-subtitle">Each variety offers unique benefits and exquisite taste.</p>

        <div class="yogurt-options">
          <label class="yogurt-option selected">
            <input type="radio" name="yogurtType" value="cow" checked>
            <img src="Assets/filteration_images/cow_filteration.png" alt="Cow Yogurt">
            <div>Cow Yogurt</div>
            <div class="yogurt-desc">Classic &amp;<br>Creamy</div>
          </label>

          <label class="yogurt-option">
            <input type="radio" name="yogurtType" value="buffalo">
            <img src="Assets/filteration_images/buffalo_filteration.png" alt="Buffalo Yogurt">
            <div>Buffalo Yogurt</div>
            <div class="yogurt-desc">Rich &amp;<br>Thick</div>
          </label>
        </div>
      </div>

      <!-- Step 3: Unit Size -->
      <div class="step">
        <div class="step-header">
          <div class="step-number">3</div>
          <h3 class="step-title">Select Your Unit Size</h3>
        </div>
        <p class="step-subtitle">Choose the jar size that fits your needs.</p>

        <div class="unit-options">
          <label class="unit-option">
            <input type="radio" name="unitSize" value="1KG">
            <span class="unit-icon">🫙</span>
            <div class="unit-label">1 KG / Jar</div>
            <div class="unit-size-type">Regular Size</div>
          </label>

          <label class="unit-option selected">
            <input type="radio" name="unitSize" value="500g" checked>
            <span class="unit-icon">🫙</span>
            <div class="unit-label">500 Gram / Jar</div>
            <div class="unit-size-type">Small Size</div>
          </label>
        </div>
      </div>

      <!-- Step 4: Delivery Dates (Calendar) -->
      <div class="step" id="step4" style="margin-top:20px; display:none;">
        <div class="step-header">
          <div class="step-number">4</div>
          <h3 class="step-title">Select Delivery Dates</h3>
        </div>

        <!-- Quantity -->
        <div class="quantity-section">
          <label>How many jars per month?</label>
          <div class="quantity-counter">
            <button type="button" class="qty-btn" id="decrementBtn">-</button>
            <span id="qtyDisplay">4</span>
            <button type="button" class="qty-btn" id="incrementBtn">+</button>
          </div>
        </div>

        <p class="step-subtitle">
          Based on your selected delivery weekday, we will auto-select the next
          <strong>4 weeks</strong>. You can also manually add or remove dates in the calendar.
        </p>

        <!-- WEEKDAY SELECTION -->
        <div style="margin-bottom: 15px;">
          <label style="font-weight:600;color:#62451c;">Choose Delivery Weekday:</label>
          <div id="weekdayButtons" style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
            <label><input type="radio" name="calendarWeekday" value="1"> Monday</label>
            <label><input type="radio" name="calendarWeekday" value="2"> Tuesday</label>
            <label><input type="radio" name="calendarWeekday" value="3"> Wednesday</label>
            <label><input type="radio" name="calendarWeekday" value="4"> Thursday</label>
            <label><input type="radio" name="calendarWeekday" value="5"> Friday</label>
            <label><input type="radio" name="calendarWeekday" value="6"> Saturday</label>
            <label><input type="radio" name="calendarWeekday" value="0"> Sunday</label>
          </div>
        </div>

        <!-- CALENDAR -->
        <div id="calendar"></div>

        <!-- CITY TIME SLOTS (single slot like milk page) -->
        <div id="timeSlotsContainer" style="margin-top:15px; display:none;">
          <label style="font-weight:600;color:#62451c;">Choose Delivery Time Slot:</label>
          <div id="timeSlotsInner" style="margin-top:8px;"></div>
        </div>

        <input type="hidden" id="selectedDatesInput">
      </div>

    </div> <!-- END steps-section -->

    <!-- Order Summary -->
    <div class="order-summary">
      <h3 class="summary-title">Your Order</h3>
      <p class="summary-subtitle">
        Subscription Confirmation<br>
        Review your choices and finalize your delivery.
      </p>

      <div id="cityWarning" class="warning" style="display: block;">
        <i class="fas fa-exclamation-triangle"></i> Please select your delivery city.
      </div>

      <div id="subscriptionDetails" class="subscription-details" style="display: none;">
        <h4 id="subTitle">Custom Cow Yogurt Subscription</h4>
        <p id="jarSize">Jar Size: <span id="jarSizeSpan">500g</span></p>
        <p id="planDetails">
          <i class="fas fa-check"></i>
          <span id="monthlyJars"></span>
        </p>
        <p>
          Subscription Duration:
          <select id="monthsSelect">
            <option value="1" selected>1 Months</option>
            <option value="3">3 Months</option>
            <option value="6">6 Months</option>
            <option value="12">12 Months</option>
          </select>
        </p>
      </div>

      <div id="priceBox" class="price-box" style="display:none;">
        Your Subscription Amount: AED 0
      </div>

      <div class="flex-note">
        <i class="fas fa-check-circle"></i> Flexible Subscription: Cancel or modify anytime.
      </div>

      <button class="add-to-cart-btn" id="addToCartBtn">
        <i class="fas fa-shopping-cart"></i> Add to Cart
      </button>
    </div>
  </div> <!-- END subscription-container -->

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <!-- MAIN YOGURT SUBSCRIPTION LOGIC -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      /* --------------------------------------------------
         ELEMENTS
      -------------------------------------------------- */
      const citySelect = document.getElementById('citySelect');
      const yogurtOptions = document.querySelectorAll('.yogurt-option');
      const unitOptions = document.querySelectorAll('.unit-option');
      const monthsSelect = document.getElementById('monthsSelect');
      const qtyDisplay = document.getElementById('qtyDisplay');
      const decrementBtn = document.getElementById('decrementBtn');
      const incrementBtn = document.getElementById('incrementBtn');
      const addToCartBtn = document.getElementById('addToCartBtn');
      const subscriptionDetails = document.getElementById('subscriptionDetails');
      const cityWarning = document.getElementById('cityWarning');
      const priceBox = document.getElementById('priceBox');
      const step4 = document.getElementById('step4');
      const timeSlotsContainer = document.getElementById('timeSlotsContainer');
      const timeSlotsInner = document.getElementById('timeSlotsInner');
      const selectedDatesInput = document.getElementById('selectedDatesInput');

      /* --------------------------------------------------
         STATE
      -------------------------------------------------- */
      let selectedYogurt = "cow";
      let selectedUnit = "";
      let quantity = parseInt(qtyDisplay?.textContent || "4", 10);
      let selectedMonths = 1;
      let lastFetchedUnitPrice = 0;


      /* --------------------------------------------------
         CART STORAGE HELPERS
      -------------------------------------------------- */
      function getCart() {
        return JSON.parse(localStorage.getItem("cartData") || "[]");
      }
      function setCart(cart) {
        localStorage.setItem("cartData", JSON.stringify(cart));
      }
      function updateHeaderBadge() {
        const cart = getCart();
        const badge = document.getElementById("cartBadge");
        if (!badge) return;
        const count = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
        badge.textContent = count;
      }


      /* --------------------------------------------------
         SELECT2 INIT
      -------------------------------------------------- */
      if (window.jQuery && $(citySelect).select2) {
        $(citySelect).select2({
          placeholder: "— Select Your City —",
          allowClear: true,
          width: "100%"
        });
        $(citySelect).on("change", onCityChanged);
      }


      /* --------------------------------------------------
         MONTHS
      -------------------------------------------------- */
      function readMonthsFromLabel() {
        const opt = monthsSelect.options[monthsSelect.selectedIndex];
        const n = parseInt(opt.textContent.trim(), 10);
        return Number.isInteger(n) && n > 0 ? n : 1;
      }
      selectedMonths = readMonthsFromLabel();


      /* --------------------------------------------------
         SET QUANTITY
      -------------------------------------------------- */
      function setQuantity(q) {
        quantity = q;
        qtyDisplay.textContent = q;
        document.getElementById("monthlyJars").textContent = `${q} Jars per Month`;

        limitCalendarDates();
      }
      incrementBtn.addEventListener("click", () => {
        if (quantity < 100) {
          setQuantity(quantity + 1);
          fetchAndUpdatePrice();
          validateForm();
        }
      });
      decrementBtn.addEventListener("click", () => {
        if (quantity > 1) {
          setQuantity(quantity - 1);
          fetchAndUpdatePrice();
          validateForm();
        }
      });


      /* --------------------------------------------------
         SELECT YOGURT TYPE
      -------------------------------------------------- */
      yogurtOptions.forEach(opt => {
        opt.addEventListener("click", function () {
          yogurtOptions.forEach(x => x.classList.remove("selected"));
          this.classList.add("selected");

          selectedYogurt = this.querySelector("input").value;
          updateSummary();
          fetchAndUpdatePrice();
        });
      });


      /* --------------------------------------------------
         SELECT UNIT
      -------------------------------------------------- */
      unitOptions.forEach(opt => {
        opt.addEventListener("click", function () {
          unitOptions.forEach(x => x.classList.remove("selected"));
          this.classList.add("selected");

          selectedUnit = this.querySelector("input").value;
          updateSummary();
          fetchAndUpdatePrice();
        });
      });


      /* --------------------------------------------------
         SELECT MONTHS
      -------------------------------------------------- */
      monthsSelect.addEventListener("change", () => {
        selectedMonths = readMonthsFromLabel();
        fetchAndUpdatePrice();
        validateForm();
      });


      /* --------------------------------------------------
         FETCH PRICE
      -------------------------------------------------- */
      function buildPriceUrl(city, yogurt, unit) {
        const p = new URLSearchParams();
        p.append("city", city);
        p.append("yogurt_type", yogurt);
        p.append("unit", unit);
        return "/get-yogurt-price?" + p.toString();
      }

      function fetchAndUpdatePrice() {
        if (!citySelect.value || !selectedYogurt || !selectedUnit) {
          priceBox.style.display = "none";
          lastFetchedUnitPrice = 0;
          validateForm();
          return;
        }

        priceBox.style.display = "block";
        priceBox.textContent = "Fetching price...";

        fetch(buildPriceUrl(citySelect.value, selectedYogurt, selectedUnit))
          .then(r => r.json())
          .then(data => {
            if (data.success && data.price !== undefined) {
              lastFetchedUnitPrice = Number(data.price);
              const total = lastFetchedUnitPrice * quantity * selectedMonths;
              priceBox.textContent = `Your Subscription Amount: AED ${total.toFixed(2)}`;
            } else {
              lastFetchedUnitPrice = 0;
              priceBox.textContent = "Price not found";
            }
            validateForm();
          })
          .catch(() => {
            lastFetchedUnitPrice = 0;
            priceBox.textContent = "Error fetching price";
            validateForm();
          });
      }


      /* --------------------------------------------------
         SUMMARY UPDATE
      -------------------------------------------------- */
      function updateSummary() {
        if (!citySelect.value) {
          cityWarning.style.display = "block";
          subscriptionDetails.style.display = "none";
          addToCartBtn.disabled = true;
          priceBox.style.display = "none";
          return;
        }

        cityWarning.style.display = "none";
        subscriptionDetails.style.display = "block";
        priceBox.style.display = "block";
        if (step4) step4.style.display = "block";

        document.getElementById("subTitle").textContent =
          `Custom ${selectedYogurt.charAt(0).toUpperCase() + selectedYogurt.slice(1)} Yogurt Subscription`;

        document.getElementById("jarSizeSpan").textContent = selectedUnit || "—";
      }


      /* --------------------------------------------------
         VALIDATION (IMPORTANT FIXED VERSION)
      -------------------------------------------------- */
      function validateForm() {
        let ok = true;

        if (!citySelect.value) ok = false;
        if (!selectedUnit) ok = false;
        if (!(lastFetchedUnitPrice > 0)) ok = false;

        // REQUIRE CALENDAR DATES
        let dates = [];
        try {
          dates = JSON.parse(selectedDatesInput.value || "[]");
        } catch { dates = []; }

        if (!Array.isArray(dates) || dates.length === 0) ok = false;

        // TIME SLOT (IF CITY HAS ANY)
        if (timeSlotsContainer && timeSlotsContainer.style.display !== "none") {
          const t = document.querySelector('input[name="deliveryTimeYogurt"]:checked');
          if (!t) ok = false;
        }

        addToCartBtn.disabled = !ok;
      }


      /* --------------------------------------------------
         CITY CHANGE HANDLER
      -------------------------------------------------- */
      function onCityChanged() {
        updateSummary();
        fetchAndUpdatePrice();
        loadCitySlots(citySelect.value);
        validateForm();
      }

      citySelect.addEventListener("change", onCityChanged);


      /* --------------------------------------------------
         FETCH CITY TIME SLOTS (OPTIONAL)
      -------------------------------------------------- */
      function loadCitySlots(city) {
        if (!timeSlotsContainer) return;

        fetch(`/get-city-slots/${city}`)
          .then(r => r.json())
          .then(slots => {
            timeSlotsInner.innerHTML = "";
            if (!slots.length) {
              timeSlotsContainer.style.display = "none";
              validateForm();
              return;
            }

            timeSlotsContainer.style.display = "block";
            slots.forEach((slot, idx) => {
              const label = document.createElement("label");
              label.className = "time-radio";
              label.innerHTML = `
            <input type="radio" name="deliveryTimeYogurt" value="${slot.id}" ${idx === 0 ? "checked" : ""}>
            <span>${slot.time}</span>
          `;
              timeSlotsInner.appendChild(label);
            });

            validateForm();
          });
      }


      /* --------------------------------------------------
         CALENDAR DATE LIMIT (ENSURE <= QUANTITY)
      -------------------------------------------------- */
      function limitCalendarDates() {
        try {
          let arr = JSON.parse(selectedDatesInput.value || "[]");
          if (Array.isArray(arr) && arr.length > quantity) {
            selectedDatesInput.value = JSON.stringify(arr.slice(0, quantity));
          }
        } catch { }
        validateForm();
      }

      window.limitCalendarDates = limitCalendarDates; // for calendar script


      /* --------------------------------------------------
         ADD TO CART
      -------------------------------------------------- */
      addToCartBtn.addEventListener("click", function (e) {
        e.preventDefault();

        let dates = [];
        try {
          dates = JSON.parse(selectedDatesInput.value || "[]");
        } catch { }

        if (dates.length === 0) {
          alert("Please select at least 1 delivery date.");
          return;
        }

        const timeInput = document.querySelector('input[name="deliveryTimeYogurt"]:checked');

        const total = lastFetchedUnitPrice * quantity * selectedMonths;
        const cartItem = {
          id: "sub_yog_" + Date.now(),
          title: `Custom ${selectedYogurt.charAt(0).toUpperCase() + selectedYogurt.slice(1)} Yogurt Subscription`,
          price: total,
          image: `/Assets/filteration_images/${selectedYogurt}_filteration.png`,
          weight: selectedUnit,
          quantity: 1,
          type: "subscription",
          subscription_type: "yogurt",
          city: citySelect.value,
          yogurt: selectedYogurt,
          unit: selectedUnit,
          months: selectedMonths,
          dates: dates,
          time_slot_id: timeInput ? timeInput.value : null
        };

        const cart = getCart();
        cart.push(cartItem);
        setCart(cart);
        updateHeaderBadge();

        window.location.href = "/cart";
      });


      /* --------------------------------------------------
         INITIAL LOAD
      -------------------------------------------------- */
      updateSummary();
      fetchAndUpdatePrice();
      validateForm();
      updateHeaderBadge();

    });
  </script>
  <!-- CALENDAR LOGIC (FullCalendar + weekday auto-select + qty limit) -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const calendarEl = document.getElementById("calendar");
      const selectedDatesInput = document.getElementById("selectedDatesInput");
      const qtyDisplay = document.getElementById("qtyDisplay");

      if (!calendarEl || !selectedDatesInput || !qtyDisplay) {
        console.warn("Calendar: elements not found, skipping.");
        return;
      }

      let selectedDates = [];

      function getMaxDates() {
        return Math.max(1, parseInt(qtyDisplay.textContent || "4", 10));
      }

      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        selectable: true,
        height: 450,
        dateClick(info) {
          const max = getMaxDates();
          const date = info.dateStr;

          if (selectedDates.includes(date)) {
            selectedDates = selectedDates.filter(d => d !== date);
          } else {
            if (selectedDates.length >= max) {
              alert("You can select up to " + max + " dates.");
              return;
            }
            selectedDates.push(date);
          }
          renderDates();
        }
      });

      calendar.render();

      function renderDates() {
        calendar.removeAllEvents();
        selectedDates.forEach(d => {
          calendar.addEvent({
            title: "Delivery",
            start: d,
            allDay: true,
            backgroundColor: "#62451c",
            borderColor: "#62451c",
            textColor: "white"
          });
        });

        selectedDatesInput.value = JSON.stringify(selectedDates);

        if (typeof window.limitCalendarDates === 'function') {
          window.limitCalendarDates();
        }
      }

      document.querySelectorAll("input[name='calendarWeekday']").forEach(r => {
        r.addEventListener("change", function () {
          const weekday = parseInt(this.value, 10);
          const max = getMaxDates();
          const count = Math.min(4, max);

          selectedDates = [];

          const today = new Date();
          let first = new Date();

          const diff = (weekday - today.getDay() + 7) % 7;
          first.setDate(today.getDate() + diff);

          for (let i = 0; i < count; i++) {
            const d = new Date(first);
            d.setDate(first.getDate() + i * 7);
            selectedDates.push(d.toISOString().split("T")[0]);
          }

          renderDates();
        });
      });

      const observer = new MutationObserver(() => {
        const max = getMaxDates();
        if (selectedDates.length > max) {
          selectedDates = selectedDates.slice(0, max);
          renderDates();
        }
      });

      observer.observe(qtyDisplay, { childList: true });
    });
  </script>

</body>

</html>