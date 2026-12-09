// src/main-home.js — Beranda (Ainu)
import { renderHeader, initHeader } from "./components/Header.js";
import { renderMobileMenu, initMobileMenu } from "./components/MobileMenu.js";
import { renderNewsletterModal, initNewsletterModal } from "./components/NewsletterModal.js";
import { renderToast, initToast } from "./components/Toast.js";
import { renderFooter } from "./components/Footer.js";
import { renderCategoryCard } from "./components/CategoryCard.js";
import { renderSectionTitle } from "./components/SectionTitle.js";
import { renderCtaBanner } from "./components/CtaBanner.js";
import { renderTestimonialCard } from "./components/TestimonialCard.js";
import { renderServiceItem } from "./components/ServiceItem.js";
import { renderBlogCard } from "./components/BlogCard.js";
// New Products (grid card besar) pakai ProductCard.js punya Dyah:
import { renderProductCard } from "./components/ProductCard.js";
// Sidebar Best Sellers, New Arrivals/Trending/Top Rated (list minimal), dan
// Deal of the Day dirender lokal di file ini (khas Beranda, lihat README),
// tapi tetap reuse PriceBox.js & RatingStars.js biar konsisten sama card lain.
import { renderPriceBox } from "./components/PriceBox.js";
import { renderRatingStars } from "./components/RatingStars.js";

// ---------- data ----------

const categories = [
  { name: "Dress & frock", amount: "(53)", image: "./assets/images/icons/dress.svg" },
  { name: "Winter wear", amount: "(58)", image: "./assets/images/icons/coat.svg" },
  { name: "Glasses & lens", amount: "(68)", image: "./assets/images/icons/glasses.svg" },
  { name: "Shorts & Jeans", amount: "(84)", image: "./assets/images/icons/shorts.svg" },
  { name: "T-shirts", amount: "(35)", image: "./assets/images/icons/tee.svg" },
  { name: "Jacket", amount: "(16)", image: "./assets/images/icons/jacket.svg" },
  { name: "Watch", amount: "(27)", image: "./assets/images/icons/watch.svg" },
  { name: "Hat & caps", amount: "(39)", image: "./assets/images/icons/hat.svg" },
];

// ---- Sidebar: Category (accordion) ----
const sidebarCategories = [
  {
    name: "Clothes",
    icon: "./assets/images/icons/dress.svg",
    submenu: ["Shirt", "Short & Jeans", "Jacket", "Dress & Frock"],
  },
  {
    name: "Footwear",
    icon: "./assets/images/icons/shoes.svg",
    submenu: ["Sports", "Formal", "Casual", "Safety Shoes"],
  },
  {
    name: "Jewelry",
    icon: "./assets/images/icons/jewelry.svg",
    submenu: ["Earrings", "Couple Rings", "Necklace"],
  },
  {
    name: "Perfume",
    icon: "./assets/images/icons/perfume.svg",
    submenu: ["Men's", "Women's", "Deodorant"],
  },
  {
    name: "Cosmetics",
    icon: "./assets/images/icons/cosmetics.svg",
    submenu: ["Shampoo", "Sunscreen", "Body Wash", "Makeup Kit"],
  },
  {
    name: "Glasses",
    icon: "./assets/images/icons/glasses.svg",
    submenu: ["Sunglasses", "Lenses"],
  },
  {
    name: "Bags",
    icon: "./assets/images/icons/bag.svg",
    submenu: ["Shopping Bag", "Gym Backpack", "Purse", "Wallet"],
  },
];

// ---- Sidebar: Best Sellers ----
const bestSellers = [
  { name: "Baby Fabric Shoes", image: "./assets/images/products/1.jpg", price: "$4.00", oldPrice: "$5.00", rating: 5 },
  { name: "Men's Hoodies T-Shirt", image: "./assets/images/products/2.jpg", price: "$7.00", oldPrice: "$17.00", rating: 4 },
  { name: "Girls T-Shirt", image: "./assets/images/products/3.jpg", price: "$3.00", oldPrice: "$5.00", rating: 4 },
  { name: "Woolen Hat For Men", image: "./assets/images/products/4.jpg", price: "$12.00", oldPrice: "$15.00", rating: 5 },
];

