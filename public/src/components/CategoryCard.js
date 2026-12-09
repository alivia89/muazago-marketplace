/**
 * category-card.js
 * Reusable Category Card component.
 * Menggunakan class yang sudah ada di style.css Anon
 *
 * renderCategoryCard() -> menghasilkan STRING HTML
 */

export function renderCategoryCard({
  name,
  image,
  amount = "(0)",
  link = "#"
}) {
  return /* html */ `
    <div class="category-item">

      <div class="category-img-box">
        <img
          src="${image}"
          alt="${name}"
          width="30"
        />
      </div>

      <div class="category-content-box">
        <div class="category-content-flex">
          <h3 class="category-item-title">
            ${name}
          </h3>
          <p class="category-item-amount">
            ${amount}
          </p>
        </div>
        <a href="${link}" class="category-btn">
          Show all
        </a>
      </div>

    </div>
  `;
}
