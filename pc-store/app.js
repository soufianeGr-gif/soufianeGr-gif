{
// ===== Réglages de la boutique =====
const WHATSAPP = "212600000000"; // numéro WhatsApp sans + ni espaces
const SHIPPING = 0;               // frais de livraison fixes (DH), 0 = "selon la ville"

// ===== Dessins SVG des produits =====
const A = (inner, vb = "0 0 200 160") => `<svg class="art" viewBox="${vb}" aria-hidden="true">${inner}</svg>`;
const ART = {
  laptop: c => A(`<ellipse cx="100" cy="140" rx="86" ry="7" fill="#000" opacity=".08"/>
    <rect x="38" y="22" width="124" height="82" rx="7" fill="#1b1e26"/><rect x="45" y="29" width="110" height="68" rx="3" fill="${c}"/>
    <path d="M45 29h110v30C120 70 80 52 45 80z" fill="#fff" opacity=".18"/>
    <path d="M22 108h156l-10 22H32z" fill="#cfd4de"/><path d="M22 108h156v5H22z" fill="#e6e9ef"/><rect x="84" y="111" width="32" height="3" rx="1.5" fill="#a9b0bd"/>`),
  gaming: c => A(`<ellipse cx="100" cy="140" rx="86" ry="7" fill="#000" opacity=".08"/>
    <rect x="36" y="20" width="128" height="84" rx="6" fill="#101217"/><rect x="43" y="27" width="114" height="70" rx="3" fill="#191c27"/>
    <path d="M60 80l26-34 18 22 14-14 22 26z" fill="${c}" opacity=".9"/><circle cx="128" cy="44" r="7" fill="${c}"/>
    <path d="M20 108h160l-12 22H32z" fill="#23262f"/><path d="M28 112h144" stroke="${c}" stroke-width="3"/><path d="M20 108h160v4H20z" fill="#33363f"/>`),
  desktop: c => A(`<ellipse cx="100" cy="146" rx="62" ry="6" fill="#000" opacity=".08"/>
    <rect x="58" y="12" width="84" height="132" rx="8" fill="#16181f"/><rect x="66" y="22" width="54" height="112" rx="4" fill="#232836"/>
    <circle cx="93" cy="48" r="15" fill="none" stroke="${c}" stroke-width="4"/><circle cx="93" cy="48" r="5" fill="${c}"/>
    <circle cx="93" cy="92" r="15" fill="none" stroke="${c}" stroke-width="4"/><circle cx="93" cy="92" r="5" fill="${c}"/>
    <rect x="126" y="22" width="8" height="112" rx="3" fill="${c}" opacity=".7"/><rect x="72" y="118" width="42" height="8" rx="2" fill="#3b4150"/>`),
  pro: c => A(`<ellipse cx="100" cy="146" rx="60" ry="6" fill="#000" opacity=".08"/>
    <rect x="62" y="14" width="76" height="130" rx="8" fill="#d9dde5"/><rect x="62" y="14" width="76" height="130" rx="8" fill="none" stroke="#b9bfcb" stroke-width="2"/>
    <circle cx="100" cy="34" r="5" fill="${c}"/><g fill="#b9bfcb">${[0,1,2,3,4,5,6].map(i => `<rect x="76" y="${54+i*10}" width="48" height="4" rx="2"/>`).join("")}</g><rect x="84" y="128" width="32" height="5" rx="2" fill="#9aa1af"/>`),
  monitor: c => A(`<ellipse cx="100" cy="148" rx="50" ry="5" fill="#000" opacity=".08"/>
    <rect x="18" y="14" width="164" height="100" rx="7" fill="#15171d"/><rect x="24" y="20" width="152" height="86" rx="3" fill="${c}"/>
    <path d="M24 106l50-46 32 30 22-18 48 34z" fill="#000" opacity=".25"/><circle cx="140" cy="44" r="10" fill="#fff" opacity=".5"/>
    <path d="M92 114h16l6 26H86z" fill="#2a2d36"/><rect x="66" y="138" width="68" height="8" rx="4" fill="#2a2d36"/>`),
  gpu: c => A(`<ellipse cx="100" cy="132" rx="88" ry="6" fill="#000" opacity=".08"/>
    <rect x="14" y="40" width="172" height="74" rx="10" fill="#1a1c22"/><rect x="14" y="40" width="172" height="10" rx="5" fill="${c}"/>
    ${[52,100,148].map(x => `<circle cx="${x}" cy="80" r="24" fill="#2b2e38"/><circle cx="${x}" cy="80" r="21" fill="none" stroke="#454a58" stroke-width="2"/><g stroke="#5a6070" stroke-width="3">${[0,60,120].map(r => `<path d="M${x} ${80-18}v36" transform="rotate(${r} ${x} 80)"/>`).join("")}</g><circle cx="${x}" cy="80" r="6" fill="${c}"/>`).join("")}
    <path d="M30 114h60v10H30z" fill="#c9a44a"/>`),
  ssd: c => A(`<ellipse cx="100" cy="118" rx="88" ry="6" fill="#000" opacity=".08"/>
    <rect x="12" y="58" width="176" height="46" rx="5" fill="#1d2029"/><rect x="34" y="64" width="40" height="34" rx="3" fill="#2f3340"/><rect x="82" y="64" width="40" height="34" rx="3" fill="#2f3340"/>
    <rect x="130" y="66" width="44" height="30" rx="3" fill="${c}"/><text x="152" y="86" font-size="11" font-family="Inter,sans-serif" font-weight="700" fill="#fff" text-anchor="middle">NVMe</text>
    <g fill="#c9a44a">${Array.from({length:8},(_,i) => `<rect x="${14+i*2.4}" y="62" width="1.4" height="38"/>`).join("")}</g><circle cx="184" cy="81" r="4" fill="#fff" opacity=".4"/>`),
  ram: c => A(`<ellipse cx="100" cy="128" rx="86" ry="6" fill="#000" opacity=".08"/>
    <rect x="16" y="36" width="168" height="84" rx="6" fill="#1b1d25"/><path d="M16 36h168v18H16z" fill="${c}"/><path d="M16 54l20-6 20 6 20-6 20 6 20-6 20 6 20-6 20 6 12-4" stroke="#fff" stroke-width="2" opacity=".5"/>
    <rect x="30" y="66" width="140" height="30" rx="3" fill="#2a2d38"/><g fill="#c9a44a">${Array.from({length:30},(_,i) => `<rect x="${22+i*5.4}" y="108" width="3" height="10"/>`).join("")}</g>`),
  cpu: c => A(`<ellipse cx="100" cy="146" rx="60" ry="6" fill="#000" opacity=".08"/>
    <rect x="44" y="20" width="112" height="112" rx="10" fill="#2a8f4e" opacity=".9"/><rect x="56" y="32" width="88" height="88" rx="6" fill="#d7dbe2"/><rect x="56" y="32" width="88" height="88" rx="6" fill="none" stroke="#b5bbc6" stroke-width="2"/>
    <text x="100" y="82" font-size="18" font-family="Space Grotesk,sans-serif" font-weight="700" fill="${c}" text-anchor="middle">CPU</text><path d="M48 24l8 8" stroke="#fff" stroke-width="3"/>`),
  mobo: c => A(`<ellipse cx="100" cy="148" rx="74" ry="6" fill="#000" opacity=".08"/>
    <rect x="34" y="10" width="132" height="136" rx="6" fill="#1b1d24"/><rect x="74" y="26" width="44" height="44" rx="4" fill="#353946"/><rect x="82" y="34" width="28" height="28" rx="3" fill="#9aa1af"/>
    ${[0,1,2,3].map(i => `<rect x="${130+i*7}" y="22" width="4" height="56" rx="1" fill="${c}"/>`).join("")}<rect x="44" y="90" width="112" height="7" rx="2" fill="#4a4f5e"/><rect x="44" y="110" width="112" height="7" rx="2" fill="#4a4f5e"/>
    <rect x="42" y="22" width="22" height="50" rx="3" fill="#2c303b"/><circle cx="148" cy="130" r="6" fill="${c}"/>`),
  keyboard: c => A(`<ellipse cx="100" cy="126" rx="88" ry="6" fill="#000" opacity=".08"/>
    <rect x="12" y="46" width="176" height="72" rx="10" fill="#1a1c23"/><rect x="12" y="46" width="176" height="72" rx="10" fill="none" stroke="${c}" stroke-width="2.5" opacity=".7"/>
    <g fill="#3a3e4b">${[0,1,2,3].map(r => Array.from({length:12},(_,i) => `<rect x="${22+i*13.6}" y="${54+r*14}" width="11" height="11" rx="2"/>`).join("")).join("")}</g><rect x="56" y="110" width="88" height="0" />`),
  mouse: c => A(`<ellipse cx="100" cy="148" rx="36" ry="6" fill="#000" opacity=".08"/>
    <path d="M100 14c30 0 44 26 44 62s-14 70-44 70-44-34-44-70 14-62 44-62z" fill="#1b1d24"/><path d="M100 14v44" stroke="#40444f" stroke-width="2"/><rect x="96" y="30" width="8" height="18" rx="4" fill="${c}"/>
    <path d="M60 96c10 30 70 30 80 0" stroke="${c}" stroke-width="3" opacity=".8"/>`),
  headset: c => A(`<ellipse cx="100" cy="148" rx="60" ry="6" fill="#000" opacity=".08"/>
    <path d="M44 96V78a56 56 0 0 1 112 0v18" stroke="#1b1d24" stroke-width="12"/><rect x="30" y="84" width="34" height="56" rx="14" fill="#1b1d24"/><rect x="136" y="84" width="34" height="56" rx="14" fill="#1b1d24"/>
    <rect x="38" y="94" width="18" height="36" rx="8" fill="${c}"/><rect x="144" y="94" width="18" height="36" rx="8" fill="${c}"/><path d="M40 128c0 14 20 18 34 14" stroke="#1b1d24" stroke-width="4"/>`),
  bag: c => A(`<ellipse cx="100" cy="150" rx="56" ry="6" fill="#000" opacity=".08"/>
    <path d="M78 26a22 22 0 0 1 44 0v8" stroke="#1b1d24" stroke-width="7"/><rect x="50" y="32" width="100" height="116" rx="22" fill="#1b1d24"/><rect x="64" y="88" width="72" height="44" rx="10" fill="#2b2e38"/><path d="M64 100h72" stroke="${c}" stroke-width="3"/><circle cx="100" cy="62" r="9" fill="${c}"/>`),
};
const ICON = {
  Laptops: `<svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/></svg>`,
  Desktops: `<svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><circle cx="12" cy="8" r="2"/><circle cx="12" cy="15" r="2"/></svg>`,
  Composants: `<svg viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="1.5"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></svg>`,
  Accessoires: `<svg viewBox="0 0 24 24"><path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="7" rx="1.5"/><rect x="17" y="14" width="4" height="7" rx="1.5"/></svg>`,
  Ecrans: `<svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/></svg>`,
};
const I = {
  heart: `<svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9-8.6C1.6 8.3 3.4 5 6.6 5c2 0 3.4 1.1 5.4 3 2-1.9 3.4-3 5.4-3 3.2 0 5 3.3 3.6 6.4C19 15.6 12 20 12 20z"/></svg>`,
  eye: `<svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>`,
  trash: `<svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>`,
  truck: `<svg viewBox="0 0 24 24"><path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>`,
  cash: `<svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/></svg>`,
  shield: `<svg viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="m9 12 2 2 4-4"/></svg>`,
  chat: `<svg viewBox="0 0 24 24"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/></svg>`,
  left: `<svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>`,
  right: `<svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>`,
};

// ===== Catalogue (exemple — remplacez par vos produits) =====
const CATS = {
  Laptops: ["Laptop Gaming", "Laptop Pro"],
  Desktops: ["Desktop Gaming", "Desktop Pro"],
  Composants: ["Processeurs", "Cartes mères", "Cartes graphiques", "SSD", "RAM"],
  Accessoires: ["Claviers", "Souris", "Casques", "Sacs"],
  Ecrans: ["Gaming", "Bureautique"],
};
const BRANDS = ["Lenovo", "ASUS", "Dell", "MSI", "Acer", "HP", "Samsung", "AMD", "Intel", "NVIDIA"];
let n = 0;
const P = (name, cat, sub, brand, price, old, stock, art, c, specs, isNew) => ({ id: ++n, name, cat, sub, brand, price, old, stock, art, c, specs, isNew: !!isNew });
const PRODUCTS = [
  P("ASUS TUF Gaming A16 Ryzen 7 260 – RTX 5070 8GB – 1TB SSD", "Laptops", "Laptop Gaming", "ASUS", 17490, 19990, true, "gaming", "#ff7a1a", { Processeur: "Ryzen 7 260", Graphique: "RTX 5070 8GB", RAM: "16GB DDR5", Stockage: "1TB SSD", Écran: '16" 165Hz' }, 1),
  P("DELL Latitude 5530 i5 1245U – 256GB SSD – 16GB RAM", "Laptops", "Laptop Pro", "Dell", 3990, 4990, true, "laptop", "#3f6bff", { Processeur: "Core i5-1245U", RAM: "16GB", Stockage: "256GB SSD", Écran: '15.6" FHD' }),
  P("MSI Cyborg 15 Core 5 210H – RTX 5050 8GB", "Laptops", "Laptop Gaming", "MSI", 11490, 13990, true, "gaming", "#ff3b4a", { Processeur: "Core 5 210H", Graphique: "RTX 5050 8GB", RAM: "16GB", Stockage: "512GB SSD", Écran: '15.6" 144Hz' }, 1),
  P("Acer Nitro V15 Ryzen 5 7735HS – RTX 4050 6GB", "Laptops", "Laptop Gaming", "Acer", 7990, 8990, true, "gaming", "#e2231a", { Processeur: "Ryzen 5 7735HS", Graphique: "RTX 4050 6GB", RAM: "16GB", Stockage: "512GB SSD" }),
  P("Lenovo ThinkPad T14 Ryzen 5 Pro – 512GB SSD – 16GB RAM", "Laptops", "Laptop Pro", "Lenovo", 5990, 6790, true, "laptop", "#14a35a", { Processeur: "Ryzen 5 Pro", RAM: "16GB", Stockage: "512GB SSD", Écran: '14" FHD' }),
  P("Microsoft Surface Laptop 4 i7 1185G7 – 16GB RAM", "Laptops", "Laptop Pro", "Microsoft", 5490, 6990, false, "laptop", "#0ea5e9", { Processeur: "Core i7-1185G7", RAM: "16GB", Stockage: "256GB SSD", Écran: "Tactile" }),
  P("HP EliteBook 840 G8 i5 1135G7 – 512GB SSD", "Laptops", "Laptop Pro", "HP", 4790, null, true, "laptop", "#7c5cff", { Processeur: "Core i5-1135G7", RAM: "16GB", Stockage: "512GB SSD", Écran: '14" FHD' }, 1),
  P("Alienware 15 Core 7 240H – RTX 5060 8GB", "Laptops", "Laptop Gaming", "Dell", 14990, 17990, false, "gaming", "#22d3ee", { Processeur: "Core 7 240H", Graphique: "RTX 5060 8GB", RAM: "16GB", Stockage: "1TB SSD" }),
  P("PC Gamer Ryzen 7 7800X3D – RX 9070 XT 16GB – 32GB DDR5", "Desktops", "Desktop Gaming", "AMD", 22390, 25000, true, "desktop", "#ff3b4a", { Processeur: "Ryzen 7 7800X3D", Graphique: "RX 9070 XT 16GB", RAM: "32GB DDR5", Stockage: "2TB NVMe" }, 1),
  P("PC Gamer i9-14900K – RTX 5070 12GB – 32GB DDR5", "Desktops", "Desktop Gaming", "Intel", 22990, null, true, "desktop", "#3f6bff", { Processeur: "Core i9-14900K", Graphique: "RTX 5070 12GB", RAM: "32GB DDR5", Stockage: "1TB Gen4" }),
  P("PC Gamer Ryzen 9 9950X3D – RTX 5090 32GB", "Desktops", "Desktop Gaming", "AMD", 54999, null, false, "desktop", "#a855f7", { Processeur: "Ryzen 9 9950X3D", Graphique: "RTX 5090 32GB", RAM: "32GB DDR5", Stockage: "2TB Gen5" }),
  P("PC Bureau Core i5 13400 – 16GB – 512GB SSD", "Desktops", "Desktop Pro", "Intel", 6490, 6990, true, "pro", "#3f6bff", { Processeur: "Core i5-13400", RAM: "16GB DDR4", Stockage: "512GB SSD", Système: "Windows 11 Pro" }),
  P("AMD Ryzen 7 7800X3D – AM5", "Composants", "Processeurs", "AMD", 4290, 4690, true, "cpu", "#e2231a", { Cœurs: "8 / 16 threads", Socket: "AM5", Cache: "96MB 3D V-Cache" }),
  P("Intel Core i5-14600K", "Composants", "Processeurs", "Intel", 3190, null, true, "cpu", "#0071c5", { Cœurs: "14 / 20 threads", Socket: "LGA1700", Boost: "5.3 GHz" }, 1),
  P("NVIDIA GeForce RTX 5070 12GB", "Composants", "Cartes graphiques", "NVIDIA", 7490, 7990, true, "gpu", "#76b900", { Mémoire: "12GB GDDR7", Bus: "PCIe 5.0", Sorties: "3x DP, 1x HDMI" }, 1),
  P("AMD Radeon RX 9070 XT 16GB", "Composants", "Cartes graphiques", "AMD", 8290, 8990, true, "gpu", "#ff3b4a", { Mémoire: "16GB GDDR6", Bus: "PCIe 5.0", Sorties: "3x DP, 1x HDMI" }),
  P("MSI B650 Tomahawk WiFi", "Composants", "Cartes mères", "MSI", 2690, null, true, "mobo", "#ff3b4a", { Socket: "AM5", Mémoire: "DDR5", Réseau: "WiFi 6E" }),
  P("1TB Samsung 990 EVO Plus NVMe", "Composants", "SSD", "Samsung", 1999, 2299, true, "ssd", "#1d4ed8", { Capacité: "1TB", Interface: "PCIe 5.0 x2", Lecture: "7250 MB/s" }),
  P("1TB Kingston NV3 NVMe M.2", "Composants", "SSD", "Kingston", 1799, null, true, "ssd", "#e2231a", { Capacité: "1TB", Interface: "PCIe 4.0", Lecture: "6000 MB/s" }),
  P("16GB Corsair Vengeance RGB Pro DDR4 3200MHz", "Composants", "RAM", "Corsair", 1699, 1999, false, "ram", "#f5a524", { Capacité: "2x8GB", Fréquence: "3200MHz", Latence: "CL16" }),
  P("Clavier mécanique 68% Hall Effect", "Accessoires", "Claviers", "Attack Shark", 699, 949, true, "keyboard", "#22d3ee", { Switches: "Magnétiques", Format: "68%", Éclairage: "RGB" }, 1),
  P("ASUS ROG Gladius II Core", "Accessoires", "Souris", "ASUS", 449, 549, true, "mouse", "#ff3b4a", { Capteur: "6200 DPI", Éclairage: "Aura Sync", Câble: "Tressé" }),
  P("Casque Gaming 7.1 RGB", "Accessoires", "Casques", "HyperX", 599, 799, true, "headset", "#ff3b4a", { Son: "Surround 7.1", Micro: "Amovible", Connexion: "USB" }),
  P("ASUS ROG Backpack BP1501G", "Accessoires", "Sacs", "ASUS", 499, 599, true, "bag", "#ff3b4a", { Taille: 'Jusqu\'à 15.6"', Matière: "Résistant à l'eau" }),
  P("AOC 27B36X 27″ IPS 144Hz", "Ecrans", "Gaming", "AOC", 1299, 1499, false, "monitor", "#ff7a1a", { Taille: '27"', Dalle: "IPS", Fréquence: "144Hz" }),
  P("BenQ MOBIUZ EX240N 23.8″ 165Hz", "Ecrans", "Gaming", "BenQ", 1099, 1299, true, "monitor", "#7c5cff", { Taille: '23.8"', Dalle: "VA", Fréquence: "165Hz" }, 1),
  P("Dell P2425H 24″ IPS Bureautique", "Ecrans", "Bureautique", "Dell", 1590, null, true, "monitor", "#0ea5e9", { Taille: '24"', Dalle: "IPS", Fréquence: "100Hz" }),
];
const DEAL_ID = 1;

// ===== État =====
const $ = s => document.querySelector(s);
const app = $("#app");
const store = { get: k => { try { return JSON.parse(localStorage.getItem(k)) } catch { return null } }, set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)) } catch {} } };
let cart = store.get("ts-cart") || {};
let wish = store.get("ts-wish") || [];
const fmt = v => v.toLocaleString("fr-FR").replace(/\s/g, " ") + " DH";
const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const byId = id => PRODUCTS.find(p => p.id === +id);
const art = p => ART[p.art](p.c);
const off = p => p.old ? Math.round((1 - p.price / p.old) * 100) : 0;
const wa = text => `https://wa.me/${WHATSAPP}?text=${encodeURIComponent(text)}`;

