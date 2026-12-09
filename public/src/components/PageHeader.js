/**
 * PageHeader.js
 * Breadcrumb + Page Header — dipakai di atas konten halaman kayak
 * Shop, Checkout, About, Blog, dst (bukan di Home).
 *
 * Component STATIS -> cukup render() aja, gak perlu init().
 *
 * Pemakaian di main-xxx.js:
 *   import { renderPageHeader } from "./components/PageHeader.js";
 *
 *   document.querySelector("#page-header-placeholder").innerHTML = renderPageHeader({
 *     title: "Checkout",
 *     breadcrumbs: [
 *       { label: "Home", href: "index.html" },
 *       { label: "Checkout" },
 *     ],
 *   });
 *
 * `description` opsional — 1 kalimat pengantar di bawah title
 * (dipakai misalnya di FAQ). Kalau gak dikasih, gak nambah markup apa-apa,
 * jadi aman buat halaman lain yang udah pakai component ini.
 */

export function renderPageHeader({ title, description = "", breadcrumbs = [] }) {
  const crumbsHtml = breadcrumbs
    .map((crumb, index) => {
      const isLast = index === breadcrumbs.length - 1;

      if (isLast || !crumb.href) {
        return `<li class="breadcrumb-item active" aria-current="page">${crumb.label}</li>`;
      }

      return /* html */ `
        <li class="breadcrumb-item"><a href="${crumb.href}">${crumb.label}</a></li>
        <li class="breadcrumb-separator"><ion-icon name="chevron-forward-outline"></ion-icon></li>
      `;
    })
    .join("");

  const descHtml = description
    ? `<p class="breadcrumb-header-desc">${description}</p>`
    : "";

  return /* html */ `
    <section class="breadcrumb-header">
      <div class="container">
        <h1 class="breadcrumb-header-title">${title}</h1>
        ${descHtml}

        <ul class="breadcrumb-list">
          ${crumbsHtml}
        </ul>
      </div>
    </section>
  `;
}