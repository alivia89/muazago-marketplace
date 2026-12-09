/**
 * Header.js
 * Reusable Header component (topbar + logo/search/actions + navbar + mobile menu).
 *
 * PATTERN buat semua component lain (Footer.js, ProductCard.js, dst):
 * 1. Function render...() -> return STRING html (pakai template literal)
 * 2. Function init...()   -> pasang semua event listener SETELAH html-nya
 *                            beneran nempel di DOM (innerHTML doang belum cukup)
 * 3. Di halaman (main.js), tinggal:
 *      import { renderHeader, initHeader } from "./components/Header.js";
 *      document.querySelector("#header-placeholder").innerHTML = renderHeader("home");
 *      initHeader();
 *
 * activePage dipakai buat kasih class "active" ke menu yang lagi dibuka,
 * misal renderHeader("checkout") -> menu "Checkout" (kalau ada) auto ke-highlight.
 */

export function renderHeader(activePage = "home") {
  const isActive = (page) => (page === activePage ? "active" : "");

  return /* html */ `
    <header>
      <div class="header-top">
        <div class="container">
          <ul class="header-social-container">
            <li><a href="#" class="social-link"><ion-icon name="logo-facebook"></ion-icon></a></li>
            <li><a href="#" class="social-link"><ion-icon name="logo-twitter"></ion-icon></a></li>
            <li><a href="#" class="social-link"><ion-icon name="logo-instagram"></ion-icon></a></li>
            <li><a href="#" class="social-link"><ion-icon name="logo-linkedin"></ion-icon></a></li>
          </ul>

          <div class="header-alert-news">
            <p><b>Free Shipping</b> This Week Order Over - $55</p>
          </div>

          <div class="header-top-actions">
            <select name="currency">
              <option value="usd">USD &dollar;</option>
              <option value="eur">EUR &euro;</option>
            </select>
            <select name="language">
              <option value="en-us">English</option>
              <option value="es-ES">Espa&ntilde;ol</option>
              <option value="fr">Fran&ccedil;ais</option>
            </select>
          </div>
        </div>
      </div>

      <div class="header-main">
        <div class="container">
          <a href="index.html" class="header-logo">
            <img src="./assets/images/logo/logo.svg" width="120" height="36" alt="Anon's logo" />
          </a>

          <div class="header-search-container">
            <input type="search" name="search" class="search-field" placeholder="Enter your product name ..." />
            <button class="search-btn"><ion-icon name="search-outline"></ion-icon></button>
          </div>

          <div class="header-user-actions">
            <a href="dashboard.html" class="action-btn">
              <ion-icon name="person-outline"></ion-icon>
            </a>
            <a href="dashboard.html?tab=likes" class="action-btn">
              <ion-icon name="heart-outline"></ion-icon>
              <span class="count">0</span>
            </a>
            <a href="cart.html" class="action-btn">
              <ion-icon name="bag-handle-outline"></ion-icon>
              <span class="count">0</span>
            </a>

            <div class="sell-now-container" id="sell-now-container">
              <button
                type="button"
                class="sell-now-btn"
                id="sell-now-btn"
              >
                Sell now
              </button>
          </div>
        </div>
      </div>

      <nav class="desktop-navigation-menu">
        <div class="container">
          <ul class="desktop-menu-category-list">
            <li class="menu-category">
              <a href="index.html" class="menu-title ${isActive("home")}">Home</a>
            </li>

            <li class="menu-category">
              <a href="category.html" class="menu-title ${isActive("category")}">Categories</a>
              <div class="dropdown-panel">
                <ul class="dropdown-panel-list">
                  <li class="menu-title"><a href="category.html?cat=electronics">Electronics</a></li>
                  <li class="panel-list-item"><a href="#">Desktop</a></li>
                  <li class="panel-list-item"><a href="#">Laptop</a></li>
                  <li class="panel-list-item"><a href="#">Camera</a></li>
                  <li class="panel-list-item"><a href="#">Tablet</a></li>
                  <li class="panel-list-item"><a href="#">Headphone</a></li>
                  <li class="panel-list-item">
                    <a href="category.html?cat=electronics&sub=headphone">
                      <img src="./assets/images/electronics-banner-1.jpg" width="200" height="200" alt="Headphone Collection, flat 30% off" />
                    </a>
                  </li>
                </ul>

                <ul class="dropdown-panel-list">
                  <li class="menu-title"><a href="category.html?cat=mens">Men's</a></li>
                  <li class="panel-list-item"><a href="#">Formal</a></li>
                  <li class="panel-list-item"><a href="#">Casual</a></li>
                  <li class="panel-list-item"><a href="#">Sports</a></li>
                  <li class="panel-list-item"><a href="#">Jacket</a></li>
                  <li class="panel-list-item"><a href="#">Sunglasses</a></li>
                  <li class="panel-list-item">
                    <a href="category.html?cat=mens">
                      <img src="./assets/images/mens-banner.jpg" width="200" height="200" alt="Men's Fashion, flat 19% off" />
                    </a>
                  </li>
                </ul>

                <ul class="dropdown-panel-list">
                  <li class="menu-title"><a href="category.html?cat=womens">Women's</a></li>
                  <li class="panel-list-item"><a href="#">Formal</a></li>
                  <li class="panel-list-item"><a href="#">Casual</a></li>
                  <li class="panel-list-item"><a href="#">Perfume</a></li>
                  <li class="panel-list-item"><a href="#">Cosmetics</a></li>
                  <li class="panel-list-item"><a href="#">Bags</a></li>
                  <li class="panel-list-item">
                    <a href="category.html?cat=womens">
                      <img src="./assets/images/womens-banner.jpg" width="200" height="200" alt="Women's Fashion, flat 35% off" />
                    </a>
                  </li>
                </ul>

                <ul class="dropdown-panel-list">
                  <li class="menu-title"><a href="category.html?cat=electronics&sub=accessories">Electronics</a></li>
                  <li class="panel-list-item"><a href="#">Smart Watch</a></li>
                  <li class="panel-list-item"><a href="#">Smart TV</a></li>
                  <li class="panel-list-item"><a href="#">Keyboard</a></li>
                  <li class="panel-list-item"><a href="#">Mouse</a></li>
                  <li class="panel-list-item"><a href="#">Microphone</a></li>
                  <li class="panel-list-item">
                    <a href="category.html?cat=electronics&sub=mouse">
                      <img src="./assets/images/electronics-banner-2.jpg" width="200" height="200" alt="Mouse Collection, flat 50% off" />
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="menu-category">
              <a href="category.html?cat=mens" class="menu-title">Men's</a>
              <ul class="dropdown-list">
                <li class="dropdown-item"><a href="#">Shirt</a></li>
                <li class="dropdown-item"><a href="#">Shorts &amp; Jeans</a></li>
                <li class="dropdown-item"><a href="#">Safety Shoes</a></li>
                <li class="dropdown-item"><a href="#">Wallet</a></li>
              </ul>
            </li>

            <li class="menu-category">
              <a href="category.html?cat=womens" class="menu-title">Women's</a>
              <ul class="dropdown-list">
                <li class="dropdown-item"><a href="#">Dress &amp; Frock</a></li>
                <li class="dropdown-item"><a href="#">Earrings</a></li>
                <li class="dropdown-item"><a href="#">Necklace</a></li>
                <li class="dropdown-item"><a href="#">Makeup Kit</a></li>
              </ul>
            </li>

            <li class="menu-category">
              <a href="category.html?cat=jewelry" class="menu-title">Jewelry</a>
              <ul class="dropdown-list">
                <li class="dropdown-item"><a href="#">Earrings</a></li>
                <li class="dropdown-item"><a href="#">Couple Rings</a></li>
                <li class="dropdown-item"><a href="#">Necklace</a></li>
                <li class="dropdown-item"><a href="#">Bracelets</a></li>
              </ul>
            </li>

            <li class="menu-category">
              <a href="category.html?cat=perfume" class="menu-title">Perfume</a>
              <ul class="dropdown-list">
                <li class="dropdown-item"><a href="#">Clothes Perfume</a></li>
                <li class="dropdown-item"><a href="#">Deodorant</a></li>
                <li class="dropdown-item"><a href="#">Flower Fragrance</a></li>
                <li class="dropdown-item"><a href="#">Air Freshener</a></li>
              </ul>
            </li>

            <li class="menu-category"><a href="blog.html" class="menu-title ${isActive("blog")}">Blog</a></li>
            <li class="menu-category"><a href="#" class="menu-title">Hot Offers</a></li>
          </ul>
        </div>
      </nav>

      <div class="mobile-bottom-navigation">
        <button class="action-btn" data-mobile-menu-open-btn>
          <ion-icon name="menu-outline"></ion-icon>
        </button>

        <a href="cart.html" class="action-btn">
          <ion-icon name="bag-handle-outline"></ion-icon>
          <span class="count">0</span>
        </a>

        <a href="index.html" class="action-btn">
          <ion-icon name="home-outline"></ion-icon>
        </a>

        <button class="action-btn">
          <ion-icon name="heart-outline"></ion-icon>
          <span class="count">0</span>
        </button>

        <button class="action-btn" data-mobile-menu-open-btn>
          <ion-icon name="grid-outline"></ion-icon>
        </button>

      </div>

      <div
        class="sell-store-modal"
        id="sell-store-modal"
      >
        <div class="sell-store-overlay" id="sell-store-overlay"></div>

        <div class="sell-store-content">

          <button
            type="button"
            class="sell-store-close"
            id="sell-store-close"
          >
            <ion-icon name="close-outline"></ion-icon>
          </button>

          <h2>Create Your Store</h2>

          <p>
            Create your store and start selling your products.
          </p>

          <form id="sell-store-form">

            <div class="sell-store-field">
              <label for="store-name">
                Store Name
              </label>

              <input
                type="text"
                id="store-name"
                name="store-name"
                placeholder="Enter your store name"
                required
              >
            </div>

            <div class="sell-store-field">
              <label for="store-username">
                Store Username
              </label>

              <input
                type="text"
                id="store-username"
                name="store-username"
                placeholder="@yourstorename"
                required
              >
            </div>

            <button
              type="submit"
              class="sell-store-submit"
            >
              Create Store
            </button>

          </form>

        </div>
      </div>

      <!-- Panel menu mobile-nya sendiri ada di MobileMenu.js, dirender terpisah -->
    </header>
  `;
}

