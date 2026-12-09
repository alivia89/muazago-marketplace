/**
 * OrderSummary.js
 * Box ringkasan pesanan — dipakai di checkout.html & order-success.html.
 * Component INTERAKTIF -> ada render() DAN init().
 */

export function renderOrderSummary({
  items = [],
  subtotal = 0,
  shipping = 0,
  discount = 0,
  total = 0,
  currency = "$",
}) {
  const itemsHtml = items
    .map(
      (item) => /* html */ `
        <li class="order-summary-item">
          <img src="${item.image}" alt="${item.name}" class="order-summary-thumb" />
          <div class="order-summary-item-content">
            <p class="order-summary-item-name">${item.name}</p>
            <p class="order-summary-item-qty">Qty: ${item.qty}</p>
          </div>
          <p class="order-summary-item-price">${currency}${(item.price * item.qty).toFixed(2)}</p>
        </li>
      `
    )
    .join("");

  return /* html */ `
    <div class="order-summary">
      <button class="order-summary-toggle" data-order-summary-toggle>
        <span>Show order summary</span>
        <ion-icon name="chevron-down-outline"></ion-icon>
      </button>

      <div class="order-summary-body" data-order-summary-body>
        <h2 class="order-summary-title">Order Summary</h2>

        <ul class="order-summary-list">
          ${itemsHtml}
        </ul>

        <div class="order-summary-row">
          <p>Subtotal</p>
          <p>${currency}${subtotal.toFixed(2)}</p>
        </div>

        <div class="order-summary-row">
          <p>Shipping</p>
          <p>${currency}${shipping.toFixed(2)}</p>
        </div>

        ${
          discount > 0
            ? /* html */ `
              <div class="order-summary-row order-summary-discount">
                <p>Discount</p>
                <p>-${currency}${discount.toFixed(2)}</p>
              </div>
            `
            : ""
        }

        <div class="order-summary-row order-summary-total">
          <p>Total</p>
          <p>${currency}${total.toFixed(2)}</p>
        </div>
      </div>
    </div>
  `;
}

export function initOrderSummary() {
  const toggleBtn = document.querySelector("[data-order-summary-toggle]");
  const body = document.querySelector("[data-order-summary-body]");

  toggleBtn?.addEventListener("click", () => {
    toggleBtn.classList.toggle("active");
    body.classList.toggle("active");
  });
}
