/**
 * ProductCard.js
 * Reusable Product Card component.
 *
 * renderProductCard() -> menghasilkan STRING HTML
 */

import { renderBadge } from "./Badge.js";
import { renderRatingStars } from "./RatingStars.js";
import { renderPriceBox } from "./PriceBox.js";

export function renderProductCard({
  id,
  name,
  category,
  image,
  hoverImage,
  price,
  oldPrice = "",
  rating = 0,
  badge = ""
}) {
  return /* html */ `
    <article class="showcase" data-product-id="${id}">

      <div class="showcase-banner">

        <a href="./product-detail.html?id=${id}">
          <img
            src="${image}"
            alt="${name}"
            class="product-img default"
          />

          <img
            src="${hoverImage}"
            alt="${name}"
            class="product-img hover"
          />
        </a>

        ${badge ? renderBadge(badge) : ""}

        <div class="showcase-actions">

          <button class="btn-action" type="button">
            <ion-icon name="heart-outline"></ion-icon>
          </button>

          <button class="btn-action" type="button">
            <ion-icon name="eye-outline"></ion-icon>
          </button>

          <button class="btn-action" type="button">
            <ion-icon name="repeat-outline"></ion-icon>
          </button>

          <button class="btn-action" type="button">
            <ion-icon name="bag-add-outline"></ion-icon>
          </button>

        </div>

      </div>

      <div class="showcase-content">

        <a
          href="./product-detail.html?id=${id}"
          class="showcase-category"
        >
          ${category}
        </a>

        <h3>
          <a
            href="./product-detail.html?id=${id}"
            class="showcase-title"
          >
            ${name}
          </a>
        </h3>

        ${renderRatingStars(rating)}

        ${renderPriceBox({
          price,
          oldPrice
        })}

      </div>

    </article>
  `;
}