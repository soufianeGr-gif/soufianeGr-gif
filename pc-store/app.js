// ===== Réglages de la boutique (bddel hna) =====
const WHATSAPP = "212600000000"; // numéro WhatsApp sans + ni espaces
const SHIPPING = 0;               // frais de livraison (DH)

// ===== Produits =====
const P = (id, name, cat, sub, price, old, stock, icon, specs) => ({ id, name, cat, sub, price, old, stock, icon, specs });
const PRODUCTS = [
  P(1, "DELL LATITUDE 5530 i5 1245U – 256GB SSD – 16GB RAM", "Laptops", "Laptop Pro", 3990, 4990, true, "💻", ["Intel Core i5-1245U", "16GB RAM", "256GB SSD", "15.6\" FHD"]),
  P(2, "MSI Gaming GF65 Thin Core i7 10750H – RTX 3060 6GB", "Laptops", "Laptop Gaming", 7290, 8990, false, "💻", ["Core i7-10750H", "RTX 3060 6GB", "16GB RAM", "512GB SSD"]),
  P(3, "MSI Cyborg A15 AI Ryzen 9 270 – RTX 5060 8GB", "Laptops", "Laptop Gaming", 17990, 19990, false, "💻", ["Ryzen 9 270", "RTX 5060 8GB", "16GB RAM", "1TB SSD"]),
  P(4, "ASUS TUF Gaming A16 Ryzen 7 260 – RTX 5070 8GB", "Laptops", "Laptop Gaming", 17490, 19990, true, "💻", ["Ryzen 7 260", "RTX 5070 8GB", "16GB RAM", "1TB SSD"]),
  P(5, "Acer Nitro 5 Core i5 12450H – RTX 3050 4GB", "Laptops", "Laptop Gaming", 6990, 7990, true, "💻", ["Core i5-12450H", "RTX 3050 4GB", "8GB RAM", "512GB SSD"]),
  P(6, "Microsoft Surface Laptop 4 i7 1185G7 – 256GB SSD – 16GB RAM", "Laptops", "Laptop Pro", 5490, 6990, false, "💻", ["Core i7-1185G7", "16GB RAM", "256GB SSD", "Écran tactile"]),
  P(7, "Lenovo ThinkPad T14 Ryzen 5 Pro – 512GB SSD – 16GB RAM", "Laptops", "Laptop Pro", 5990, 6790, true, "💻", ["Ryzen 5 Pro", "16GB RAM", "512GB SSD", "14\" FHD"]),
  P(8, "Acer Nitro V15 Ryzen 5 7735HS – RTX 4050 6GB", "Laptops", "Laptop Gaming", 7990, 8990, true, "💻", ["Ryzen 5 7735HS", "RTX 4050 6GB", "16GB RAM", "512GB SSD"]),
  P(9, "Gaming PC Ryzen 9 9950X3D – RTX 5090 32GB – 32GB DDR5", "Desktops", "Desktop Gaming", 54999, null, false, "🖥️", ["Ryzen 9 9950X3D", "RTX 5090 32GB", "32GB DDR5 6000MHz", "2TB Gen5 NVMe"]),
  P(10, "PC Gamer i9-14900K – RTX 5070 12GB – 32GB DDR5", "Desktops", "Desktop Gaming", 22990, null, true, "🖥️", ["Core i9-14900K", "RTX 5070 12GB", "32GB DDR5", "1TB Gen4"]),
  P(11, "PC Gamer Ryzen 7 7800X3D – RX 9070 XT 16GB – 32GB DDR5", "Desktops", "Desktop Gaming", 22390, 25000, true, "🖥️", ["Ryzen 7 7800X3D", "RX 9070 XT 16GB", "32GB DDR5", "2TB NVMe"]),
  P(12, "PC Bureau Core i5 13400 – 16GB – 512GB SSD", "Desktops", "Desktop Pro", 6490, 6990, true, "🖥️", ["Core i5-13400", "16GB DDR4", "512GB SSD", "Windows 11 Pro"]),
  P(13, "16GB Corsair Vengeance RGB Pro DDR4 3200MHz", "Composants", "RAM", 1699, 1999, true, "🧩", ["2x8GB", "DDR4 3200MHz", "CL16", "RGB"]),
  P(14, "1TB Kingston NV3 NVMe M.2 SSD", "Composants", "SSD", 1799, null, true, "💾", ["1TB", "NVMe PCIe 4.0", "jusqu'à 6000 MB/s"]),
  P(15, "1TB SSD Samsung 990 EVO Plus NVMe", "Composants", "SSD", 1999, 2299, true, "💾", ["1TB", "NVMe PCIe 5.0", "jusqu'à 7250 MB/s"]),
  P(16, "AMD Ryzen 7 7800X3D", "Composants", "Processeurs", 4290, 4690, true, "🔲", ["8 cœurs / 16 threads", "AM5", "3D V-Cache"]),
  P(17, "NVIDIA GeForce RTX 5070 12GB", "Composants", "Cartes graphiques", 7490, 7990, true, "🎛️", ["12GB GDDR7", "DLSS 4", "PCIe 5.0"]),
  P(18, "MSI B650 Tomahawk WiFi", "Composants", "Cartes mères", 2690, null, true, "🧮", ["AM5", "DDR5", "WiFi 6E"]),
  P(19, "ASUS ROG Backpack BP1501G", "Accessoires", "Sacs", 499, 599, true, "🎒", ["Jusqu'à 15.6\"", "Résistant à l'eau"]),
  P(20, "ASUS ROG Gladius II Core", "Accessoires", "Souris", 449, 549, true, "🖱️", ["6200 DPI", "RGB Aura Sync"]),
  P(21, "Clavier mécanique 68% Hall Effect Black", "Accessoires", "Claviers", 699, 949, true, "⌨️", ["Switches magnétiques", "Rapid Trigger", "RGB"]),
  P(22, "Casque Gaming 7.1 RGB", "Accessoires", "Casques", 599, 799, true, "🎧", ["Son surround 7.1", "Micro amovible"]),
  P(23, "AOC 27B36X 27″ IPS 144Hz 0.5ms", "Ecran", "Ecran", 1299, 1499, false, "🖥️", ["27\" IPS", "144Hz", "0.5ms"]),
  P(24, "BenQ MOBIUZ EX240N 23.8″ 165Hz", "Ecran", "Ecran", 1099, 1299, true, "🖥️", ["23.8\" VA", "165Hz", "1ms"]),
  P(25, "Écran Curved 27″ FHD 180Hz", "Ecran", "Ecran", 1499, 1899, true, "🖥️", ["27\" incurvé", "180Hz", "FreeSync"]),
];
const CATS = [["Accessoires", "🎧"], ["Composants", "🎛️"], ["Desktops", "🖥️"], ["Ecran", "📺"], ["Laptops", "💻"]];
const BRANDS = ["Lenovo", "ASUS", "Dell", "MSI", "Acer", "HP", "Samsung", "AMD", "Intel", "NVIDIA"];

