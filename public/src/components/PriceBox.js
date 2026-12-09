/**
 * PriceBox.js
 * Reusable price box component.
 *
 * renderPriceBox() -> menghasilkan STRING HTML
 */

export function renderPriceBox({ price, oldPrice = "" }) {
  return /* html */ `
    <div class="price-box">
      <p class="price">${price}</p>

      ${
        oldPrice
          ? `<del>${oldPrice}</del>`
          : ""
      }
    </div>
  `;
}
