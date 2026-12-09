/**
 * TestimonialCard.js
 * Kartu testimonial pelanggan.
 * Component STATIS -> cukup render() aja, gak perlu init().
 */

export function renderTestimonialCard({ image, name, title, quote }) {
  return /* html */ `
    <div class="testimonial-card">
      <img src="${image}" width="80" height="80" alt="${name}" class="testimonial-banner" />

      <p class="testimonial-name">${name}</p>
      <p class="testimonial-title">${title}</p>

      <img
        src="./assets/images/icons/quotes.svg"
        width="26"
        alt="quotation"
        class="quotation-img"
      />

      <p class="testimonial-desc">${quote}</p>
    </div>
  `;
}
