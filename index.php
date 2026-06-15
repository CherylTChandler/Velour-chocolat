<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Velour Chocolat — Artisan premium chocolates crafted for the discerning palate. Dark, milk, truffle, hazelnut, caramel and artisan collections." />
  <meta name="keywords" content="premium chocolate, artisan chocolate, dark chocolate, truffle gift box, luxury chocolate, gourmet chocolate" />
  <meta name="author" content="Velour Chocolat" />
  <meta property="og:title" content="Velour Chocolat — Premium Artisan Chocolates" />
  <meta property="og:description" content="Handcrafted premium chocolates for gifting and indulgence." />
  <meta property="og:type" content="website" />
  <title>Velour Chocolat — Premium Artisan Chocolates</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />

  <style>
    /* ============================================================
       CSS VARIABLES & RESET
    ============================================================ */
    :root {
      --clr-bg:         #0e0908;
      --clr-bg2:        #160d0a;
      --clr-surface:    #1e1210;
      --clr-surface2:   #2a1a14;
      --clr-gold:       #c9965a;
      --clr-gold-light: #e8ba80;
      --clr-gold-dim:   #8a6035;
      --clr-cream:      #f5ecd7;
      --clr-cream2:     #ece0c8;
      --clr-text:       #e8d8c0;
      --clr-text-muted: #9a8068;
      --clr-red:        #9e3a2e;
      --clr-border:     rgba(201,150,90,0.18);
      --font-display:   'Playfair Display', Georgia, serif;
      --font-body:      'Cormorant Garamond', Georgia, serif;
      --font-ui:        'DM Sans', sans-serif;
      --radius:         6px;
      --transition:     0.3s cubic-bezier(0.4,0,0.2,1);
      --shadow:         0 8px 40px rgba(0,0,0,0.6);
      --shadow-card:    0 4px 24px rgba(0,0,0,0.5);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body {
      background: var(--clr-bg);
      color: var(--clr-text);
      font-family: var(--font-body);
      font-size: 1.1rem;
      line-height: 1.7;
      overflow-x: hidden;
    }
    img { max-width: 100%; display: block; }
    a { color: var(--clr-gold); text-decoration: none; transition: color var(--transition); }
    a:hover { color: var(--clr-gold-light); }
    ul { list-style: none; }
    button { cursor: pointer; font-family: var(--font-ui); border: none; background: none; }
    input, textarea, select { font-family: var(--font-ui); }
    .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; }

    /* ============================================================
       UTILITY
    ============================================================ */
    .container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }
    .section-label {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--clr-gold);
      display: block;
      margin-bottom: 12px;
    }
    .section-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 600;
      color: var(--clr-cream);
      line-height: 1.2;
    }
    .section-title em { font-style: italic; color: var(--clr-gold-light); }
    .section-sub {
      font-size: 1.1rem;
      color: var(--clr-text-muted);
      max-width: 560px;
      margin-top: 12px;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 13px 30px;
      font-family: var(--font-ui); font-size: 0.82rem; font-weight: 500;
      letter-spacing: 0.12em; text-transform: uppercase;
      border-radius: var(--radius);
      transition: all var(--transition);
    }
    .btn-primary {
      background: var(--clr-gold);
      color: #1a0d08;
    }
    .btn-primary:hover { background: var(--clr-gold-light); color: #1a0d08; transform: translateY(-2px); box-shadow: 0 6px 24px rgba(201,150,90,0.35); }
    .btn-outline {
      border: 1px solid var(--clr-border);
      color: var(--clr-gold);
    }
    .btn-outline:hover { border-color: var(--clr-gold); background: rgba(201,150,90,0.08); }
    .btn-ghost { color: var(--clr-text-muted); }
    .btn-ghost:hover { color: var(--clr-gold); }
    .divider { width: 60px; height: 1px; background: var(--clr-gold-dim); margin: 20px 0; }
    .tag {
      display: inline-block;
      padding: 3px 10px;
      border: 1px solid var(--clr-border);
      border-radius: 20px;
      font-family: var(--font-ui);
      font-size: 0.7rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--clr-gold);
    }

    /* ============================================================
       HEADER / NAV
    ============================================================ */
    #header {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      transition: background var(--transition), box-shadow var(--transition);
    }
    #header.scrolled {
      background: rgba(14,9,8,0.95);
      backdrop-filter: blur(12px);
      box-shadow: 0 2px 20px rgba(0,0,0,0.5);
    }
    .header-inner {
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 24px;
      max-width: 1240px; margin: 0 auto;
    }
    .logo {
      font-family: var(--font-display);
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--clr-cream);
      letter-spacing: 0.03em;
    }
    .logo span { color: var(--clr-gold); }
    .nav-links { display: flex; align-items: center; gap: 32px; }
    .nav-links a {
      font-family: var(--font-ui);
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
      transition: color var(--transition);
    }
    .nav-links a:hover { color: var(--clr-gold-light); }
    .header-actions { display: flex; align-items: center; gap: 16px; }
    .search-toggle, .cart-btn, .menu-btn {
      background: none; border: none;
      color: var(--clr-text-muted);
      font-size: 1.2rem;
      width: 40px; height: 40px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      transition: all var(--transition);
    }
    .search-toggle:hover, .cart-btn:hover { color: var(--clr-gold); background: rgba(201,150,90,0.1); }
    .cart-btn { position: relative; }
    .cart-count {
      position: absolute; top: 4px; right: 4px;
      width: 16px; height: 16px;
      background: var(--clr-gold);
      color: #1a0d08;
      font-family: var(--font-ui);
      font-size: 0.6rem;
      font-weight: 700;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      display: none;
    }
    .menu-btn { display: none; }

    /* Search Bar */
    .search-bar {
      position: fixed; top: 80px; left: 0; right: 0; z-index: 999;
      background: var(--clr-surface);
      border-bottom: 1px solid var(--clr-border);
      padding: 16px 24px;
      transform: translateY(-110%);
      transition: transform var(--transition);
    }
    .search-bar.open { transform: translateY(0); }
    .search-bar-inner {
      max-width: 600px; margin: 0 auto;
      display: flex; gap: 12px; align-items: center;
    }
    .search-bar input {
      flex: 1;
      background: var(--clr-surface2);
      border: 1px solid var(--clr-border);
      border-radius: var(--radius);
      padding: 12px 16px;
      color: var(--clr-text);
      font-size: 1rem;
      outline: none;
    }
    .search-bar input:focus { border-color: var(--clr-gold); }
    .search-bar input::placeholder { color: var(--clr-text-muted); }

    /* Mobile Menu */
    .mobile-menu {
      display: none;
      position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 2000;
      background: var(--clr-bg2);
      flex-direction: column; align-items: center; justify-content: center;
      gap: 32px;
    }
    .mobile-menu.open { display: flex; }
    .mobile-menu a {
      font-family: var(--font-display);
      font-size: 2rem;
      color: var(--clr-cream);
    }
    .mobile-menu a:hover { color: var(--clr-gold); }
    .mobile-menu-close {
      position: absolute; top: 24px; right: 24px;
      font-size: 1.6rem; color: var(--clr-text-muted);
    }

    /* ============================================================
       HERO
    ============================================================ */
    #hero {
      min-height: 100vh;
      display: flex; align-items: center;
      position: relative;
      overflow: hidden;
      padding: 120px 0 80px;
      background: radial-gradient(ellipse 80% 60% at 60% 40%, #2d1308 0%, #0e0908 70%);
    }
    .hero-bg-orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.25;
      pointer-events: none;
    }
    .hero-bg-orb.orb1 { width: 600px; height: 600px; background: #6b2a10; top: -100px; right: -100px; }
    .hero-bg-orb.orb2 { width: 400px; height: 400px; background: #c9965a; bottom: -100px; left: 10%; }
    .hero-inner {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 60px; align-items: center;
    }
    .hero-content { animation: fadeUp 0.9s ease both; }
    .hero-eyebrow {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 24px;
    }
    .hero-eyebrow span {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: var(--clr-gold);
    }
    .hero-eyebrow::before {
      content: ''; width: 32px; height: 1px;
      background: var(--clr-gold-dim); flex-shrink: 0;
    }
    .hero-title {
      font-family: var(--font-display);
      font-size: clamp(2.5rem, 5.5vw, 4.5rem);
      font-weight: 700;
      color: var(--clr-cream);
      line-height: 1.1;
      margin-bottom: 24px;
    }
    .hero-title em { color: var(--clr-gold-light); font-style: italic; }
    .hero-desc {
      font-size: 1.15rem;
      color: var(--clr-text-muted);
      max-width: 440px;
      margin-bottom: 36px;
    }
    .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
    .hero-stats {
      display: flex; gap: 40px; margin-top: 48px;
      padding-top: 40px;
      border-top: 1px solid var(--clr-border);
    }
    .hero-stat-num {
      font-family: var(--font-display);
      font-size: 1.8rem;
      font-weight: 600;
      color: var(--clr-gold-light);
    }
    .hero-stat-label {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
    }
    .hero-visual {
      display: flex; justify-content: center; align-items: center;
      animation: fadeUp 0.9s 0.2s ease both;
    }
    .hero-card {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 16px;
      padding: 40px;
      text-align: center;
      max-width: 360px;
      width: 100%;
      box-shadow: var(--shadow);
      position: relative;
    }
    .hero-card::before {
      content: '';
      position: absolute; inset: -1px;
      border-radius: 17px;
      background: linear-gradient(135deg, rgba(201,150,90,0.3), transparent 60%);
      pointer-events: none;
    }
    .hero-card-icon {
      font-size: 4rem; margin-bottom: 20px;
    }
    .hero-card-title {
      font-family: var(--font-display);
      font-size: 1.5rem;
      color: var(--clr-cream);
      margin-bottom: 8px;
    }
    .hero-card-desc { color: var(--clr-text-muted); font-size: 1rem; margin-bottom: 24px; }
    .hero-card-price {
      font-family: var(--font-display);
      font-size: 2rem;
      color: var(--clr-gold);
      margin-bottom: 20px;
    }

    /* ============================================================
       MARQUEE BANNER
    ============================================================ */
    .marquee-wrap {
      overflow: hidden;
      background: var(--clr-surface);
      border-top: 1px solid var(--clr-border);
      border-bottom: 1px solid var(--clr-border);
      padding: 14px 0;
    }
    .marquee-track {
      display: flex; gap: 60px;
      animation: marquee 28s linear infinite;
      width: max-content;
    }
    .marquee-item {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
      white-space: nowrap;
      display: flex; align-items: center; gap: 20px;
    }
    .marquee-item::before { content: '✦'; color: var(--clr-gold); font-size: 0.6rem; }

    /* ============================================================
       FEATURED PRODUCTS
    ============================================================ */
    #products {
      padding: 100px 0;
    }
    .products-header {
      display: flex; align-items: flex-end; justify-content: space-between;
      margin-bottom: 56px;
      gap: 20px;
    }
    .filter-row {
      display: flex; gap: 10px; flex-wrap: wrap;
      margin-bottom: 40px;
    }
    .filter-btn {
      padding: 8px 18px;
      border: 1px solid var(--clr-border);
      border-radius: 20px;
      font-family: var(--font-ui);
      font-size: 0.72rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
      background: none;
      transition: all var(--transition);
    }
    .filter-btn.active, .filter-btn:hover {
      border-color: var(--clr-gold);
      color: var(--clr-gold);
      background: rgba(201,150,90,0.08);
    }
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 28px;
    }
    .product-card {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 12px;
      overflow: hidden;
      transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
      position: relative;
    }
    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 48px rgba(0,0,0,0.6);
      border-color: rgba(201,150,90,0.3);
    }
    .product-img-wrap {
      height: 220px;
      overflow: hidden;
      position: relative;
      background: var(--clr-surface2);
    }
    .product-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .product-card:hover .product-img-wrap img { transform: scale(1.06); }
    .product-placeholder {
      width: 100%; height: 100%;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 10px;
      background: linear-gradient(135deg, var(--clr-surface2) 0%, #1a1008 100%);
    }
    .product-placeholder .ph-icon { font-size: 3rem; opacity: 0.5; }
    .product-placeholder .ph-text {
      font-family: var(--font-ui);
      font-size: 0.65rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
      text-align: center;
      padding: 0 16px;
    }
    .product-badge {
      position: absolute; top: 12px; left: 12px;
      background: var(--clr-gold);
      color: #1a0d08;
      font-family: var(--font-ui);
      font-size: 0.62rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 20px;
    }
    .product-wishlist {
      position: absolute; top: 10px; right: 10px;
      background: rgba(14,9,8,0.7);
      border: 1px solid var(--clr-border);
      color: var(--clr-text-muted);
      width: 34px; height: 34px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 0.9rem;
      transition: all var(--transition);
      cursor: pointer;
    }
    .product-wishlist:hover { color: #c0392b; border-color: #c0392b; }
    .product-info { padding: 20px; }
    .product-cat {
      font-family: var(--font-ui);
      font-size: 0.65rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--clr-gold-dim);
      margin-bottom: 6px;
    }
    .product-name {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 600;
      color: var(--clr-cream);
      margin-bottom: 6px;
      line-height: 1.3;
    }
    .product-desc { font-size: 0.92rem; color: var(--clr-text-muted); margin-bottom: 14px; line-height: 1.5; }
    .product-stars { display: flex; gap: 2px; margin-bottom: 14px; }
    .star { color: var(--clr-gold); font-size: 0.78rem; }
    .star.empty { color: var(--clr-surface2); }
    .rating-count { font-family: var(--font-ui); font-size: 0.7rem; color: var(--clr-text-muted); margin-left: 6px; }
    .product-footer {
      display: flex; align-items: center; justify-content: space-between;
      margin-top: 4px;
    }
    .product-price {
      font-family: var(--font-display);
      font-size: 1.4rem;
      font-weight: 600;
      color: var(--clr-gold-light);
    }
    .add-to-cart-btn {
      display: flex; align-items: center; gap: 6px;
      padding: 9px 18px;
      background: rgba(201,150,90,0.12);
      border: 1px solid var(--clr-border);
      border-radius: var(--radius);
      font-family: var(--font-ui);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--clr-gold);
      transition: all var(--transition);
    }
    .add-to-cart-btn:hover {
      background: var(--clr-gold);
      border-color: var(--clr-gold);
      color: #1a0d08;
      transform: translateY(-1px);
    }

    /* ============================================================
       CART SIDEBAR
    ============================================================ */
    .cart-overlay {
      position: fixed; inset: 0; z-index: 1500;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(4px);
      opacity: 0; pointer-events: none;
      transition: opacity var(--transition);
    }
    .cart-overlay.open { opacity: 1; pointer-events: all; }
    .cart-sidebar {
      position: fixed; top: 0; right: 0; bottom: 0; z-index: 1600;
      width: min(440px, 100vw);
      background: var(--clr-bg2);
      border-left: 1px solid var(--clr-border);
      display: flex; flex-direction: column;
      transform: translateX(100%);
      transition: transform var(--transition);
    }
    .cart-sidebar.open { transform: translateX(0); }
    .cart-header {
      display: flex; align-items: center; justify-content: space-between;
      padding: 24px;
      border-bottom: 1px solid var(--clr-border);
    }
    .cart-header h2 {
      font-family: var(--font-display);
      font-size: 1.3rem;
      color: var(--clr-cream);
    }
    .cart-close {
      color: var(--clr-text-muted); font-size: 1.2rem;
      width: 36px; height: 36px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      transition: all var(--transition);
    }
    .cart-close:hover { color: var(--clr-gold); background: rgba(201,150,90,0.1); }
    .cart-items { flex: 1; overflow-y: auto; padding: 20px 24px; }
    .cart-empty {
      text-align: center; padding: 60px 20px;
      color: var(--clr-text-muted);
    }
    .cart-empty-icon { font-size: 3rem; margin-bottom: 16px; opacity: 0.4; }
    .cart-empty p { font-size: 1rem; }
    .cart-item {
      display: flex; gap: 14px;
      padding: 16px 0;
      border-bottom: 1px solid var(--clr-border);
    }
    .cart-item-img {
      width: 70px; height: 70px;
      border-radius: 8px;
      overflow: hidden;
      background: var(--clr-surface2);
      flex-shrink: 0;
    }
    .cart-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .cart-item-img .ph-small {
      width: 100%; height: 100%;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.6rem;
    }
    .cart-item-info { flex: 1; }
    .cart-item-name {
      font-family: var(--font-display);
      font-size: 0.95rem;
      color: var(--clr-cream);
      margin-bottom: 4px;
    }
    .cart-item-price { color: var(--clr-gold); font-size: 0.9rem; margin-bottom: 10px; }
    .qty-control { display: flex; align-items: center; gap: 10px; }
    .qty-btn {
      width: 28px; height: 28px;
      border: 1px solid var(--clr-border);
      border-radius: 4px;
      color: var(--clr-text-muted);
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem;
      transition: all var(--transition);
    }
    .qty-btn:hover { border-color: var(--clr-gold); color: var(--clr-gold); }
    .qty-num { font-family: var(--font-ui); font-size: 0.9rem; color: var(--clr-cream); min-width: 20px; text-align: center; }
    .cart-item-remove {
      color: var(--clr-text-muted); font-size: 0.8rem;
      align-self: flex-start;
      margin-top: 2px;
      transition: color var(--transition);
    }
    .cart-item-remove:hover { color: #e74c3c; }
    .cart-footer {
      padding: 20px 24px;
      border-top: 1px solid var(--clr-border);
    }
    .cart-total-row {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 16px;
    }
    .cart-total-label {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
    }
    .cart-total-amt {
      font-family: var(--font-display);
      font-size: 1.5rem;
      color: var(--clr-gold-light);
    }

    /* ============================================================
       ABOUT SECTION
    ============================================================ */
    #about {
      padding: 100px 0;
      background: var(--clr-bg2);
      border-top: 1px solid var(--clr-border);
    }
    .about-inner {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 80px; align-items: center;
    }
    .about-visual {
      position: relative;
    }
    .about-img-main {
      background: var(--clr-surface2);
      border: 1px solid var(--clr-border);
      border-radius: 16px;
      height: 400px;
      display: flex; align-items: center; justify-content: center;
      font-size: 5rem;
    }
    .about-badge {
      position: absolute; bottom: -20px; right: -20px;
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 12px;
      padding: 20px;
      text-align: center;
    }
    .about-badge-num {
      font-family: var(--font-display);
      font-size: 2rem;
      color: var(--clr-gold);
    }
    .about-badge-text {
      font-family: var(--font-ui);
      font-size: 0.68rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
    }
    .about-content .section-title { margin-bottom: 16px; }
    .about-content p { color: var(--clr-text-muted); margin-bottom: 20px; line-height: 1.8; }
    .about-features { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 32px; }
    .about-feat {
      display: flex; gap: 14px; align-items: flex-start;
    }
    .about-feat-icon {
      font-size: 1.4rem; flex-shrink: 0; margin-top: 2px;
    }
    .about-feat-title {
      font-family: var(--font-ui);
      font-size: 0.8rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--clr-gold);
      margin-bottom: 4px;
    }
    .about-feat p { font-size: 0.88rem; color: var(--clr-text-muted); margin: 0; }

    /* ============================================================
       TESTIMONIALS
    ============================================================ */
    #testimonials {
      padding: 100px 0;
      overflow: hidden;
    }
    .testimonials-header { text-align: center; margin-bottom: 60px; }
    .testimonials-header .divider { margin: 20px auto; }
    .testimonials-grid {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
    }
    .testimonial-card {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 12px;
      padding: 32px;
      transition: border-color var(--transition);
    }
    .testimonial-card:hover { border-color: rgba(201,150,90,0.3); }
    .testimonial-quote {
      font-family: var(--font-display);
      font-size: 2.5rem;
      color: var(--clr-gold-dim);
      line-height: 1;
      margin-bottom: 16px;
    }
    .testimonial-text {
      font-style: italic;
      color: var(--clr-text-muted);
      font-size: 1rem;
      line-height: 1.7;
      margin-bottom: 24px;
    }
    .testimonial-author {
      display: flex; align-items: center; gap: 12px;
    }
    .testimonial-avatar {
      width: 44px; height: 44px; border-radius: 50%;
      background: var(--clr-surface2);
      border: 2px solid var(--clr-border);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem;
      flex-shrink: 0;
    }
    .testimonial-name {
      font-family: var(--font-ui); font-size: 0.85rem; font-weight: 500;
      color: var(--clr-cream);
    }
    .testimonial-role { font-size: 0.75rem; color: var(--clr-text-muted); }

    /* ============================================================
       FAQ
    ============================================================ */
    #faq {
      padding: 100px 0;
      background: var(--clr-bg2);
      border-top: 1px solid var(--clr-border);
    }
    .faq-inner { display: grid; grid-template-columns: 1fr 2fr; gap: 80px; }
    .faq-list { display: flex; flex-direction: column; gap: 12px; }
    .faq-item {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 8px;
      overflow: hidden;
    }
    .faq-question {
      width: 100%; text-align: left;
      padding: 20px 24px;
      display: flex; align-items: center; justify-content: space-between;
      font-family: var(--font-ui);
      font-size: 0.92rem;
      font-weight: 500;
      color: var(--clr-cream);
      transition: color var(--transition);
    }
    .faq-question:hover { color: var(--clr-gold); }
    .faq-icon { font-size: 1.2rem; color: var(--clr-gold-dim); transition: transform var(--transition); }
    .faq-item.open .faq-icon { transform: rotate(45deg); }
    .faq-answer {
      max-height: 0; overflow: hidden;
      transition: max-height 0.4s ease;
    }
    .faq-item.open .faq-answer { max-height: 200px; }
    .faq-answer-inner {
      padding: 0 24px 20px;
      font-size: 0.92rem;
      color: var(--clr-text-muted);
      line-height: 1.7;
    }

    /* ============================================================
       NEWSLETTER
    ============================================================ */
    #newsletter {
      padding: 100px 0;
    }
    .newsletter-inner {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 16px;
      padding: 60px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .newsletter-inner::before {
      content: '';
      position: absolute; inset: 0;
      background: radial-gradient(ellipse 60% 60% at 50% 50%, rgba(201,150,90,0.07) 0%, transparent 70%);
      pointer-events: none;
    }
    .newsletter-inner .section-title { margin-bottom: 12px; }
    .newsletter-form {
      display: flex; gap: 12px; max-width: 500px; margin: 28px auto 0;
    }
    .newsletter-form input {
      flex: 1;
      background: var(--clr-surface2);
      border: 1px solid var(--clr-border);
      border-radius: var(--radius);
      padding: 14px 18px;
      color: var(--clr-text);
      font-size: 0.95rem;
      outline: none;
      transition: border-color var(--transition);
    }
    .newsletter-form input:focus { border-color: var(--clr-gold); }
    .newsletter-form input::placeholder { color: var(--clr-text-muted); }
    .nl-success {
      display: none; color: var(--clr-gold);
      font-family: var(--font-ui); font-size: 0.9rem;
      margin-top: 12px;
    }

    /* ============================================================
       CHECKOUT SECTION
    ============================================================ */
    #checkout {
      padding: 100px 0;
      background: var(--clr-bg2);
      border-top: 1px solid var(--clr-border);
      display: none;
    }
    #checkout.visible { display: block; }
    .checkout-grid {
      display: grid; grid-template-columns: 1.4fr 1fr; gap: 48px;
    }
    .form-section-title {
      font-family: var(--font-display);
      font-size: 1.2rem;
      color: var(--clr-cream);
      margin-bottom: 20px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--clr-border);
    }
    .form-group { margin-bottom: 16px; }
    .form-group label {
      display: block;
      font-family: var(--font-ui);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--clr-text-muted);
      margin-bottom: 6px;
    }
    .form-group input, .form-group select, .form-group textarea {
      width: 100%;
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: var(--radius);
      padding: 12px 16px;
      color: var(--clr-text);
      font-size: 0.95rem;
      outline: none;
      transition: border-color var(--transition);
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
      border-color: var(--clr-gold);
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .order-summary-box {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 12px;
      padding: 28px;
    }
    .order-summary-item {
      display: flex; justify-content: space-between; align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid rgba(201,150,90,0.1);
      font-size: 0.9rem;
    }
    .order-summary-item:last-of-type { border-bottom: none; }
    .order-summary-item span:first-child { color: var(--clr-text-muted); }
    .order-summary-item span:last-child { color: var(--clr-cream); }
    .order-grand-total {
      display: flex; justify-content: space-between; align-items: center;
      padding-top: 16px;
      margin-top: 16px;
      border-top: 1px solid var(--clr-border);
    }
    .order-grand-total .label {
      font-family: var(--font-ui); font-size: 0.72rem;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--clr-text-muted);
    }
    .order-grand-total .amt {
      font-family: var(--font-display); font-size: 1.6rem;
      color: var(--clr-gold-light);
    }

    /* ============================================================
       ORDERS PAGE
    ============================================================ */
    #orders {
      padding: 100px 0;
      display: none;
    }
    #orders.visible { display: block; }
    .order-card {
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 12px;
      margin-bottom: 20px;
      overflow: hidden;
    }
    .order-card-header {
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 24px;
      border-bottom: 1px solid var(--clr-border);
      flex-wrap: wrap; gap: 12px;
    }
    .order-id {
      font-family: var(--font-ui); font-size: 0.8rem;
      letter-spacing: 0.1em; color: var(--clr-gold);
    }
    .order-date { font-size: 0.85rem; color: var(--clr-text-muted); }
    .order-status {
      padding: 4px 12px;
      border-radius: 20px;
      font-family: var(--font-ui);
      font-size: 0.68rem;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }
    .order-status.confirmed { background: rgba(39,174,96,0.15); color: #2ecc71; border: 1px solid rgba(39,174,96,0.3); }
    .order-items { padding: 16px 24px; }
    .order-item-row {
      display: flex; justify-content: space-between; align-items: center;
      padding: 8px 0;
      font-size: 0.9rem;
    }
    .order-item-row span:first-child { color: var(--clr-text-muted); }
    .order-total-row {
      padding: 16px 24px;
      border-top: 1px solid var(--clr-border);
      display: flex; justify-content: space-between; align-items: center;
    }
    .order-total-row .label {
      font-family: var(--font-ui); font-size: 0.72rem;
      letter-spacing: 0.12em; text-transform: uppercase; color: var(--clr-text-muted);
    }
    .order-total-row .amt {
      font-family: var(--font-display); font-size: 1.3rem; color: var(--clr-gold);
    }
    .orders-empty { text-align: center; padding: 80px 20px; color: var(--clr-text-muted); }
    .orders-empty-icon { font-size: 3.5rem; margin-bottom: 20px; opacity: 0.3; }

    /* ============================================================
       STATIC PAGES (Privacy, Terms, About, Contact)
    ============================================================ */
    .static-page {
      padding: 120px 0 80px;
      display: none;
    }
    .static-page.visible { display: block; }
    .static-page-inner { max-width: 780px; margin: 0 auto; }
    .static-page-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3rem);
      color: var(--clr-cream);
      margin-bottom: 12px;
    }
    .static-page-date {
      font-family: var(--font-ui); font-size: 0.8rem;
      color: var(--clr-text-muted);
      margin-bottom: 40px;
    }
    .static-page h2 {
      font-family: var(--font-display);
      font-size: 1.3rem; color: var(--clr-gold);
      margin: 36px 0 12px;
    }
    .static-page p { color: var(--clr-text-muted); margin-bottom: 16px; line-height: 1.8; }
    .static-page ul { margin-bottom: 16px; padding-left: 20px; }
    .static-page ul li { color: var(--clr-text-muted); margin-bottom: 8px; list-style: disc; }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 40px; }
    .contact-info-item { display: flex; gap: 16px; align-items: flex-start; margin-bottom: 20px; }
    .contact-info-icon { font-size: 1.4rem; }
    .contact-info-label {
      font-family: var(--font-ui); font-size: 0.72rem;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: var(--clr-gold-dim); margin-bottom: 4px;
    }
    .contact-info-val { font-size: 0.95rem; color: var(--clr-text-muted); }

    /* ============================================================
       FOOTER
    ============================================================ */
    #footer {
      background: var(--clr-bg2);
      border-top: 1px solid var(--clr-border);
      padding: 60px 0 30px;
    }
    .footer-grid {
      display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr;
      gap: 48px; margin-bottom: 48px;
    }
    .footer-brand .logo { font-size: 1.3rem; margin-bottom: 14px; }
    .footer-brand p { font-size: 0.88rem; color: var(--clr-text-muted); line-height: 1.7; margin-bottom: 20px; }
    .footer-socials { display: flex; gap: 10px; }
    .footer-social {
      width: 36px; height: 36px;
      border: 1px solid var(--clr-border);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: var(--clr-text-muted); font-size: 0.85rem;
      transition: all var(--transition);
    }
    .footer-social:hover { border-color: var(--clr-gold); color: var(--clr-gold); }
    .footer-col-title {
      font-family: var(--font-ui);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--clr-gold);
      margin-bottom: 20px;
    }
    .footer-links { display: flex; flex-direction: column; gap: 10px; }
    .footer-links a {
      font-size: 0.88rem;
      color: var(--clr-text-muted);
      transition: color var(--transition);
    }
    .footer-links a:hover { color: var(--clr-gold-light); }
    .footer-bottom {
      border-top: 1px solid var(--clr-border);
      padding-top: 24px;
    }
    .footer-bottom-inner {
      display: flex; align-items: flex-start; justify-content: space-between;
      gap: 20px; flex-wrap: wrap;
    }
    .footer-copy {
      font-size: 0.8rem; color: var(--clr-text-muted);
    }
    .footer-disclaimer {
      font-size: 0.72rem; color: var(--clr-text-muted);
      max-width: 560px; line-height: 1.6;
    }
    .footer-disclaimer a { color: var(--clr-gold-dim); }

    /* ============================================================
       BACK TO TOP
    ============================================================ */
    #back-top {
      position: fixed; bottom: 28px; right: 28px; z-index: 800;
      width: 44px; height: 44px;
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: var(--clr-gold); font-size: 1rem;
      opacity: 0; pointer-events: none;
      transition: all var(--transition);
      box-shadow: var(--shadow-card);
    }
    #back-top.visible { opacity: 1; pointer-events: all; }
    #back-top:hover { background: var(--clr-gold); color: #1a0d08; transform: translateY(-3px); }

    /* ============================================================
       TOAST NOTIFICATION
    ============================================================ */
    .toast {
      position: fixed; bottom: 80px; left: 50%; z-index: 3000;
      transform: translateX(-50%) translateY(20px);
      background: var(--clr-surface);
      border: 1px solid var(--clr-border);
      border-left: 3px solid var(--clr-gold);
      border-radius: 8px;
      padding: 14px 20px;
      font-family: var(--font-ui); font-size: 0.85rem;
      color: var(--clr-cream);
      opacity: 0; pointer-events: none;
      transition: all var(--transition);
      white-space: nowrap;
      box-shadow: var(--shadow);
    }
    .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); pointer-events: all; }

    /* ============================================================
       ANIMATIONS
    ============================================================ */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes marquee {
      from { transform: translateX(0); }
      to   { transform: translateX(-50%); }
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .fade-in { animation: fadeUp 0.7s ease both; }
    .fade-in-delay-1 { animation-delay: 0.1s; }
    .fade-in-delay-2 { animation-delay: 0.2s; }
    .fade-in-delay-3 { animation-delay: 0.3s; }

    /* Loading spinner */
    .spinner {
      width: 20px; height: 20px;
      border: 2px solid rgba(201,150,90,0.3);
      border-top-color: var(--clr-gold);
      border-radius: 50%;
      animation: spin 0.7s linear infinite;
      display: inline-block;
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 1024px) {
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
      .about-inner { gap: 40px; }
      .faq-inner { grid-template-columns: 1fr; gap: 32px; }
      .checkout-grid { grid-template-columns: 1fr; }
      .testimonials-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .menu-btn { display: flex; }
      .hero-inner { grid-template-columns: 1fr; }
      .hero-visual { display: none; }
      .hero-stats { gap: 24px; }
      .products-header { flex-direction: column; align-items: flex-start; }
      .about-inner { grid-template-columns: 1fr; }
      .about-badge { right: 0; }
      .testimonials-grid { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; gap: 28px; }
      .newsletter-form { flex-direction: column; }
      .contact-grid { grid-template-columns: 1fr; }
      .form-row { grid-template-columns: 1fr; }
      .about-features { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
      .container { padding: 0 16px; }
      .hero-actions { flex-direction: column; }
      .hero-title { font-size: 2.2rem; }
      .hero-stats { flex-wrap: wrap; }
      .newsletter-inner { padding: 36px 24px; }
    }
  </style>

  <!-- 100% privacy-first analytics -->
<script async src="https://scripts.simpleanalyticscdn.com/latest.js"></script>

  
</head>
<body>

  <!-- ============================================================
       HEADER
  ============================================================ -->
  <header id="header" role="banner">
    <div class="header-inner">
      <!-- Logo -->
      <a href="#home" class="logo" aria-label="Velour Chocolat Home">
        Velour <span>Chocolat</span>
      </a>

      <!-- Desktop Nav -->
      <nav class="nav-links" aria-label="Primary Navigation">
        <a href="#home"         onclick="showSection('home')">Home</a>
        <a href="#products"     onclick="showSection('home')">Shop</a>
        <a href="#about"        onclick="showSection('home')">About</a>
        <a href="#testimonials" onclick="showSection('home')">Reviews</a>
        <a href="#faq"          onclick="showSection('home')">FAQ</a>
        <a href="#orders"       onclick="showSection('orders')">My Orders</a>
      </nav>

      <!-- Actions -->
      <div class="header-actions">
        <button class="search-toggle" aria-label="Toggle search" onclick="toggleSearch()">🔍</button>
        <button class="cart-btn" aria-label="Open cart" onclick="openCart()">
          🛒 <span class="cart-count" id="cartCount">0</span>
        </button>
        <button class="menu-btn" aria-label="Open menu" onclick="openMobileMenu()">☰</button>
      </div>
    </div>
  </header>

  <!-- Search Bar -->
  <div class="search-bar" id="searchBar" role="search" aria-label="Search products">
    <div class="search-bar-inner">
      <input type="search" id="searchInput" placeholder="Search chocolates, truffles, gifts…"
        aria-label="Search products" oninput="handleSearch(this.value)" />
      <button class="btn btn-primary" onclick="toggleSearch()">Close</button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation menu">
    <button class="mobile-menu-close" aria-label="Close menu" onclick="closeMobileMenu()">✕</button>
    <a href="#home"         onclick="showSection('home');closeMobileMenu()">Home</a>
    <a href="#products"     onclick="showSection('home');closeMobileMenu()">Shop</a>
    <a href="#about"        onclick="showSection('home');closeMobileMenu()">About</a>
    <a href="#testimonials" onclick="showSection('home');closeMobileMenu()">Reviews</a>
    <a href="#orders"       onclick="showSection('orders');closeMobileMenu()">My Orders</a>
    <a href="#checkout"     onclick="showSection('checkout');closeMobileMenu()">Checkout</a>
  </div>

  <!-- ============================================================
       MAIN CONTENT
  ============================================================ -->
  <main id="mainContent">

    <!-- ======================================================
         HOME SECTION (Hero + Products + About + Testimonials + FAQ + Newsletter)
    ====================================================== -->
    <div id="sectionHome">

      <!-- HERO -->
      <section id="home" aria-label="Hero Banner">
        <div class="hero-bg-orb orb1"></div>
        <div class="hero-bg-orb orb2"></div>
        <div class="container">
          <div class="hero-inner">
            <div class="hero-content">
              <div class="hero-eyebrow">
                <span>Handcrafted in Small Batches</span>
              </div>
              <h1 class="hero-title">
                Pure <em>Indulgence,</em><br/>
                Artfully Crafted
              </h1>
              <p class="hero-desc">
                Premium chocolates made with single-origin cacao, natural ingredients,
                and decades of confectionery artistry. Every piece tells a story.
              </p>
              <div class="hero-actions">
                <button class="btn btn-primary" onclick="document.getElementById('products').scrollIntoView({behavior:'smooth'})">
                  Shop Now ↓
                </button>
                <button class="btn btn-outline" onclick="showSection('about-us')">
                  Our Story
                </button>
              </div>
              <div class="hero-stats">
                <div>
                  <div class="hero-stat-num">12+</div>
                  <div class="hero-stat-label">Years of craft</div>
                </div>
                <div>
                  <div class="hero-stat-num">40K+</div>
                  <div class="hero-stat-label">Happy customers</div>
                </div>
                <div>
                  <div class="hero-stat-num">100%</div>
                  <div class="hero-stat-label">Natural ingredients</div>
                </div>
              </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
              <div class="hero-card">
                <div class="hero-card-icon">🍫</div>
                <div class="hero-card-title">Dark Noir Reserve</div>
                <div class="hero-card-desc">85% Single-Origin Cacao · Limited Edition</div>
                <div class="hero-card-price">₹1,499</div>
                <button class="btn btn-primary" style="width:100%;justify-content:center;"
                  onclick="addToCartById(1)">Add to Cart</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- MARQUEE -->
      <div class="marquee-wrap" aria-hidden="true">
        <div class="marquee-track" id="marqueeTrack"></div>
      </div>

      <!-- PRODUCTS -->
      <section id="products" aria-labelledby="products-title">
        <div class="container">
          <div class="products-header">
            <div>
              <span class="section-label">Our Collection</span>
              <h2 class="section-title" id="products-title">
                Premium <em>Selections</em>
              </h2>
              <p class="section-sub">Each creation is a harmonious blend of heritage and innovation.</p>
            </div>
            <a href="#" class="btn btn-outline" onclick="return false;">View All</a>
          </div>

          <!-- Filter Buttons -->
          <div class="filter-row" role="group" aria-label="Filter by category">
            <button class="filter-btn active" data-filter="all" onclick="filterProducts('all',this)">All</button>
            <button class="filter-btn" data-filter="Dark Chocolate"    onclick="filterProducts('Dark Chocolate',this)">Dark</button>
            <button class="filter-btn" data-filter="Milk Chocolate"    onclick="filterProducts('Milk Chocolate',this)">Milk</button>
            <button class="filter-btn" data-filter="Truffle"           onclick="filterProducts('Truffle',this)">Truffle</button>
            <button class="filter-btn" data-filter="Hazelnut"          onclick="filterProducts('Hazelnut',this)">Hazelnut</button>
            <button class="filter-btn" data-filter="Caramel"           onclick="filterProducts('Caramel',this)">Caramel</button>
            <button class="filter-btn" data-filter="Artisan"           onclick="filterProducts('Artisan',this)">Artisan</button>
          </div>

          <!-- Products Grid (dynamically populated) -->
          <div class="products-grid" id="productsGrid" aria-live="polite"></div>
        </div>
      </section>

      <!-- ABOUT -->
      <section id="about" aria-labelledby="about-title">
        <div class="container">
          <div class="about-inner">
            <div class="about-visual">
              <div class="about-img-main" aria-hidden="true">🍫</div>
              <div class="about-badge">
                <div class="about-badge-num">2012</div>
                <div class="about-badge-text">Est.</div>
              </div>
            </div>
            <div class="about-content">
              <span class="section-label">Who We Are</span>
              <h2 class="section-title" id="about-title">Crafted with <em>Passion</em></h2>
              <div class="divider"></div>
              <p>Velour Chocolat was born from a simple desire: to make chocolate that matters. Using single-origin cacao sourced directly from small-hold farmers in Ecuador, Ghana, and Vietnam, we craft every bar and truffle with meticulous care.</p>
              <p>Our chocolatiers have trained across Europe and Asia, blending classical European technique with contemporary flavour profiles. No artificial colours. No emulsifiers. Just pure, unadulterated chocolate.</p>
              <div class="about-features">
                <div class="about-feat"><div class="about-feat-icon">🌿</div><div><div class="about-feat-title">Natural Only</div><p>Zero artificial additives</p></div></div>
                <div class="about-feat"><div class="about-feat-icon">🤝</div><div><div class="about-feat-title">Direct Trade</div><p>Ethical cacao sourcing</p></div></div>
                <div class="about-feat"><div class="about-feat-icon">🎁</div><div><div class="about-feat-title">Gift Ready</div><p>Luxurious packaging</p></div></div>
                <div class="about-feat"><div class="about-feat-icon">♻️</div><div><div class="about-feat-title">Sustainable</div><p>Eco-conscious production</p></div></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- TESTIMONIALS -->
      <section id="testimonials" aria-labelledby="testimonials-title">
        <div class="container">
          <div class="testimonials-header">
            <span class="section-label">What Customers Say</span>
            <h2 class="section-title" id="testimonials-title">Loved by <em>Connoisseurs</em></h2>
            <div class="divider"></div>
          </div>
          <div class="testimonials-grid" id="testimonialsGrid"></div>
        </div>
      </section>

      <!-- FAQ -->
      <section id="faq" aria-labelledby="faq-title">
        <div class="container">
          <div class="faq-inner">
            <div>
              <span class="section-label">Got Questions?</span>
              <h2 class="section-title" id="faq-title">Frequently <em>Asked</em></h2>
              <div class="divider"></div>
              <p class="section-sub">Can't find your answer? <a href="#" onclick="showSection('contact-us')">Contact us</a> directly.</p>
            </div>
            <div class="faq-list" id="faqList"></div>
          </div>
        </div>
      </section>

      <!-- NEWSLETTER -->
      <section id="newsletter" aria-labelledby="newsletter-title">
        <div class="container">
          <div class="newsletter-inner">
            <span class="section-label">Stay in Touch</span>
            <h2 class="section-title" id="newsletter-title">The Sweet <em>Newsletter</em></h2>
            <p class="section-sub" style="max-width:500px;margin:12px auto 0;">
              Exclusive offers, new arrivals, and artisan stories — delivered to your inbox.
            </p>
            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)" novalidate>
              <input type="email" id="nlEmail" placeholder="Your email address" aria-label="Email address" required />
              <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
            <div class="nl-success" id="nlSuccess">✓ Thank you for subscribing!</div>
          </div>
        </div>
      </section>

    </div><!-- end sectionHome -->

    <!-- ======================================================
         CHECKOUT SECTION
    ====================================================== -->
    <section id="sectionCheckout" class="static-page" aria-labelledby="checkout-title">
      <div class="container">
        <span class="section-label">Almost There</span>
        <h1 class="static-page-title" id="checkout-title">Secure Checkout</h1>
        <div class="checkout-grid" id="checkoutGrid"></div>
      </div>
    </section>

    <!-- ======================================================
         ORDERS SECTION
    ====================================================== -->
    <section id="sectionOrders" class="static-page" aria-labelledby="orders-title">
      <div class="container">
        <span class="section-label">Your History</span>
        <h1 class="static-page-title" id="orders-title">My Orders</h1>
        <div id="ordersList"></div>
      </div>
    </section>

    <!-- ======================================================
         ABOUT US PAGE
    ====================================================== -->
    <section id="sectionAboutUs" class="static-page" aria-labelledby="about-us-title">
      <div class="container">
        <div class="static-page-inner">
          <h1 class="static-page-title" id="about-us-title">About Velour Chocolat</h1>
          <div class="static-page-date">Est. 2012 · Handcrafted with Love</div>
          <h2>Our Story</h2>
          <p>Velour Chocolat was founded in 2012 by master chocolatier Émile Dumont, who after training in Lyon and Bruges, set out to create a chocolate experience rooted in transparency, quality, and pure flavour. What began in a small 200 sq ft kitchen has grown into one of the country's most celebrated artisan chocolate houses.</p>
          <h2>Our Philosophy</h2>
          <p>We believe chocolate should be experienced, not just consumed. Every product we make starts with ethically sourced, single-origin cacao beans, selected for their unique terroir. We use traditional stone-grinding methods and refuse to rush the conching process.</p>
          <h2>Certifications</h2>
          <ul>
            <li>FSSAI Certified Food Business</li>
            <li>Direct Trade Partner with farms in Ecuador & Ghana</li>
            <li>Plastic-neutral packaging since 2020</li>
            <li>No artificial flavours or preservatives</li>
          </ul>
          <h2>Our Team</h2>
          <p>A passionate team of 28 chocolatiers, flavour scientists, and packaging artists based in our atelier. Each member shares a singular obsession: making the best chocolate possible.</p>
          <button class="btn btn-outline" style="margin-top:20px;" onclick="showSection('home')">← Back to Shop</button>
        </div>
      </div>
    </section>

    <!-- ======================================================
         CONTACT US PAGE
    ====================================================== -->
    <section id="sectionContactUs" class="static-page" aria-labelledby="contact-title">
      <div class="container">
        <div class="static-page-inner">
          <h1 class="static-page-title" id="contact-title">Contact Us</h1>
          <div class="static-page-date">We reply within 24 hours on business days</div>
          <div class="contact-grid">
            <div>
              <div class="contact-info-item">
                <div class="contact-info-icon">📍</div>
                <div><div class="contact-info-label">Address</div><div class="contact-info-val">14 Cocoa Lane, Artisan Quarter, Mumbai — 400001</div></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-info-icon">📞</div>
                <div><div class="contact-info-label">Phone</div><div class="contact-info-val">+91 98765 43210</div></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-info-icon">📧</div>
                <div><div class="contact-info-label">Email</div><div class="contact-info-val">hello@velourchocat.example</div></div>
              </div>
              <div class="contact-info-item">
                <div class="contact-info-icon">🕐</div>
                <div><div class="contact-info-label">Hours</div><div class="contact-info-val">Mon–Sat · 10:00 AM – 6:00 PM</div></div>
              </div>
            </div>
            <div>
              <div class="form-group"><label>Your Name</label><input type="text" placeholder="Arjun Sharma" /></div>
              <div class="form-group"><label>Email</label><input type="email" placeholder="arjun@example.com" /></div>
              <div class="form-group"><label>Message</label><textarea rows="5" placeholder="How can we help?"></textarea></div>
              <button class="btn btn-primary" onclick="showToast('Message sent! We\'ll be in touch soon.')">Send Message</button>
            </div>
          </div>
          <button class="btn btn-outline" style="margin-top:32px;" onclick="showSection('home')">← Back to Shop</button>
        </div>
      </div>
    </section>

    <!-- ======================================================
         PRIVACY POLICY PAGE
    ====================================================== -->
    <section id="sectionPrivacy" class="static-page" aria-labelledby="privacy-title">
      <div class="container">
        <div class="static-page-inner">
          <h1 class="static-page-title" id="privacy-title">Privacy Policy</h1>
          <div class="static-page-date">Last updated: 1 January 2025</div>
          <h2>1. Information We Collect</h2>
          <p>When you place an order or create an account, we collect your name, email address, shipping address, and payment information. We also collect anonymous usage data through cookies to improve our website experience.</p>
          <h2>2. How We Use Your Information</h2>
          <p>Your information is used exclusively to process orders, communicate shipping updates, and personalise your shopping experience. We do not sell or rent personal data to third parties.</p>
          <h2>3. Cookies & Tracking</h2>
          <p>We use essential cookies for cart functionality, analytics cookies to understand traffic, and, where you consent, advertising cookies served by third-party providers including Google. You may withdraw consent at any time via your browser settings.</p>
          <h2>4. Third-Party Advertising</h2>
          <p>This website may display advertisements provided by Google Ads and other third-party advertising networks. These partners may use cookies and web beacons to serve ads relevant to your interests. For more information, visit the <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google Privacy Policy</a>.</p>
          <h2>5. Data Retention</h2>
          <p>Order data is retained for 7 years as required by applicable law. You may request deletion of your personal account data at any time by contacting us.</p>
          <h2>6. Contact</h2>
          <p>For privacy concerns, write to: privacy@velourchocat.example</p>
          <button class="btn btn-outline" style="margin-top:20px;" onclick="showSection('home')">← Back to Shop</button>
        </div>
      </div>
    </section>

    <!-- ======================================================
         TERMS & CONDITIONS PAGE
    ====================================================== -->
    <section id="sectionTerms" class="static-page" aria-labelledby="terms-title">
      <div class="container">
        <div class="static-page-inner">
          <h1 class="static-page-title" id="terms-title">Terms &amp; Conditions</h1>
          <div class="static-page-date">Effective: 1 January 2025</div>
          <h2>1. Acceptance of Terms</h2>
          <p>By accessing or using the Velour Chocolat website, you agree to be bound by these Terms and Conditions. If you do not agree, please discontinue use immediately.</p>
          <h2>2. Product Descriptions</h2>
          <p>We strive to describe all products accurately. However, minor variations in colour, weight, and appearance may occur due to the artisan nature of our products. Such variations do not constitute grounds for a refund.</p>
          <h2>3. Pricing</h2>
          <p>All prices are displayed in Indian Rupees (₹) inclusive of applicable GST. Prices may change without prior notice. Placed orders will be honoured at the price shown at the time of checkout.</p>
          <h2>4. Payment</h2>
          <p>We accept major credit/debit cards, UPI, and net banking. Payment is processed securely through PCI-DSS compliant gateways. We do not store card details on our servers.</p>
          <h2>5. Shipping & Delivery</h2>
          <p>Orders are dispatched within 2 business days. Delivery typically takes 3–7 business days depending on the destination. We are not liable for delays caused by third-party logistics providers or customs.</p>
          <h2>6. Returns & Refunds</h2>
          <p>Perishable food items cannot be returned. If your order arrives damaged, please contact us within 48 hours of delivery with photographic evidence and we will arrange a replacement or refund.</p>
          <h2>7. Limitation of Liability</h2>
          <p>Velour Chocolat shall not be liable for any indirect, incidental, or consequential damages arising from the use of our products or services.</p>
          <button class="btn btn-outline" style="margin-top:20px;" onclick="showSection('home')">← Back to Shop</button>
        </div>
      </div>
    </section>

    <!-- ======================================================
         TERMS OF USE PAGE
    ====================================================== -->
    <section id="sectionTermsUse" class="static-page" aria-labelledby="terms-use-title">
      <div class="container">
        <div class="static-page-inner">
          <h1 class="static-page-title" id="terms-use-title">Terms of Use</h1>
          <div class="static-page-date">Effective: 1 January 2025</div>
          <h2>1. Website Use</h2>
          <p>This website is intended for personal, non-commercial use. You may not reproduce, distribute, or create derivative works from any content on this website without our written consent.</p>
          <h2>2. Intellectual Property</h2>
          <p>All branding, images, text, and design elements on this site are the property of Velour Chocolat and are protected by applicable intellectual property laws.</p>
          <h2>3. Prohibited Activities</h2>
          <ul>
            <li>Scraping or harvesting data from this website</li>
            <li>Attempting to gain unauthorised access to our systems</li>
            <li>Using this site to distribute spam or malware</li>
            <li>Impersonating Velour Chocolat or its staff</li>
          </ul>
          <h2>4. Third-Party Links</h2>
          <p>Our website may contain links to third-party sites. We are not responsible for the content, privacy practices, or accuracy of those sites.</p>
          <h2>5. Modifications</h2>
          <p>We reserve the right to modify these Terms of Use at any time. Continued use of the website constitutes acceptance of the updated terms.</p>
          <button class="btn btn-outline" style="margin-top:20px;" onclick="showSection('home')">← Back to Shop</button>
        </div>
      </div>
    </section>

  </main>

  <!-- ============================================================
       CART SIDEBAR
  ============================================================ -->
  <div class="cart-overlay" id="cartOverlay" onclick="closeCart()" aria-hidden="true"></div>
  <aside class="cart-sidebar" id="cartSidebar" role="complementary" aria-label="Shopping cart">
    <div class="cart-header">
      <h2>Your Cart</h2>
      <button class="cart-close" aria-label="Close cart" onclick="closeCart()">✕</button>
    </div>
    <div class="cart-items" id="cartItemsContainer"></div>
    <div class="cart-footer" id="cartFooter" style="display:none;">
      <div class="cart-total-row">
        <span class="cart-total-label">Subtotal</span>
        <span class="cart-total-amt" id="cartTotal">₹0</span>
      </div>
      <button class="btn btn-primary" style="width:100%;justify-content:center;margin-bottom:10px;"
        onclick="closeCart();showSection('checkout')">Proceed to Checkout →</button>
      <button class="btn btn-ghost" style="width:100%;justify-content:center;"
        onclick="closeCart()">Continue Shopping</button>
    </div>
  </aside>

  <!-- Toast Notification -->
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <!-- Back to Top -->
  <button id="back-top" aria-label="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

  <!-- ============================================================
       FOOTER
  ============================================================ -->
  <footer id="footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="logo">Velour <span>Chocolat</span></div>
          <p>Premium artisan chocolates made with single-origin cacao and a deep respect for the craft. Every bite is a celebration.</p>
          <div class="footer-socials" aria-label="Social media links">
            <a href="#" class="footer-social" aria-label="Instagram">📷</a>
            <a href="#" class="footer-social" aria-label="Facebook">f</a>
            <a href="#" class="footer-social" aria-label="Twitter/X">𝕏</a>
            <a href="#" class="footer-social" aria-label="Pinterest">📌</a>
          </div>
        </div>
        <div>
          <div class="footer-col-title">Shop</div>
          <div class="footer-links">
            <a href="#products" onclick="showSection('home')">All Products</a>
            <a href="#" onclick="filterProducts('Dark Chocolate',null);showSection('home')">Dark Chocolate</a>
            <a href="#" onclick="filterProducts('Truffle',null);showSection('home')">Truffle Boxes</a>
            <a href="#" onclick="filterProducts('Artisan',null);showSection('home')">Artisan Collections</a>
            <a href="#orders" onclick="showSection('orders')">My Orders</a>
          </div>
        </div>
        <div>
          <div class="footer-col-title">Company</div>
          <div class="footer-links">
            <a href="#" onclick="showSection('about-us')">About Us</a>
            <a href="#testimonials" onclick="showSection('home')">Reviews</a>
            <a href="#faq" onclick="showSection('home')">FAQ</a>
            <a href="#" onclick="showSection('contact-us')">Contact Us</a>
            <a href="#newsletter" onclick="showSection('home')">Newsletter</a>
          </div>
        </div>
        <div>
          <div class="footer-col-title">Legal</div>
          <div class="footer-links">
            <a href="#" onclick="showSection('privacy')">Privacy Policy</a>
            <a href="#" onclick="showSection('terms')">Terms &amp; Conditions</a>
            <a href="#" onclick="showSection('terms-use')">Terms of Use</a>
            <a href="#" onclick="showSection('contact-us')">Support</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="footer-bottom-inner">
          <div class="footer-copy">
            &copy; <span id="footerYear"></span> Velour Chocolat. All rights reserved.
          </div>
          <div class="footer-disclaimer">
            <strong>Advertising Disclosure:</strong> This website may display advertisements
            served by <a href="https://www.google.com/Ads/" target="_blank" rel="noopener">Google Ads</a>
            and other third-party advertising networks. These ads are not endorsements.
            Third-party advertisers may use cookies to serve personalised ads based on your browsing behaviour.
            We are not responsible for the content of external advertisements.
            <a href="#" onclick="showSection('privacy')">Privacy Policy</a> applies.
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- ============================================================
       JAVASCRIPT
  ============================================================ -->
  <script>
  /* =============================================================
     PRODUCTS ARRAY — Single Source of Truth
     ============================================================= */
  const products = [
    {
      id: 1,
      name: "Dark Noir Reserve Bar",
      price: 1499,
      image: "images/a.png",  // Add Product Image URL Here: Dark Noir Reserve Bar
      description: "85% single-origin Ecuadorian cacao. Deep, complex notes of cherry, tobacco, and toasted oak.",
      category: "Dark Chocolate",
      rating: 4.9,
      reviews: 312,
      badge: "Best Seller"
    },
    {
      id: 2,
      name: "Velvet Milk Assortment",
      price: 1899,
      image: "images/b.png",  // Add Product Image URL Here: Velvet Milk Assortment
      description: "A curated box of 16 silky milk chocolates — praline, almond brittle, and rose ganache.",
      category: "Milk Chocolate",
      rating: 4.7,
      reviews: 241,
      badge: "Popular"
    },
    {
      id: 3,
      name: "Grand Truffle Gift Box",
      price: 2799,
      image: "images/c.png",  // Add Product Image URL Here: Grand Truffle Gift Box
      description: "20 hand-rolled truffles dusted with cocoa, gold lustre, and crushed pistachios. Perfect for gifting.",
      category: "Truffle",
      rating: 4.9,
      reviews: 189,
      badge: "Gift Pick"
    },
    {
      id: 4,
      name: "Nocciola Hazelnut Slab",
      price: 1249,
      image: "images/d.png",  // Add Product Image URL Here: Nocciola Hazelnut Slab
      description: "Roasted Piemonte hazelnuts encased in creamy gianduja chocolate. A Northern Italian classic.",
      category: "Hazelnut",
      rating: 4.8,
      reviews: 176,
      badge: null
    },
    {
      id: 5,
      name: "Salted Caramel Bonbons",
      price: 1599,
      image: "images/e.png",  // Add Product Image URL Here: Salted Caramel Bonbons
      description: "Liquid salted caramel enrobed in 70% dark chocolate shells — brittle exterior, molten heart.",
      category: "Caramel",
      rating: 4.8,
      reviews: 205,
      badge: "New"
    },
    {
      id: 6,
      name: "Atelier Artisan Collection",
      price: 3499,
      image: "images/f.png",  // Add Product Image URL Here: Atelier Artisan Collection
      description: "Our flagship 28-piece artisan box — seasonal flavours, painted shells, and rare botanicals.",
      category: "Artisan",
      rating: 5.0,
      reviews: 98,
      badge: "Premium"
    }
  ];

  /* =============================================================
     TESTIMONIALS DATA
     ============================================================= */
  const testimonials = [
    {
      text: "The truffle gift box was absolutely exquisite. I've bought premium chocolates across Europe and Velour Chocolat rivals the very best. My dinner guests were speechless.",
      name: "Priya Mehta",
      role: "Food Blogger, Mumbai",
      avatar: "🧑‍🍳"
    },
    {
      text: "I gifted the Atelier Artisan Collection to my mother for her birthday. She said it was the most beautiful thing she'd ever received — and she meant the flavours, not the box.",
      name: "Rahul Agarwal",
      role: "Entrepreneur, Bangalore",
      avatar: "👨‍💼"
    },
    {
      text: "As a pastry chef I'm extremely particular about chocolate. The 85% Dark Noir Reserve has a flavour complexity I haven't tasted outside of Paris. Truly outstanding.",
      name: "Anika Patel",
      role: "Executive Pastry Chef, Delhi",
      avatar: "👩‍🍳"
    }
  ];

  /* =============================================================
     FAQ DATA
     ============================================================= */
  const faqs = [
    {
      q: "What makes Velour Chocolat different from supermarket chocolates?",
      a: "We use single-origin cacao, traditional stone-grinding, and absolutely no artificial ingredients. The flavour complexity of our chocolate simply cannot be replicated at scale."
    },
    {
      q: "How should I store my chocolates?",
      a: "Store in a cool, dry place at 16–18°C away from direct sunlight and strong odours. Avoid refrigeration unless temperatures exceed 25°C — condensation can damage the surface."
    },
    {
      q: "Do you offer gift wrapping?",
      a: "All our boxes come in premium packaging. For special occasions we offer personalised ribbon and message cards — select the option during checkout."
    },
    {
      q: "Are your products allergen-friendly?",
      a: "Our kitchen handles nuts, dairy, soy, and gluten. Full allergen information is listed on each product page. Please contact us if you have severe allergies."
    },
    {
      q: "What is your return policy?",
      a: "As a food product, we do not accept returns. If your order arrives damaged, contact us within 48 hours of receipt with photos and we will arrange a replacement at no charge."
    },
    {
      q: "Do you ship internationally?",
      a: "Currently we ship across India with express delivery available in major cities. International shipping is coming soon — sign up to our newsletter for updates."
    }
  ];

  /* =============================================================
     CART STATE
     ============================================================= */
  let cart = JSON.parse(localStorage.getItem('velour_cart') || '[]');

  function saveCart() {
    localStorage.setItem('velour_cart', JSON.stringify(cart));
  }

  function getCartItem(id) {
    return cart.find(i => i.id === id);
  }

  function addToCart(id) {
    const product = products.find(p => p.id === id);
    if (!product) return;
    const existing = getCartItem(id);
    if (existing) {
      existing.qty++;
    } else {
      cart.push({ id, qty: 1 });
    }
    saveCart();
    updateCartUI();
    showToast(`✓ ${product.name} added to cart`);
  }

  // Alias for inline onclick
  function addToCartById(id) { addToCart(id); }

  function removeFromCart(id) {
    cart = cart.filter(i => i.id !== id);
    saveCart();
    updateCartUI();
    renderCart();
  }

  function updateQty(id, delta) {
    const item = getCartItem(id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) removeFromCart(id);
    else {
      saveCart();
      updateCartUI();
      renderCart();
    }
  }

  function getCartTotal() {
    return cart.reduce((sum, i) => {
      const p = products.find(p => p.id === i.id);
      return sum + (p ? p.price * i.qty : 0);
    }, 0);
  }

  function getCartCount() {
    return cart.reduce((sum, i) => sum + i.qty, 0);
  }

  function updateCartUI() {
    const count = getCartCount();
    const countEl = document.getElementById('cartCount');
    countEl.textContent = count;
    countEl.style.display = count > 0 ? 'flex' : 'none';
  }

  function renderCart() {
    const container = document.getElementById('cartItemsContainer');
    const footer = document.getElementById('cartFooter');

    if (cart.length === 0) {
      container.innerHTML = `
        <div class="cart-empty">
          <div class="cart-empty-icon">🛒</div>
          <p>Your cart is empty.<br/>Add some chocolates!</p>
        </div>`;
      footer.style.display = 'none';
      return;
    }

    footer.style.display = 'block';
    container.innerHTML = cart.map(item => {
      const p = products.find(pr => pr.id === item.id);
      if (!p) return '';
      const imgHtml = p.image
        ? `<img src="${p.image}" alt="${p.name}" loading="lazy" />`
        : `<div class="ph-small">🍫</div>`;
      return `
        <div class="cart-item" data-id="${p.id}">
          <div class="cart-item-img">${imgHtml}</div>
          <div class="cart-item-info">
            <div class="cart-item-name">${p.name}</div>
            <div class="cart-item-price">₹${p.price.toLocaleString('en-IN')}</div>
            <div class="qty-control">
              <button class="qty-btn" aria-label="Decrease quantity" onclick="updateQty(${p.id},-1)">−</button>
              <span class="qty-num">${item.qty}</span>
              <button class="qty-btn" aria-label="Increase quantity" onclick="updateQty(${p.id},1)">+</button>
            </div>
          </div>
          <button class="cart-item-remove" aria-label="Remove ${p.name}" onclick="removeFromCart(${p.id})">✕</button>
        </div>`;
    }).join('');

    document.getElementById('cartTotal').textContent =
      '₹' + getCartTotal().toLocaleString('en-IN');
  }

  function openCart() {
    document.getElementById('cartSidebar').classList.add('open');
    document.getElementById('cartOverlay').classList.add('open');
    renderCart();
  }

  function closeCart() {
    document.getElementById('cartSidebar').classList.remove('open');
    document.getElementById('cartOverlay').classList.remove('open');
  }

  /* =============================================================
     PRODUCTS RENDERING
     ============================================================= */
  let activeFilter = 'all';

  function renderStars(rating) {
    let html = '';
    for (let i = 1; i <= 5; i++) {
      html += `<span class="star${i > Math.round(rating) ? ' empty' : ''}">★</span>`;
    }
    return html;
  }

  function renderProductCard(p) {
    const imgHtml = p.image
      ? `<img src="${p.image}" alt="${p.name}" loading="lazy" />`
      : `<div class="product-placeholder">
           <div class="ph-icon">🍫</div>
           <div class="ph-text">Add Image URL in products array</div>
         </div>`;
    const badgeHtml = p.badge
      ? `<div class="product-badge">${p.badge}</div>`
      : '';
    return `
      <article class="product-card fade-in" data-category="${p.category}" aria-label="${p.name}">
        <div class="product-img-wrap">
          ${imgHtml}
          ${badgeHtml}
          <button class="product-wishlist" aria-label="Add ${p.name} to wishlist" onclick="showToast('Added to wishlist ♥')">♡</button>
        </div>
        <div class="product-info">
          <div class="product-cat">${p.category}</div>
          <h3 class="product-name">${p.name}</h3>
          <p class="product-desc">${p.description}</p>
          <div class="product-stars" aria-label="Rated ${p.rating} out of 5">
            ${renderStars(p.rating)}
            <span class="rating-count">(${p.reviews})</span>
          </div>
          <div class="product-footer">
            <span class="product-price">₹${p.price.toLocaleString('en-IN')}</span>
            <button class="add-to-cart-btn" onclick="addToCart(${p.id})" aria-label="Add ${p.name} to cart">
              + Cart
            </button>
          </div>
        </div>
      </article>`;
  }

  function renderProducts(filter) {
    const grid = document.getElementById('productsGrid');
    const filtered = filter === 'all'
      ? products
      : products.filter(p => p.category === filter);
    grid.innerHTML = filtered.map(renderProductCard).join('');
  }

  function filterProducts(filter, btnEl) {
    activeFilter = filter;
    renderProducts(filter);
    // Update active button if element passed
    if (btnEl) {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btnEl.classList.add('active');
    }
    // Scroll to products
    const sec = document.getElementById('products');
    if (sec) sec.scrollIntoView({ behavior: 'smooth' });
  }

  function handleSearch(query) {
    const q = query.trim().toLowerCase();
    if (!q) { renderProducts(activeFilter); return; }
    const results = products.filter(p =>
      p.name.toLowerCase().includes(q) ||
      p.description.toLowerCase().includes(q) ||
      p.category.toLowerCase().includes(q)
    );
    const grid = document.getElementById('productsGrid');
    grid.innerHTML = results.length
      ? results.map(renderProductCard).join('')
      : `<div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--clr-text-muted);">
           No results for "<strong style="color:var(--clr-gold)">${query}</strong>"
         </div>`;
  }

  /* =============================================================
     TESTIMONIALS RENDERING
     ============================================================= */
  function renderTestimonials() {
    document.getElementById('testimonialsGrid').innerHTML = testimonials.map(t => `
      <div class="testimonial-card">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">${t.text}</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar">${t.avatar}</div>
          <div>
            <div class="testimonial-name">${t.name}</div>
            <div class="testimonial-role">${t.role}</div>
          </div>
        </div>
      </div>`).join('');
  }

  /* =============================================================
     FAQ RENDERING
     ============================================================= */
  function renderFAQ() {
    document.getElementById('faqList').innerHTML = faqs.map((f, i) => `
      <div class="faq-item" id="faq-${i}">
        <button class="faq-question" onclick="toggleFAQ(${i})" aria-expanded="false" aria-controls="faq-ans-${i}">
          ${f.q}
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer" id="faq-ans-${i}" role="region">
          <div class="faq-answer-inner">${f.a}</div>
        </div>
      </div>`).join('');
  }

  function toggleFAQ(i) {
    const item = document.getElementById(`faq-${i}`);
    const btn = item.querySelector('.faq-question');
    const isOpen = item.classList.toggle('open');
    btn.setAttribute('aria-expanded', isOpen);
  }

  /* =============================================================
     MARQUEE
     ============================================================= */
  function renderMarquee() {
    const items = [
      'Free Shipping on Orders ₹2000+',
      'Handcrafted in Small Batches',
      '100% Natural Ingredients',
      'Direct-Trade Cacao',
      'Gift Wrapping Available',
      'Ships Across India',
      'No Artificial Preservatives',
      'Award-Winning Chocolates'
    ];
    // Duplicate for seamless loop
    const all = [...items, ...items];
    document.getElementById('marqueeTrack').innerHTML = all.map(i =>
      `<div class="marquee-item">${i}</div>`).join('');
  }

  /* =============================================================
     SECTION NAVIGATION (SPA-style)
     ============================================================= */
  const sectionMap = {
    'home':      'sectionHome',
    'checkout':  'sectionCheckout',
    'orders':    'sectionOrders',
    'about-us':  'sectionAboutUs',
    'contact-us':'sectionContactUs',
    'privacy':   'sectionPrivacy',
    'terms':     'sectionTerms',
    'terms-use': 'sectionTermsUse'
  };

  function showSection(key) {
    // Hide all
    Object.values(sectionMap).forEach(id => {
      const el = document.getElementById(id);
      if (el) el.classList.remove('visible');
      if (el) el.style.display = (id === 'sectionHome') ? 'none' : '';
    });

    // Show selected
    const targetId = sectionMap[key];
    const target = document.getElementById(targetId);
    if (!target) return;

    if (key === 'home') {
      target.style.display = 'block';
    } else {
      target.classList.add('visible');
    }

    // Extra actions
    if (key === 'checkout') renderCheckout();
    if (key === 'orders')   renderOrders();

    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  /* =============================================================
     CHECKOUT RENDERING
     ============================================================= */
  function renderCheckout() {
    const grid = document.getElementById('checkoutGrid');
    if (cart.length === 0) {
      grid.innerHTML = `
        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;">
          <div style="font-size:3rem;margin-bottom:16px;">🛒</div>
          <p style="color:var(--clr-text-muted);">Your cart is empty. <a href="#" onclick="showSection('home')">Continue shopping →</a></p>
        </div>`;
      return;
    }

    const total = getCartTotal();
    const shipping = total >= 2000 ? 0 : 120;
    const tax = Math.round(total * 0.18);
    const grand = total + shipping + tax;

    const summaryItems = cart.map(i => {
      const p = products.find(pr => pr.id === i.id);
      if (!p) return '';
      return `<div class="order-summary-item">
        <span>${p.name} × ${i.qty}</span>
        <span>₹${(p.price * i.qty).toLocaleString('en-IN')}</span>
      </div>`;
    }).join('');

    grid.innerHTML = `
      <div>
        <div class="form-section-title">Shipping Details</div>
        <div class="form-row">
          <div class="form-group"><label>First Name</label><input type="text" id="co-fname" placeholder="Arjun" /></div>
          <div class="form-group"><label>Last Name</label><input type="text" id="co-lname" placeholder="Sharma" /></div>
        </div>
        <div class="form-group"><label>Email</label><input type="email" id="co-email" placeholder="arjun@example.com" /></div>
        <div class="form-group"><label>Phone</label><input type="tel" id="co-phone" placeholder="+91 98765 43210" /></div>
        <div class="form-group"><label>Address</label><input type="text" id="co-addr" placeholder="123, Chocolate Street" /></div>
        <div class="form-row">
          <div class="form-group"><label>City</label><input type="text" id="co-city" placeholder="Mumbai" /></div>
          <div class="form-group"><label>PIN Code</label><input type="text" id="co-pin" placeholder="400001" /></div>
        </div>
        <div class="form-group">
          <label>State</label>
          <select id="co-state">
            <option>Maharashtra</option><option>Delhi</option><option>Karnataka</option>
            <option>Tamil Nadu</option><option>Gujarat</option><option>Rajasthan</option>
            <option>West Bengal</option><option>Telangana</option><option>Other</option>
          </select>
        </div>
        <div class="form-section-title" style="margin-top:32px;">Payment</div>
        <div class="form-group">
          <label>Payment Method</label>
          <select id="co-payment">
            <option>Credit / Debit Card</option>
            <option>UPI</option>
            <option>Net Banking</option>
            <option>Cash on Delivery</option>
          </select>
        </div>
        <button class="btn btn-primary" style="width:100%;justify-content:center;margin-top:16px;"
          onclick="placeOrder()">Place Order →</button>
      </div>
      <div>
        <div class="order-summary-box">
          <div class="form-section-title">Order Summary</div>
          ${summaryItems}
          <div class="order-summary-item"><span>Subtotal</span><span>₹${total.toLocaleString('en-IN')}</span></div>
          <div class="order-summary-item"><span>Shipping</span><span>${shipping === 0 ? 'FREE' : '₹' + shipping}</span></div>
          <div class="order-summary-item"><span>GST (18%)</span><span>₹${tax.toLocaleString('en-IN')}</span></div>
          <div class="order-grand-total">
            <span class="label">Grand Total</span>
            <span class="amt">₹${grand.toLocaleString('en-IN')}</span>
          </div>
        </div>
      </div>`;
  }

  function placeOrder() {
    // Basic validation
    const fname = document.getElementById('co-fname')?.value.trim();
    const email = document.getElementById('co-email')?.value.trim();
    const addr  = document.getElementById('co-addr')?.value.trim();
    if (!fname || !email || !addr) {
      showToast('Please fill in all required fields.');
      return;
    }

    const orders = JSON.parse(localStorage.getItem('velour_orders') || '[]');
    const orderId = 'VC-' + Date.now().toString(36).toUpperCase();
    const total   = getCartTotal();
    const shipping = total >= 2000 ? 0 : 120;
    const tax = Math.round(total * 0.18);
    const grand = total + shipping + tax;

    const newOrder = {
      id: orderId,
      date: new Date().toLocaleDateString('en-IN', { day:'numeric', month:'long', year:'numeric' }),
      items: cart.map(i => {
        const p = products.find(pr => pr.id === i.id);
        return { name: p?.name || 'Unknown', qty: i.qty, price: p?.price || 0 };
      }),
      total: grand,
      status: 'confirmed',
      address: `${fname} ${document.getElementById('co-lname')?.value || ''}, ${addr}`
    };

    orders.unshift(newOrder);
    localStorage.setItem('velour_orders', JSON.stringify(orders));

    // Clear cart
    cart = [];
    saveCart();
    updateCartUI();

    showToast(`🎉 Order ${orderId} placed successfully!`);
    showSection('orders');
  }

  /* =============================================================
     ORDERS RENDERING
     ============================================================= */
  function renderOrders() {
    const orders = JSON.parse(localStorage.getItem('velour_orders') || '[]');
    const container = document.getElementById('ordersList');

    if (orders.length === 0) {
      container.innerHTML = `
        <div class="orders-empty">
          <div class="orders-empty-icon">📦</div>
          <p>No orders yet. <a href="#" onclick="showSection('home')">Start shopping →</a></p>
        </div>`;
      return;
    }

    container.innerHTML = orders.map(o => `
      <div class="order-card">
        <div class="order-card-header">
          <div>
            <div class="order-id">${o.id}</div>
            <div class="order-date">${o.date}</div>
          </div>
          <span class="order-status confirmed">Confirmed</span>
        </div>
        <div class="order-items">
          ${o.items.map(i => `
            <div class="order-item-row">
              <span>${i.name} × ${i.qty}</span>
              <span>₹${(i.price * i.qty).toLocaleString('en-IN')}</span>
            </div>`).join('')}
        </div>
        <div class="order-total-row">
          <span class="label">Total Paid</span>
          <span class="amt">₹${o.total.toLocaleString('en-IN')}</span>
        </div>
      </div>`).join('');
  }

  /* =============================================================
     NEWSLETTER
     ============================================================= */
  function subscribeNewsletter(e) {
    e.preventDefault();
    const email = document.getElementById('nlEmail').value.trim();
    if (!email || !email.includes('@')) { showToast('Please enter a valid email.'); return; }
    document.getElementById('nlSuccess').style.display = 'block';
    document.getElementById('nlEmail').value = '';
    showToast('✓ Subscribed successfully!');
  }

  /* =============================================================
     SEARCH TOGGLE
     ============================================================= */
  function toggleSearch() {
    const bar = document.getElementById('searchBar');
    const isOpen = bar.classList.toggle('open');
    if (isOpen) document.getElementById('searchInput').focus();
    else {
      document.getElementById('searchInput').value = '';
      renderProducts(activeFilter);
    }
  }

  /* =============================================================
     MOBILE MENU
     ============================================================= */
  function openMobileMenu()  { document.getElementById('mobileMenu').classList.add('open'); }
  function closeMobileMenu() { document.getElementById('mobileMenu').classList.remove('open'); }

  /* =============================================================
     TOAST
     ============================================================= */
  let toastTimer;
  function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
  }

  /* =============================================================
     SCROLL EFFECTS
     ============================================================= */
  window.addEventListener('scroll', () => {
    const scrollY = window.scrollY;
    // Header
    document.getElementById('header').classList.toggle('scrolled', scrollY > 50);
    // Back to top
    document.getElementById('back-top').classList.toggle('visible', scrollY > 400);
  });

  /* =============================================================
     INTERSECTION OBSERVER (fade-in on scroll)
     ============================================================= */
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.style.opacity = 1; e.target.style.transform = 'none'; }
    });
  }, { threshold: 0.1 });

  function observeFadeIns() {
    document.querySelectorAll('.product-card, .testimonial-card, .about-feat').forEach(el => {
      el.style.opacity = 0;
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });
  }

  /* =============================================================
     INIT
     ============================================================= */
  document.addEventListener('DOMContentLoaded', () => {
    // Footer year
    document.getElementById('footerYear').textContent = new Date().getFullYear();

    // Render all dynamic sections
    renderProducts('all');
    renderTestimonials();
    renderFAQ();
    renderMarquee();
    updateCartUI();

    // Show home by default
    showSection('home');

    // Observe fade-ins after a tick
    setTimeout(observeFadeIns, 100);

    // Keyboard: close cart on Escape
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') { closeCart(); closeMobileMenu(); }
    });

    // Handle hash routing
    const hashMap = {
      '#privacy':   'privacy',
      '#terms':     'terms',
      '#terms-use': 'terms-use',
      '#about-us':  'about-us',
      '#contact':   'contact-us',
      '#orders':    'orders',
      '#checkout':  'checkout'
    };
    const hash = window.location.hash;
    if (hashMap[hash]) showSection(hashMap[hash]);
  });
  </script>
</body>
</html>