function sync() {
  store.set("ts-cart", cart); store.set("ts-wish", wish);
  const cc = Object.values(cart).reduce((a, b) => a + b, 0);
  $("#cartCount").textContent = cc || ""; $("#wishCount").textContent = wish.length || "";
}
function toast(m) { const t = $("#toast"); t.textContent = m; t.classList.add("show"); clearTimeout(t.t); t.t = setTimeout(() => t.classList.remove("show"), 2000); }
function addToCart(id, q = 1) { const p = byId(id); if (!p?.stock) return; cart[id] = (cart[id] || 0) + q; sync(); toast("✓ Ajouté au panier"); }
function toggleWish(id) { id = +id; wish = wish.includes(id) ? wish.filter(x => x !== id) : [...wish, id]; sync(); toast(wish.includes(id) ? "♥ Ajouté aux favoris" : "Retiré des favoris"); render(); }

// ===== Composants =====
const price = p => `<span class="pr">${fmt(p.price)}${p.old ? `<del>${fmt(p.old)}</del>` : ""}</span>`;
const card = p => `<article class="card">
  <div class="media" data-open="${p.id}">${art(p)}
    ${!p.stock ? '<span class="badge out">Rupture</span>' : p.old ? `<span class="badge">-${off(p)}%</span>` : p.isNew ? '<span class="badge new">Nouveau</span>' : ""}
    <div class="tools"><button data-wish="${p.id}" class="${wish.includes(p.id) ? "on" : ""}" aria-label="Favoris">${I.heart}</button><button data-open="${p.id}" aria-label="Voir">${I.eye}</button></div>
  </div>
  <div class="body"><span class="cat">${esc(p.sub)}</span><h4 data-open="${p.id}">${esc(p.name)}</h4>${price(p)}
  <button class="btn ${p.stock ? "dark" : ""} block" data-add="${p.id}" ${p.stock ? "" : "disabled"}>${p.stock ? "Ajouter au panier" : "Rupture de stock"}</button></div>
</article>`;
const mini = p => `<div class="mini" data-open="${p.id}"><div class="th">${art(p)}</div><div><div class="t">${esc(p.name)}</div><div class="c">${esc(p.sub)}</div>${price(p)}</div></div>`;
const catTree = () => `<div class="box"><h3>Catégories</h3>${Object.entries(CATS).map(([c, subs]) =>
  `<div class="acc"><button class="acc-h" data-acc><span class="ic">${ICON[c]}</span>${c}<span class="n">${PRODUCTS.filter(p => p.cat === c).length}</span><span class="pm">+</span></button>
  <div class="acc-b"><a href="#" data-cat="${c}">Tout voir <span>›</span></a>${subs.map(s => `<a href="#" data-cat="${c}" data-sub="${s}">${s}<span>${PRODUCTS.filter(p => p.sub === s && p.cat === c).length}</span></a>`).join("")}</div></div>`).join("")}</div>`;