/**
 * initHeader()
 * Pasang semua interaksi header: buka/tutup mobile menu, accordion submenu.
 * WAJIB dipanggil setelah renderHeader() di-inject ke DOM.
 */
export function initHeader() {

  // ========================================
  // SEARCH
  // ========================================

  const searchInput =
    document.querySelector(".search-field");

  const searchButton =
    document.querySelector(".search-btn");


  if (searchInput && searchButton) {

    function searchProduct() {

      const keyword =
        searchInput.value.trim();


      if (keyword === "") {
        return;
      }


      window.location.href =
        `./search-results.html?q=${encodeURIComponent(keyword)}`;

    }


    searchButton.addEventListener(
      "click",
      searchProduct
    );


    searchInput.addEventListener(
      "keydown",
      function (event) {

        if (event.key === "Enter") {

          searchProduct();

        }

      }
    );

  }


  // ========================================
  // WISHLIST
  // ========================================

  const WISHLIST_KEY =
    "anon-wishlist";


  function getWishlist() {

    try {

      return JSON.parse(
        localStorage.getItem(
          WISHLIST_KEY
        ) || "[]"
      );

    } catch {

      return [];

    }

  }


  function updateWishlistCount() {

    const wishlist =
      getWishlist();


    const wishlistButtons =
      document.querySelectorAll(
        ".header-user-actions .action-btn"
      );


    // Tombol heart adalah tombol ke-2
    // setelah tombol profile.

    const wishlistButton =
      wishlistButtons[1];


    if (!wishlistButton) {
      return;
    }


    const count =
      wishlistButton.querySelector(
        ".count"
      );


    if (count) {

      count.textContent =
        wishlist.length;

    }

  }


  // Jalankan pertama kali
  // saat Header selesai dibuat.

  updateWishlistCount();


  // Update kalau wishlist berubah
  // dari Product Detail.

  window.addEventListener(
    "wishlist:updated",
    updateWishlistCount
  );

// ========================================
// SELL NOW
// ========================================

const sellNowButton = document.querySelector("#sell-now-btn");
const sellStoreModal = document.querySelector("#sell-store-modal");
const sellStoreClose = document.querySelector("#sell-store-close");
const sellStoreOverlay = document.querySelector("#sell-store-overlay");
const sellStoreForm = document.querySelector("#sell-store-form");
const sellNowContainer = document.querySelector("#sell-now-container");

function getStoreKey() {
  const user = JSON.parse(
    localStorage.getItem("loggedInUser") || "null"
  );

  if (!user) return null;

  const username =
    user.username ||
    user.fullName.toLowerCase().replace(/\s+/g, "");

  return `anon-store-${username}`;
}

function getStore() {
  try {
    const storeKey = getStoreKey();

    if (!storeKey) return null;

    return JSON.parse(
      localStorage.getItem(storeKey) || "null"
    );
  } catch {
    return null;
  }
}

function updateSellNow() {
  const store = getStore();

  if (!sellNowContainer) return;

  sellNowContainer.style.display = store ? "none" : "block";
}

function openSellStoreModal() {
  if (!sellStoreModal) return;
  sellStoreModal.classList.add("active");
}

function closeSellStoreModal() {
  if (!sellStoreModal) return;
  sellStoreModal.classList.remove("active");
}

if (sellNowButton) {
  sellNowButton.addEventListener("click", openSellStoreModal);
}

if (sellStoreClose) {
  sellStoreClose.addEventListener("click", closeSellStoreModal);
}

if (sellStoreOverlay) {
  sellStoreOverlay.addEventListener("click", closeSellStoreModal);
}

if (sellStoreForm) {
  sellStoreForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const storeName = document.querySelector("#store-name").value.trim();
    let storeUsername = document.querySelector("#store-username").value.trim();

    if (!storeName || !storeUsername) return;

    if (!storeUsername.startsWith("@")) {
      storeUsername = `@${storeUsername}`;
    }

    const user = JSON.parse(
      localStorage.getItem("loggedInUser") || "null"
    );

    if (!user) return;

    let ownerUsername =
      user.username ||
      user.fullName.toLowerCase().replace(/\s+/g, "");

    if (!ownerUsername.startsWith("@")) {
      ownerUsername = `@${ownerUsername}`;
    }

    const store = {
      storeName,
      storeUsername,
      ownerUsername
    };

    const storeKey = getStoreKey();

    if (!storeKey) return;

    localStorage.setItem(
      storeKey,
      JSON.stringify(store)
    );
    
    closeSellStoreModal();
    sellStoreForm.reset();
    updateSellNow();

    window.location.href = "./dashboard.html";
  });
}

updateSellNow();
}