<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#081226">
  <meta name="description" content="Fast fiber internet, smart security installations, and networking essentials from Coregrazer Technologies in Kenya.">
  <title>Coregrazer Technologies | Connectivity, secured</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    :root {
      color-scheme: light;
      --ink: #17213a;
      --muted: #64708a;
      --navy: #081226;
      --blue: #2563eb;
      --blue-dark: #1d4ed8;
      --lime: #a3e635;
      --paper: #f7f8fb;
      --line: #e1e6f0;
      --white: #fff;
      --shadow: 0 24px 70px rgba(27, 40, 76, .12);
      --radius: 22px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      scroll-behavior: smooth;
    }

    * { box-sizing: border-box; }
    body { margin: 0; color: var(--ink); background: var(--white); line-height: 1.55; }
    h1, h2, h3, h4, h5, h6 { font-family: "Plus Jakarta Sans", Inter, ui-sans-serif, system-ui, sans-serif; }
    body.dialog-open { overflow: hidden; }
    button, input, select, textarea { font: inherit; }
    button, a { -webkit-tap-highlight-color: transparent; }
    a { color: inherit; text-decoration: none; }
    button { cursor: pointer; }
    img, svg { display: block; }
    .wrap { width: min(1160px, calc(100% - 48px)); margin-inline: auto; }
    .eyebrow { margin: 0 0 14px; color: var(--blue); font-size: .75rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .section { padding: 92px 0; }
    .section-heading { max-width: 650px; margin-bottom: 38px; }
    .section-heading h2 { margin: 0; font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.08; letter-spacing: -.055em; }
    .section-heading > p:last-child { margin: 16px 0 0; color: var(--muted); font-size: 1.02rem; }
    .button { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; gap: 9px; border: 0; border-radius: 999px; padding: 0 21px; background: var(--blue); color: var(--white); font-weight: 750; box-shadow: 0 5px 13px rgba(37,99,235,.13); transition: background .2s, transform .2s, box-shadow .2s; }
    .button:hover { transform: translateY(-2px); background: var(--blue-dark); box-shadow: 0 10px 24px rgba(37, 99, 235, .2); }
    .button:active { transform: translateY(0); }
    .button:disabled { transform: none; box-shadow: none; opacity: .6; cursor: wait; }
    .button:focus-visible, button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible, summary:focus-visible { outline: 3px solid #97aafc; outline-offset: 3px; }
    .button-light { background: var(--white); color: var(--navy); }
    .button-light:hover { background: var(--lime); color: var(--navy); }
    .button-quiet { min-height: 44px; padding: 0 16px; background: #eef1ff; color: #1747b8; box-shadow: none; }
    .button-quiet:hover { background: #e0e6ff; box-shadow: none; }
    .text-link { display: inline-flex; min-height: 44px; align-items: center; gap: 8px; color: #1747b8; font-weight: 750; }
    .text-link:hover { gap: 12px; }

    .site-header { position: sticky; z-index: 20; top: 0; border-bottom: 1px solid rgba(230, 233, 241, .82); background: rgba(255, 255, 255, .93); backdrop-filter: blur(18px); }
    #internet { scroll-margin-top: 132px; }
    .utility-bar { border-bottom: 1px solid var(--line); background: #f8fafc; color: #56617b; }
    .utility-inner { display: flex; min-height: 40px; align-items: center; justify-content: space-between; gap: 20px; }
    .utility-tagline { margin: 0; color: #35415d; font-size: .85rem; font-weight: 750; letter-spacing: .01em; }
    .utility-links { display: flex; align-items: center; gap: 20px; }
    .utility-link { display: inline-flex; align-items: center; gap: 7px; color: #56617b; font-size: .85rem; white-space: nowrap; }
    .utility-link:hover { color: var(--blue); }
    .utility-link svg { width: 15px; height: 15px; flex: 0 0 auto; color: var(--blue); }
    .utility-whatsapp svg { color: #178a48; }
    .header-inner { display: flex; min-height: 76px; align-items: center; justify-content: space-between; gap: 30px; }
    .brand { display: inline-flex; align-items: center; gap: 11px; color: var(--navy); font-size: 1rem; font-weight: 850; letter-spacing: -.035em; white-space: nowrap; }
    .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 13px; background: var(--navy); color: var(--lime); }
    .brand-mark svg { width: 23px; height: 23px; }
    .brand small { display: block; margin-top: -3px; color: var(--muted); font-size: .61rem; font-weight: 650; letter-spacing: .11em; text-transform: uppercase; }
    .nav-links { display: flex; align-items: center; gap: 26px; color: #56617b; font-size: .88rem; font-weight: 650; }
    .nav-links a:hover { color: var(--blue); }
    .header-actions { display: flex; align-items: center; gap: 12px; }
    .cart-button { position: relative; display: inline-flex; min-height: 44px; align-items: center; gap: 8px; border: 1px solid var(--line); border-radius: 999px; padding: 0 14px; background: white; color: var(--ink); font-size: .86rem; font-weight: 750; transition: border-color .2s, box-shadow .2s, transform .2s; }
    .cart-button:hover { transform: translateY(-1px); border-color: #b7c8f5; box-shadow: 0 7px 18px rgba(17,34,75,.08); }
    .cart-count { display: grid; min-width: 21px; height: 21px; place-items: center; border-radius: 999px; padding: 0 5px; background: var(--blue); color: white; font-size: .7rem; }
    .menu-button { display: none; width: 44px; height: 44px; place-items: center; border: 1px solid var(--line); border-radius: 50%; background: white; color: var(--navy); }

    .hero { position: relative; overflow: hidden; padding: 75px 0 87px; background: radial-gradient(ellipse at 75% 18%, rgba(37, 99, 235, .16), transparent 36%), var(--navy); color: white; }
    .hero::before { position: absolute; top: -420px; right: -210px; width: 840px; height: 840px; border: 1px solid rgba(255, 255, 255, .09); border-radius: 50%; content: ""; }
    .hero::after { position: absolute; right: -70px; bottom: -450px; width: 880px; height: 880px; border: 1px solid rgba(255, 255, 255, .075); border-radius: 50%; content: ""; }
    .hero-grid { position: relative; z-index: 1; display: grid; align-items: center; grid-template-columns: 1.02fr .98fr; gap: 56px; }
    .hero-copy { max-width: 610px; }
    .hero-kicker { display: inline-flex; align-items: center; gap: 9px; margin-bottom: 22px; border: 1px solid rgba(163, 230, 53, .28); border-radius: 999px; padding: 7px 12px; color: var(--lime); font-size: .78rem; font-weight: 750; }
    .hero-kicker span { width: 7px; height: 7px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 15px var(--lime); }
    .hero h1 { margin: 0; font-size: clamp(2.9rem, 5.7vw, 5.25rem); line-height: 1.08; letter-spacing: -.03em; }
    .hero h1 em { color: var(--lime); font-style: normal; }
    .hero-copy > p { max-width: 500px; margin: 22px 0 28px; color: #c2c9dc; font-size: 1.06rem; }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
    .hero-proof { display: flex; flex-wrap: wrap; gap: 22px; margin-top: 37px; color: #c1c8da; font-size: .78rem; }
    .hero-proof span { display: inline-flex; align-items: center; gap: 8px; }
    .hero-coverage { display: grid; gap: 5px; margin-top: 21px; }
    .hero-coverage span { color: #9eabc4; font-size: .68rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
    .hero-coverage strong { color: #e8edf8; font-size: .82rem; font-weight: 650; line-height: 1.55; }
    .check-dot { display: grid; width: 18px; height: 18px; place-items: center; border-radius: 50%; background: rgba(163, 230, 53, .16); color: var(--lime); font-size: .68rem; }
    .hero-art { position: relative; display: grid; min-height: 490px; grid-template-rows: auto 1fr auto; align-items: center; gap: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,.1); border-radius: 24px; padding: 18px 12px; isolation: isolate; }
    .hero-art::after { position: absolute; z-index: 0; inset: 0; border-radius: inherit; background: linear-gradient(110deg, rgba(8,18,38,.68), rgba(8,18,38,.34) 55%, rgba(8,18,38,.72)); content: ""; pointer-events: none; }
    .hero-photo { position: absolute; z-index: 0; inset: 0; width: 100%; height: 100%; border-radius: inherit; object-fit: cover; opacity: .62; }
    .hub-backdrop { position: absolute; z-index: 1; inset: 8% 2%; border: 1px solid rgba(255, 255, 255, .08); border-radius: 48% 52% 44% 56% / 48% 42% 58% 52%; background: radial-gradient(ellipse at 52% 47%, rgba(37, 99, 235, .18), transparent 62%); }
    .hub-backdrop::before, .hub-backdrop::after { position: absolute; inset: 10%; border: 1px solid rgba(255, 255, 255, .055); border-radius: inherit; content: ""; }
    .hub-backdrop::after { inset: 21%; }
    .hub-float { position: relative; z-index: 2; display: flex; max-width: 82%; align-items: center; gap: 10px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 14px; padding: 10px 13px; background: rgba(255, 255, 255, .075); box-shadow: 0 14px 38px rgba(1, 8, 24, .18); backdrop-filter: blur(12px); }
    .hub-float.top { justify-self: end; }
    .hub-float.bottom { justify-self: start; }
    .hub-float-icon { display: grid; width: 32px; height: 32px; flex: 0 0 auto; place-items: center; border-radius: 10px; background: rgba(163, 230, 53, .15); color: var(--lime); }
    .hub-float-icon .bi { font-size: 1.05rem; line-height: 1; }
    .hub-float strong { display: block; color: #f7f9ff; font-size: .72rem; line-height: 1.25; }
    .hub-float small { display: block; margin-top: 2px; color: #aab8d0; font-size: .65rem; }
    .hub-card { position: relative; z-index: 1; display: grid; width: min(100%, 470px); justify-self: center; gap: 17px; border: 1px solid rgba(255, 255, 255, .14); border-radius: 21px; padding: 21px; background: linear-gradient(145deg, rgba(20, 37, 71, .97), rgba(10, 22, 46, .97)); box-shadow: 0 30px 80px rgba(1, 8, 24, .34), inset 0 1px rgba(255, 255, 255, .08); backdrop-filter: blur(18px); }
    .hub-heading { display: flex; min-width: 0; align-items: center; gap: 11px; }
    .hub-mark { display: grid; width: 40px; height: 40px; flex: 0 0 auto; place-items: center; border: 1px solid rgba(163, 230, 53, .2); border-radius: 13px; background: rgba(163, 230, 53, .1); color: var(--lime); }
    .hub-mark svg { width: 21px; height: 21px; }
    .hub-title { min-width: 0; flex: 1; }
    .hub-title strong { display: block; color: #f7f9ff; font-size: .86rem; letter-spacing: -.02em; }
    .hub-title small { display: block; margin-top: 3px; color: #98a8c3; font-size: .62rem; font-weight: 750; letter-spacing: .12em; }
    .hub-state { display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(163, 230, 53, .2); border-radius: 999px; padding: 5px 8px; color: #d7f6a0; font-size: .61rem; font-weight: 750; white-space: nowrap; }
    .hub-state i, .hub-metric-value i { width: 6px; height: 6px; border-radius: 50%; background: var(--lime); box-shadow: 0 0 10px rgba(163, 230, 53, .7); }
    .hub-metrics { display: grid; gap: 8px; }
    .hub-metric { display: grid; min-width: 0; align-items: center; grid-template-columns: 32px minmax(0, 1fr) auto; gap: 10px; border: 1px solid rgba(255, 255, 255, .075); border-radius: 13px; padding: 10px 11px; background: rgba(4, 13, 31, .48); }
    .hub-metric-icon { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 10px; background: rgba(37, 99, 235, .2); color: #a9c5ff; font-size: 1rem; }
    .hub-metric-label { display: block; color: #9cabc4; font-size: .65rem; }
    .hub-metric-value { display: flex; align-items: center; gap: 6px; color: #f7f9ff; font-size: .75rem; font-weight: 750; white-space: nowrap; }
    .hub-metric-value em { color: #c9d4e8; font-size: .67rem; font-style: normal; font-weight: 600; }
    .hub-metric-value i { width: 5px; height: 5px; flex: 0 0 auto; }

    .trust-strip { border-bottom: 1px solid var(--line); background: #fff; }
    .trust-inner { display: grid; min-height: 92px; align-items: center; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px; }
    .trust-item { display: inline-flex; min-width: 0; align-items: center; gap: 10px; color: #35415d; font-size: .8rem; font-weight: 750; line-height: 1.35; }
    .trust-item .bi { width: 22px; flex: 0 0 auto; color: var(--blue); font-size: 1.15rem; text-align: center; }

    .services { background: var(--paper); }
    .service-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .service-card { display: flex; min-height: 243px; flex-direction: column; align-items: flex-start; border: 1px solid var(--line); border-radius: 18px; padding: 23px; background: var(--white); box-shadow: 0 4px 16px rgba(27,40,76,.025); transition: transform .2s, box-shadow .2s, border-color .2s; }
    .service-card:hover { transform: translateY(-4px); border-color: #c4d2f6; box-shadow: 0 18px 42px rgba(31, 47, 94, .09); }
    .service-photo { width: 100%; aspect-ratio: 16 / 9; border-radius: 12px; object-fit: cover; background: #e9edf5; }
    .service-card .service-icon { margin-top: 15px; }
    .service-icon { display: grid; width: 48px; height: 48px; place-items: center; border-radius: 15px; background: #eef1ff; color: var(--blue); }
    .service-icon .bi { font-size: 1.35rem; line-height: 1; }
    .service-icon { position: relative; }
    .service-icon-accent { position: absolute; right: -5px; bottom: -5px; display: grid; width: 23px; height: 23px; place-items: center; border: 2px solid #fff; border-radius: 50%; background: var(--lime); color: #355b00; font-size: .75rem !important; }
    .service-card h3 { margin: 14px 0 7px; font-size: 1.02rem; letter-spacing: -.025em; }
    .service-card p { margin: 0 0 17px; color: var(--muted); font-size: .83rem; }
    .service-card .text-link { margin-top: auto; font-size: .81rem; }
    .service-features { display: grid; gap: 8px; width: 100%; margin: 0 0 18px; padding: 0; color: #46536c; font-size: .74rem; line-height: 1.4; list-style: none; }
    .service-features li { display: flex; align-items: flex-start; gap: 7px; }
    .service-features .bi { flex: 0 0 auto; margin-top: 1px; color: #4f7c0a; font-size: .83rem; }

    .plans { background: #fff; }
    .section-top { display: flex; align-items: end; justify-content: space-between; gap: 20px; }
    .section-top .section-heading { margin-bottom: 0; }
    .package-grid { display: grid; grid-template-columns: repeat(4, 1fr); align-items: stretch; gap: 16px; margin-top: 38px; border-radius: 23px; }
    .plan-filters { display: flex; flex-wrap: wrap; gap: 9px; margin: 30px 0 -18px; }
    .plan-filter { min-height: 44px; border: 1px solid var(--line); border-radius: 999px; padding: 0 15px; background: #fff; color: #46536c; font-size: .77rem; font-weight: 750; transition: border-color .2s, color .2s, background .2s, box-shadow .2s; }
    .plan-filter:hover { border-color: #b6c7f7; color: var(--blue); }
    .plan-filter[aria-pressed="true"] { border-color: var(--blue); background: #eef2ff; color: var(--blue); box-shadow: inset 0 0 0 1px rgba(37,99,235,.08); }
    .installation-fees { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 20px; border: 1px solid #dfe8cb; border-radius: 18px; padding: 18px; background: #f7fbef; }
    .installation-fees-heading { grid-column: 1 / -1; display: flex; align-items: center; gap: 9px; margin: 0; color: #34451e; font-size: .91rem; }
    .installation-fees-heading .bi { color: #5a820e; font-size: 1.05rem; }
    .installation-fee-option { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; border: 1px solid rgba(98,126,49,.16); border-radius: 13px; padding: 13px 14px; background: rgba(255,255,255,.82); }
    .installation-fee-option strong { display: block; color: #354326; font-size: .79rem; }
    .installation-fee-option span { display: block; margin-top: 3px; color: #68745a; font-size: .72rem; }
    .installation-fee-price { flex: 0 0 auto; color: #2f5010 !important; font-size: .95rem !important; font-weight: 850; white-space: nowrap; }
    .package-grid.spotlight { animation: plans-spotlight 1.15s ease-out; }
    @keyframes plans-spotlight { 0%, 100% { box-shadow: 0 0 0 0 rgba(37,99,235,0); } 28% { box-shadow: 0 0 0 9px rgba(37,99,235,.10); } 65% { box-shadow: 0 0 0 3px rgba(37,99,235,.045); } }
    .package-grid.spotlight .package-card { animation: card-spotlight 1.15s ease-out; }
    @keyframes card-spotlight { 0%, 100% { border-color: var(--line); } 30% { border-color: rgba(37,99,235,.58); } }
    .package-card { position: relative; display: flex; flex-direction: column; border: 1px solid var(--line); border-radius: 20px; padding: 24px 22px; background: white; box-shadow: 0 5px 18px rgba(27,40,76,.035); transition: transform .2s, border-color .2s, box-shadow .2s; }
    .package-card:hover { transform: translateY(-4px); border-color: #c6d3f5; box-shadow: 0 18px 42px rgba(27,40,76,.10); }
    .package-card.featured { border: 1.5px solid var(--blue); box-shadow: 0 16px 50px rgba(37, 99, 235, .12); }
    .package-tag { position: absolute; top: -12px; right: 18px; border-radius: 999px; padding: 4px 11px; background: var(--blue); color: white; font-size: .65rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
    .package-card h3 { margin: 3px 0; font-size: 1.1rem; }
    .plan-speed { color: var(--muted); font-size: .81rem; }
    .plan-price { margin: 20px 0 3px; font-size: 1.9rem; font-weight: 850; letter-spacing: -.06em; }
    .plan-price span { color: var(--muted); font-size: .78rem; font-weight: 600; letter-spacing: 0; }
    .package-card p { min-height: 52px; margin: 12px 0 20px; color: var(--muted); font-size: .8rem; }
    .plan-card-icon { display: grid; width: 42px; height: 42px; place-items: center; margin-bottom: 14px; border: 1px solid #dfe7fc; border-radius: 13px; background: #f0f4ff; color: var(--blue); font-size: 1.15rem; }
    .package-card.featured .plan-card-icon { border-color: rgba(163,230,53,.28); background: rgba(163,230,53,.13); color: #416d05; }
    .package-card .button { width: 100%; margin-top: auto; }
    .loading-card { min-height: 260px; border-radius: 20px; background: linear-gradient(100deg, #f1f3f8 25%, #e8ebf3 37%, #f1f3f8 63%); background-size: 400% 100%; animation: shimmer 1.4s infinite; }
    @keyframes shimmer { 0% { background-position: 100% 0; } 100% { background-position: 0 0; } }
    .inline-error { grid-column: 1 / -1; border: 1px solid #f1cccc; border-radius: 14px; padding: 18px; background: #fff8f8; color: #8c3232; }

    .coverage { padding: 0 0 91px; }
    .coverage-panel { position: relative; display: grid; overflow: hidden; align-items: center; grid-template-columns: 1fr auto; gap: 24px; border-radius: 24px; padding: 32px 38px; background: #eef2ff; }
    .coverage-panel::after { position: absolute; top: -125px; right: 18%; width: 300px; height: 300px; border: 1px solid rgba(37,99,235,.12); border-radius: 50%; content: ""; }
    .coverage-copy { position: relative; z-index: 1; }
    .coverage-copy h2 { margin: 0 0 8px; font-size: clamp(1.45rem, 3vw, 2rem); letter-spacing: -.045em; }
    .coverage-copy p { margin: 0; color: var(--muted); font-size: .9rem; }
    .coverage-areas { display: flex; flex-wrap: wrap; gap: 8px; margin: 17px 0 0; padding: 0; list-style: none; }
    .coverage-areas li { border: 1px solid rgba(37, 99, 235, .13); border-radius: 999px; padding: 6px 10px; background: rgba(255, 255, 255, .72); color: #33415f; font-size: .73rem; font-weight: 750; }
    .coverage-action { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 10px; }

    .shop { background: var(--paper); }
    .shop-tools { display: flex; align-items: center; gap: 10px; }
    .shop-filters { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 25px; }
    .shop-filter { min-height: 44px; border: 1px solid var(--line); border-radius: 999px; padding: 0 15px; background: #fff; color: #46536c; font-size: .77rem; font-weight: 750; transition: border-color .2s, color .2s, background .2s, box-shadow .2s; }
    .shop-filter:hover { border-color: #b6c7f7; color: var(--blue); }
    .shop-filter[aria-pressed="true"] { border-color: var(--blue); background: #eef2ff; color: var(--blue); box-shadow: inset 0 0 0 1px rgba(37,99,235,.08); }
    .product-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 36px; }
    .product-card { overflow: hidden; border: 1px solid var(--line); border-radius: 18px; background: white; box-shadow: 0 5px 18px rgba(27,40,76,.025); transition: transform .2s, border-color .2s, box-shadow .2s; }
    .product-card:hover { transform: translateY(-3px); border-color: #c6d3f5; box-shadow: 0 16px 38px rgba(27,40,76,.09); }
    .product-art { position: relative; display: grid; height: 166px; place-items: center; overflow: hidden; background: radial-gradient(circle at 30% 20%, #edf0ff, #dfe5ff 75%); }
    .product-art > img { width: 100%; height: 100%; object-fit: cover; }
    .product-art > img.image-fallback { padding: 28px; object-fit: contain; }
    .product-art .bi { position: relative; z-index: 1; color: var(--blue); font-size: 3.8rem; filter: drop-shadow(0 10px 8px rgba(38,57,135,.16)); }
    .product-copy { padding: 17px; }
    .product-category { color: var(--blue); font-size: .67rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    .product-copy h3 { min-height: 44px; margin: 7px 0 4px; font-size: .96rem; line-height: 1.35; }
    .product-copy p { min-height: 38px; margin: 0 0 14px; color: var(--muted); font-size: .76rem; }
    .product-buy { display: grid; gap: 12px; }
    .product-price { font-size: 1.02rem; font-weight: 850; letter-spacing: -.03em; }
    .product-actions { display: grid; gap: 8px; }
    .product-actions .button { width: 100%; min-height: 44px; padding-inline: 11px; font-size: .75rem; }
    .shop-note { margin: 22px 0 0; color: var(--muted); font-size: .78rem; }

    .difference { background: white; }
    .difference-grid { display: grid; align-items: center; grid-template-columns: 1fr 1fr; gap: 70px; }
    .difference-visual { position: relative; display: grid; min-height: 370px; place-items: center; overflow: hidden; border-radius: 24px; background: var(--navy); }
    .difference-visual::before { position: absolute; width: 290px; height: 290px; border: 1px solid rgba(163,230,53,.45); border-radius: 50%; box-shadow: 0 0 0 38px rgba(163,230,53,.035), 0 0 0 80px rgba(163,230,53,.025); content: ""; }
    .difference-visual svg { position: relative; z-index: 1; width: 94px; height: 94px; color: var(--lime); }
    .visual-caption { position: absolute; right: 20px; bottom: 20px; left: 20px; display: flex; align-items: center; justify-content: space-between; gap: 15px; color: white; }
    .visual-caption strong { font-size: .9rem; }
    .visual-caption span { color: #bfc7db; font-size: .72rem; }
    .difference-copy h2 { margin: 0; font-size: clamp(2rem, 4vw, 3.1rem); line-height: 1.08; letter-spacing: -.06em; }
    .difference-copy > p { margin: 17px 0 22px; color: var(--muted); }
    .benefit-list { display: grid; gap: 14px; margin: 0 0 27px; padding: 0; list-style: none; }
    .benefit-list li { display: flex; align-items: flex-start; gap: 11px; color: #38435d; font-size: .9rem; }
    .benefit-list .check-dot { flex: 0 0 auto; margin-top: 2px; background: #edf5db; color: #507a09; }

    .steps { background: var(--paper); }
    .step-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .step-card { border: 1px solid var(--line); border-radius: 18px; padding: 24px; background: white; }
    .step-number { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; background: var(--navy); color: var(--lime); font-size: .8rem; font-weight: 850; }
    .step-card h3 { margin: 19px 0 7px; font-size: 1rem; }
    .step-card p { margin: 0; color: var(--muted); font-size: .84rem; }

    .faq { background: #fff; }
    .faq-grid { display: grid; grid-template-columns: .8fr 1.2fr; gap: 80px; }
    .faq-title h2 { margin: 0; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; letter-spacing: -.06em; }
    .faq-title p { color: var(--muted); }
    .faq-list { border-top: 1px solid var(--line); }
    .faq-list details { border-bottom: 1px solid var(--line); }
    .faq-list summary { position: relative; padding: 18px 28px 18px 0; font-size: .92rem; font-weight: 750; list-style: none; cursor: pointer; }
    .faq-list summary::-webkit-details-marker { display: none; }
    .faq-list summary::after { position: absolute; top: 16px; right: 1px; color: var(--blue); font-size: 1.25rem; content: "+"; }
    .faq-list details[open] summary::after { content: "−"; }
    .faq-list details p { margin: 0 0 18px; color: var(--muted); font-size: .85rem; }

    .contact-cta { padding: 0 0 88px; }
    .cta-panel { display: flex; align-items: center; justify-content: space-between; gap: 28px; border-radius: 24px; padding: 35px 40px; background: var(--navy); color: white; }
    .cta-panel h2 { max-width: 580px; margin: 0; font-size: clamp(1.7rem, 3vw, 2.45rem); line-height: 1.12; letter-spacing: -.05em; }
    .cta-panel p { margin: 8px 0 0; color: #c4cadd; font-size: .85rem; }

    .site-footer { padding: 45px 0 22px; background: #0c142a; color: white; }
    .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 35px; padding-bottom: 35px; }
    .footer-about p { max-width: 290px; margin: 16px 0 0; color: #aab3c9; font-size: .82rem; }
    .footer-col h3 { margin: 0 0 13px; color: #fff; font-size: .8rem; }
    .footer-col a { display: block; width: fit-content; margin: 8px 0; color: #aab3c9; font-size: .78rem; }
    .footer-col a:hover { color: var(--lime); }
    .footer-col button.text-link { border: 0; padding: 0; background: transparent; font: inherit; text-align: left; cursor: pointer; }
    .footer-bottom { display: flex; justify-content: space-between; gap: 20px; border-top: 1px solid rgba(255,255,255,.12); padding-top: 17px; color: #96a0b7; font-size: .7rem; }
    .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; clip-path: inset(50%); }

    dialog { width: min(560px, calc(100% - 28px)); max-height: min(90vh, 800px); overflow: auto; border: 1px solid rgba(255,255,255,.55); border-radius: 24px; padding: 0; color: var(--ink); box-shadow: 0 28px 90px rgba(5, 14, 38, .3); }
    dialog[open] { animation: dialog-enter .2s ease-out both; }
    dialog::backdrop { background: rgba(7, 14, 33, .62); backdrop-filter: blur(4px); animation: backdrop-enter .18s ease-out both; }
    @keyframes dialog-enter { from { opacity: 0; transform: translateY(10px) scale(.99); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes backdrop-enter { from { background: rgba(7,14,33,0); } to { background: rgba(7,14,33,.62); } }
    .dialog-inner { padding: 27px; }
    .dialog-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 15px; margin-bottom: 21px; }
    .dialog-head h2 { margin: 0; font-size: 1.45rem; letter-spacing: -.045em; }
    .dialog-head p { margin: 5px 0 0; color: var(--muted); font-size: .81rem; }
    .close-button { display: grid; width: 44px; height: 44px; flex: 0 0 auto; place-items: center; border: 1px solid var(--line); border-radius: 50%; background: white; color: var(--ink); font-size: 1.2rem; transition: background .2s, border-color .2s, transform .2s; }
    .close-button:hover { transform: rotate(4deg); border-color: #cbd4e4; background: #f5f7fb; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; }
    .field { display: grid; gap: 6px; }
    .field.full { grid-column: 1 / -1; }
    .field label { color: #39445f; font-size: .74rem; font-weight: 750; }
    .field input, .field select, .field textarea { width: 100%; min-height: 48px; border: 1px solid #dfe3ed; border-radius: 11px; padding: 10px 12px; background: white; color: var(--ink); font-size: .86rem; transition: border-color .18s, box-shadow .18s; }
    .field input:focus, .field select:focus, .field textarea:focus { border-color: #8eabf5; box-shadow: 0 0 0 3px rgba(37,99,235,.10); outline: none; }
    .field textarea { min-height: 86px; resize: vertical; }
    .area-autocomplete-field { position: relative; z-index: 3; align-self: start; }
    .area-suggestions { position: absolute; z-index: 30; top: calc(100% + 5px); right: 0; left: 0; max-height: 220px; overflow: auto; border: 1px solid #dfe3ed; border-radius: 12px; background: #fff; box-shadow: 0 14px 34px rgba(19, 32, 62, .16); }
    .area-suggestion { display: block; width: 100%; min-height: 44px; border: 0; padding: 10px 13px; background: #fff; color: var(--ink); font-size: .84rem; text-align: left; cursor: pointer; }
    .area-suggestion:hover, .area-suggestion.active { background: #eef2ff; color: var(--blue); }
    .area-suggestions-empty { padding: 11px 13px; color: var(--muted); font-size: .78rem; line-height: 1.45; }
    [hidden] { display: none !important; }
    .payment-note { border: 1px solid #dfe8cb; border-radius: 12px; padding: 12px 14px; background: #f7fbeF; color: #364524; font-size: .8rem; }
    .payment-note strong { display: block; color: #27351b; font-size: .84rem; }
    .payment-note p { margin: 4px 0 0; color: #61704f; line-height: 1.5; }
    .payment-note .field { margin-top: 12px; }
    .payment-note .first-month-total { margin-top: 10px; color: #27351b; font-weight: 750; }
    .installation-choice { display: grid; gap: 9px; border: 1px solid #dfe3ed; border-radius: 13px; padding: 13px 14px; background: #fff; }
    .installation-choice legend { padding: 0 5px; color: #39445f; font-size: .74rem; font-weight: 750; }
    .installation-choice label { display: flex; align-items: flex-start; gap: 9px; color: #46536c; font-size: .8rem; line-height: 1.45; cursor: pointer; }
    .installation-choice input { width: 17px; height: 17px; flex: 0 0 auto; margin: 1px 0 0; accent-color: var(--blue); }
    .dialog-submit { width: 100%; margin-top: 16px; }
    .dialog-actions { display: grid; gap: 9px; }
    .dialog-actions .dialog-submit { margin-top: 16px; }
    .copy-number { min-height: 40px; margin-top: 10px; padding-inline: 13px; font-size: .77rem; }
    #service-options-dialog { width: min(700px, calc(100% - 28px)); }
    .service-options-intro { margin: -8px 0 18px; color: var(--muted); font-size: .86rem; }
    .service-options-list { display: grid; gap: 12px; }
    .service-option { display: flex; align-items: center; justify-content: space-between; gap: 18px; border: 1px solid var(--line); border-radius: 15px; padding: 16px; background: #fff; }
    .service-option h3 { margin: 0 0 5px; font-size: .94rem; }
    .service-option p { margin: 0; color: var(--muted); font-size: .79rem; }
    .service-option .button { min-height: 44px; flex: 0 0 auto; padding-inline: 15px; font-size: .76rem; }
    .service-options-status { border: 1px solid var(--line); border-radius: 13px; padding: 15px; color: var(--muted); font-size: .84rem; }
    .service-options-status.error { border-color: #f1cccc; background: #fff8f8; color: #8c3232; }
    .form-status { min-height: 20px; margin: 10px 0 0; color: #3e6e16; font-size: .82rem; }
    .form-status.error { color: #a13737; }
    .cart-items { display: grid; gap: 10px; margin-bottom: 18px; }
    .cart-empty { border: 1px dashed #cfd5e2; border-radius: 13px; padding: 22px; color: var(--muted); text-align: center; font-size: .85rem; }
    .cart-row { display: grid; align-items: center; grid-template-columns: 1fr auto auto; gap: 10px; border: 1px solid var(--line); border-radius: 13px; padding: 11px; }
    .cart-row strong { display: block; font-size: .81rem; }
    .cart-row small { color: var(--muted); font-size: .73rem; }
    .quantity-control { display: flex; align-items: center; gap: 8px; }
    .quantity-control button { display: grid; width: 44px; height: 44px; place-items: center; border: 1px solid var(--line); border-radius: 50%; background: white; color: var(--ink); font-size: 1.1rem; transition: border-color .2s, background .2s; }
    .quantity-control button:hover { border-color: #b6c7f7; background: #f3f6ff; }
    .quantity-control span { min-width: 13px; text-align: center; font-size: .8rem; }
    .cart-remove { min-height: 44px; border: 0; border-radius: 8px; padding: 0 8px; background: transparent; color: #a33a3a; font-size: .75rem; }
    .cart-remove:hover { background: #fff2f2; }
    .cart-total { display: flex; justify-content: space-between; border-top: 1px solid var(--line); padding-top: 14px; font-size: .9rem; font-weight: 800; }
    .toast { position: fixed; z-index: 50; right: 20px; bottom: 20px; display: flex; max-width: min(370px, calc(100% - 40px)); align-items: center; gap: 10px; transform: translateY(12px); border: 1px solid rgba(255,255,255,.14); border-radius: 14px; padding: 13px 16px; background: #101f3c; color: white; box-shadow: 0 16px 42px rgba(8,18,38,.22); font-size: .82rem; line-height: 1.45; opacity: 0; pointer-events: none; transition: opacity .2s, transform .2s; }
    .toast.show { transform: translateY(0); opacity: 1; }
    .toast .bi { flex: 0 0 auto; color: var(--lime); font-size: 1.05rem; }
    .dialog-toast { position: sticky; z-index: 35; top: 0; right: auto; bottom: auto; width: fit-content; max-width: 100%; margin: 0 auto 12px; transform: translateY(-8px); }
    .dialog-toast:not(.show) { display: none; }
    .whatsapp-float { position: fixed; z-index: 45; right: 22px; bottom: 22px; display: grid; width: 52px; height: 52px; place-items: center; border: 1px solid rgba(255,255,255,.55); border-radius: 50%; background: #25d366; color: white; box-shadow: 0 9px 24px rgba(8,18,38,.22); transition: transform .2s, box-shadow .2s; }
    .whatsapp-float:hover { transform: translateY(-2px); box-shadow: 0 13px 30px rgba(8,18,38,.28); }
    .whatsapp-float svg { width: 25px; height: 25px; }
    .toast:not(.dialog-toast) { bottom: 86px; }

    @media (max-width: 980px) {
      .nav-links { gap: 17px; }
      .utility-location { display: none; }
      .utility-links { gap: 14px; }
      .hero-grid { gap: 24px; }
      .hero-art { min-height: 370px; }
      .service-grid, .package-grid, .product-grid { grid-template-columns: repeat(2, 1fr); }
      .trust-inner { grid-template-columns: 1fr 1fr; gap: 15px; padding: 20px 0; }
      .difference-grid { gap: 40px; }
      .faq-grid { gap: 45px; }
    }
    @media (max-width: 900px) {
      .hero-grid { grid-template-columns: 1fr; gap: 12px; }
      .hero-copy { max-width: 720px; }
      .hero-art { width: min(100%, 560px); min-height: 490px; margin-inline: auto; }
      .nav-links { position: absolute; top: 100%; right: 0; left: 0; display: none; align-items: stretch; gap: 0; border-bottom: 1px solid var(--line); padding: 9px 18px 15px; background: white; box-shadow: 0 16px 25px rgba(20,32,63,.08); }
      .nav-links.open { display: grid; }
      .nav-links a { padding: 11px 6px; }
      .header-actions > .button { display: none; }
      .menu-button { display: grid; }
    }
    @media (max-width: 720px) {
      .wrap { width: min(100% - 36px, 560px); }
      .section { padding: 70px 0; }
      #internet { scroll-margin-top: 116px; }
      .utility-inner { align-items: flex-start; flex-direction: column; gap: 3px; padding-block: 6px; }
      .utility-tagline { font-size: .72rem; }
      .utility-links { gap: 0; }
      .utility-link { font-size: .72rem; }
      .utility-link:not(.utility-phone):not(.utility-whatsapp) { display: none; }
      .utility-whatsapp span { display: none; }
      .header-inner { min-height: 68px; gap: 10px; }
      .brand { font-size: .9rem; }
      .brand-mark { width: 34px; height: 34px; }
      .nav-links { position: absolute; top: 100%; right: 0; left: 0; display: none; align-items: stretch; gap: 0; border-bottom: 1px solid var(--line); padding: 9px 18px 15px; background: white; box-shadow: 0 16px 25px rgba(20,32,63,.08); }
      .nav-links.open { display: grid; }
      .nav-links a { padding: 11px 6px; }
      .header-actions > .button { display: none; }
      .menu-button { display: grid; }
      .cart-button { min-height: 44px; padding: 0 11px; font-size: .78rem; }
      .hero { padding: 59px 0 57px; }
      .hero-grid { grid-template-columns: 1fr; gap: 14px; }
      .hero h1 { max-width: 560px; font-size: clamp(3rem, 13vw, 4.7rem); }
      .hero-copy > p { font-size: .96rem; }
      .hero-art { min-height: 465px; margin-top: 4px; }
      .hub-card { gap: 13px; padding: 16px; }
      .hub-float { max-width: 94%; }
      .hub-metric { grid-template-columns: 28px minmax(0, 1fr) auto; gap: 7px; padding: 9px; }
      .hub-metric-icon { width: 27px; height: 27px; }
      .hub-metric-value { gap: 4px; font-size: .68rem; }
      .hub-metric-value em { font-size: .61rem; }
      .hero-coverage strong { font-size: .75rem; }
      .trust-inner { grid-template-columns: 1fr 1fr; gap: 11px; }
      .trust-item { gap: 8px; font-size: .73rem; }
      .service-grid, .package-grid, .product-grid { gap: 11px; }
      .service-card { min-height: 225px; padding: 17px; }
      .section-top { align-items: flex-start; flex-direction: column; }
      .installation-fees { grid-template-columns: 1fr; gap: 9px; padding: 14px; }
      .installation-fees-heading { grid-column: auto; }
      .coverage-panel { grid-template-columns: 1fr; padding: 26px 23px; }
      .coverage-action .button { width: 100%; }
      .shop-filters { gap: 7px; }
      .shop-filter { padding-inline: 12px; font-size: .72rem; }
      .product-art { height: 135px; }
      .product-copy { padding: 13px; }
      .product-copy h3 { font-size: .85rem; }
      .package-card .button { min-height: 48px; }
      .difference-grid, .faq-grid { grid-template-columns: 1fr; gap: 35px; }
      .difference-visual { min-height: 290px; }
      .difference-visual::before { width: 210px; height: 210px; }
      .step-grid { grid-template-columns: 1fr; }
      .cta-panel { align-items: flex-start; flex-direction: column; padding: 28px 24px; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 26px; }
      .footer-about { grid-column: 1 / -1; }
      .footer-bottom { flex-direction: column; gap: 8px; }
      .dialog-inner { padding: 21px; }
      .service-option { align-items: stretch; flex-direction: column; gap: 12px; }
      .service-option .button { width: 100%; }
      .whatsapp-float { right: 14px; bottom: 16px; width: 47px; height: 47px; }
      .toast:not(.dialog-toast) { right: 14px; bottom: 74px; left: 14px; max-width: none; }
    }
    @media (max-width: 390px) {
      .wrap { width: calc(100% - 28px); }
      .header-inner { gap: 6px; }
      .brand { gap: 7px; font-size: .82rem; }
      .brand-mark { width: 31px; height: 31px; }
      .header-actions { gap: 7px; }
      .cart-button { gap: 5px; padding: 0 8px; font-size: .7rem; }
      .cart-count { min-width: 19px; height: 19px; }
      .menu-button { width: 40px; height: 40px; }
      .brand small { font-size: .54rem; }
      .service-card { padding: 14px; }
      .service-card h3 { font-size: .94rem; }
      .plan-price { font-size: 1.65rem; }
      .package-card { padding: 18px 15px; }
      .form-grid { grid-template-columns: 1fr; }
      .field.full { grid-column: auto; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="utility-bar">
      <div class="wrap utility-inner">
        <!-- Alternatives: "Built for Better Connections.", "Fast Fiber. Safer Spaces.", "Connecting Homes. Protecting Businesses." -->
        <p class="utility-tagline">Powering Connections. Securing What Matters.</p>
        <div class="utility-links" aria-label="Quick contact details">
          <span class="utility-link utility-location">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg>
            <span id="header-coverage">Ongata Rongai · Bungoma · Wangige (near Kwa Bishop stage)</span>
          </span>
          <a class="utility-link utility-email" href="mailto:kibisuerick20@gmail.com" data-company-email>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span data-support-email>kibisuerick20@gmail.com</span>
          </a>
          <a class="utility-link utility-phone" href="tel:+254759506718" data-company-phone>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2A16 16 0 0 1 5 5c0-1.1.9-2 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span data-official-phone>0759506718</span>
          </a>
          <a class="utility-link utility-whatsapp" href="https://wa.me/254759506718" data-company-whatsapp target="_blank" rel="noopener noreferrer" aria-label="Chat with Coregrazer on WhatsApp">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.4-4.1A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 8.5c.3-.6.7-.5 1-.5l.8 1.8-.8.9c.5 1 1.4 1.8 2.4 2.3l.8-.9 1.8.8c.1.8-.2 1.3-.8 1.6-2.2.9-6-2.7-5.2-5.9Z" fill="currentColor"/></svg>
            <span>WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
    <div class="wrap header-inner">
      <a class="brand" href="#home" aria-label="Coregrazer Technologies home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none"><path d="M4 16.8 9.2 6.5l3.1 6.2 2.4-4.8 5.3 8.9H4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="18.2" cy="5.8" r="1.6" fill="currentColor"/></svg>
        </span>
        <span>Coregrazer<small>Technologies</small></span>
      </a>
      <nav class="nav-links" id="site-nav" aria-label="Main navigation">
        <a href="#services">Services</a>
        <a href="#internet">Internet</a>
        <a href="#shop">Shop</a>
        <a href="#about">Why Coregrazer</a>
        <a href="#faq">FAQs</a>
      </nav>
      <div class="header-actions">
        <button class="cart-button" id="open-cart" type="button" aria-label="Open product cart">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L21 8H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1.3" fill="currentColor"/><circle cx="18" cy="20" r="1.3" fill="currentColor"/></svg>
          Cart <span class="cart-count" id="cart-count">0</span>
        </button>
        <a class="button" href="#contact">Talk to our team <span aria-hidden="true">↗</span></a>
        <button class="menu-button" id="menu-button" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="site-nav">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero" id="home">
      <div class="hero-line" aria-hidden="true"></div>
      <div class="wrap hero-grid">
        <div class="hero-copy">
          <div class="hero-kicker"><span></span> Connectivity, secured</div>
          <h1>A better connection to <em>everything.</em></h1>
          <p>Reliable fiber for your home or business, thoughtful security installations, and the networking essentials to bring it all together.</p>
          <div class="hero-actions">
            <a class="button button-light" href="#internet" id="explore-plans">Explore internet plans <span aria-hidden="true">→</span></a>
            <button class="button" type="button" data-service="general">Request a callback</button>
          </div>
          <div class="hero-proof">
            <span><i class="check-dot" aria-hidden="true">✓</i> Home &amp; business connectivity</span>
            <span><i class="check-dot" aria-hidden="true">✓</i> Security &amp; networking</span>
          </div>
          <div class="hero-coverage"><span>Fiber coverage areas</span><strong id="hero-coverage-list">Ongata Rongai · Bungoma · Wangige (near Kwa Bishop stage)</strong></div>
        </div>
        <div class="hero-art" role="group" aria-label="Sample Coregrazer Fiber and Security Hub status dashboard">
          <img class="hero-photo" src="assets/images/hero/fiber-technician.jpg" alt="Telecommunications technician installing fiber equipment" fetchpriority="high" data-image-fallback="assets/images/image-fallback.svg">
          <div class="hub-backdrop" aria-hidden="true"></div>
          <div class="hub-float top">
            <span class="hub-float-icon" aria-hidden="true"><i class="bi bi-diagram-3"></i></span>
            <span><strong>ONE CONTROL POINT</strong><small>Fiber + site security</small></span>
          </div>
          <div class="hub-card">
            <div class="hub-heading">
              <span class="hub-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M14 17.5h7M17.5 14v7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
              <span class="hub-title"><strong>Coregrazer Fiber &amp; Security Hub</strong><small>LIVE STATUS PREVIEW</small></span>
              <span class="hub-state"><i></i>Online</span>
            </div>
            <div class="hub-metrics">
              <div class="hub-metric">
                <span class="hub-metric-icon" aria-hidden="true"><i class="bi bi-wifi"></i></span>
                <span><span class="hub-metric-label">Fiber Speed</span><strong class="hub-metric-value"><i></i>100 Mbps <em>Active</em></strong></span>
              </div>
              <div class="hub-metric">
                <span class="hub-metric-icon" aria-hidden="true"><i class="bi bi-camera-video"></i></span>
                <span><span class="hub-metric-label">Perimeter CCTV</span><strong class="hub-metric-value"><i></i>8 Cameras <em>Online</em></strong></span>
              </div>
              <div class="hub-metric">
                <span class="hub-metric-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                <span><span class="hub-metric-label">Electric Fence</span><strong class="hub-metric-value"><i></i>Armed <em>• 9.2kV</em></strong></span>
              </div>
            </div>
          </div>
          <div class="hub-float bottom">
            <span class="hub-float-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <span><strong>BUILT FOR KENYA</strong><small>Connectivity + peace of mind</small></span>
          </div>
        </div>
      </div>
    </section>

    <div class="trust-strip">
      <div class="wrap trust-inner">
        <span class="trust-item"><i class="bi bi-headset" aria-hidden="true"></i>24/7 Local Engineer Support</span>
        <span class="trust-item"><i class="bi bi-clipboard2-check" aria-hidden="true"></i>Same-Day Site Surveys</span>
        <span class="trust-item"><i class="bi bi-phone" aria-hidden="true"></i>M-PESA Automated Billing</span>
        <span class="trust-item"><i class="bi bi-reception-4" aria-hidden="true"></i>99.9% Fiber Uptime</span>
      </div>
    </div>

    <section class="section services" id="services">
      <div class="wrap">
        <div class="section-heading">
          <p class="eyebrow">What we do</p>
          <h2>Connected living starts with the right team.</h2>
          <p>From the first cable to the final camera angle, get practical help for your home or workplace.</p>
        </div>
        <div class="service-grid">
          <article class="service-card">
            <span class="service-icon" aria-hidden="true"><i class="bi bi-wifi"></i></span>
            <h3>Fiber internet</h3><p>Home and business connectivity with a plan matched to your usage.</p>
            <a class="text-link" href="#internet">See packages <span aria-hidden="true">→</span></a>
          </article>
          <article class="service-card">
            <img class="service-photo" src="assets/images/services/cctv-perimeter.jpg" alt="Security camera mounted on a building perimeter" loading="lazy" decoding="async" data-image-fallback="assets/images/image-fallback.svg">
            <span class="service-icon" aria-hidden="true"><i class="bi bi-camera-video-fill"></i></span>
            <h3>CCTV installations</h3><p>Camera installation, remote viewing setup, and maintenance.</p>
            <ul class="service-features">
              <li><i class="bi bi-check2" aria-hidden="true"></i>HD &amp; IP night-vision cameras</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>Mobile phone live viewing setup</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>DVR/NVR recording &amp; maintenance</li>
            </ul>
            <button class="text-link" type="button" data-service-options="cctv">Plan an installation <span aria-hidden="true">→</span></button>
          </article>
          <article class="service-card">
            <img class="service-photo" src="assets/images/services/electric-fence.jpg" alt="Electric fence warning sign at a protected perimeter" loading="lazy" decoding="async" data-image-fallback="assets/images/image-fallback.svg">
            <span class="service-icon" aria-hidden="true"><i class="bi bi-shield-fill"></i><i class="bi bi-lightning-charge-fill service-icon-accent"></i></span>
            <h3>Electric fencing</h3><p>Perimeter protection with energizers and alarm integration.</p>
            <ul class="service-features">
              <li><i class="bi bi-check2" aria-hidden="true"></i>Wall-top &amp; perimeter energizers</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>Siren &amp; strobe alarm integration</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>Backup battery &amp; fault repairs</li>
            </ul>
            <button class="text-link" type="button" data-service-options="electric_fence">Secure your perimeter <span aria-hidden="true">→</span></button>
          </article>
          <article class="service-card">
            <img class="service-photo" src="assets/images/services/satellite-dish.jpg" alt="Satellite dish installed outdoors" loading="lazy" decoding="async" data-image-fallback="assets/images/image-fallback.svg">
            <span class="service-icon" aria-hidden="true"><i class="bi bi-tv-fill"></i></span>
            <h3>DStv installations</h3><p>Dish mounting, decoder setup, signal alignment, and ExtraView.</p>
            <ul class="service-features">
              <li><i class="bi bi-check2" aria-hidden="true"></i>Dish mounting &amp; LNB alignment</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>Explora &amp; ExtraView cabling</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i>Multi-room &amp; commercial setups</li>
            </ul>
            <button class="text-link" type="button" data-service-options="dstv">Book an installation <span aria-hidden="true">→</span></button>
          </article>
        </div>
      </div>
    </section>

    <section class="section plans" id="internet">
      <div class="wrap">
        <div class="section-top">
          <div class="section-heading">
            <p class="eyebrow">Fiber internet</p>
            <h2>Find your pace.</h2>
            <p>Choose a monthly package to get started. We’ll confirm availability at your location.</p>
          </div>
          <button class="button button-quiet" type="button" data-service="internet">Ask about coverage <span aria-hidden="true">↗</span></button>
        </div>
        <div class="plan-filters" role="group" aria-label="Filter internet plans">
          <button class="plan-filter" type="button" data-plan-filter="all" aria-pressed="true">All Plans</button>
          <button class="plan-filter" type="button" data-plan-filter="light" aria-pressed="false">Light &amp; Home</button>
          <button class="plan-filter" type="button" data-plan-filter="family" aria-pressed="false">Streaming &amp; Family</button>
          <button class="plan-filter" type="button" data-plan-filter="business" aria-pressed="false">Heavy &amp; Business</button>
        </div>
        <div class="package-grid" id="package-grid" aria-live="polite">
          <div class="loading-card" aria-hidden="true"></div><div class="loading-card" aria-hidden="true"></div>
          <div class="loading-card" aria-hidden="true"></div><div class="loading-card" aria-hidden="true"></div>
        </div>
        <aside class="installation-fees" aria-labelledby="installation-fees-heading">
          <h3 class="installation-fees-heading" id="installation-fees-heading"><i class="bi bi-info-circle" aria-hidden="true"></i>One-time installation fees (plus monthly subscription)</h3>
          <div class="installation-fee-option">
            <div><strong>Standard Installation</strong><span>Includes router &amp; setup</span></div>
            <span class="installation-fee-price" id="standard-installation-fee">KES 1,500</span>
          </div>
          <div class="installation-fee-option">
            <div><strong>Bring Your Own Compatible Router</strong><span>BYOR installation &amp; setup</span></div>
            <span class="installation-fee-price" id="byor-installation-fee">KES 500</span>
          </div>
        </aside>
      </div>
    </section>

    <section class="coverage">
      <div class="wrap">
        <div class="coverage-panel">
          <div class="coverage-copy">
            <p class="eyebrow">Not sure what’s available?</p>
            <h2>Let’s check your area together.</h2>
            <p>Send us your location and our team will confirm the best service options for you.</p>
            <ul class="coverage-areas" id="coverage-areas" aria-label="Current coverage areas">
              <li>Ongata Rongai</li><li>Bungoma</li><li>Wangige (near Kwa Bishop stage)</li>
            </ul>
          </div>
          <div class="coverage-action"><button class="button" type="button" data-service="internet">Check my coverage <span aria-hidden="true">→</span></button></div>
        </div>
      </div>
    </section>

    <section class="section shop" id="shop">
      <div class="wrap">
        <div class="section-top">
          <div class="section-heading">
            <p class="eyebrow">Networking accessories</p>
            <h2>Good connections need good gear.</h2>
            <p>Browse everyday networking essentials, add what you need to your cart, and choose how to pay.</p>
          </div>
          <div class="shop-tools">
            <button class="button button-quiet" type="button" id="shop-cart">Cart <span id="shop-cart-count">0</span></button>
          </div>
        </div>
        <div class="shop-filters" role="group" aria-label="Filter networking gear">
          <button class="shop-filter" type="button" data-product-filter="all" aria-pressed="true">All Gear</button>
          <button class="shop-filter" type="button" data-product-filter="fiber_cables" aria-pressed="false">Fiber Cables (1km / 2km)</button>
          <button class="shop-filter" type="button" data-product-filter="core_hardware" aria-pressed="false">OLTs &amp; Media Converters</button>
          <button class="shop-filter" type="button" data-product-filter="accessories" aria-pressed="false">Routers &amp; Accessories</button>
        </div>
        <div class="product-grid" id="product-grid" aria-live="polite">
          <div class="loading-card" aria-hidden="true"></div><div class="loading-card" aria-hidden="true"></div>
          <div class="loading-card" aria-hidden="true"></div><div class="loading-card" aria-hidden="true"></div>
        </div>
        <p class="shop-note">Checkout records your order. Pay by M-PESA Send Money to <strong data-mpesa-number>0759506718</strong>, or choose Pay on Delivery / Installation.</p>
      </div>
    </section>

    <section class="section difference" id="about">
      <div class="wrap difference-grid">
        <div class="difference-visual" aria-hidden="true">
          <svg viewBox="0 0 80 80" fill="none"><path d="M12 28h56v34H12zM20 28V18h40v10M27 39h26M27 48h18M27 57h22M40 11v7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="40" cy="11" r="3" fill="currentColor"/></svg>
          <div class="visual-caption"><strong>One partner, connected systems.</strong><span>Designed around your needs</span></div>
        </div>
        <div class="difference-copy">
          <p class="eyebrow">Why Coregrazer</p>
          <h2>Less juggling. More peace of mind.</h2>
          <p>Internet, security, and network accessories work better when they’re planned together. Tell us what you need and we’ll help you find a practical next step.</p>
          <ul class="benefit-list">
            <li><i class="check-dot" aria-hidden="true">✓</i><span>Solutions for households, shops, offices, and other workspaces.</span></li>
            <li><i class="check-dot" aria-hidden="true">✓</i><span>Clear options before you decide on a service or package.</span></li>
            <li><i class="check-dot" aria-hidden="true">✓</i><span>A single inquiry for connectivity, installations, or equipment.</span></li>
          </ul>
          <button class="button" type="button" data-service="general">Tell us what you need <span aria-hidden="true">→</span></button>
        </div>
      </div>
    </section>

    <section class="section steps">
      <div class="wrap">
        <div class="section-heading">
          <p class="eyebrow">Getting started</p>
          <h2>Simple from the first hello.</h2>
          <p>Start with a short request. We’ll take it from there.</p>
        </div>
        <div class="step-grid">
          <article class="step-card"><span class="step-number">01</span><h3>Tell us what you need</h3><p>Choose a service or package and share your location and contact details.</p></article>
          <article class="step-card"><span class="step-number">02</span><h3>We’ll follow up</h3><p>Our team will confirm availability, answer questions, and discuss the next steps.</p></article>
          <article class="step-card"><span class="step-number">03</span><h3>Get connected</h3><p>Once details are agreed, we’ll coordinate your installation or order.</p></article>
        </div>
      </div>
    </section>

    <section class="section faq" id="faq">
      <div class="wrap faq-grid">
        <div class="faq-title"><p class="eyebrow">FAQs</p><h2>A few things you might be wondering.</h2><p>Still have a question? Send our team a note and we’ll help.</p><button class="button button-quiet" type="button" data-service="general">Ask a question <span aria-hidden="true">↗</span></button></div>
        <div class="faq-list">
          <details><summary>How can I find out if fiber is available in my area?</summary><p>Use the coverage request form and include your neighborhood or address. Our team will check availability and get back to you.</p></details>
          <details><summary>Are internet packages billed monthly?</summary><p>The package prices shown are monthly. Any connection fees or installation details will be confirmed with you before proceeding.</p></details>
          <details><summary>Can I request CCTV, fencing, or DStv installation?</summary><p>Yes. Choose the service you’re interested in and share a few details so our team can follow up about your requirements.</p></details>
          <details><summary>How do I pay for accessories?</summary><p>Choose M-PESA Send Money to <span data-mpesa-number>0759506718</span> and enter your transaction code, or select Pay on Delivery / Installation at checkout.</p></details>
        </div>
      </div>
    </section>

    <section class="contact-cta" id="contact">
      <div class="wrap">
        <div class="cta-panel">
          <div><h2>Ready to make your next connection?</h2><p>Tell us what you’re looking for. We’ll help you figure out what comes next.</p></div>
          <button class="button button-light" type="button" data-service="general">Talk to our team <span aria-hidden="true">→</span></button>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div class="footer-about">
          <a class="brand" href="#home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 16.8 9.2 6.5l3.1 6.2 2.4-4.8 5.3 8.9H4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="18.2" cy="5.8" r="1.6" fill="currentColor"/></svg></span><span>Coregrazer<small>Technologies</small></span></a>
          <p>Fiber internet, security installations, and networking essentials for homes and businesses.</p>
        </div>
        <div class="footer-col"><h3>Explore</h3><a href="#services">Our services</a><a href="#internet">Internet packages</a><a href="#shop">Networking shop</a></div>
        <div class="footer-col"><h3>Services</h3><a href="#internet">Fiber internet</a><button class="text-link" type="button" data-service="cctv">CCTV installation</button><button class="text-link" type="button" data-service="electric_fence">Electric fencing</button><button class="text-link" type="button" data-service="dstv">DStv installation</button></div>
        <div class="footer-col"><h3>Get in touch</h3><a href="#contact">Request a callback</a><a href="#faq">Frequently asked questions</a><a href="#shop">Product inquiries</a><a href="tel:+254759506718" data-company-phone>Call <span data-official-phone>0759506718</span></a><a href="https://wa.me/254759506718" data-company-whatsapp target="_blank" rel="noopener noreferrer">WhatsApp us</a><a href="mailto:kibisuerick20@gmail.com" data-company-email>Email us</a></div>
      </div>
      <div class="footer-bottom"><span>© <span id="year"></span> Coregrazer Technologies. All rights reserved.</span><span><a href="admin.php">Team access</a> · Connectivity, secured.</span></div>
    </div>
  </footer>

  <dialog id="service-dialog" aria-labelledby="service-dialog-title">
    <div class="dialog-inner">
      <div class="toast dialog-toast" id="service-toast" role="status" aria-live="polite">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i><span id="service-toast-message"></span>
      </div>
      <div class="dialog-head">
        <div><h2 id="service-dialog-title">How can we help?</h2><p>Share a few details and our team will get back to you.</p></div>
        <button class="close-button" type="button" data-close-dialog aria-label="Close dialog">×</button>
      </div>
      <form id="service-form">
        <div class="form-grid">
          <div class="field"><label for="service-name">Your name *</label><input id="service-name" name="customer_name" autocomplete="name" maxlength="150" required></div>
          <div class="field"><label for="service-phone">Phone number *</label><input id="service-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" required></div>
          <div class="field"><label for="service-email">Email (optional)</label><input id="service-email" name="email" type="email" autocomplete="email" maxlength="190"></div>
          <div class="field"><label for="service-coverage-area">Coverage area *</label><select id="service-coverage-area" name="coverage_area" required><option value="">Select your area</option><option>Ongata Rongai</option><option>Bungoma</option><option>Wangige (near Kwa Bishop stage)</option><option>Other Area (Inquire)</option></select></div>
          <div class="field area-autocomplete-field" id="other-area-field" hidden>
            <label for="other-area">Enter your area *</label>
            <input id="other-area" name="area" maxlength="190" placeholder="Town or neighborhood" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="area-suggestions" aria-activedescendant="">
            <div class="area-suggestions" id="area-suggestions" role="listbox" aria-label="Neighborhood suggestions" hidden></div>
          </div>
          <div class="field full"><label for="service-type">What are you interested in? *</label><select id="service-type" name="service_type" required><option value="internet">Fiber internet / coverage</option><option value="cctv">CCTV installation</option><option value="electric_fence">Electric fencing</option><option value="dstv">DStv installation</option><option value="general">Something else</option></select></div>
          <fieldset class="installation-choice field full" id="installation-choice" hidden>
            <legend>Fiber internet installation option</legend>
            <label><input type="radio" name="installation_option" value="standard" checked> <span>Need a router + full installation (<span id="standard-installation-choice-fee">KES 1,500</span> one-time fee)</span></label>
            <label><input type="radio" name="installation_option" value="own_router"> <span>I have my own compatible router (<span id="byor-installation-choice-fee">KES 500</span> one-time installation fee)</span></label>
          </fieldset>
          <div class="payment-note full" id="plan-payment-instructions" hidden>
            <strong>M-PESA Send Money to <span data-mpesa-number>0759506718</span></strong>
            <p>If you have already paid for your internet plan, enter the transaction code below. Otherwise, our team will guide you through subscription.</p>
            <p class="first-month-total" id="service-first-month-total" aria-live="polite"></p>
            <div class="field"><label for="service-mpesa-reference">M-PESA Transaction Code (optional)</label><input id="service-mpesa-reference" name="mpesa_reference" maxlength="32" pattern="[A-Za-z0-9]{5,32}" placeholder="e.g. SLX8..."></div>
          </div>
          <div class="field full"><label for="service-message">A little more detail (optional)</label><textarea id="service-message" name="message" maxlength="4000" placeholder="Tell us what you’re looking for"></textarea></div>
        </div>
        <input id="selected-plan" type="hidden" name="internet_plan_id">
        <div class="dialog-actions">
          <button class="button dialog-submit" type="submit">Send request <span aria-hidden="true">→</span></button>
          <button class="button button-quiet dialog-submit" type="submit" data-submit-action="whatsapp">Send &amp; Chat on WhatsApp <span aria-hidden="true">→</span></button>
        </div>
        <p class="form-status" id="service-status" role="status" aria-live="polite"></p>
      </form>
    </div>
  </dialog>

  <dialog id="service-options-dialog" aria-labelledby="service-options-title">
    <div class="dialog-inner">
      <div class="dialog-head">
        <div><h2 id="service-options-title">Installation options</h2><p id="service-options-description">Choose a setup to request a site survey or quote.</p></div>
        <button class="close-button" type="button" data-close-dialog aria-label="Close dialog">×</button>
      </div>
      <div class="service-options-list" id="service-options-list" aria-live="polite">
        <div class="service-options-status">Loading installation options…</div>
      </div>
    </div>
  </dialog>

  <dialog id="cart-dialog" aria-labelledby="cart-dialog-title">
    <div class="dialog-inner">
      <div class="dialog-head">
        <div><h2 id="cart-dialog-title">Complete your order</h2><p>Send your order details and choose your payment method.</p></div>
        <button class="close-button" type="button" data-close-dialog aria-label="Close dialog">×</button>
      </div>
      <div id="cart-items" class="cart-items"></div>
      <div class="cart-total"><span>Order subtotal</span><span id="cart-total">KES 0</span></div>
      <form id="order-form">
        <div class="form-grid" style="margin-top: 19px">
          <div class="field"><label for="order-name">Your name *</label><input id="order-name" name="customer_name" autocomplete="name" maxlength="150" required></div>
          <div class="field"><label for="order-phone">Phone number *</label><input id="order-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" required></div>
          <div class="field"><label for="order-email">Email (optional)</label><input id="order-email" name="email" type="email" autocomplete="email" maxlength="190"></div>
          <div class="field"><label for="order-coverage-area">Coverage / delivery zone *</label><select id="order-coverage-area" name="coverage_area" required><option value="">Select your zone</option><option>Ongata Rongai</option><option>Bungoma</option><option>Wangige</option><option>Other</option></select></div>
          <div class="field full"><label for="order-delivery-address">Specific neighborhood / delivery address *</label><input id="order-delivery-address" name="delivery_address" autocomplete="street-address" maxlength="500" required placeholder="Estate, stage, street, building, or landmark"></div>
          <div class="payment-note full">
            <strong>M-PESA Payment Instructions</strong>
            <p>Send Money to <span data-mpesa-number>0759506718</span>. Your order subtotal is <strong id="checkout-subtotal">KES 0</strong>. You can also pay on delivery / installation.</p>
            <button class="button button-quiet copy-number" type="button" data-copy-mpesa>Copy Number</button>
          </div>
          <div class="field full"><label for="order-payment-method">Payment method *</label><select id="order-payment-method" name="payment_method" required><option value="mpesa">M-PESA Send Money</option><option value="pay_on_delivery">Pay on Delivery / Installation</option></select></div>
          <div class="field full" id="order-mpesa-field"><label for="order-mpesa-reference">M-PESA Transaction Code (optional)</label><input id="order-mpesa-reference" name="mpesa_reference" maxlength="32" pattern="[A-Za-z0-9]{5,32}" placeholder="e.g. SLX8..."></div>
          <div class="field full"><label for="order-notes">Notes (optional)</label><textarea id="order-notes" name="notes" maxlength="2000" placeholder="Anything else we should know?"></textarea></div>
        </div>
        <div class="dialog-actions">
          <button class="button dialog-submit" id="submit-order" type="submit">Confirm Order &amp; Notify Team <span aria-hidden="true">→</span></button>
          <button class="button button-quiet dialog-submit" id="submit-order-whatsapp" type="submit" data-submit-action="whatsapp">Save &amp; Order via WhatsApp <span aria-hidden="true">→</span></button>
        </div>
        <p class="form-status" id="order-status" role="status" aria-live="polite"></p>
      </form>
    </div>
  </dialog>
  <a class="whatsapp-float" href="https://wa.me/254759506718" data-company-whatsapp target="_blank" rel="noopener noreferrer" aria-label="Chat with Coregrazer on WhatsApp">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.4-4.1A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 8.5c.3-.6.7-.5 1-.5l.8 1.8-.8.9c.5 1 1.4 1.8 2.4 2.3l.8-.9 1.8.8c.1.8-.2 1.3-.8 1.6-2.2.9-6-2.7-5.2-5.9Z" fill="currentColor"/></svg>
  </a>
  <div class="toast" id="toast" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill" aria-hidden="true"></i><span id="toast-message"></span>
  </div>

  <script>
    (function () {
      "use strict";

      const state = { plans: [], products: [], siteSettings: {}, cart: new Map(), neighborhoodRequest: null, neighborhoodTimer: null, activeSuggestionIndex: -1, activePlanFilter: "all", activeServiceOptions: [], activeProductFilter: "all" };
      document.addEventListener("error", function (event) {
        const image = event.target;
        if (!(image instanceof HTMLImageElement) || image.dataset.imageFallbackHandled) return;
        image.dataset.imageFallbackHandled = "true";
        image.classList.add("image-fallback");
        image.src = image.dataset.imageFallback || "assets/images/image-fallback.svg";
      }, true);
      const packageGrid = document.getElementById("package-grid");
      const productGrid = document.getElementById("product-grid");
      const serviceDialog = document.getElementById("service-dialog");
      const serviceOptionsDialog = document.getElementById("service-options-dialog");
      const cartDialog = document.getElementById("cart-dialog");
      const serviceForm = document.getElementById("service-form");
      const orderForm = document.getElementById("order-form");
      let toastTimer;

      function escapeHtml(value) {
        return String(value == null ? "" : value).replace(/[&<>"']/g, function (character) {
          return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[character];
        });
      }

      function formatKes(value) {
        return "KES " + new Intl.NumberFormat("en-KE", { maximumFractionDigits: 0 }).format(Number(value) || 0);
      }

      function installationFee(option) {
        const key = option === "own_router" ? "byor_installation_fee_kes" : "standard_installation_fee_kes";
        const fallback = option === "own_router" ? 500 : 1500;
        const fee = Number(state.siteSettings[key]);
        return Number.isFinite(fee) && fee >= 0 ? fee : fallback;
      }

      function updateInstallationFeeDisplay() {
        const standardFee = installationFee("standard");
        const byorFee = installationFee("own_router");
        document.getElementById("standard-installation-fee").textContent = formatKes(standardFee);
        document.getElementById("byor-installation-fee").textContent = formatKes(byorFee);
        document.getElementById("standard-installation-choice-fee").textContent = formatKes(standardFee);
        document.getElementById("byor-installation-choice-fee").textContent = formatKes(byorFee);
      }

      function updateFiberInstallationMessage() {
        const serviceType = document.getElementById("service-type").value;
        const messageField = document.getElementById("service-message");
        const previousLines = messageField.value.split(/\r?\n/).filter(function (line) {
          return !/^(Installation option:|First month total:)/i.test(line.trim());
        });
        if (serviceType !== "internet") {
          messageField.value = previousLines.join("\n").trim();
          return;
        }

        const option = serviceForm.querySelector('input[name="installation_option"]:checked').value;
        const fee = installationFee(option);
        const optionLabel = option === "own_router"
          ? "Bring Your Own Compatible Router (BYOR)"
          : "Standard Installation (includes router & setup)";
        const selectedPlanId = document.getElementById("selected-plan").value;
        const selectedPlan = state.plans.find(function (plan) {
          return String(plan.id) === String(selectedPlanId);
        });
        const details = previousLines.join("\n").trim();
        const breakdown = "Installation option: " + optionLabel + " — one-time fee " + formatKes(fee) + ".";
        const total = selectedPlan
          ? "First month total: " + formatKes(Number(selectedPlan.price_kes) + fee) +
            " (" + formatKes(selectedPlan.price_kes) + " monthly package + " + formatKes(fee) + " one-time installation)."
          : "";
        messageField.value = [details, breakdown, total].filter(Boolean).join("\n");
      }

      function iconForCategory(category) {
        const label = String(category || "").toLowerCase();
        if (label.includes("router")) return '<i class="bi bi-router-fill" aria-hidden="true"></i>';
        if (label.includes("switch")) return '<i class="bi bi-hdd-network" aria-hidden="true"></i>';
        if (label.includes("olt") || label.includes("media converter")) return '<i class="bi bi-hdd-network-fill" aria-hidden="true"></i>';
        if (label.includes("cable")) return '<i class="bi bi-ethernet" aria-hidden="true"></i>';
        if (label.includes("tool")) return '<i class="bi bi-tools" aria-hidden="true"></i>';
        if (label.includes("fiber")) return '<i class="bi bi-bezier2" aria-hidden="true"></i>';
        return '<i class="bi bi-box-seam" aria-hidden="true"></i>';
      }

      async function requestJson(url, options) {
        const response = await fetch(url, options);
        let payload;
        try {
          payload = await response.json();
        } catch (error) {
          throw new Error("The server returned an unreadable response. Please try again.");
        }
        if (!response.ok) throw new Error(payload.error || "Something went wrong. Please try again.");
        return payload;
      }

      function renderPackages() {
        if (!state.plans.length) {
          packageGrid.innerHTML = '<div class="inline-error">Internet packages are not available right now. Please contact our team for current options.</div>';
          return;
        }
        const plans = state.plans.filter(function (item) {
          const speed = Number(item.speed_mbps);
          if (state.activePlanFilter === "light") return speed <= 5;
          if (state.activePlanFilter === "family") return speed > 5 && speed <= 15;
          if (state.activePlanFilter === "business") return speed > 15;
          return true;
        });
        if (!plans.length) {
          packageGrid.innerHTML = '<div class="inline-error">No plans match this filter. Try All Plans to view every available package.</div>';
          return;
        }
        packageGrid.innerHTML = plans.map(function (item) {
          const price = formatKes(item.price_kes);
          const isPopular = Number(item.is_popular) === 1;
          return '<article class="package-card' + (isPopular ? " featured" : "") + '">' +
            (isPopular ? '<span class="package-tag">Most Popular</span>' : "") +
            '<span class="plan-card-icon" aria-hidden="true"><i class="bi bi-speedometer2"></i></span>' +
            "<h3>" + escapeHtml(item.name) + "</h3>" +
            '<span class="plan-speed">Unlimited fiber</span>' +
            '<div class="plan-price">' + escapeHtml(price) + '<span> / month</span></div>' +
            "<p>" + escapeHtml(item.description || "A reliable fiber package for your home or business.") + "</p>" +
            '<button class="button" type="button" data-plan="' + escapeHtml(item.id) + '">Get this plan <span aria-hidden="true">→</span></button>' +
            "</article>";
        }).join("");
      }

      function renderCoverageAreas(areas) {
        const validAreas = Array.isArray(areas) ? areas.filter(function (area) {
          return typeof area === "string" && area.trim() !== "";
        }) : [];
        if (!validAreas.length) return;

        document.getElementById("header-coverage").textContent = validAreas.join(" · ");
        document.getElementById("hero-coverage-list").textContent = validAreas.join(" · ");
        document.getElementById("coverage-areas").innerHTML = validAreas.map(function (area) {
          return "<li>" + escapeHtml(area) + "</li>";
        }).join("");
        const locationSelect = document.getElementById("service-coverage-area");
        locationSelect.innerHTML = '<option value="">Select your area</option>' +
          validAreas.map(function (area) {
            return '<option value="' + escapeHtml(area) + '">' + escapeHtml(area) + "</option>";
          }).join("") +
          '<option value="Other Area (Inquire)">Other Area (Inquire)</option>';
      }

      function applySiteSettings(settings) {
        state.siteSettings = settings && typeof settings === "object" ? settings : {};
        const phone = String(state.siteSettings.official_phone || "0759506718");
        const phoneE164 = String(state.siteSettings.official_phone_e164 || "+254759506718");
        const whatsappDigits = phoneE164.replace(/\D/g, "");
        const whatsappUrl = "https://wa.me/" + whatsappDigits;
        const supportEmail = String(state.siteSettings.support_email || "kibisuerick20@gmail.com");
        const mpesaNumber = String(state.siteSettings.mpesa_send_money_number || "0759506718");

        document.querySelectorAll("[data-company-phone]").forEach(function (link) {
          link.href = "tel:" + phoneE164;
        });
        document.querySelectorAll("[data-official-phone]").forEach(function (element) {
          element.textContent = phone;
        });
        document.querySelectorAll("[data-company-whatsapp]").forEach(function (link) {
          link.href = whatsappUrl;
        });
        document.querySelectorAll("[data-mpesa-number]").forEach(function (element) {
          element.textContent = mpesaNumber;
        });
        document.querySelectorAll("[data-company-email]").forEach(function (link) {
          link.href = "mailto:" + supportEmail;
        });
        document.querySelectorAll("[data-support-email]").forEach(function (element) {
          element.textContent = supportEmail;
        });
        updateInstallationFeeDisplay();
        renderCoverageAreas(state.siteSettings.coverage_areas);
      }

      function renderProducts() {
        const products = state.products.filter(function (product) {
          const category = String(product.category || "").toLowerCase();
          if (state.activeProductFilter === "fiber_cables") return category === "fiber cables";
          if (state.activeProductFilter === "core_hardware") return category === "olt & media converters";
          if (state.activeProductFilter === "accessories") return category !== "fiber cables" && category !== "olt & media converters";
          return true;
        });
        if (!products.length) {
          productGrid.innerHTML = '<div class="inline-error">No products are listed in this category right now. Please check back soon.</div>';
          return;
        }
        productGrid.innerHTML = products.map(function (product) {
          const imagePath = product.image_path || "assets/images/image-fallback.svg";
          return '<article class="product-card">' +
            '<div class="product-art"><img src="' + escapeHtml(imagePath) + '" alt="' + escapeHtml(product.name) + '" loading="lazy" decoding="async" data-image-fallback="assets/images/image-fallback.svg"></div>' +
            '<div class="product-copy"><span class="product-category">' + escapeHtml(product.category) + "</span>" +
            "<h3>" + escapeHtml(product.name) + "</h3>" +
            "<p>" + escapeHtml(product.description || "Contact our team for more information.") + "</p>" +
            '<div class="product-buy"><span class="product-price">' + escapeHtml(formatKes(product.price_kes)) + '</span><div class="product-actions">' +
            '<button class="button" type="button" data-add-product="' + escapeHtml(product.id) + '">Add to cart</button>' +
            '<button class="button button-quiet" type="button" data-quote-product="' + escapeHtml(product.id) + '">Bulk / Technician Quote</button></div></div></div></article>';
        }).join("");
      }

      function saveCart() {
        try {
          window.localStorage.setItem("coregrazer-cart-v1", JSON.stringify(Array.from(state.cart.values())));
        } catch (error) {
          console.error("Could not save the cart in this browser.", error);
          showToast("Your cart could not be saved in this browser.");
        }
      }

      function restoreCart() {
        let savedCart;
        try {
          const stored = window.localStorage.getItem("coregrazer-cart-v1");
          if (!stored) return;
          savedCart = JSON.parse(stored);
        } catch (error) {
          console.error("Could not restore the saved cart.", error);
          showToast("Your saved cart could not be restored.");
          return;
        }
        if (!Array.isArray(savedCart)) {
          console.error("The saved cart has an invalid format.");
          window.localStorage.removeItem("coregrazer-cart-v1");
          return;
        }
        savedCart.forEach(function (savedItem) {
          if (!savedItem || typeof savedItem !== "object") return;
          const product = state.products.find(function (item) {
            return String(item.id) === String(savedItem.id);
          });
          const quantity = Number(savedItem.quantity);
          if (!product || !Number.isInteger(quantity) || quantity < 1) return;
          state.cart.set(String(product.id), {
            id: product.id,
            name: product.name,
            price_kes: product.price_kes,
            quantity: Math.min(quantity, Number(product.stock_quantity), 20),
            stock_quantity: Number(product.stock_quantity)
          });
        });
      }

      function updateCartCount() {
        const quantity = Array.from(state.cart.values()).reduce(function (total, item) { return total + item.quantity; }, 0);
        document.getElementById("cart-count").textContent = String(quantity);
        document.getElementById("shop-cart-count").textContent = String(quantity);
      }

      function renderCart() {
        const container = document.getElementById("cart-items");
        const items = Array.from(state.cart.values());
        if (!items.length) {
          container.innerHTML = '<div class="cart-empty">Your cart is empty. Add a product from the shop to get started.</div>';
          document.getElementById("cart-total").textContent = formatKes(0);
          document.getElementById("checkout-subtotal").textContent = formatKes(0);
          document.querySelectorAll("#order-form button[type='submit']").forEach(function (button) {
            button.disabled = true;
          });
          return;
        }
        const total = items.reduce(function (sum, item) { return sum + Number(item.price_kes) * item.quantity; }, 0);
        container.innerHTML = items.map(function (item) {
          return '<div class="cart-row"><div><strong>' + escapeHtml(item.name) + "</strong><small>" + escapeHtml(formatKes(item.price_kes)) + " each</small></div>" +
            '<div class="quantity-control"><button type="button" data-quantity="-1" data-id="' + escapeHtml(item.id) + '" aria-label="Decrease quantity">−</button><span>' + item.quantity + '</span><button type="button" data-quantity="1" data-id="' + escapeHtml(item.id) + '" aria-label="Increase quantity">+</button></div>' +
            '<button class="cart-remove" type="button" data-remove="' + escapeHtml(item.id) + '">Remove</button></div>';
        }).join("");
        document.getElementById("cart-total").textContent = formatKes(total);
        document.getElementById("checkout-subtotal").textContent = formatKes(total);
        document.querySelectorAll("#order-form button[type='submit']").forEach(function (button) {
          button.disabled = false;
        });
      }

      function openServiceDialog(serviceType, packageId, initialMessage) {
        document.getElementById("service-type").value = serviceType || "general";
        document.getElementById("selected-plan").value = packageId || "";
        const selectedPlan = state.plans.find(function (plan) {
          return String(plan.id) === String(packageId);
        });
        if (selectedPlan) {
          const description = String(selectedPlan.description || "").trim();
          const price = formatKes(selectedPlan.price_kes);
          document.getElementById("service-message").value =
            "Interested in the " + selectedPlan.name + " Fiber Plan (" + price + "/month)." +
            (description ? " " + description : "");
        } else {
          document.getElementById("service-message").value = initialMessage || "";
        }
        document.getElementById("service-status").textContent = "";
        document.getElementById("service-status").className = "form-status";
        updateServiceFields();
        if (!serviceDialog.open) serviceDialog.showModal();
        document.body.classList.add("dialog-open");
        document.getElementById("service-name").focus();
      }

      async function openServiceOptions(serviceType) {
        const serviceNames = {
          cctv: "CCTV installation options",
          electric_fence: "Electric fencing options",
          dstv: "DStv installation options"
        };
        const list = document.getElementById("service-options-list");
        const heading = document.getElementById("service-options-title");
        heading.textContent = serviceNames[serviceType] || "Installation options";
        list.innerHTML = '<div class="service-options-status">Loading installation options…</div>';
        state.activeServiceOptions = [];
        if (!serviceOptionsDialog.open) serviceOptionsDialog.showModal();
        document.body.classList.add("dialog-open");

        try {
          const response = await requestJson(
            "api/service_packages.php?service_type=" + encodeURIComponent(serviceType),
            { headers: { "Accept": "application/json" } }
          );
          state.activeServiceOptions = Array.isArray(response.packages) ? response.packages : [];
          if (!state.activeServiceOptions.length) {
            list.innerHTML = '<div class="service-options-status">There are no options listed right now. Request a quote and our team will help scope your installation.</div>';
            return;
          }
          list.innerHTML = state.activeServiceOptions.map(function (option, index) {
            return '<article class="service-option"><div><h3>' + escapeHtml(option.name) + '</h3><p>' + escapeHtml(option.description) + '</p></div>' +
              '<button class="button" type="button" data-service-option="' + index + '">Request Site Survey / Quote <span aria-hidden="true">→</span></button></article>';
          }).join("");
        } catch (error) {
          list.innerHTML = '<div class="service-options-status error">' + escapeHtml(error.message) + '</div>';
        }
      }

      function openCartDialog() {
        renderCart();
        updateOrderPaymentFields();
        document.getElementById("order-status").textContent = "";
        document.getElementById("order-status").className = "form-status";
        if (!cartDialog.open) cartDialog.showModal();
        document.body.classList.add("dialog-open");
      }

      function showToast(message) {
        const toast = serviceDialog.open
          ? document.getElementById("service-toast")
          : document.getElementById("toast");
        document.getElementById(toast.id + "-message").textContent = message;
        toast.classList.add("show");
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () { toast.classList.remove("show"); }, 2600);
      }

      async function loadCatalog() {
        try {
          const catalog = await requestJson("api/catalog.php", { headers: { "Accept": "application/json" } });
          state.plans = Array.isArray(catalog.plans) ? catalog.plans : (Array.isArray(catalog.packages) ? catalog.packages : []);
          state.products = Array.isArray(catalog.products) ? catalog.products : [];
          applySiteSettings(catalog.site_settings);
          renderPackages();
          restoreCart();
          updateCartCount();
          renderProducts();
        } catch (error) {
          packageGrid.innerHTML = '<div class="inline-error">' + escapeHtml(error.message) + "</div>";
          productGrid.innerHTML = '<div class="inline-error">' + escapeHtml(error.message) + "</div>";
        }
      }

      document.addEventListener("click", function (event) {
        const serviceOptionsButton = event.target.closest("[data-service-options]");
        if (serviceOptionsButton) {
          openServiceOptions(serviceOptionsButton.dataset.serviceOptions);
          return;
        }
        const serviceOptionButton = event.target.closest("[data-service-option]");
        if (serviceOptionButton) {
          const selectedOption = state.activeServiceOptions[Number(serviceOptionButton.dataset.serviceOption)];
          if (!selectedOption) return;
          const serviceType = selectedOption.service_type;
          const message = "Interested in the " + selectedOption.name + ". " + selectedOption.description;
          serviceOptionsDialog.close();
          openServiceDialog(serviceType, "", message);
          showToast("Option selected. Complete the form to request your site survey or quote.");
          return;
        }
        const filterButton = event.target.closest("[data-plan-filter]");
        if (filterButton) {
          state.activePlanFilter = filterButton.dataset.planFilter;
          document.querySelectorAll("[data-plan-filter]").forEach(function (button) {
            button.setAttribute("aria-pressed", String(button === filterButton));
          });
          renderPackages();
          return;
        }
        const productFilterButton = event.target.closest("[data-product-filter]");
        if (productFilterButton) {
          state.activeProductFilter = productFilterButton.dataset.productFilter;
          document.querySelectorAll("[data-product-filter]").forEach(function (button) {
            button.setAttribute("aria-pressed", String(button === productFilterButton));
          });
          renderProducts();
          return;
        }
        const serviceButton = event.target.closest("[data-service]");
        if (serviceButton) {
          openServiceDialog(serviceButton.dataset.service);
          return;
        }
        const planButton = event.target.closest("[data-plan]");
        if (planButton) {
          openServiceDialog("internet", planButton.dataset.plan);
          const plan = state.plans.find(function (item) {
            return String(item.id) === planButton.dataset.plan;
          });
          if (plan) showToast(plan.name + " plan added to your request.");
          return;
        }
        const productButton = event.target.closest("[data-add-product]");
        if (productButton) {
          const product = state.products.find(function (item) { return String(item.id) === productButton.dataset.addProduct; });
          if (!product) return;
          const current = state.cart.get(String(product.id));
          if (current && current.quantity >= Math.min(Number(product.stock_quantity), 20)) {
            showToast("That’s the available quantity currently listed.");
            return;
          }
          state.cart.set(String(product.id), { id: product.id, name: product.name, price_kes: product.price_kes, quantity: current ? current.quantity + 1 : 1, stock_quantity: Number(product.stock_quantity) });
          saveCart();
          updateCartCount();
          showToast(product.name + " added to your cart.");
          return;
        }
        const quoteButton = event.target.closest("[data-quote-product]");
        if (quoteButton) {
          const product = state.products.find(function (item) { return String(item.id) === quoteButton.dataset.quoteProduct; });
          if (!product) return;
          openServiceDialog("general", "", "Bulk / Technician Quote request for " + product.name + " (" + formatKes(product.price_kes) + " each). Please advise on quantity, availability, and bulk pricing.");
          return;
        }
        if (event.target.closest("#open-cart, #shop-cart")) {
          openCartDialog();
          return;
        }
        const quantityButton = event.target.closest("[data-quantity]");
        if (quantityButton) {
          const item = state.cart.get(quantityButton.dataset.id);
          if (!item) return;
          const nextQuantity = item.quantity + Number(quantityButton.dataset.quantity);
          if (nextQuantity < 1) state.cart.delete(quantityButton.dataset.id);
          else if (nextQuantity <= Math.min(item.stock_quantity, 20)) item.quantity = nextQuantity;
          else showToast("That’s the available quantity currently listed.");
          saveCart();
          updateCartCount();
          renderCart();
          return;
        }
        const removeButton = event.target.closest("[data-remove]");
        if (removeButton) {
          state.cart.delete(removeButton.dataset.remove);
          saveCart();
          updateCartCount();
          renderCart();
          return;
        }
        if (event.target.closest("[data-close-dialog]")) {
          if (serviceOptionsDialog.open) serviceOptionsDialog.close();
          if (serviceDialog.open) serviceDialog.close();
          if (cartDialog.open) cartDialog.close();
        }
      });

      document.getElementById("explore-plans").addEventListener("click", function (event) {
        event.preventDefault();
        const section = document.getElementById("internet");
        section.scrollIntoView({
          behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth",
          block: "start"
        });
        packageGrid.classList.remove("spotlight");
        void packageGrid.offsetWidth;
        packageGrid.classList.add("spotlight");
        window.setTimeout(function () { packageGrid.classList.remove("spotlight"); }, 1200);
        history.replaceState(null, "", "#internet");
      });

      document.querySelectorAll("dialog").forEach(function (dialog) {
        dialog.addEventListener("close", function () {
          document.body.classList.remove("dialog-open");
        });
        dialog.addEventListener("click", function (event) {
          if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener("cancel", function () {
          document.body.classList.remove("dialog-open");
        });
      });
      serviceDialog.addEventListener("close", function () { document.body.classList.toggle("dialog-open", cartDialog.open); });
      cartDialog.addEventListener("close", function () { document.body.classList.toggle("dialog-open", serviceDialog.open); });

      function updateServiceFields() {
        const isInternet = document.getElementById("service-type").value === "internet";
        if (!isInternet) document.getElementById("selected-plan").value = "";
        const coverageArea = document.getElementById("service-coverage-area").value;
        const hasCoverageArea = coverageArea !== "";
        const isOtherArea = coverageArea === "Other Area (Inquire)";
        const otherAreaField = document.getElementById("other-area-field");
        const otherAreaInput = document.getElementById("other-area");
        otherAreaField.hidden = !hasCoverageArea;
        otherAreaInput.required = hasCoverageArea;
        otherAreaInput.disabled = !hasCoverageArea;
        otherAreaInput.placeholder = isOtherArea ? "Enter your town or neighborhood" : "Town or neighborhood";

        const showPaymentInstructions = isInternet;
        document.getElementById("installation-choice").hidden = !isInternet;
        const instructions = document.getElementById("plan-payment-instructions");
        const referenceInput = document.getElementById("service-mpesa-reference");
        instructions.hidden = !showPaymentInstructions;
        referenceInput.disabled = !showPaymentInstructions;
        const selectedPlan = state.plans.find(function (plan) {
          return String(plan.id) === String(document.getElementById("selected-plan").value);
        });
        const option = serviceForm.querySelector('input[name="installation_option"]:checked').value;
        const totalSummary = document.getElementById("service-first-month-total");
        totalSummary.textContent = selectedPlan
          ? "First-month total: " + formatKes(Number(selectedPlan.price_kes) + installationFee(option)) +
            " (" + formatKes(selectedPlan.price_kes) + " monthly plan + " + formatKes(installationFee(option)) + " installation)."
          : "Select a fiber plan to see your first-month total.";
        updateFiberInstallationMessage();
      }

      function closeNeighborhoodSuggestions() {
        const input = document.getElementById("other-area");
        const suggestions = document.getElementById("area-suggestions");
        suggestions.hidden = true;
        input.setAttribute("aria-expanded", "false");
        input.removeAttribute("aria-activedescendant");
        state.activeSuggestionIndex = -1;
      }

      function renderNeighborhoodSuggestions(items, message) {
        const suggestions = document.getElementById("area-suggestions");
        state.activeSuggestionIndex = -1;
        if (!items.length) {
          suggestions.innerHTML = '<div class="area-suggestions-empty" role="status">' + escapeHtml(message || "No matching suggestions. You can keep typing your area.") + "</div>";
        } else {
          suggestions.innerHTML = items.map(function (item, index) {
            return '<div class="area-suggestion" id="area-suggestion-' + index + '" role="option" aria-selected="false" data-suggestion-index="' + index + '">' + escapeHtml(item) + "</div>";
          }).join("");
        }
        suggestions.hidden = false;
        document.getElementById("other-area").setAttribute("aria-expanded", "true");
      }

      async function loadNeighborhoodSuggestions(query) {
        if (state.neighborhoodRequest) state.neighborhoodRequest.abort();
        const coverageArea = document.getElementById("service-coverage-area").value;
        if (!coverageArea || coverageArea === "Other Area (Inquire)") {
          closeNeighborhoodSuggestions();
          return;
        }

        state.neighborhoodRequest = new AbortController();
        const parameters = new URLSearchParams({ coverage_area: coverageArea, q: query });
        try {
          const result = await requestJson("get_neighborhoods.php?" + parameters.toString(), {
            headers: { "Accept": "application/json" },
            signal: state.neighborhoodRequest.signal
          });
          renderNeighborhoodSuggestions(Array.isArray(result.suggestions) ? result.suggestions : []);
        } catch (error) {
          if (error.name === "AbortError") return;
          renderNeighborhoodSuggestions([], "Suggestions could not be loaded. You can still enter your area.");
        }
      }

      function selectNeighborhoodSuggestion(value) {
        document.getElementById("other-area").value = value;
        closeNeighborhoodSuggestions();
      }

      function setActiveNeighborhoodSuggestion(index) {
        const suggestions = document.getElementById("area-suggestions");
        const options = Array.from(suggestions.querySelectorAll("[data-suggestion-index]"));
        if (!options.length) return;
        state.activeSuggestionIndex = (index + options.length) % options.length;
        options.forEach(function (option, optionIndex) {
          const isActive = optionIndex === state.activeSuggestionIndex;
          option.classList.toggle("active", isActive);
          option.setAttribute("aria-selected", String(isActive));
        });
        const active = options[state.activeSuggestionIndex];
        document.getElementById("other-area").setAttribute("aria-activedescendant", active.id);
        active.scrollIntoView({ block: "nearest" });
      }

      function updateOrderPaymentFields() {
        const isMpesa = document.getElementById("order-payment-method").value === "mpesa";
        const mpesaField = document.getElementById("order-mpesa-field");
        const referenceInput = document.getElementById("order-mpesa-reference");
        mpesaField.hidden = !isMpesa;
        referenceInput.required = false;
        referenceInput.disabled = !isMpesa;
        if (!isMpesa) referenceInput.value = "";
      }

      function whatsappLink(message) {
        const phoneE164 = String(state.siteSettings.official_phone_e164 || "+254759506718");
        return "https://wa.me/" + phoneE164.replace(/\D/g, "") + "?text=" + encodeURIComponent(message);
      }

      async function dispatchNotification(token, status) {
        if (!token) return;
        try {
          const result = await requestJson("api/notifications.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ token: token })
          });
          status.className = "form-status";
          status.textContent = result.message;
        } catch (error) {
          console.warn("Coregrazer email notification could not be completed after the record was saved:", error);
          status.className = "form-status error";
          status.textContent = "Saved successfully, but the email notification could not be sent. Please contact us on WhatsApp.";
        }
      }

      function copyMpesaNumber(button) {
        const number = String(state.siteSettings.mpesa_send_money_number || "0759506718");
        const copiedLabel = "Copied!";
        const originalLabel = button.textContent;
        const copyWithFallback = function () {
          const input = document.createElement("textarea");
          input.value = number;
          input.setAttribute("readonly", "");
          input.style.position = "fixed";
          input.style.opacity = "0";
          document.body.appendChild(input);
          input.select();
          const copied = document.execCommand("copy");
          input.remove();
          if (!copied) throw new Error("The number could not be copied.");
        };
        const copyPromise = navigator.clipboard && window.isSecureContext
          ? navigator.clipboard.writeText(number).catch(copyWithFallback)
          : Promise.resolve().then(copyWithFallback);
        copyPromise.then(function () {
          button.textContent = copiedLabel;
          showToast("M-PESA number copied.");
          window.setTimeout(function () { button.textContent = originalLabel; }, 1800);
        }).catch(function (error) {
          console.error("Could not copy the M-PESA number:", error);
          showToast("Could not copy the number. Please select it manually.");
        });
      }

      document.getElementById("service-type").addEventListener("change", updateServiceFields);
      serviceForm.querySelectorAll('input[name="installation_option"]').forEach(function (input) {
        input.addEventListener("change", updateServiceFields);
      });
      document.getElementById("service-coverage-area").addEventListener("change", function () {
        window.clearTimeout(state.neighborhoodTimer);
        document.getElementById("other-area").value = "";
        closeNeighborhoodSuggestions();
        updateServiceFields();
        if (this.value && this.value !== "Other Area (Inquire)") {
          loadNeighborhoodSuggestions("");
        }
      });
      document.getElementById("other-area").addEventListener("focus", function () {
        loadNeighborhoodSuggestions(this.value.trim());
      });
      document.getElementById("other-area").addEventListener("input", function () {
        window.clearTimeout(state.neighborhoodTimer);
        const query = this.value.trim();
        state.neighborhoodTimer = window.setTimeout(function () {
          loadNeighborhoodSuggestions(query);
        }, 180);
      });
      document.getElementById("other-area").addEventListener("keydown", function (event) {
        const suggestions = document.getElementById("area-suggestions");
        if (event.key === "Escape") {
          closeNeighborhoodSuggestions();
          return;
        }
        if (event.key === "ArrowDown" && !suggestions.hidden) {
          event.preventDefault();
          setActiveNeighborhoodSuggestion(state.activeSuggestionIndex + 1);
        } else if (event.key === "ArrowUp" && !suggestions.hidden) {
          event.preventDefault();
          setActiveNeighborhoodSuggestion(state.activeSuggestionIndex < 0
            ? suggestions.querySelectorAll("[data-suggestion-index]").length - 1
            : state.activeSuggestionIndex - 1);
        } else if (event.key === "Enter" && !suggestions.hidden && state.activeSuggestionIndex >= 0) {
          event.preventDefault();
          const active = suggestions.querySelector('[data-suggestion-index="' + state.activeSuggestionIndex + '"]');
          if (active) selectNeighborhoodSuggestion(active.textContent);
        }
      });
      document.getElementById("area-suggestions").addEventListener("click", function (event) {
        const option = event.target.closest("[data-suggestion-index]");
        if (option) selectNeighborhoodSuggestion(option.textContent);
      });
      document.addEventListener("click", function (event) {
        if (!event.target.closest(".area-autocomplete-field")) closeNeighborhoodSuggestions();
      });
      document.getElementById("order-payment-method").addEventListener("change", updateOrderPaymentFields);

      serviceForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        const submitButton = event.submitter || serviceForm.querySelector('button[type="submit"]');
        const submitButtons = Array.from(serviceForm.querySelectorAll('button[type="submit"]'));
        const status = document.getElementById("service-status");
        const useWhatsApp = submitButton.dataset.submitAction === "whatsapp";
        const whatsappTab = useWhatsApp ? window.open("about:blank", "_blank") : null;
        if (whatsappTab) whatsappTab.opener = null;
        submitButtons.forEach(function (button) { button.disabled = true; });
        status.className = "form-status";
        status.textContent = "Sending your request…";
        const formData = new FormData(serviceForm);
        const payload = Object.fromEntries(formData.entries());
        if (!payload.internet_plan_id) delete payload.internet_plan_id;
        try {
          const result = await requestJson("api/inquiries.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(payload)
          });
          status.textContent = result.message;
          dispatchNotification(result.notification_token, status);
          if (useWhatsApp) {
            if (whatsappTab) {
              const plan = state.plans.find(function (item) { return String(item.id) === String(payload.internet_plan_id); });
              const serviceLabel = document.getElementById("service-type").selectedOptions[0].textContent;
              const summary = [
                "Hello Coregrazer Technologies, I submitted a service request.",
                "Service: " + serviceLabel,
                plan ? "Fiber plan: " + plan.name + " (" + formatKes(plan.price_kes) + "/month)" : "",
                "Coverage zone: " + payload.coverage_area,
                "Neighborhood: " + payload.area,
                "Phone: " + payload.phone,
                payload.message ? "Details: " + payload.message : "",
                payload.mpesa_reference ? "M-PESA code: " + payload.mpesa_reference : ""
              ].filter(Boolean).join("\n");
              whatsappTab.location.href = whatsappLink(summary);
            } else {
              status.textContent = "Your request was saved. Allow pop-ups to continue to WhatsApp, or use the WhatsApp link on this page.";
            }
          }
          serviceForm.reset();
          document.getElementById("selected-plan").value = "";
          closeNeighborhoodSuggestions();
          updateServiceFields();
        } catch (error) {
          if (whatsappTab) whatsappTab.close();
          status.textContent = error.message;
          status.classList.add("error");
        } finally {
          submitButtons.forEach(function (button) { button.disabled = false; });
        }
      });

      orderForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        const status = document.getElementById("order-status");
        const submitButton = event.submitter || document.getElementById("submit-order");
        const submitButtons = Array.from(orderForm.querySelectorAll('button[type="submit"]'));
        const useWhatsApp = submitButton.dataset.submitAction === "whatsapp";
        if (!state.cart.size) return;
        const whatsappTab = useWhatsApp ? window.open("about:blank", "_blank") : null;
        if (whatsappTab) whatsappTab.opener = null;
        submitButtons.forEach(function (button) { button.disabled = true; });
        status.className = "form-status";
        status.textContent = "Sending your order…";
        const payload = Object.fromEntries(new FormData(orderForm).entries());
        payload.items = Array.from(state.cart.values()).map(function (item) {
          return { product_id: item.id, quantity: item.quantity };
        });
        payload.notify_team = !useWhatsApp;
        try {
          const result = await requestJson("api/orders.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(payload)
          });
          status.textContent = result.message + " Reference: " + result.order_reference;
          if (!useWhatsApp) dispatchNotification(result.notification_token, status);
          if (useWhatsApp) {
            if (whatsappTab) {
              const summary = [
                "Hello Coregrazer Technologies, I saved a product order.",
                "Order reference: " + result.order_reference,
                "Customer: " + payload.customer_name,
                "Phone: " + payload.phone,
                "Delivery zone: " + payload.coverage_area,
                "Delivery address: " + payload.delivery_address,
                "Items:",
                ...(Array.isArray(result.items) ? result.items.map(function (item) {
                  return item.quantity + " × " + item.name + " — " + formatKes(item.line_total_kes);
                }) : []),
                "Order total: " + formatKes(result.total_kes),
                payload.mpesa_reference ? "M-PESA code: " + payload.mpesa_reference : "Payment: " + (payload.payment_method === "mpesa" ? "M-PESA (code to follow)" : "Pay on Delivery / Installation")
              ].join("\n");
              whatsappTab.location.href = whatsappLink(summary);
            } else {
              status.textContent = "Your order was saved. Allow pop-ups to continue to WhatsApp, or use the WhatsApp link on this page.";
            }
          }
          state.cart.clear();
          saveCart();
          updateCartCount();
          renderCart();
          orderForm.reset();
          updateOrderPaymentFields();
        } catch (error) {
          if (whatsappTab) whatsappTab.close();
          status.textContent = error.message;
          status.classList.add("error");
        } finally {
          submitButtons.forEach(function (button) { button.disabled = !state.cart.size; });
        }
      });

      document.addEventListener("click", function (event) {
        const button = event.target.closest("[data-copy-mpesa]");
        if (button) copyMpesaNumber(button);
      });

      document.getElementById("menu-button").addEventListener("click", function () {
        const nav = document.getElementById("site-nav");
        const isOpen = nav.classList.toggle("open");
        this.setAttribute("aria-expanded", String(isOpen));
        this.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");
      });
      document.querySelectorAll("#site-nav a").forEach(function (link) {
        link.addEventListener("click", function () {
          document.getElementById("site-nav").classList.remove("open");
          document.getElementById("menu-button").setAttribute("aria-expanded", "false");
        });
      });
      document.getElementById("year").textContent = String(new Date().getFullYear());
      loadCatalog();
    }());
  </script>
</body>
</html>