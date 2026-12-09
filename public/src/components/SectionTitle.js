/**
 * SectionTitle.js
 * Judul section yang berulang-ulang muncul di Beranda: "New Arrivals",
 * "Trending", "Top Rated", "Deal of the day", "New Products", dst.
 * Simpel banget, cuma butuh render...(), gak ada interaksi.
 */

export function renderSectionTitle(text) {
  return `<h2 class="title">${text}</h2>`;
}