// ---- New Arrivals / Trending / Top Rated (list minimal, bukan ProductCard) ----
const newArrivalsMinimal = [
  { name: "Relaxed Short Full Sleeve T-Shirt", category: "Clothes", image: "./assets/images/products/clothes-1.jpg", price: "$45.00", oldPrice: "$12.00" },
  { name: "Girls Pink Embro Design Top", category: "Clothes", image: "./assets/images/products/clothes-2.jpg", price: "$61.00", oldPrice: "$9.00" },
  { name: "Black Floral Wrap Midi Skirt", category: "Clothes", image: "./assets/images/products/clothes-3.jpg", price: "$76.00", oldPrice: "$25.00" },
  { name: "Pure Garment Dyed Cotton Shirt", category: "Mens Fashion", image: "./assets/images/products/shirt-1.jpg", price: "$68.00", oldPrice: "$31.00" },
];

const trending = [
  { name: "Running & Trekking Shoes - White", category: "Sports", image: "./assets/images/products/sports-1.jpg", price: "$49.00", oldPrice: "$15.00" },
  { name: "Trekking & Running Shoes - Black", category: "Sports", image: "./assets/images/products/sports-2.jpg", price: "$78.00", oldPrice: "$36.00" },
  { name: "Womens Party Wear Shoes", category: "Party Wear", image: "./assets/images/products/party-wear-1.jpg", price: "$94.00", oldPrice: "$42.00" },
  { name: "Sports Claw Women's Shoes", category: "Sports", image: "./assets/images/products/sports-3.jpg", price: "$54.00", oldPrice: "$65.00" },
];

const topRated = [
  { name: "Pocket Watch Leather Pouch", category: "Watches", image: "./assets/images/products/watch-3.jpg", price: "$50.00", oldPrice: "$34.00" },
  { name: "Silver Deer Heart Necklace", category: "Jewellery", image: "./assets/images/products/jewellery-3.jpg", price: "$84.00", oldPrice: "$30.00" },
  { name: "Titan 100 Ml Womens Perfume", category: "Perfume", image: "./assets/images/products/perfume.jpg", price: "$42.00", oldPrice: "$10.00" },
  { name: "Men's Leather Reversible Belt", category: "Belt", image: "./assets/images/products/belt.jpg", price: "$24.00", oldPrice: "$10.00" },
];

// ---- Deal of the Day ----
const dealOfDay = {
  name: "Shampoo, Conditioner & Facewash Packs",
  image: "./assets/images/products/shampoo.jpg",
  desc: "Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor dolor sit amet consectetur Lorem ipsum dolor",
  price: "$150.00",
  oldPrice: "$200.00",
  rating: 3,
  sold: 20,
  available: 40,
  // deadline countdown-nya dihitung otomatis 360 hari dari sekarang
  endDate: new Date(Date.now() + 360 * 24 * 60 * 60 * 1000 + 24 * 60 * 60 * 1000),
};

const newProducts = [
  { name: "Mens Winter Leathers Jackets", category: "jacket", image: "./assets/images/products/jacket-1.jpg", hoverImage: "./assets/images/products/jacket-2.jpg", price: "$32.00", oldPrice: "$45.00", rating: 3 },
  { name: "Smart Watche Vital Plus", category: "watches", image: "./assets/images/products/watch-1.jpg", hoverImage: "./assets/images/products/watch-2.jpg", price: "$100.00", oldPrice: "$120.00", rating: 2 },
  { name: "Trekking & Running Shoes - Black", category: "sports", image: "./assets/images/products/sports-2.jpg", hoverImage: "./assets/images/products/sports-4.jpg", price: "$58.00", oldPrice: "$64.00", rating: 4 },
  { name: "Men's Leather Reversible Belt", category: "belt", image: "./assets/images/products/belt.jpg", hoverImage: "./assets/images/products/belt.jpg", price: "$24.00", oldPrice: "$10.00", rating: 4 },
];

const testimonial = {
  image: "./assets/images/testimonial-1.jpg",
  name: "Alan Doe",
  title: "CEO & Founder Invision",
  quote: "Lorem ipsum dolor sit amet consectetur Lorem ipsum dolor dolor sit amet consectetur Lorem ipsum dolor.",
};

const services = [
  { icon: "boat-outline", title: "Worldwide Delivery", desc: "For Order Over $100" },
  { icon: "rocket-outline", title: "Next Day Delivery", desc: "UK Orders Only" },
  { icon: "call-outline", title: "Best Online Support", desc: "Hours: 8AM - 11PM" },
  { icon: "arrow-undo-outline", title: "Return Policy", desc: "Easy & Free Return" },
  { icon: "ticket-outline", title: "30% Money Back", desc: "For Order Over $100" },
];

