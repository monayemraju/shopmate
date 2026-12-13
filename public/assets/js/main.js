/* =========================================================
   main.js  -  Cart + Wishlist logic using localStorage
   (For the course: this replaces a real backend/session)
   ========================================================= */

const CART_KEY = "shopmate_cart";
const WISH_KEY = "shopmate_wishlist";
const SHIPPING_FLAT = 8.00;   // flat shipping
const FREE_SHIP_OVER = 99.00; // free shipping limit
const TAX_RATE = 0.05;        // 5% tax

/* ---------- Storage helpers ---------- */
function readStore(key)      { try { return JSON.parse(localStorage.getItem(key)) || []; } catch (e) { return []; } }
function writeStore(key, val){ localStorage.setItem(key, JSON.stringify(val)); }

function getCart()      { return readStore(CART_KEY); }
function saveCart(c)    { writeStore(CART_KEY, c); updateBadges(); }
function getWishlist()  { return readStore(WISH_KEY); }
function saveWishlist(w){ writeStore(WISH_KEY, w); updateBadges(); }

/* ---------- Money + stars ---------- */
function money(n) { return "$" + Number(n).toFixed(2); }

function starsHtml(rating) {
  let html = "";
  for (let i = 1; i <= 5; i++) {
    if (rating >= i)            html += '<i class="bi bi-star-fill"></i>';
    else if (rating >= i - 0.5) html += '<i class="bi bi-star-half"></i>';
    else                        html += '<i class="bi bi-star"></i>';
  }
  return html;
}

/* ---------- Toast message ---------- */
function showToast(message, type = "success") {
  let box = document.getElementById("toastBox");
  if (!box) {
    box = document.createElement("div");
    box.id = "toastBox";
    box.className = "toast-container position-fixed bottom-0 end-0 p-3";
    document.body.appendChild(box);
  }
  const el = document.createElement("div");
  el.className = `toast align-items-center text-bg-${type} border-0`;
  el.innerHTML = `<div class="d-flex">
      <div class="toast-body">${message}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>`;
  box.appendChild(el);
  const t = new bootstrap.Toast(el, { delay: 2200 });
  t.show();
  el.addEventListener("hidden.bs.toast", () => el.remove());
}

/* ---------- Cart actions ---------- */
function addToCart(id, qty = 1, size = null, color = null) {
  const product = getProduct(id);
  if (!product) return;

  const cart = getCart();
  // same product + same variant = one line item
  const line = cart.find(i => i.id === product.id && i.size === size && i.color === color);

  if (line) {
    line.qty += qty;
  } else {
    cart.push({
      id: product.id,
      name: product.name,
      price: product.price,
      img: product.img,
      size: size || (product.sizes ? product.sizes[0] : null),
      color: color || (product.colors ? product.colors[0] : null),
      qty: qty
    });
  }
  saveCart(cart);
  showToast(`<i class="bi bi-check-circle me-1"></i> ${product.name} added to cart`);
}

function removeFromCart(index) {
  const cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
  renderCartPage();
  showToast("Item removed from cart", "danger");
}

function changeQty(index, delta) {
  const cart = getCart();
  if (!cart[index]) return;
  cart[index].qty = Math.max(1, cart[index].qty + delta);
  saveCart(cart);
  renderCartPage();
}

function cartTotals() {
  const cart = getCart();
  const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
  const shipping = subtotal === 0 || subtotal >= FREE_SHIP_OVER ? 0 : SHIPPING_FLAT;
  const tax      = subtotal * TAX_RATE;
  return { subtotal, shipping, tax, total: subtotal + shipping + tax };
}

/* ---------- Wishlist actions ---------- */
function toggleWishlist(id, btn) {
  let wish = getWishlist();
  const product = getProduct(id);
  if (!product) return;

  if (wish.includes(product.id)) {
    wish = wish.filter(x => x !== product.id);
    showToast("Removed from wishlist", "secondary");
    if (btn) { btn.classList.remove("is-active"); btn.innerHTML = '<i class="bi bi-heart"></i>'; }
  } else {
    wish.push(product.id);
    showToast(`<i class="bi bi-heart-fill me-1"></i> ${product.name} added to wishlist`);
    if (btn) { btn.classList.add("is-active"); btn.innerHTML = '<i class="bi bi-heart-fill"></i>'; }
  }
  saveWishlist(wish);
  if (document.getElementById("wishlistGrid")) renderWishlistPage();
}

/* ---------- Header badge counts ---------- */
function updateBadges() {
  const cartCount = getCart().reduce((s, i) => s + i.qty, 0);
  const wishCount = getWishlist().length;

  document.querySelectorAll(".cart-count").forEach(el => {
    el.textContent = cartCount;
    el.classList.toggle("d-none", cartCount === 0);
  });
  document.querySelectorAll(".wish-count").forEach(el => {
    el.textContent = wishCount;
    el.classList.toggle("d-none", wishCount === 0);
  });
}

/* =========================================================
   Reusable product card markup
   ========================================================= */
