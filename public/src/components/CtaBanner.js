/**
 * CtaBanner.js
 * Banner promo besar yang ada di Beranda ("25% Discount - Summer Collection").
 * Datanya bisa beda tiap dipanggil (misal buat Hot Offers punya Zaneta juga bisa reuse).
 */

export function renderCtaBanner({
  image = "./assets/images/cta-banner.jpg",
  discount = "25% Discount",
  title = "Summer Collection",
  text = "Starting @ $10",
  href = "#",
} = {}) {
  return /* html */ `
    <div class="cta-container">
      <img src="${image}" class="cta-banner" alt="${title}" />

      <a href="${href}" class="cta-content">
        <p class="discount">${discount}</p>
        <h2 class="cta-title">${title}</h2>
        <p class="cta-text">${text}</p>
        <button class="cta-btn">shop now</button>
      </a>
    </div>
  `;
}