const services = `<div class="box services"><h3>Nos services</h3>
  <div class="sv"><span class="ic">${I.truck}</span><div><b>Livraison partout au Maroc</b><small>Rapide et sécurisée</small></div></div>
  <div class="sv"><span class="ic">${I.cash}</span><div><b>Paiement à la livraison</b><small>Payez à la réception</small></div></div>
  <div class="sv"><span class="ic">${I.shield}</span><div><b>Produits vérifiés</b><small>Testés avant envoi</small></div></div>
  <div class="sv"><span class="ic">${I.chat}</span><div><b>Support WhatsApp</b><small>Réponse rapide</small></div></div></div>`;

// ===== Vues =====
let view = { name: "home" }, tab = "Tous", slideTimer;

function home() {
  const deal = byId(DEAL_ID);
  const tabs = ["Tous", ...Object.keys(CATS)];
  const list = tab === "Tous" ? PRODUCTS.slice(0, 12) : PRODUCTS.filter(p => p.cat === tab);
  return `<div class="wrap">
  <section class="hero" aria-label="Offres">
    <div class="slides" id="slides">
      <div class="slide a"><div><span class="tag">Laptops pro & études</span><h1>PC portables pour travail & performance</h1><p>Sélectionnés pour les études, le business et l'usage professionnel.</p><div class="from">À partir de <b>3 990 DH</b></div><button class="btn" data-cat="Laptops">Voir les laptops</button></div><div class="slide-art">${ART.laptop("#3f6bff").replace('class="art"', "")}</div></div>
      <div class="slide b"><div><span class="tag">Gaming setups</span><h2>PC Gamer haute performance</h2><p>Configurations puissantes pour gaming, streaming et création.</p><div class="from">À partir de <b>6 490 DH</b></div><button class="btn" data-cat="Desktops">Voir les desktops</button></div><div class="slide-art">${ART.desktop("#7c9bff").replace('class="art"', "")}</div></div>
      <div class="slide c"><div><span class="tag">Promotions</span><h2>Jusqu'à -30% sur les accessoires</h2><p>Claviers, souris, casques et sacs pour compléter votre setup.</p><button class="btn dark" data-cat="promo">Voir les promos</button></div><div class="slide-art">${ART.headset("#ff3b4a").replace('class="art"', "")}</div></div>
    </div>
    <div class="dots" id="dots">${[0, 1, 2].map(i => `<button aria-label="Slide ${i + 1}" data-slide="${i}" class="${i ? "" : "on"}"></button>`).join("")}</div>
    <div class="hero-nav"><button data-step="-1" aria-label="Précédent">${I.left}</button><button data-step="1" aria-label="Suivant">${I.right}</button></div>
  </section>

  <div class="chips">${Object.keys(CATS).map(c => `<button class="chip" data-cat="${c}"><span class="ic">${ICON[c]}</span><span><b>${c}</b><small>${PRODUCTS.filter(p => p.cat === c).length} produits</small></span></button>`).join("")}</div>

  <div class="layout">
    <aside class="side home-side">${catTree()}
      <div class="box"><h3>Meilleures ventes</h3>${PRODUCTS.filter(p => p.stock && p.old).slice(4, 8).map(mini).join("")}</div>
      ${services}</aside>
    <div>
      <div class="lists">
        <div><h3 class="sec-h">Nouveautés</h3>${PRODUCTS.filter(p => p.isNew).slice(0, 4).map(mini).join("")}</div>
        <div><h3 class="sec-h">Gaming</h3>${PRODUCTS.filter(p => !p.isNew && /Gaming|graphiques/.test(p.sub)).slice(0, 4).map(mini).join("")}</div>
        <div><h3 class="sec-h">Petits prix</h3>${[...PRODUCTS].filter(p => p.stock).sort((a, b) => a.price - b.price).slice(0, 4).map(mini).join("")}</div>
      </div>

      <h3 class="sec-h">Offre du jour</h3>
      <section class="deal">
        <div class="art" data-open="${deal.id}">${art(deal)}</div>
        <div><span class="lbl">${esc(deal.sub)} · ${esc(deal.brand)}</span><h3>${esc(deal.name)}</h3>
          <p class="desc">${Object.values(deal.specs).map(esc).join(" · ")}</p>
          <div class="pr">${fmt(deal.price)}<del>${fmt(deal.old)}</del></div>
          <p class="desc" style="margin-top:6px">Vous économisez <b>${fmt(deal.old - deal.price)}</b></p>
          <span class="lbl">L'offre se termine dans</span>
          <div class="timer" id="timer"></div>
          <div class="buy"><button class="btn" data-add="${deal.id}">Ajouter au panier</button><button class="btn ghost" data-open="${deal.id}">Détails</button></div>
        </div>
      </section>

      <div class="grid-head"><h3 class="sec-h" style="margin:0">Nos produits</h3>
        <div class="tabs">${tabs.map(t => `<button data-tab="${t}" class="${t === tab ? "on" : ""}">${t}</button>`).join("")}</div></div>
      <div class="grid">${list.map(card).join("")}</div>
      <div style="text-align:center;margin-top:24px"><button class="btn ghost" data-cat="all">Voir tous les produits (${PRODUCTS.length})</button></div>

      <div class="strip">
        <div class="promo p1"><div><span>Composants</span><h3>Montez votre PC pièce par pièce</h3><button class="btn" data-cat="Composants">Explorer</button></div>${ART.gpu("#7c9bff").replace('class="art"', "")}</div>
        <div class="promo p2"><div><span>Écrans</span><h3>Jusqu'à 180Hz pour vos parties</h3><button class="btn" data-cat="Ecrans">Voir les écrans</button></div>${ART.monitor("#9fb4ff").replace('class="art"', "")}</div>
      </div>
    </div>
  </div></div>`;
}

