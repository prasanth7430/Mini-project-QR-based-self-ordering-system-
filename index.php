<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recursive Restaurant — Fine Dining</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0f0e0a;
    --bg2: #141208;
    --bg3: #1a1810;
    --bg4: #201e14;
    --gold: #c9a84c;
    --gold2: #e2c070;
    --text: #ede4cc;
    --muted: #7a6a50;
    --faint: #3a3220;
    --border: rgba(201,168,76,0.12);
    --border2: rgba(255,255,255,0.06);
  }
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body { font-family: 'Jost', sans-serif; background: var(--bg); color: var(--text); overflow-x: hidden; }

  /* ── NAV ── */
  nav {
    position: sticky; top: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 48px;
    background: rgba(15,14,10,0.92);
    backdrop-filter: blur(12px);
    border-bottom: 0.5px solid var(--border2);
  }
  .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
  .nav-logo-circle {
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--gold); display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif; font-size: 15px; font-weight: 700; color: var(--bg);
  }
  .nav-logo-text { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--text); font-weight: 600; letter-spacing: 0.02em; }
  .nav-links { display: flex; gap: 32px; list-style: none; }
  .nav-links a { font-size: 12px; color: var(--muted); text-decoration: none; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 500; transition: color 0.3s; }
  .nav-links a:hover { color: var(--gold); }
  .nav-cta {
    background: var(--gold); color: var(--bg);
    border: none; border-radius: 3px;
    padding: 9px 22px; font-size: 11px; font-weight: 600;
    letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer;
    font-family: 'Jost', sans-serif; transition: background 0.3s;
  }
  .nav-cta:hover { background: var(--gold2); }

  /* ── HERO ── */
  .hero {
    position: relative; min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    text-align: center; overflow: hidden;
  }
  .hero-bg {
    position: absolute; inset: 0;
    background:
      linear-gradient(to bottom, rgba(15,14,10,0.5) 0%, rgba(15,14,10,0.7) 50%, rgba(15,14,10,1) 100%),
      url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1600&q=80') center/cover no-repeat;
  }
  .hero-noise {
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
    opacity: 0.4; pointer-events: none;
  }
  .hero-content { position: relative; z-index: 2; max-width: 700px; padding: 0 24px; }
  .hero-eyebrow {
    display: inline-flex; align-items: center; gap: 10px;
    font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 24px; font-weight: 500;
    animation: fadeUp 1s ease both;
  }
  .hero-eyebrow::before, .hero-eyebrow::after { content: ''; width: 32px; height: 0.5px; background: var(--gold); opacity: 0.6; }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(3rem, 7vw, 5.5rem);
    font-weight: 700; line-height: 1.05;
    color: #f5ecd6; letter-spacing: -0.01em;
    margin-bottom: 20px;
    animation: fadeUp 1s ease 0.15s both;
  }
  .hero h1 em { font-style: italic; color: var(--gold); }
  .hero-sub {
    font-size: 16px; color: #8a7a5a; line-height: 1.8;
    max-width: 480px; margin: 0 auto 40px;
    font-weight: 300; animation: fadeUp 1s ease 0.3s both;
  }
  .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; animation: fadeUp 1s ease 0.45s both; }
  .btn-primary {
    background: var(--gold); color: var(--bg);
    border: none; border-radius: 3px; padding: 14px 36px;
    font-size: 12px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
    cursor: pointer; font-family: 'Jost', sans-serif; transition: all 0.3s;
  }
  .btn-primary:hover { background: var(--gold2); transform: translateY(-2px); }
  .btn-outline {
    background: transparent; color: var(--text);
    border: 0.5px solid rgba(237,228,204,0.3); border-radius: 3px;
    padding: 14px 36px; font-size: 12px; font-weight: 500;
    letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer;
    font-family: 'Jost', sans-serif; transition: all 0.3s;
  }
  .btn-outline:hover { border-color: var(--gold); color: var(--gold); transform: translateY(-2px); }
  .hero-scroll {
    position: absolute; bottom: 36px; left: 50%; transform: translateX(-50%);
    display: flex; flex-direction: column; align-items: center; gap: 8px; z-index: 2;
    animation: fadeUp 1s ease 0.9s both;
  }
  .hero-scroll span { font-size: 9px; letter-spacing: 0.2em; color: var(--faint); text-transform: uppercase; }
  .scroll-bar { width: 0.5px; height: 40px; background: linear-gradient(to bottom, var(--gold), transparent); }

  /* ── STORY ── */
  .story { display: grid; grid-template-columns: 1fr 1fr; background: var(--bg2); }
  .story-text { padding: 80px 60px; }
  .eyebrow {
    font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--gold); margin-bottom: 16px; font-weight: 500; display: block;
  }
  .section-h {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 3.5vw, 2.8rem);
    font-weight: 700; line-height: 1.15; color: #f5ecd6; margin-bottom: 24px;
  }
  .section-h em { font-style: italic; color: var(--gold); }
  .body-text { font-size: 14px; color: var(--muted); line-height: 1.85; margin-bottom: 14px; font-weight: 300; }
  .stats-row { display: flex; gap: 40px; margin-top: 36px; padding-top: 32px; border-top: 0.5px solid var(--border2); }
  .stat-item { text-align: center; }
  .stat-num { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--gold); display: block; font-weight: 700; }
  .stat-lbl { font-size: 10px; color: var(--faint); letter-spacing: 0.1em; text-transform: uppercase; margin-top: 4px; display: block; }
  .story-visual {
    position: relative; background: var(--bg3);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; min-height: 500px;
  }
  .story-visual img { width: 100%; height: 100%; object-fit: cover; opacity: 0.75; }
  .story-visual-fallback {
    width: 100%; height: 100%; min-height: 500px;
    background: linear-gradient(135deg, #1a1808 0%, #2a2010 50%, #1a1808 100%);
    display: flex; align-items: center; justify-content: center; font-size: 120px; opacity: 0.4;
  }
  .award-badge {
    position: absolute; bottom: 24px; left: 24px;
    background: rgba(15,14,10,0.9); border: 0.5px solid var(--border);
    border-radius: 6px; padding: 12px 18px; backdrop-filter: blur(8px);
  }
  .award-badge .ab-title { font-family: 'Playfair Display', serif; font-size: 13px; color: var(--text); font-weight: 600; }
  .award-badge .ab-sub { font-size: 10px; color: var(--muted); margin-top: 2px; }

  /* ── MENU ── */
  .menu-sec { padding: 90px 48px; background: var(--bg); }
  .sec-header { text-align: center; margin-bottom: 48px; }
  .sec-header p { font-size: 14px; color: var(--muted); max-width: 460px; margin: 12px auto 0; line-height: 1.7; font-weight: 300; }
  .filter-row { display: flex; gap: 8px; justify-content: center; margin-bottom: 40px; flex-wrap: wrap; }
  .filter-btn {
    padding: 8px 20px; border-radius: 3px; font-size: 11px; letter-spacing: 0.08em;
    text-transform: uppercase; cursor: pointer; font-weight: 500; transition: all 0.3s;
    border: 0.5px solid rgba(255,255,255,0.1); color: var(--muted); background: transparent;
    font-family: 'Jost', sans-serif;
  }
  .filter-btn.active, .filter-btn:hover { background: var(--gold); color: var(--bg); border-color: var(--gold); }
  .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; max-width: 1100px; margin: 0 auto; }
  .menu-card { background: var(--bg3); border: 0.5px solid var(--border2); border-radius: 8px; overflow: hidden; transition: transform 0.3s, border-color 0.3s; }
  .menu-card:hover { transform: translateY(-6px); border-color: var(--border); }
  .mc-image {
    height: 180px;
    background: linear-gradient(135deg, var(--bg4) 0%, var(--bg3) 100%);
    display: flex; align-items: center; justify-content: center;
    position: relative; font-size: 64px;
    overflow: hidden;
  }
  .mc-image img { width: 100%; height: 100%; object-fit: cover; }
  .mc-chip {
    position: absolute; top: 10px; left: 10px;
    background: var(--gold); color: var(--bg);
    font-size: 9px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
    padding: 4px 10px; border-radius: 2px;
  }
  .mc-price-tag {
    position: absolute; top: 10px; right: 10px;
    background: rgba(15,14,10,0.85); color: var(--gold);
    font-family: 'Playfair Display', serif; font-size: 15px; font-weight: 700;
    padding: 5px 10px; border-radius: 4px; backdrop-filter: blur(4px);
    border: 0.5px solid var(--border);
  }
  .mc-body { padding: 18px; }
  .mc-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #f5ecd6; font-weight: 700; margin-bottom: 6px; }
  .mc-desc { font-size: 12px; color: var(--muted); line-height: 1.6; font-weight: 300; }

  /* ── CHEFS ── */
  .chefs-sec { padding: 90px 48px; background: var(--bg2); }
  .chefs-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; max-width: 900px; margin: 48px auto 0; }
  .chef-card { background: var(--bg3); border: 0.5px solid var(--border2); border-radius: 8px; overflow: hidden; text-align: center; transition: transform 0.3s; }
  .chef-card:hover { transform: translateY(-6px); }
  .chef-photo {
    height: 200px; background: var(--bg4);
    display: flex; align-items: center; justify-content: center; position: relative;
  }
  .chef-photo img { width: 100%; height: 100%; object-fit: cover; }
  .chef-avatar {
    width: 90px; height: 90px; border-radius: 50%;
    background: var(--bg3); border: 2px solid rgba(201,168,76,0.25);
    display: flex; align-items: center; justify-content: center; font-size: 36px;
  }
  .chef-gold-line { height: 3px; background: linear-gradient(90deg, transparent, var(--gold), transparent); }
  .chef-body { padding: 20px 18px; }
  .chef-name { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #f5ecd6; font-weight: 700; margin-bottom: 4px; }
  .chef-role { font-size: 10px; color: var(--gold); letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500; margin-bottom: 12px; }
  .chef-bio { font-size: 12px; color: var(--muted); line-height: 1.65; font-weight: 300; }

  /* ── RESERVE ── */
  .reserve-sec { padding: 90px 48px; background: var(--bg); }
  .reserve-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 56px; max-width: 1000px; margin: 48px auto 0; }
  .contact-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #f5ecd6; font-weight: 700; margin-bottom: 28px; }
  .ci { display: flex; gap: 14px; margin-bottom: 20px; align-items: flex-start; }
  .ci-icon-wrap {
    width: 38px; height: 38px; flex-shrink: 0;
    background: var(--bg3); border: 0.5px solid var(--border);
    border-radius: 6px; display: flex; align-items: center; justify-content: center;
  }
  .ci-icon-wrap svg { width: 15px; height: 15px; stroke: var(--gold); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
  .ci-label { font-size: 10px; color: var(--faint); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 4px; }
  .ci-val { font-size: 13px; color: var(--muted); line-height: 1.6; }
  .form-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #f5ecd6; font-weight: 700; margin-bottom: 24px; }
  .form-title em { font-style: italic; color: var(--gold); }
  .frow { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
  .finput {
    width: 100%; background: var(--bg3); border: 0.5px solid var(--border2);
    border-radius: 4px; padding: 12px 14px; font-size: 13px; color: var(--text);
    font-family: 'Jost', sans-serif; outline: none; transition: border-color 0.3s;
  }
  .finput:focus { border-color: var(--gold); }
  .finput::placeholder { color: var(--faint); }
  .ftextarea {
    width: 100%; background: var(--bg3); border: 0.5px solid var(--border2);
    border-radius: 4px; padding: 12px 14px; font-size: 13px; color: var(--text);
    font-family: 'Jost', sans-serif; outline: none; resize: none; margin-bottom: 14px;
    transition: border-color 0.3s;
  }
  .ftextarea:focus { border-color: var(--gold); }
  .ftextarea::placeholder { color: var(--faint); }
  .btn-submit {
    width: 100%; background: var(--gold); color: var(--bg);
    border: none; border-radius: 4px; padding: 14px;
    font-size: 12px; font-weight: 600; letter-spacing: 0.12em;
    text-transform: uppercase; cursor: pointer; font-family: 'Jost', sans-serif;
    transition: background 0.3s;
  }
  .btn-submit:hover { background: var(--gold2); }

  /* ── FOOTER ── */
  footer { background: var(--bg2); border-top: 0.5px solid var(--border2); padding: 56px 48px 28px; }
  .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.2fr; gap: 48px; margin-bottom: 40px; }
  .footer-brand-row { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
  .footer-brand-circle {
    width: 30px; height: 30px; background: var(--gold); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif; font-size: 13px; font-weight: 700; color: var(--bg);
  }
  .footer-brand-name { font-family: 'Playfair Display', serif; font-size: 15px; color: var(--gold); font-weight: 700; }
  .footer-desc { font-size: 12px; color: var(--faint); line-height: 1.7; max-width: 240px; }
  .footer-col-title { font-size: 10px; color: var(--gold); letter-spacing: 0.12em; text-transform: uppercase; font-weight: 600; margin-bottom: 16px; }
  .footer-list { list-style: none; display: flex; flex-direction: column; gap: 9px; }
  .footer-list li a { font-size: 12px; color: var(--faint); text-decoration: none; transition: color 0.3s; }
  .footer-list li a:hover { color: var(--gold); }
  .footer-bottom { border-top: 0.5px solid var(--border2); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; }
  .footer-copy { font-size: 11px; color: var(--faint); }

  /* ── DIVIDER ── */
  .gold-divider { width: 48px; height: 1px; background: var(--gold); margin: 0 auto 0; opacity: 0.5; }
  .section-subhead { text-align: center; margin-bottom: 0; }

  /* ── ANIMATIONS ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .reveal.visible { opacity: 1; transform: translateY(0); }

  /* ── RESPONSIVE ── */
  @media (max-width: 768px) {
    nav { padding: 14px 20px; }
    .nav-links { display: none; }
    .story { grid-template-columns: 1fr; }
    .story-text { padding: 52px 24px; }
    .story-visual { min-height: 280px; }
    .story-visual-fallback { min-height: 280px; }
    .reserve-grid { grid-template-columns: 1fr; gap: 36px; }
    .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
    .menu-sec, .chefs-sec, .reserve-sec, footer { padding: 60px 20px; }
    .frow { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="#" class="nav-logo">
    <img src="logo.png" alt="logo" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
    <span class="nav-logo-text">Recursive Restaurant</span>
  </a>
  <ul class="nav-links">
    <li><a href="#">Home</a></li>
    <li><a href="#story">About</a></li>
    <li><a href="#menu">Menu</a></li>
    <li><a href="#chefs">Chefs</a></li>
  </ul>
  <a href="user/index.php?table=1" class="nav-cta" style="text-decoration:none">Order Now</a>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-noise"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">Fine Dining Experience</div>
    <h1>Welcome to <em>Recursive Restaurant</em></h1>
    <p class="hero-sub">Where culinary artistry meets exceptional hospitality. Experience the finest flavors crafted with passion and precision.</p>
    <div class="hero-btns">
      <a href="user/index.php?table=1" class="btn-primary" style="text-decoration:none">Order Now</a>
      <button class="btn-outline" onclick="document.getElementById('menu').scrollIntoView({behavior:'smooth'})">View Menu</button>
    </div>
  </div>
  <div class="hero-scroll">
    <span>Scroll</span>
    <div class="scroll-bar"></div>
  </div>
</section>

<!-- STORY -->
<section class="story" id="story">
  <div class="story-text reveal">
    <span class="eyebrow">Our Story</span>
    <h2 class="section-h">A beacon of <em>culinary excellence</em></h2>
    <p class="body-text">Founded in 2018, Recursive Restaurant has been a beacon of culinary excellence, combining traditional techniques with modern innovation. Our journey began with a simple mission: to create memorable dining experiences that celebrate the art of exceptional cuisine.</p>
    <p class="body-text">We believe that great food tells a story — of the land it comes from, the hands that prepare it, and the moments it creates. Every dish on our menu is a chapter in that story, crafted with fresh local ingredients ensuring bold flavor and sustainability.</p>
    <div class="stats-row">
      <div class="stat-item"><span class="stat-num">50+</span><span class="stat-lbl">Signature Dishes</span></div>
      <div class="stat-item"><span class="stat-num">5★</span><span class="stat-lbl">Average Rating</span></div>
      <div class="stat-item"><span class="stat-num">10k+</span><span class="stat-lbl">Happy Customers</span></div>
    </div>
  </div>
  <div class="story-visual">
    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80" alt="Signature dish" onerror="this.parentElement.innerHTML='<div class=\'story-visual-fallback\'>🍽</div>'">
    <div class="award-badge">
      <div class="ab-title">Award Winning</div>
      <div class="ab-sub">Best Dining, 2024</div>
    </div>
  </div>
</section>

<!-- MENU -->
<section class="menu-sec" id="menu">
  <div class="sec-header reveal">
    <span class="eyebrow" style="display:block;text-align:center">Our Menu</span>
    <h2 class="section-h" style="text-align:center">Explore our <em>delights</em></h2>
    <p>Explore our delightful creations made with fresh, seasonal ingredients and global flavors.</p>
  </div>
  <div class="filter-row">
    <button class="filter-btn active" onclick="setFilter(this,'all')">All Items</button>
    <button class="filter-btn" onclick="setFilter(this,'main')">Main Course</button>
    <button class="filter-btn" onclick="setFilter(this,'starter')">Starters</button>
    <button class="filter-btn" onclick="setFilter(this,'dessert')">Desserts</button>
    <button class="filter-btn" onclick="setFilter(this,'beverage')">Beverages</button>
  </div>
  <div class="menu-grid" id="menuGrid">
    <div class="menu-card reveal" data-cat="starter">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1541014741259-de529411b96a?w=600&q=80" alt="Stuffed Mushrooms" onerror="this.outerHTML='🍄'">
        <div class="mc-chip">Popular</div>
        <div class="mc-price-tag">₹280</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Stuffed Mushrooms</div>
        <div class="mc-desc">Juicy mushrooms stuffed with herbed cheese and golden breadcrumbs</div>
      </div>
    </div>
    <div class="menu-card reveal" data-cat="starter">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?w=600&q=80" alt="Avocado Bruschetta" onerror="this.outerHTML='🥑'">
        <div class="mc-price-tag">₹220</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Avocado Bruschetta</div>
        <div class="mc-desc">Crispy baguette, avocado, cherry tomatoes, balsamic glaze</div>
      </div>
    </div>
    <div class="menu-card reveal" data-cat="main">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600&q=80" alt="Paneer Tikka" onerror="this.outerHTML='🍛'">
        <div class="mc-chip">Chef's Pick</div>
        <div class="mc-price-tag">₹340</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Paneer Tikka</div>
        <div class="mc-desc">Char-grilled cottage cheese with bell peppers and Indian spices</div>
      </div>
    </div>
    <div class="menu-card reveal" data-cat="main">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1552611052-33e04de081de?w=600&q=80" alt="Chicken Biryani" onerror="this.outerHTML='🍖'">
        <div class="mc-price-tag">₹420</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Chicken Biryani</div>
        <div class="mc-desc">Dum-cooked basmati with tender chicken and whole aromatic spices</div>
      </div>
    </div>
    <div class="menu-card reveal" data-cat="dessert">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600&q=80" alt="Chocolate Lava" onerror="this.outerHTML='🍫'">
        <div class="mc-chip">Signature</div>
        <div class="mc-price-tag">₹190</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Chocolate Lava Cake</div>
        <div class="mc-desc">Warm dark chocolate fondant with vanilla bean ice cream</div>
      </div>
    </div>
    <div class="menu-card reveal" data-cat="beverage">
      <div class="mc-image">
        <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=600&q=80" alt="Mocktail" onerror="this.outerHTML='🍹'">
        <div class="mc-price-tag">₹150</div>
      </div>
      <div class="mc-body">
        <div class="mc-name">Signature Mocktail</div>
        <div class="mc-desc">Seasonal fruits, fresh herbs, sparkling water — refreshing and vibrant</div>
      </div>
    </div>
  </div>
</section>

<!-- CHEFS -->
<section class="chefs-sec" id="chefs">
  <div class="sec-header reveal">
    <span class="eyebrow" style="display:block;text-align:center">Our Team</span>
    <h2 class="section-h" style="text-align:center">Meet our <em>Chefs</em></h2>
    <p style="font-size:14px;color:var(--muted);max-width:460px;margin:12px auto 0;font-weight:300;line-height:1.7">Our talented culinary team brings passion, creativity, and years of experience to every dish they create.</p>
  </div>
  <div class="chefs-grid">
    <div class="chef-card reveal">
      <div class="chef-photo">
        <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&q=80" alt="Javier Ramirez" onerror="this.outerHTML='<div class=\'chef-avatar\'>👨‍🍳</div>'">
      </div>
      <div class="chef-gold-line"></div>
      <div class="chef-body">
        <div class="chef-name">Javier Ramirez</div>
        <div class="chef-role">Head Chef</div>
        <div class="chef-bio">20 years of culinary excellence, bringing innovative touches to traditional flavors.</div>
      </div>
    </div>
    <div class="chef-card reveal">
      <div class="chef-photo">
        <img src="https://images.unsplash.com/photo-1607631568010-a87245c0daf8?w=600&q=80" alt="Eleanor Harper" onerror="this.outerHTML='<div class=\'chef-avatar\'>👩‍🍳</div>'">
      </div>
      <div class="chef-gold-line"></div>
      <div class="chef-body">
        <div class="chef-name">Eleanor Harper</div>
        <div class="chef-role">Pastry Chef</div>
        <div class="chef-bio">Her desserts are as visually stunning as they are unforgettably delicious.</div>
      </div>
    </div>
    <div class="chef-card reveal">
      <div class="chef-photo">
        <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=600&q=80" alt="Diego Mendoza" onerror="this.outerHTML='<div class=\'chef-avatar\'>👨‍🍳</div>'">
      </div>
      <div class="chef-gold-line"></div>
      <div class="chef-body">
        <div class="chef-name">Diego Mendoza</div>
        <div class="chef-role">Sous Chef</div>
        <div class="chef-bio">Specializes in fusion cuisine, bringing bold flavors and precision to every plate.</div>
      </div>
    </div>
  </div>
</section>

<!-- ORDER CTA -->
<section style="padding:90px 48px;background:var(--bg2);text-align:center;border-top:0.5px solid var(--border2)">
  <div class="reveal">
    <span class="eyebrow" style="display:block;text-align:center">Ready to Eat?</span>
    <h2 class="section-h" style="text-align:center;margin-bottom:16px">Order your favourites <em>right now</em></h2>
    <p style="font-size:15px;color:var(--muted);max-width:440px;margin:0 auto 36px;font-weight:300;line-height:1.75">Browse our full menu, pick your table, and place your order — fresh and hot, straight to you.</p>
    <a href="user/index.php?table=1" class="btn-primary" style="text-decoration:none;display:inline-block;font-size:13px;padding:16px 48px">Order Now</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-brand-row">
        <img src="logo.png" alt="logo" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
        <span class="footer-brand-name">Recursive Restaurant</span>
      </div>
      <p class="footer-desc">A culinary destination where every meal tells a story of passion, creativity, and excellence.</p>
    </div>
    <div>
      <div class="footer-col-title">Quick Links</div>
      <ul class="footer-list">
      <li><a href="#">Home</a></li>
        <li><a href="#story">About</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#chefs">Chefs</a></li>
        <li><a href="user/index.php?table=1">Order Now</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Contact</div>
      <ul class="footer-list">
        <li><a href="#">123 Culinary Avenue</a></li>
        <li><a href="#">New York, NY 10001</a></li>
        <li><a href="#">+1 (212) 555-4321</a></li>
        <li><a href="#">reservations@recursive-restaurant.com</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Hours</div>
      <ul class="footer-list">
        <li><a href="#">Mon–Thu: 11AM – 10PM</a></li>
        <li><a href="#">Fri–Sat: 11AM – 11PM</a></li>
        <li><a href="#">Sunday: 10AM – 9PM</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span class="footer-copy">© 2026 Recursive Restaurant. All rights reserved.</span>
    <span class="footer-copy">Crafted with care for culinary excellence</span>
  </div>
</footer>

<script>
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  function setFilter(btn, cat) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.menu-card').forEach(card => {
      card.style.display = (cat === 'all' || card.dataset.cat === cat) ? 'block' : 'none';
    });
  }
</script>
</body>
</html>