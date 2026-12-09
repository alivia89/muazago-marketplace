/**
 * NewsletterModal.js
 * Popup subscribe newsletter yang muncul otomatis / lewat trigger tertentu.
 * Ada interaksi (tombol close, klik overlay), jadi butuh init...().
 */

export function renderNewsletterModal() {
  return /* html */ `
    <div class="modal" data-modal>
      <div class="modal-close-overlay" data-modal-overlay></div>

      <div class="modal-content">
        <button class="modal-close-btn" data-modal-close>
          <ion-icon name="close-outline"></ion-icon>
        </button>

        <div class="newsletter-img">
          <img src="./assets/images/newsletter.png" width="400" height="400" alt="subscribe newsletter" />
        </div>

        <div class="newsletter">
          <form action="#">
            <div class="newsletter-header">
              <h3 class="newsletter-title">Subscribe Newsletter.</h3>
              <p class="newsletter-desc">
                Subscribe the <b>Anon</b> to get latest products and discount update.
              </p>
            </div>

            <input type="email" name="email" class="email-field" placeholder="Email Address" required />
            <button type="submit" class="btn-newsletter">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  `;
}

export function initNewsletterModal() {
  const modal = document.querySelector("[data-modal]");
  const closeBtn = document.querySelector("[data-modal-close]");
  const closeOverlay = document.querySelector("[data-modal-overlay]");

  const closeModal = () => modal.classList.add("close");

  closeBtn?.addEventListener("click", closeModal);
  closeOverlay?.addEventListener("click", closeModal);
}
