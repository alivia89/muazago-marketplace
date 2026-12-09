/**
 * ServiceItem.js
 * Item USP / layanan (dipakai di section "Our Services" homepage).
 * Component STATIS -> cukup render() aja, gak perlu init().
 */

export function renderServiceItem({ icon, title, desc, href = "#" }) {
  return /* html */ `
    <a href="${href}" class="service-item">
      <div class="service-icon">
        <ion-icon name="${icon}"></ion-icon>
      </div>

      <div class="service-content">
        <h3 class="service-title">${title}</h3>
        <p class="service-desc">${desc}</p>
      </div>
    </a>
  `;
}
