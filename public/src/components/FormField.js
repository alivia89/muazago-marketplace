/**
 * FormField.js
 * Reusable form field component.
 *
 * renderFormField() -> menghasilkan STRING HTML
 */

export function renderFormField({
  label,
  type = "text",
  name,
  id,
  placeholder = "",
  value = "",
  required = false,
  rows = 5
}) {
  // id boleh dioverride (misal dipakai 2x di halaman yang sama, kayak tab
  // Buyer/Seller di Contact) biar id-nya gak dobel; default tetep pakai name.
  const fieldId = id || name;

  if (type === "textarea") {
    return /* html */ `
      <div class="form-field">

        <label for="${fieldId}">
          ${label}
        </label>

        <textarea
          id="${fieldId}"
          name="${name}"
          placeholder="${placeholder}"
          rows="${rows}"
          ${required ? "required" : ""}
        >${value}</textarea>

      </div>
    `;
  }

  return /* html */ `
    <div class="form-field">

      <label for="${fieldId}">
        ${label}
      </label>

      <input
        type="${type}"
        id="${fieldId}"
        name="${name}"
        placeholder="${placeholder}"
        value="${value}"
        ${required ? "required" : ""}
      />

    </div>
  `;
}