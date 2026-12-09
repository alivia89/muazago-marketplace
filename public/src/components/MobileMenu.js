/**
 * MobileMenu.js
 * Panel menu yang slide-in dari kiri pas tombol menu di mobile-bottom-navigation
 * (ada di Header.js) diklik. Dipasang TERPISAH dari Header, tapi listen ke
 * tombol-tombol yang ada di Header (data-mobile-menu-open-btn).
 *
 * Cara pakai (di main-xxx.js):
 *   import { renderHeader, initHeader } from "./components/Header.js";
 *   import { renderMobileMenu, initMobileMenu } from "./components/MobileMenu.js";
 *
 *   document.querySelector("#header-placeholder").innerHTML = renderHeader("home");
 *   document.querySelector("#mobile-menu-placeholder").innerHTML = renderMobileMenu();
 *   initHeader();
 *   initMobileMenu();   // panggil SETELAH Header di-render, karena tombolnya ada di Header
 */

export function renderMobileMenu() {
  return /* html */ `
    <div class="overlay" data-overlay></div>

    <nav class="mobile-navigation-menu has-scrollbar" data-mobile-menu>
      <div class="menu-top">
        <h2 class="menu-title">Menu</h2>
        <button class="menu-close-btn" data-mobile-menu-close-btn>
          <ion-icon name="close-outline"></ion-icon>
        </button>
      </div>

      <ul class="mobile-menu-category-list">
        <li class="menu-category"><a href="index.html" class="menu-title">Home</a></li>

        <li class="menu-category">
          <button class="accordion-menu" data-accordion-btn>
            <p class="menu-title">Men's</p>
            <div>
              <ion-icon name="add-outline" class="add-icon"></ion-icon>
              <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
            </div>
          </button>
          <ul class="submenu-category-list" data-accordion>
            <li class="submenu-category"><a href="#" class="submenu-title">Shirt</a></li>
            <li class="submenu-category"><a href="#" class="submenu-title">Shorts &amp; Jeans</a></li>
          </ul>
        </li>
      </ul>

      <div class="menu-bottom">
        <ul class="menu-social-container">
          <li><a href="#" class="social-link"><ion-icon name="logo-facebook"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-instagram"></ion-icon></a></li>
        </ul>
      </div>
    </nav>
  `;
}

export function initMobileMenu() {
  const openBtns = document.querySelectorAll("[data-mobile-menu-open-btn]");
  const menu = document.querySelector("[data-mobile-menu]");
  const closeBtn = document.querySelector("[data-mobile-menu-close-btn]");
  const overlay = document.querySelector("[data-overlay]");

  const closeMenu = () => {
    menu.classList.remove("active");
    overlay.classList.remove("active");
  };

  openBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      menu.classList.add("active");
      overlay.classList.add("active");
    });
  });

  closeBtn?.addEventListener("click", closeMenu);
  overlay?.addEventListener("click", closeMenu);

  // accordion submenu (Men's, Women's, dst)
  const accordionBtns = document.querySelectorAll("[data-accordion-btn]");
  accordionBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      btn.classList.toggle("active");
      btn.nextElementSibling.classList.toggle("active");
    });
  });
}
