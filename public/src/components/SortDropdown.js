/**
 * sort-dropdown.js
 * Reusable Sort Dropdown component.
 * CSS-nya sudah ditambahkan ke assets/css/style.css (.sort-wrapper).
 *
 * renderSortDropdown() -> menghasilkan STRING HTML
 */

export function renderSortDropdown({
  label = "Sort by:",
  options = [],
  id = "sort-select"
}) {
  return /* html */ `
    <div class="sort-wrapper">

      <label for="${id}">
        ${label}
      </label>

      <select id="${id}" name="sort">
        ${options
          .map(
            (option) => `
              <option value="${option.value}">
                ${option.label}
              </option>
            `
          )
          .join("")}
      </select>

    </div>
  `;
}
