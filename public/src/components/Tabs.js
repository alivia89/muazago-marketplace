/**
 * Tabs.js
 * Tab switcher generik — buat misahin 2+ grup konten dalam 1 section
 * (contoh: FAQ "Buyer" vs "Seller", nanti Contact "Buyer" vs "Seller").
 * Component INTERAKTIF -> ada render() DAN init().
 *
 * Pemakaian:
 *   renderTabs({
 *     id: "faq-tabs",
 *     tabs: [
 *       { label: "Buyer", content: "<p>...html konten tab 1...</p>" },
 *       { label: "Seller", content: "<p>...html konten tab 2...</p>" },
 *     ],
 *   });
 *   initTabs("faq-tabs");
 */

export function renderTabs({ id, tabs = [], activeIndex = 0 }) {
  const navHtml = tabs
    .map((tab, index) => {
      const isActive = index === activeIndex ? "active" : "";

      return /* html */ `
        <button
          class="tabs-switcher-btn ${isActive}"
          type="button"
          data-tabs-btn
          data-tab-index="${index}"
        >
          ${tab.label}
        </button>
      `;
    })
    .join("");

  const panelsHtml = tabs
    .map((tab, index) => {
      const isActive = index === activeIndex ? "active" : "";

      return /* html */ `
        <div
          class="tabs-panel ${isActive}"
          data-tabs-panel
          data-tab-index="${index}"
        >
          ${tab.content}
        </div>
      `;
    })
    .join("");

  return /* html */ `
    <div class="tabs-wrapper" id="${id}">
      <div class="tabs-switcher-nav">${navHtml}</div>
      <div class="tabs-panels">${panelsHtml}</div>
    </div>
  `;
}

export function initTabs(id) {
  const wrapper = document.getElementById(id);
  if (!wrapper) return;

  const btns = wrapper.querySelectorAll("[data-tabs-btn]");
  const panels = wrapper.querySelectorAll("[data-tabs-panel]");

  btns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetIndex = btn.dataset.tabIndex;

      btns.forEach((b) => b.classList.remove("active"));
      panels.forEach((p) => p.classList.remove("active"));

      btn.classList.add("active");
      wrapper
        .querySelector(`[data-tabs-panel][data-tab-index="${targetIndex}"]`)
        .classList.add("active");
    });
  });
}