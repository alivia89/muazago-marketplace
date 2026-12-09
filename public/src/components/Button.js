/**
 * Button.js
 * Component paling generic - dipakai di banyak tempat (Checkout, Order Success,
 * CTA, dll). Gak perlu init() karena gak ada state internal; onClick tinggal
 * dipasang manual di halaman yang makenya (lihat contoh di bawah).
 *
 * variant: "solid" (default, warna salmon-pink) | "outline" (border, transparan)
 * as: "button" (default) | "link" -> render <a> kalau butuh navigasi ke halaman lain
 *
 * Contoh pakai:
 *   renderButton({ text: "Confirm & Pay", variant: "solid" })
 *   renderButton({ text: "Continue Shopping", variant: "solid", as: "link", href: "index.html" })
 *   renderButton({ text: "View Order Detail", variant: "outline", as: "link", href: "order-detail.html" })
 */

export function renderButton({
  text = "Button",
  variant = "solid",
  as = "button",
  href = "#",
  id = "",
} = {}) {
  const className = variant === "outline" ? "btn-outline" : "btn-solid";
  const idAttr = id ? `id="${id}"` : "";

  if (as === "link") {
    return `<a href="${href}" class="${className}" ${idAttr}>${text}</a>`;
  }

  return `<button type="button" class="${className}" ${idAttr}>${text}</button>`;
}
