/**
 * Accordion.js
 * Accordion generik — bisa dipakai buat FAQ, atau tab detail produk, dst.
 * Component INTERAKTIF -> ada render() DAN init().
 */

export function renderAccordion({ id, items = [], openFirst = true }) {
  const itemsHtml = items
    .map((item, index) => {
      const isActive = openFirst && index === 0 ? "active" : "";

      return /* html */ `
        <li class="accordion-item">
          <button class="accordion-btn ${isActive}" data-accordion-btn>
            <p class="accordion-title">${item.question}</p>
            <div>
              <ion-icon name="add-outline" class="add-icon"></ion-icon>
              <ion-icon name="remove-outline" class="remove-icon"></ion-icon>
            </div>
          </button>
          <div class="accordion-panel ${isActive}" data-accordion-panel>
            <p class="accordion-desc">${item.answer}</p>
          </div>
        </li>
      `;
    })
    .join("");

  return /* html */ `
    <ul class="accordion-list" id="${id}">
      ${itemsHtml}
    </ul>
  `;
}

export function initAccordion(id) {
  const wrapper = document.getElementById(id);
  if (!wrapper) return;

  const btns = wrapper.querySelectorAll("[data-accordion-btn]");

  btns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const panel = btn.nextElementSibling;
      btn.classList.toggle("active");
      panel.classList.toggle("active");
    });
  });
}