const blogPosts = [
  { image: "./assets/images/blog-1.jpg", alt: "Clothes Retail KPIs 2021 Guide", category: "Fashion", title: "Clothes Retail KPIs 2021 Guide for Clothes Executives.", href: "blog-detail.html", author: "Mr Admin", date: "Apr 06, 2022", dateISO: "2022-04-06" },
  { image: "./assets/images/blog-2.jpg", alt: "Curbside fashion Trends", category: "Clothes", title: "Curbside fashion Trends: How to Win the Pickup Battle.", href: "blog-detail.html", author: "Mr Robin", date: "Jan 18, 2022", dateISO: "2022-01-18" },
  { image: "./assets/images/blog-3.jpg", alt: "EBT vendors", category: "Shoes", title: "EBT vendors: Claim Your Share of SNAP Online Revenue.", href: "blog-detail.html", author: "Mr Selsa", date: "Feb 10, 2022", dateISO: "2022-02-10" },
  { image: "./assets/images/blog-4.jpg", alt: "Curbside fashion Trends 2", category: "Electronics", title: "Curbside fashion Trends: How to Win the Pickup Battle.", href: "blog-detail.html", author: "Mr Pawar", date: "Mar 15, 2022", dateISO: "2022-03-15" },
];

// ---------- local render helpers (khas Beranda, gak jadi component reusable) ----------

function renderSidebarCategoryItem(cat, index) {
  const isFirst = index === 0;

  return /* html */ `
    <li>
      <button class="sidebar-accordion-menu ${isFirst ? "active" : ""}" data-sidebar-accordion-btn>
        <div class="menu-title-flex">
          <img src="${cat.icon}" width="20" height="20" alt="${cat.name}" />
          <p class="menu-title">${cat.name}</p>
        </div>
        <ion-icon name="add-outline" class="add-icon"></ion-icon>
        <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
      </button>

      <ul class="sidebar-submenu-category-list ${isFirst ? "active" : ""}" data-sidebar-accordion>
        ${cat.submenu
          .map((item) => `<li><a href="#" class="sidebar-submenu-title"><p class="product-name">${item}</p></a></li>`)
          .join("")}
      </ul>
    </li>
  `;
}

function renderBestSellerItem(item) {
  return /* html */ `
    <a href="#" class="showcase">
      <img src="${item.image}" width="64" height="64" alt="${item.name}" class="showcase-img" />
      <div class="showcase-content">
        <p class="showcase-title">${item.name}</p>
        ${renderRatingStars(item.rating)}
        ${renderPriceBox({ price: item.price, oldPrice: item.oldPrice })}
      </div>
    </a>
  `;
}

function renderMinimalShowcase(item) {
  return /* html */ `
    <a href="#" class="showcase">
      <img src="${item.image}" width="64" height="64" alt="${item.name}" class="showcase-img" />
      <div class="showcase-content">
        <p class="showcase-title">${item.name}</p>
        <span class="showcase-category">${item.category}</span>
        ${renderPriceBox({ price: item.price, oldPrice: item.oldPrice })}
      </div>
    </a>
  `;
}

function renderDealOfDay(deal) {
  const percentSold = Math.round((deal.sold / deal.available) * 100);

  return /* html */ `
    <div class="showcase">
      <img src="${deal.image}" width="380" alt="${deal.name}" class="showcase-img" />

      <div class="showcase-content">
        ${renderRatingStars(deal.rating)}

        <h3 class="showcase-title">${deal.name}</h3>
        <p class="showcase-desc">${deal.desc}</p>

        ${renderPriceBox({ price: deal.price, oldPrice: deal.oldPrice })}

        <button class="add-cart-btn">Add To Cart</button>

        <div class="showcase-status">
          <div class="wrapper">
            <p>Already Sold: <b>${deal.sold}</b></p>
            <p>Available: <b>${deal.available}</b></p>
          </div>
          <div class="showcase-status-bar" style="--sold-percent: ${percentSold}%"></div>
        </div>

        <p class="countdown-desc">Hurry Up! Offers Ends In:</p>

        <div class="countdown" id="deal-countdown">
          <div class="countdown-content">
            <p class="display-number" data-countdown-days>00</p>
            <p class="display-text">Days</p>
          </div>
          <div class="countdown-content">
            <p class="display-number" data-countdown-hours>00</p>
            <p class="display-text">Hours</p>
          </div>
          <div class="countdown-content">
            <p class="display-number" data-countdown-minutes>00</p>
            <p class="display-text">Min</p>
          </div>
          <div class="countdown-content">
            <p class="display-number" data-countdown-seconds>00</p>
            <p class="display-text">Sec</p>
          </div>
        </div>
      </div>
    </div>
  `;
}