let filt = { brands: [], min: "", max: "", stock: false, sort: "def" };
function shop() {
  const { cat, sub, q } = view;
  let list = PRODUCTS.filter(p =>
    (!cat || cat === "all" || (cat === "promo" ? p.old : p.cat === cat)) && (!sub || p.sub === sub) &&
    (!q || `${p.name} ${p.cat} ${p.sub} ${p.brand}`.toLowerCase().includes(q.toLowerCase())));
  const brands = [...new Set(list.map(p => p.brand))].sort();
  list = list.filter(p => (!filt.brands.length || filt.brands.includes(p.brand)) && (!filt.stock || p.stock) &&
    (filt.min === "" || p.price >= +filt.min) && (filt.max === "" || p.price <= +filt.max));
  if (filt.sort === "asc") list.sort((a, b) => a.price - b.price);
  if (filt.sort === "desc") list.sort((a, b) => b.price - a.price);
  if (filt.sort === "off") list.sort((a, b) => off(b) - off(a));
  const title = q ? `Résultats pour « ${esc(q)} »` : sub || (cat === "promo" ? "Promotions" : cat === "all" || !cat ? "Tous les produits" : cat);
  return `<div class="wrap"><div class="page-h"><div class="crumb"><a href="#" data-go="home">Accueil</a> › ${sub ? `<a href="#" data-cat="${cat}">${cat}</a> › ` : ""}${title}</div><h1>${title}</h1></div>
  <div class="layout"><aside class="side shop-side" id="shopSide">
    <div class="box filters"><h3>Marques</h3>${brands.map(b => `<label><span><input type="checkbox" data-brand="${esc(b)}" ${filt.brands.includes(b) ? "checked" : ""}>${esc(b)}</span><span>${PRODUCTS.filter(p => p.brand === b).length}</span></label>`).join("") || '<p class="note">—</p>'}</div>
    <div class="box filters"><h3>Prix (DH)</h3><div class="range"><input type="number" inputmode="numeric" placeholder="Min" id="fMin" value="${filt.min}"><input type="number" inputmode="numeric" placeholder="Max" id="fMax" value="${filt.max}"></div>
      <label style="margin-top:10px"><span><input type="checkbox" id="fStock" ${filt.stock ? "checked" : ""}>En stock uniquement</span></label></div>
    ${catTree()}</aside>
  <div><div class="grid-head"><span class="note" style="margin:0">${list.length} produit(s)</span><div style="display:flex;gap:8px">
    <button class="btn ghost filter-toggle" id="fToggle">Filtres</button>
    <select class="sort" id="sort" aria-label="Trier"><option value="def">Pertinence</option><option value="asc">Prix croissant</option><option value="desc">Prix décroissant</option><option value="off">Meilleures remises</option></select></div></div>
    ${list.length ? `<div class="grid">${list.map(card).join("")}</div>` : `<div class="empty"><p>Aucun produit ne correspond à votre recherche.</p><button class="btn" data-reset>Réinitialiser les filtres</button></div>`}
  </div></div></div>`;
}