function productCardHtml(p) {
  const inWish = getWishlist().includes(p.id);
  return `
  <div class="col-6 col-md-4 col-lg-3">
    <div class="product-card">
      <div class="product-thumb">
        ${p.badge ? `<span class="badge text-bg-danger product-badge">${p.badge}</span>` : ""}
        <a href="product.html?id=${p.id}"><img src="${p.img}" alt="${p.name}"></a>
        <div class="product-actions">
          <button class="btn ${inWish ? "is-active" : ""}" title="Wishlist"
                  onclick="toggleWishlist(${p.id}, this)">
            <i class="bi bi-heart${inWish ? "-fill" : ""}"></i>
          </button>
          <a class="btn" href="product.html?id=${p.id}" title="View details"><i class="bi bi-eye"></i></a>
        </div>
      </div>
      <div class="p-3">
        <div class="rating mb-1">${starsHtml(p.rating)}</div>
        <a href="product.html?id=${p.id}" class="product-title d-block mb-2">${p.name}</a>
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="price">${money(p.price)}</span>
          ${p.oldPrice ? `<span class="price-old">${money(p.oldPrice)}</span>` : ""}
        </div>
        <button class="btn btn-primary btn-sm w-100" onclick="addToCart(${p.id})">
          <i class="bi bi-cart-plus me-1"></i> Add to Cart
        </button>
      </div>
    </div>
  </div>`;
}

/* Render a list of products into a container */
function renderProducts(containerId, list) {
  const box = document.getElementById(containerId);
  if (!box) return;
  box.innerHTML = list.length
    ? list.map(productCardHtml).join("")
    : `<div class="col-12 text-center py-5 empty-state">
         <i class="bi bi-search"></i>
         <p class="mt-3 text-muted">No product found.</p>
       </div>`;
}

/* =========================================================
   Cart page rendering
   ========================================================= */
function renderCartPage() {
  const body = document.getElementById("cartBody");
  if (!body) return;

  const cart = getCart();
  const wrap    = document.getElementById("cartWrapper");
  const empty   = document.getElementById("cartEmpty");

  if (cart.length === 0) {
    if (wrap)  wrap.classList.add("d-none");
    if (empty) empty.classList.remove("d-none");
    return;
  }
  if (wrap)  wrap.classList.remove("d-none");
  if (empty) empty.classList.add("d-none");

  body.innerHTML = cart.map((item, i) => `
    <tr>
      <td>
        <div class="d-flex align-items-center gap-3">
          <img src="${item.img}" class="cart-thumb" alt="${item.name}">
          <div>
            <a href="product.html?id=${item.id}" class="product-title d-block">${item.name}</a>
            <small class="text-muted">
              ${item.size ? "Size: " + item.size : ""}
              ${item.color ? ` &nbsp;<span class="d-inline-block rounded-circle align-middle"
                   style="width:12px;height:12px;background:${item.color};border:1px solid #cbd5e1"></span>` : ""}
            </small>
          </div>
        </div>
      </td>
      <td class="text-center">${money(item.price)}</td>
      <td class="text-center">
        <div class="btn-group btn-group-sm" role="group">
          <button class="btn btn-outline-secondary" onclick="changeQty(${i}, -1)">-</button>
          <span class="btn btn-outline-secondary disabled">${item.qty}</span>
          <button class="btn btn-outline-secondary" onclick="changeQty(${i}, 1)">+</button>
        </div>
      </td>
      <td class="text-center fw-semibold">${money(item.price * item.qty)}</td>
      <td class="text-end">
        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${i})">
          <i class="bi bi-trash"></i>
        </button>
      </td>
    </tr>`).join("");

  renderSummary();
}

/* Order summary box (used on cart + checkout) */
function renderSummary() {
  const t = cartTotals();
  const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
  set("sumSubtotal", money(t.subtotal));
  set("sumShipping", t.shipping === 0 ? "Free" : money(t.shipping));
  set("sumTax",      money(t.tax));
  set("sumTotal",    money(t.total));

  const list = document.getElementById("summaryItems");
  if (list) {
    list.innerHTML = getCart().map(i => `
      <li class="list-group-item d-flex justify-content-between align-items-center px-0">
        <div class="d-flex align-items-center gap-2">
          <img src="${i.img}" class="cart-thumb" style="width:48px;height:48px" alt="">
          <div>
            <div class="small fw-semibold">${i.name}</div>
            <small class="text-muted">${i.size || ""} &times; ${i.qty}</small>
          </div>
        </div>
        <span class="small fw-semibold">${money(i.price * i.qty)}</span>
      </li>`).join("");
  }
}

/* =========================================================
   Wishlist page rendering
   ========================================================= */
function renderWishlistPage() {
  const grid = document.getElementById("wishlistGrid");
  if (!grid) return;

  const ids   = getWishlist();
  const items = ids.map(getProduct).filter(Boolean);
  const empty = document.getElementById("wishEmpty");

  if (items.length === 0) {
    grid.innerHTML = "";
    if (empty) empty.classList.remove("d-none");
    return;
  }
  if (empty) empty.classList.add("d-none");
  grid.innerHTML = items.map(productCardHtml).join("");
}

/* =========================================================
   Run on every page
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
  updateBadges();
  renderCartPage();
  renderWishlistPage();
  renderSummary();
});
