/**
 * QuantitySelector.js
 * Tombol -/+ buat pilih jumlah barang.
 * Component INTERAKTIF -> ada render() DAN init().
 */

export function renderQuantitySelector({ id, quantity = 1, min = 1, max = 99 }) {
  return /* html */ `
    <div class="quantity-selector" id="${id}" data-min="${min}" data-max="${max}">
      <button type="button" class="qty-btn qty-decrease" aria-label="Kurangi jumlah">
        <ion-icon name="remove-outline"></ion-icon>
      </button>

      <input
        type="number"
        class="qty-input"
        value="${quantity}"
        min="${min}"
        max="${max}"
        inputmode="numeric"
        aria-label="Jumlah barang"
      />

      <button type="button" class="qty-btn qty-increase" aria-label="Tambah jumlah">
        <ion-icon name="add-outline"></ion-icon>
      </button>
    </div>
  `;
}

export function initQuantitySelector(id, onChange) {
  const wrapper = document.getElementById(id);
  if (!wrapper) return;

  const min = Number(wrapper.dataset.min) || 1;
  const max = Number(wrapper.dataset.max) || 99;
  const input = wrapper.querySelector(".qty-input");
  const decreaseBtn = wrapper.querySelector(".qty-decrease");
  const increaseBtn = wrapper.querySelector(".qty-increase");

  const clamp = (value) => Math.min(max, Math.max(min, value || min));

  const setQuantity = (value) => {
    const clamped = clamp(value);
    input.value = clamped;
    onChange?.(clamped);
  };

  decreaseBtn.addEventListener("click", () => setQuantity(Number(input.value) - 1));
  increaseBtn.addEventListener("click", () => setQuantity(Number(input.value) + 1));
  input.addEventListener("change", () => setQuantity(Number(input.value)));
}
