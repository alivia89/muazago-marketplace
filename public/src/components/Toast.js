/**
 * Toast.js
 * Notifikasi kecil pojok layar ("Someone just bought ..."). Data-nya bisa
 * beda-beda, makanya renderToast() nerima parameter.
 */

export function renderToast({
  image = "./assets/images/products/jewellery-1.jpg",
  message = "Someone in new just bought",
  title = "Rose Gold Earrings",
  timeAgo = "2 Minutes",
} = {}) {
  return /* html */ `
    <div class="notification-toast" data-toast>
      <button class="toast-close-btn" data-toast-close>
        <ion-icon name="close-outline"></ion-icon>
      </button>

      <div class="toast-banner">
        <img src="${image}" width="80" height="70" alt="${title}" />
      </div>

      <div class="toast-detail">
        <p class="toast-message">${message}</p>
        <p class="toast-title">${title}</p>
        <p class="toast-meta"><time datetime="PT2M">${timeAgo}</time> ago</p>
      </div>
    </div>
  `;
}

export function initToast() {
  const toast = document.querySelector("[data-toast]");
  const closeBtn = document.querySelector("[data-toast-close]");

  closeBtn?.addEventListener("click", () => {
    toast.classList.add("close");
  });
}