function product() {
  const p = byId(view.id); if (!p) return home();
  const related = PRODUCTS.filter(x => x.cat === p.cat && x.id !== p.id).slice(0, 4);
  return `<div class="wrap"><div class="page-h"><div class="crumb"><a href="#" data-go="home">Accueil</a> › <a href="#" data-cat="${p.cat}">${p.cat}</a> › <a href="#" data-cat="${p.cat}" data-sub="${p.sub}">${p.sub}</a></div></div>
  <section class="pp"><div class="media">${art(p)}${p.old ? `<span class="badge">-${off(p)}%</span>` : ""}</div>
  <div><span class="lbl">${esc(p.brand)} · ${esc(p.sub)}</span><h1>${esc(p.name)}</h1>
    <div class="pr">${fmt(p.price)}${p.old ? `<del>${fmt(p.old)}</del>` : ""}</div>
    <p class="${p.stock ? "instock" : "oos"}">${p.stock ? "● En stock" : "● Rupture de stock"}</p>
    <div class="specs">${Object.entries(p.specs).map(([k, v]) => `<div><b>${esc(k)}</b>${esc(v)}</div>`).join("")}</div>
    <div class="buy"><div class="qty"><button data-q="-1" aria-label="Moins">−</button><input id="qty" type="number" min="1" value="1" aria-label="Quantité"><button data-q="1" aria-label="Plus">+</button></div>
      <button class="btn" id="ppAdd" ${p.stock ? "" : "disabled"}>Ajouter au panier</button>
      <button class="btn ghost" data-wish="${p.id}" aria-label="Favoris">${wish.includes(p.id) ? "♥ Favori" : "♡ Favori"}</button></div>
    <a class="btn wa block" href="${wa(`Salam, je suis intéressé par : ${p.name} (${fmt(p.price)})`)}" target="_blank" rel="noopener">Commander via WhatsApp</a>
    <div class="perks"><div>${I.cash}Paiement à la livraison</div><div>${I.truck}Livraison partout au Maroc</div><div>${I.shield}Produit vérifié</div><div>${I.chat}Support WhatsApp</div></div>
  </div></section>
  ${related.length ? `<h3 class="sec-h">Produits similaires</h3><div class="grid">${related.map(card).join("")}</div>` : ""}</div>`;
}