// ===== Helpers =====
const $ = s => document.querySelector(s);
const fmt = n => n.toLocaleString("fr-FR").replace(/ | /g, " ");
const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
let cart = JSON.parse(localStorage.getItem("cart") || "{}");
const saveCart = () => { localStorage.setItem("cart", JSON.stringify(cart)); $("#cartCount").textContent = Object.values(cart).reduce((a, b) => a + b, 0); };
const toast = msg => { const t = $("#toast"); t.textContent = msg; t.classList.add("show"); clearTimeout(t._t); t._t = setTimeout(() => t.classList.remove("show"), 2200); };

function card(p) {
  return `<div class="card" data-id="${p.id}">
    <div class="thumb" data-open="${p.id}">${p.icon}${p.old ? '<span class="sale">SALE!</span>' : ""}${p.stock ? "" : '<span class="oos">OUT OF STOCK</span>'}</div>
    <div class="sub">${esc(p.sub)}</div>
    <h4 data-open="${p.id}">${esc(p.name)}</h4>
    <div class="price">${fmt(p.price)} <small>DH</small>${p.old ? `<del>${fmt(p.old)} DH</del>` : ""}</div>
    <div class="actions">
      <button class="btn-line" data-add="${p.id}" ${p.stock ? "" : "disabled"}>${p.stock ? "AJOUTER AU PANIER" : "RUPTURE DE STOCK"}</button>
      <button class="btn-navy" data-open="${p.id}">VOIR LE PRODUIT</button>
    </div></div>`;
}

