/**
 * BlogCard.js
 * Kartu artikel blog — dipakai di section "Blog" homepage & halaman blog.html.
 * Component STATIS -> cukup render() aja, gak perlu init().
 */

export function renderBlogCard({
  image,
  alt = "",
  category,
  categoryHref = "#",
  title,
  href = "#",
  author,
  date,
  dateISO,
}) {
  return /* html */ `
    <div class="blog-card">
      <a href="${href}">
        <img src="${image}" width="300" class="blog-banner" alt="${alt}" />
      </a>

      <div class="blog-content">
        <a href="${categoryHref}" class="blog-category">${category}</a>
        <a href="${href}">
          <h3 class="blog-title">${title}</h3>
        </a>

        <p class="blog-meta">
          By <cite>${author} </cite> /
          <time datetime="${dateISO}">${date}</time>
        </p>
      </div>
    </div>
  `;
}
