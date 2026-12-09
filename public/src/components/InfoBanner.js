/**
 * InfoBanner.js
 * Banner info ringan — teks pendek + 1 tombol CTA, background muted
 * (beda sama CtaBanner.js yang gede & pakai gambar promo).
 * Contoh pemakaian: FAQ ("Having problems with an order?" -> Contact).
 * Component STATIS -> cukup render() aja, gak perlu init().
 *
 * Pemakaian:
 *   renderInfoBanner({
 *     text: "Ada masalah sama pesanan kamu?",
 *     buttonText: "Hubungi Kami",
 *     href: "contact.html",
 *   })
 */

import { renderButton } from "./Button.js";

export function renderInfoBanner({ text, buttonText, href = "#" } = {}) {
  return /* html */ `
    <div class="info-banner">
      <p class="info-banner-text">${text}</p>
      ${renderButton({ text: buttonText, variant: "outline", as: "link", href })}
    </div>
  `;
}