function cartView() {
  const items = Object.entries(cart).map(([id, q]) => ({ p: byId(id), q })).filter(i => i.p);
  if (!items.length) return `<div class="wrap"><div class="page-h"><h1>Panier</h1></div><div class="empty"><p>Votre panier est vide.</p><button class="btn" data-cat="all">Découvrir la boutique</button></div></div>`;
  const sub = items.reduce((s, i) => s + i.p.price * i.q, 0);
  return `<div class="wrap"><div class="page-h"><div class="crumb"><a href="#" data-go="home">Accueil</a> › Panier</div><h1>Panier</h1></div>
  <section class="cart"><div>${items.map(({ p, q }) => `<div class="line"><div class="th">${art(p)}</div><div><div class="nm">${esc(p.name)}</div><span class="pr">${fmt(p.price)}</span></div>
    <div class="qty"><button data-cq="${p.id}" data-d="-1" aria-label="Moins">−</button><input type="number" min="1" value="${q}" data-cset="${p.id}" aria-label="Quantité"><button data-cq="${p.id}" data-d="1" aria-label="Plus">+</button></div>
    <div class="tot">${fmt(p.price * q)}</div><button class="rm" data-rm="${p.id}" aria-label="Supprimer">${I.trash}</button></div>`).join("")}</div>
  <aside class="summary"><h3 class="sec-h">Récapitulatif</h3>
    <div class="row"><span>Sous-total</span><span>${fmt(sub)}</span></div>
    <div class="row"><span>Livraison</span><span>${SHIPPING ? fmt(SHIPPING) : "Selon la ville"}</span></div>
    <div class="row total"><span>Total</span><span id="cartTotal">${fmt(sub + SHIPPING)}</span></div>
    <form class="form" id="orderForm"><input name="name" placeholder="Nom complet" required autocomplete="name"><input name="phone" placeholder="Téléphone" required pattern="[0-9+ ]{9,}" inputmode="tel" autocomplete="tel">
      <input name="city" placeholder="Ville" required><textarea name="addr" rows="2" placeholder="Adresse de livraison" required></textarea>
      <button class="btn wa block" type="submit">Confirmer la commande via WhatsApp</button></form>
    <p class="note">Paiement à la livraison. Nous vous contactons pour confirmer.</p></aside></section></div>`;
}

