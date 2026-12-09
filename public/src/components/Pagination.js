/**
 * pagination.js
 * Reusable Pagination component.
 * CSS-nya sudah ditambahkan ke assets/css/style.css (.pagination, .pagination-btn).
 *
 * renderPagination() -> menghasilkan STRING HTML
 */

export function renderPagination({
  currentPage = 1,
  totalPages = 1
}) {
  return /* html */ `
    <nav class="pagination" aria-label="Product pagination">

      <button
        class="pagination-btn"
        data-page="${currentPage - 1}"
        ${currentPage === 1 ? "disabled" : ""}
        aria-label="Previous page"
      >
        <ion-icon name="chevron-back-outline"></ion-icon>
      </button>

      ${Array.from(
        { length: totalPages },
        (_, index) => {
          const page = index + 1;

          return `
            <button
              class="pagination-btn ${page === currentPage ? "active" : ""}"
              data-page="${page}"
              ${page === currentPage ? "aria-current='page'" : ""}
            >
              ${page}
            </button>
          `;
        }
      ).join("")}

      <button
        class="pagination-btn"
        data-page="${currentPage + 1}"
        ${currentPage === totalPages ? "disabled" : ""}
        aria-label="Next page"
      >
        <ion-icon name="chevron-forward-outline"></ion-icon>
      </button>

    </nav>
  `;
}
