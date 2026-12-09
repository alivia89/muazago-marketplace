/**
 * RatingStars.js
 * Reusable rating stars component.
 *
 * renderRatingStars() -> menghasilkan STRING HTML
 */

export function renderRatingStars(rating = 0) {
  return /* html */ `
    <div class="showcase-rating">
      ${Array.from(
        { length: rating },
        () => `<ion-icon name="star"></ion-icon>`
      ).join("")}
    </div>
  `;
}