function wishView() {
  const list = wish.map(byId).filter(Boolean);
  return `<div class="wrap"><div class="page-h"><div class="crumb"><a href="#" data-go="home">Accueil</a> › Favoris</div><h1>Mes favoris</h1></div>
  ${list.length ? `<div class="grid">${list.map(card).join("")}</div>` : `<div class="empty"><p>Aucun favori pour le moment. Cliquez sur ♡ pour en ajouter.</p><button class="btn" data-cat="all">Découvrir la boutique</button></div>`}</div>`;
}

function render() {
  clearInterval(slideTimer);
  const y = window.scrollY;
  app.innerHTML = { home, shop, product, cart: cartView, wish: wishView }[view.name]();
  if (view.keep) window.scrollTo(0, y); else window.scrollTo(0, 0);
  view.keep = false;
  document.querySelectorAll(".nav-item>a").forEach(a => a.classList.toggle("on", view.name === "shop" && a.dataset.cat === view.cat));
  $("#nav").classList.remove("open");
  if (view.name === "home") initHero();
  if (view.name === "shop") $("#sort").value = filt.sort;
  const t = $("#timer"); if (t) tick();
}
const go = (v, keep) => { view = { ...v, keep }; render(); };

// Hero slider (native scroller)
function initHero() {
  const s = $("#slides"); let i = 0;
  const to = k => { i = (k + 3) % 3; s.scrollTo({ left: s.clientWidth * i }); };
  s.addEventListener("scroll", () => { i = Math.round(s.scrollLeft / s.clientWidth); document.querySelectorAll("#dots button").forEach((d, k) => d.classList.toggle("on", k === i)); }, { passive: true });
  document.querySelectorAll("[data-step]").forEach(b => b.onclick = () => to(i + +b.dataset.step));
  document.querySelectorAll("[data-slide]").forEach(b => b.onclick = () => to(+b.dataset.slide));
  s.tabIndex = 0; s.onkeydown = e => { if (e.key === "ArrowRight") to(i + 1); if (e.key === "ArrowLeft") to(i - 1); };
  if (!matchMedia("(prefers-reduced-motion: reduce)").matches) slideTimer = setInterval(() => to(i + 1), 6000);
}
// Countdown to midnight
function tick() {
  const t = $("#timer"); if (!t) return;
  const now = new Date(), end = new Date(now); end.setHours(24, 0, 0, 0);
  let s = Math.max(0, Math.floor((end - now) / 1000));
  const parts = [["Heures", Math.floor(s / 3600)], ["Min", Math.floor(s % 3600 / 60)], ["Sec", s % 60]];
  t.innerHTML = parts.map(([l, v]) => `<div><b>${String(v).padStart(2, "0")}</b><small>${l}</small></div>`).join("");
}
setInterval(tick, 1000);