// ===== Views =====
function show(id) {
  ["home", "shop", "product", "cart"].forEach(s => $("#" + s).hidden = s !== id);
  document.querySelectorAll(".main-nav a").forEach(a => a.classList.remove("active"));
  window.scrollTo({ top: 0 });
  $("#mainNav").classList.remove("open");
}

function renderHome() {
  $("#cats").innerHTML = CATS.map(([c, ic]) => `<div class="cat" data-cat="${c}"><div class="ic">${ic}</div><b>${c.toUpperCase()}</b><small>Voir les produits →</small></div>`).join("");
  $("#recent").innerHTML = PRODUCTS.slice(0, 8).map(card).join("");
  $("#catSections").innerHTML = CATS.slice().reverse().map(([c]) =>
    `<h2 class="sec-title">${c.toUpperCase()}</h2><div class="grid">${PRODUCTS.filter(p => p.cat === c).slice(0, 4).map(card).join("")}</div>`).join("");
  $("#brands").innerHTML = BRANDS.map(b => `<div class="brand">${b}</div>`).join("");
}

function renderShop(title, list) {
  show("shop");
  $("#shopTitle").textContent = title.toUpperCase();
  $("#shopCount").textContent = `${list.length} produit(s)`;
  $("#shopGrid").innerHTML = list.length ? list.map(card).join("") : '<div class="empty">Aucun produit trouvé.</div>';
}

function renderProduct(id) {
  const p = PRODUCTS.find(x => x.id === +id); if (!p) return;
  show("product");
  const wa = `https://wa.me/${WHATSAPP}?text=${encodeURIComponent("Salam, je suis intéressé par : " + p.name + " (" + fmt(p.price) + " DH)")}`;
  $("#product").innerHTML = `<a class="back" data-cat="all">← Retour</a>
    <div class="pp"><div class="thumb">${p.icon}${p.old ? '<span class="sale">SALE!</span>' : ""}</div>
    <div><span class="kicker">${esc(p.sub)}</span><h1>${esc(p.name)}</h1>
    <div class="price">${fmt(p.price)} <small>DH</small>${p.old ? `<del>${fmt(p.old)} DH</del>` : ""}</div>
    <p>${p.stock ? "✅ En stock" : "❌ Rupture de stock"}</p>
    <ul>${p.specs.map(s => `<li>${esc(s)}</li>`).join("")}</ul>
    <div class="qty"><input type="number" id="ppQty" min="1" value="1" ${p.stock ? "" : "disabled"}>
    <button class="btn-navy" id="ppAdd" ${p.stock ? "" : "disabled"}>AJOUTER AU PANIER</button></div>
    <a class="btn-gold" href="${wa}" target="_blank" rel="noopener">💬 Commander via WhatsApp</a>
    <p class="muted" style="margin-top:16px">💵 Paiement à la livraison · 🚚 Livraison selon la ville</p></div></div>`;
  $("#ppAdd").onclick = () => addToCart(p.id, Math.max(1, +$("#ppQty").value || 1));
}

