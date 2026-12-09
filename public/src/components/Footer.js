/**
 * Footer.js
 * Footer statis (brand directory, nav links, payment, copyright).
 * Nggak ada interaksi JS khusus, jadi cuma butuh render()...(), gak perlu init().
 */

export function renderFooter() {
  return /* html */ `
    <footer>
      <div class="footer-category">
        <div class="container">
          <h2 class="footer-category-title">Brand directory</h2>

          <div class="footer-category-box">
            <h3 class="category-box-title">Fashion :</h3>
            <a href="#" class="footer-category-link">t-shirt</a>
            <a href="#" class="footer-category-link">shirts</a>
            <a href="#" class="footer-category-link">shorts &amp; jeans</a>
            <a href="#" class="footer-category-link">jacket</a>
            <a href="#" class="footer-category-link">dress &amp; frock</a>
            <a href="#" class="footer-category-link">innerwear</a>
            <a href="#" class="footer-category-link">hosiery</a>
          </div>

          <div class="footer-category-box">
            <h3 class="category-box-title">footwear :</h3>
            <a href="#" class="footer-category-link">sport</a>
            <a href="#" class="footer-category-link">formal</a>
            <a href="#" class="footer-category-link">boots</a>
            <a href="#" class="footer-category-link">casual</a>
            <a href="#" class="footer-category-link">cowboy shoes</a>
            <a href="#" class="footer-category-link">safety shoes</a>
            <a href="#" class="footer-category-link">party wear</a>
            <a href="#" class="footer-category-link">branded</a>
            <a href="#" class="footer-category-link">firstcopy</a>
            <a href="#" class="footer-category-link">long Shoes</a>
          </div>

          <div class="footer-category-box">
            <h3 class="category-box-title">jewellery :</h3>
            <a href="#" class="footer-category-link">necklace</a>
            <a href="#" class="footer-category-link">earrings</a>
            <a href="#" class="footer-category-link">couple ring</a>
            <a href="#" class="footer-category-link">pendants</a>
            <a href="#" class="footer-category-link">crystal</a>
            <a href="#" class="footer-category-link">bangles</a>
            <a href="#" class="footer-category-link">bracelets</a>
            <a href="#" class="footer-category-link">nosepin</a>
            <a href="#" class="footer-category-link">chain</a>
            <a href="#" class="footer-category-link">earrings</a>
            <a href="#" class="footer-category-link">couple rings</a>
          </div>

          <div class="footer-category-box">
            <h3 class="category-box-title">cosmetics :</h3>
            <a href="#" class="footer-category-link">shampoo</a>
            <a href="#" class="footer-category-link">bodywash</a>
            <a href="#" class="footer-category-link">facewash</a>
            <a href="#" class="footer-category-link">makeup kit</a>
            <a href="#" class="footer-category-link">liner</a>
            <a href="#" class="footer-category-link">lipstick</a>
            <a href="#" class="footer-category-link">perfume</a>
            <a href="#" class="footer-category-link">body soap</a>
            <a href="#" class="footer-category-link">scrub</a>
            <a href="#" class="footer-category-link">hair gel</a>
            <a href="#" class="footer-category-link">hair colors</a>
            <a href="#" class="footer-category-link">hair dye</a>
            <a href="#" class="footer-category-link">sunscreen</a>
            <a href="#" class="footer-category-link">skin locion</a>
            <a href="#" class="footer-category-link">liner</a>
            <a href="#" class="footer-category-link">lipstick</a>
          </div>
        </div>
      </div>

      <div class="footer-nav">
        <div class="container">
          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Popular Categories</h2></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Fashion</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Electronic</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Electronic</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Health</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Watches</a></li>
          </ul>

          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Products</h2></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Prices Drop</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">New Products</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Best Sales</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Contact Us</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Sitemap</a></li>
          </ul>

          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Our Company</h2></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Delivery</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Legal Notice</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Terms and Conditions</a></li>
            <li class="footer-nav-item"><a href="about.html" class="footer-nav-link">About Us</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Secure payment</a></li>
          </ul>

          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Services</h2></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Prices Drop</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">New Products</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Best Sales</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Contact Us</a></li>
            <li class="footer-nav-item"><a class="footer-nav-link">Sitemap</a></li>
          </ul>

          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Contact</h2></li>
            <li class="footer-nav-item flex">
              <div class="icon-box"><ion-icon name="location-outline"></ion-icon></div>
              <address class="content">419 State 414 Rte Beaver Dams, New York(NY), 14812, USA</address>
            </li>
            <li class="footer-nav-item flex">
              <div class="icon-box"><ion-icon name="call-outline"></ion-icon></div>
              <a href="tel:+6079368058" class="footer-nav-link">(607) 936-8058</a>
            </li>
            <li class="footer-nav-item flex">
              <div class="icon-box"><ion-icon name="mail-outline"></ion-icon></div>
              <a href="mailto:example@gmail.com" class="footer-nav-link">example@gmail.com</a>
            </li>
          </ul>

          <ul class="footer-nav-list">
            <li class="footer-nav-item"><h2 class="nav-title">Follow Us</h2></li>
            <li>
              <ul class="social-link">
                <li class="footer-nav-item"><a href="#" class="footer-nav-link"><ion-icon name="logo-facebook"></ion-icon></a></li>
                <li class="footer-nav-item"><a href="#" class="footer-nav-link"><ion-icon name="logo-twitter"></ion-icon></a></li>
                <li class="footer-nav-item"><a href="#" class="footer-nav-link"><ion-icon name="logo-linkedin"></ion-icon></a></li>
                <li class="footer-nav-item"><a href="#" class="footer-nav-link"><ion-icon name="logo-instagram"></ion-icon></a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container">
          <img src="./assets/images/payment.png" alt="payment method" class="payment-img" />
          <p class="copyright">Copyright &copy; <a href="#">Anon</a> all rights reserved.</p>
        </div>
      </div>
    </footer>
  `;
}