// ===== Navigation / header =====
$("#navIn").innerHTML = `<div class="nav-item"><a href="#" data-go="home">Accueil</a></div>` +
  Object.entries(CATS).map(([c, subs]) => `<div class="nav-item"><a href="#" data-cat="${c}">${c}</a><div class="drop">${subs.map(s => `<a href="#" data-cat="${c}" data-sub="${s}">${s}</a>`).join("")}</div></div>`).join("") +
  `<div class="nav-item"><a href="#" class="hot" data-cat="promo">Promos</a></div>`;
$("#searchCat").innerHTML += Object.keys(CATS).map(c => `<option>${c}</option>`).join("");
$("#footCats").innerHTML = Object.keys(CATS).map(c => `<a href="#" data-cat="${c}">${c}</a>`).join("");
$("#footBrands").innerHTML = BRANDS.map(b => `<span>${b}</span>`).join("");
$("#waFloat").href = `https://wa.me/${WHATSAPP}`;
$("#burger").onclick = () => $("#nav").classList.toggle("open");
$("#searchForm").onsubmit = e => { e.preventDefault(); filt = { brands: [], min: "", max: "", stock: false, sort: "def" }; go({ name: "shop", cat: $("#searchCat").value || "all", q: $("#searchInput").value.trim() }); };

document.addEventListener("click", e => {
  const t = e.target.closest("[data-go],[data-cat],[data-open],[data-add],[data-wish],[data-rm],[data-cq],[data-q],[data-tab],[data-acc],[data-reset],#ppAdd,#fToggle");
  if (!t) return;
  if (t.tagName === "A") e.preventDefault();
  const d = t.dataset;
  if (d.go) return go({ name: d.go });
  if (d.cat) { filt = { brands: [], min: "", max: "", stock: false, sort: "def" }; return go({ name: "shop", cat: d.cat, sub: d.sub }); }
  if (d.add) return addToCart(d.add);
  if (d.wish) return toggleWish(d.wish);
  if (d.open) return go({ name: "product", id: +d.open });
  if (d.rm) { delete cart[d.rm]; sync(); return go({ name: "cart" }, true); }
  if (d.cq) { cart[d.cq] = Math.max(1, cart[d.cq] + +d.d); sync(); return go({ name: "cart" }, true); }
  if (d.q) { const q = $("#qty"); q.value = Math.max(1, (+q.value || 1) + +d.q); return; }
  if (d.tab) { tab = d.tab; view.keep = true; return render(); }
  if ("acc" in d) { const a = t.parentElement; a.classList.toggle("open"); t.querySelector(".pm").textContent = a.classList.contains("open") ? "−" : "+"; return; }
  if ("reset" in d) { filt = { brands: [], min: "", max: "", stock: false, sort: "def" }; view.keep = true; return render(); }
  if (t.id === "ppAdd") return addToCart(view.id, Math.max(1, +$("#qty").value || 1));
  if (t.id === "fToggle") return $("#shopSide").classList.toggle("open");
});
document.addEventListener("change", e => {
  const t = e.target, d = t.dataset;
  if (d.cset) { cart[d.cset] = Math.max(1, +t.value || 1); sync(); return setTimeout(() => go({ name: "cart" }, true)); }
  if (d.brand) { filt.brands = t.checked ? [...filt.brands, d.brand] : filt.brands.filter(b => b !== d.brand); }
  else if (t.id === "fMin") filt.min = t.value; else if (t.id === "fMax") filt.max = t.value;
  else if (t.id === "fStock") filt.stock = t.checked; else if (t.id === "sort") filt.sort = t.value; else return;
  const open = $("#shopSide")?.classList.contains("open");
  setTimeout(() => { view.keep = true; render(); if (open) $("#shopSide").classList.add("open"); });
});
document.addEventListener("submit", e => {
  if (e.target.id !== "orderForm") return;
  e.preventDefault();
  const f = Object.fromEntries(new FormData(e.target));
  const items = Object.entries(cart).map(([id, q]) => ({ p: byId(id), q })).filter(i => i.p);
  const total = items.reduce((s, i) => s + i.p.price * i.q, 0) + SHIPPING;
  const msg = `Nouvelle commande :\n${items.map(i => `- ${i.p.name} x${i.q} = ${fmt(i.p.price * i.q)}`).join("\n")}\nTotal : ${fmt(total)}\n\nNom : ${f.name}\nTél : ${f.phone}\nVille : ${f.city}\nAdresse : ${f.addr}`;
  const a = document.createElement("a"); a.href = wa(msg); a.target = "_blank"; a.rel = "noopener"; document.body.appendChild(a); a.click(); a.remove();
  cart = {}; sync(); toast("✓ Commande envoyée sur WhatsApp"); go({ name: "cart" });
});

sync(); render();
}