function renderCart() {
  show("cart");
  const items = Object.entries(cart).map(([id, q]) => ({ p: PRODUCTS.find(x => x.id === +id), q })).filter(i => i.p);
  if (!items.length) { $("#cartBody").innerHTML = '<div class="empty"><p>Votre panier est vide.</p><br><a class="btn-gold" data-cat="all-shop">VOIR LA BOUTIQUE</a></div>'; return; }
  const sub = items.reduce((s, i) => s + i.p.price * i.q, 0);
  $("#cartBody").innerHTML = `<table class="cart-table"><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Total</th><th></th></tr>
    ${items.map(i => `<tr><td>${i.p.icon} ${esc(i.p.name)}</td><td>${fmt(i.p.price)} DH</td>
      <td><input type="number" min="1" value="${i.q}" data-qty="${i.p.id}"></td><td><b>${fmt(i.p.price * i.q)} DH</b></td>
      <td><button class="rm" data-rm="${i.p.id}" aria-label="Supprimer">✕</button></td></tr>`).join("")}</table>
    <div class="cart-sum">
      <form class="order-form" id="orderForm"><h3 style="margin-bottom:14px">Informations de livraison</h3>
        <input name="name" placeholder="Nom complet" required>
        <input name="phone" placeholder="Téléphone" required pattern="[0-9+ ]{9,}">
        <input name="city" placeholder="Ville" required>
        <textarea name="addr" rows="3" placeholder="Adresse" required></textarea>
        <button class="btn-navy" type="submit">CONFIRMER LA COMMANDE VIA WHATSAPP</button></form>
      <div class="totals"><h3>Total panier</h3>
        <div class="row"><span>Sous-total</span><span>${fmt(sub)} DH</span></div>
        <div class="row"><span>Livraison</span><span>${SHIPPING ? fmt(SHIPPING) + " DH" : "Selon la ville"}</span></div>
        <div class="row total"><span>Total</span><span id="cartTotal">${fmt(sub + SHIPPING)} DH</span></div>
        <p class="muted">💵 Paiement à la livraison</p></div></div>`;
  $("#orderForm").onsubmit = e => {
    e.preventDefault();
    const f = Object.fromEntries(new FormData(e.target));
    const msg = `Nouvelle commande:\n${items.map(i => `- ${i.p.name} x${i.q} = ${fmt(i.p.price * i.q)} DH`).join("\n")}\nTotal: ${fmt(sub + SHIPPING)} DH\n\nNom: ${f.name}\nTél: ${f.phone}\nVille: ${f.city}\nAdresse: ${f.addr}`;
    window.open(`https://wa.me/${WHATSAPP}?text=${encodeURIComponent(msg)}`, "_blank");
    cart = {}; saveCart(); renderCart(); toast("Commande envoyée ✔");
  };
}

function addToCart(id, q = 1) {
  const p = PRODUCTS.find(x => x.id === +id);
  if (!p || !p.stock) return;
  cart[id] = (cart[id] || 0) + q; saveCart(); toast("Ajouté au panier ✔");
}

function openCat(cat) {
  if (cat === "all") { show("home"); document.querySelector('.main-nav a[data-cat="all"]').classList.add("active"); return; }
  if (cat === "all-shop") return renderShop("Tous les produits", PRODUCTS);
  if (cat === "promo") return renderShop("Promotions", PRODUCTS.filter(p => p.old));
  renderShop(cat, PRODUCTS.filter(p => p.cat === cat));
}

// ===== Events =====
document.addEventListener("click", e => {
  const t = e.target.closest("[data-cat],[data-sub],[data-open],[data-add],[data-rm],#cartLink");
  if (!t) return;
  if (t.matches("a")) e.preventDefault();
  if (t.id === "cartLink") return renderCart();
  if (t.dataset.add) return addToCart(t.dataset.add);
  if (t.dataset.open) return renderProduct(t.dataset.open);
  if (t.dataset.rm) { delete cart[t.dataset.rm]; saveCart(); return renderCart(); }
  if (t.dataset.sub) return renderShop(t.dataset.sub, PRODUCTS.filter(p => p.sub === t.dataset.sub));
  if (t.dataset.cat) return openCat(t.dataset.cat);
});
document.addEventListener("change", e => {
  if (e.target.dataset.qty) { cart[e.target.dataset.qty] = Math.max(1, +e.target.value || 1); saveCart(); renderCart(); }
});
$("#searchForm").onsubmit = e => {
  e.preventDefault();
  const q = $("#searchInput").value.trim().toLowerCase();
  if (!q) return openCat("all-shop");
  renderShop(`Résultats pour "${q}"`, PRODUCTS.filter(p => (p.name + " " + p.cat + " " + p.sub).toLowerCase().includes(q)));
};
$("#burger").onclick = () => $("#mainNav").classList.toggle("open");
$("#waFloat").href = `https://wa.me/${WHATSAPP}`;

// Slider
let cur = 0; const slides = document.querySelectorAll(".slide");
const go = n => { slides[cur].classList.remove("active"); cur = (n + slides.length) % slides.length; slides[cur].classList.add("active"); };
$("#prev").onclick = () => go(cur - 1); $("#next").onclick = () => go(cur + 1);
setInterval(() => go(cur + 1), 6000);

renderHome(); saveCart();
