/**
 * Badge.js
 * Reusable badge component.
 *
 * renderBadge() -> menghasilkan STRING HTML
 */

export function renderBadge(text) {
  return /* html */ `
    <p class="showcase-badge">
      ${text}
    </p>
  `;
}