function initSidebarAccordion() {
  document.querySelectorAll("[data-sidebar-accordion-btn]").forEach((btn) => {
    btn.addEventListener("click", () => {
      btn.classList.toggle("active");
      btn.nextElementSibling.classList.toggle("active");
    });
  });
}

function initDealCountdown(targetDate) {
  const countdownEl = document.querySelector("#deal-countdown");
  if (!countdownEl) return;

  const daysEl = countdownEl.querySelector("[data-countdown-days]");
  const hoursEl = countdownEl.querySelector("[data-countdown-hours]");
  const minutesEl = countdownEl.querySelector("[data-countdown-minutes]");
  const secondsEl = countdownEl.querySelector("[data-countdown-seconds]");

  function tick() {
    const diff = Math.max(0, targetDate.getTime() - Date.now());

    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((diff / (1000 * 60)) % 60);
    const seconds = Math.floor((diff / 1000) % 60);

    daysEl.textContent = String(days).padStart(2, "0");
    hoursEl.textContent = String(hours).padStart(2, "0");
    minutesEl.textContent = String(minutes).padStart(2, "0");
    secondsEl.textContent = String(seconds).padStart(2, "0");

    if (diff <= 0) clearInterval(intervalId);
  }

  tick();
  const intervalId = setInterval(tick, 1000);
}

// ---------- render ----------

document.querySelector("#header-placeholder").innerHTML = renderHeader("home");
document.querySelector("#mobile-menu-placeholder").innerHTML = renderMobileMenu();
document.querySelector("#modal-placeholder").innerHTML = renderNewsletterModal();
document.querySelector("#toast-placeholder").innerHTML = renderToast({
  image: "./assets/images/products/jewellery-1.jpg",
  title: "Rose Gold Earrings",
});

initHeader();
initMobileMenu();
initNewsletterModal();
initToast();

document.querySelector("#category-list").innerHTML = categories.map(renderCategoryCard).join("");

// ---- Sidebar: Category accordion ----
document.querySelector("#sidebar-category-list").innerHTML = sidebarCategories
  .map(renderSidebarCategoryItem)
  .join("");
initSidebarAccordion();

// ---- Sidebar: Best Sellers ----
document.querySelector("#sidebar-bestsellers").innerHTML = /* html */ `
  <h3 class="showcase-heading">Best Sellers</h3>
  ${bestSellers.map(renderBestSellerItem).join("")}
`;

// ---- New Arrivals / Trending / Top Rated ----
document.querySelector("#minimal-new-arrivals").innerHTML = newArrivalsMinimal.map(renderMinimalShowcase).join("");
document.querySelector("#minimal-trending").innerHTML = trending.map(renderMinimalShowcase).join("");
document.querySelector("#minimal-top-rated").innerHTML = topRated.map(renderMinimalShowcase).join("");

// ---- Deal of the Day ----
document.querySelector("#deal-of-day-placeholder").innerHTML = renderDealOfDay(dealOfDay);
initDealCountdown(dealOfDay.endDate);

document.querySelector("#new-products-title").innerHTML = renderSectionTitle("New Products");
document.querySelector("#new-products-grid").innerHTML = newProducts.map(renderProductCard).join("");

document.querySelector("#cta-banner-placeholder").outerHTML = renderCtaBanner({
  image: "./assets/images/cta-banner.jpg",
  discount: "25% Discount",
  title: "Summer Collection",
  text: "Starting @ $10",
});

document.querySelector("#testimonial-title").innerHTML = renderSectionTitle("testimonial");
document.querySelector("#testimonial-placeholder").innerHTML = renderTestimonialCard(testimonial);

document.querySelector("#services-title").innerHTML = renderSectionTitle("Our Services");
document.querySelector("#services-list").innerHTML = services.map(renderServiceItem).join("");

document.querySelector("#blog-list").innerHTML = blogPosts.map(renderBlogCard).join("");

document.querySelector("#footer-placeholder").innerHTML = renderFooter();