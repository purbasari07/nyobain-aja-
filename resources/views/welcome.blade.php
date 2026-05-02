<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BengkelKu – Smart Auto Service</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><defs><linearGradient id=%22g%22 x1=%220%%22 y1=%220%%22 x2=%22100%%22 y2=%22100%%22><stop offset=%220%%22 stop-color=%22%231245cc%22/><stop offset=%22100%%22 stop-color=%22%2300cfff%22/></linearGradient></defs><rect width=%22100%22 height=%22100%22 rx=%2225%22 fill=%22url(%23g)%22/><text y=%2250%22 x=%2250%22 font-size=%2260%22 dominant-baseline=%22central%22 text-anchor=%22middle%22>🔧</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
:root {
  --navy:    #030f2b;
  --navy2:   #061640;
  --blue-d:  #0a2a7a;
  --blue-m:  #1245cc;
  --blue-l:  #2d6be4;
  --sky:     #4f9cf9;
  --light:   #a8c8ff;
  --accent:  #00cfff;
  --gold:    #ffc94a;
  --white:   #ffffff;
  --gray:    #8fa7c9;
  --card-bg: rgba(6,22,64,0.75);
  --font-h:  'Syne', sans-serif;
  --font-b:  'DM Sans', sans-serif;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { background: var(--navy); color: var(--white); font-family: var(--font-b); overflow-x: hidden; }

/* ─── ANNOUNCE ─── */
.announce {
  background: linear-gradient(90deg, var(--blue-d), var(--blue-m));
  text-align: center; padding: 9px 16px; font-size: 13px; color: var(--light);
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.announce strong { color: var(--gold); }
.announce a { color: var(--accent); text-decoration: none; font-weight: 600; }

/* ─── NAVBAR ─── */
.navbar {
  position: sticky; top: 0; z-index: 999;
  background: rgba(3,15,43,0.88);
  backdrop-filter: blur(20px) saturate(180%);
  border-bottom: 1px solid rgba(79,156,249,0.15);
  padding: 0 24px;
}
.nav-inner {
  max-width: 1200px; margin: 0 auto;
  display: flex; align-items: center; justify-content: space-between;
  height: 68px;
}
.brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.brand-logo {
  width: 40px; height: 40px; border-radius: 10px;
  background: linear-gradient(135deg, var(--blue-m), var(--accent));
  display: flex; align-items: center; justify-content: center; font-size: 20px;
  box-shadow: 0 4px 16px rgba(0,207,255,.35);
}
.brand-name { font-family: var(--font-h); font-size: 22px; font-weight: 800; color: var(--white); }
.brand-name em { font-style: normal; color: var(--accent); }
.nav-menu { display: flex; align-items: center; gap: 30px; list-style: none; }
.nav-menu a {
  color: rgba(255,255,255,.72); text-decoration: none; font-size: 14px; font-weight: 500;
  transition: color .2s; position: relative; padding-bottom: 2px;
}
.nav-menu a::after {
  content: ''; position: absolute; bottom: -2px; left: 0;
  width: 0; height: 2px; background: var(--accent); border-radius: 2px; transition: width .3s;
}
.nav-menu a:hover { color: var(--white); }
.nav-menu a:hover::after { width: 100%; }
.nav-btns { display: flex; gap: 10px; }
.btn-o {
  padding: 8px 20px; border-radius: 8px;
  border: 1.5px solid rgba(79,156,249,.4); color: var(--white);
  background: transparent; font-size: 14px; font-weight: 500;
  text-decoration: none; transition: .2s; cursor: pointer;
}
.btn-o:hover { border-color: var(--accent); color: var(--accent); }
.btn-p {
  padding: 8px 22px; border-radius: 8px;
  background: linear-gradient(135deg, var(--blue-m), var(--sky));
  color: var(--white); border: none; font-size: 14px; font-weight: 600;
  text-decoration: none; cursor: pointer;
  box-shadow: 0 4px 18px rgba(18,69,204,.45); transition: .25s;
}
.btn-p:hover { transform: translateY(-2px); box-shadow: 0 8px 26px rgba(18,69,204,.6); color: var(--white); }
.btn-big { padding: 15px 36px; font-size: 16px; border-radius: 10px; }
.btn-accent-big {
  padding: 15px 36px; font-size: 16px; border-radius: 10px;
  border: 2px solid rgba(255,255,255,.35); color: var(--white);
  background: rgba(255,255,255,.1); backdrop-filter: blur(8px);
  text-decoration: none; font-weight: 600; font-family: var(--font-b); transition: .25s; cursor: pointer;
}
.btn-accent-big:hover { background: rgba(255,255,255,.2); border-color: rgba(255,255,255,.6); color: var(--white); }

/* ─── HERO ─── */
.hero {
  position: relative; min-height: 100vh;
  display: flex; align-items: center; justify-content: center;
  text-align: center; overflow: hidden;
}
.hero-bg {
  position: absolute; inset: 0;
  background-image: url('https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=1600&q=85');
  background-size: cover; background-position: center top;
  animation: slowZoom 18s ease-in-out infinite alternate;
}
@keyframes slowZoom { from { transform: scale(1.0); } to { transform: scale(1.08); } }
.hero-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(180deg,
    rgba(3,15,43,0.50) 0%,
    rgba(3,15,43,0.65) 40%,
    rgba(3,15,43,0.85) 80%,
    rgba(3,15,43,1.00) 100%);
}
.hero-content { position: relative; z-index: 2; padding: 0 24px; max-width: 820px; }
.hero-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(0,207,255,0.12); border: 1px solid rgba(0,207,255,.3);
  border-radius: 100px; padding: 7px 18px;
  font-size: 12px; font-weight: 700; color: var(--accent);
  letter-spacing: .1em; text-transform: uppercase; margin-bottom: 24px;
}
.hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); animation: blink 2s infinite; }
@keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.3;} }
.hero h1 {
  font-family: var(--font-h); font-size: clamp(42px, 7vw, 76px);
  font-weight: 800; line-height: 1.08; letter-spacing: -.025em;
  margin-bottom: 22px; text-shadow: 0 4px 30px rgba(0,0,0,.5);
}
.hero h1 em { font-style: normal; color: var(--accent); }
.hero p {
  font-size: 18px; color: rgba(255,255,255,.78); line-height: 1.75;
  margin-bottom: 38px; text-shadow: 0 2px 10px rgba(0,0,0,.4);
}
.hero-cta { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-bottom: 60px; }
.hero-stats {
  display: flex; justify-content: center;
  background: rgba(6,22,64,.6); backdrop-filter: blur(16px);
  border: 1px solid rgba(79,156,249,.2); border-radius: 18px;
  overflow: hidden; max-width: 620px; margin: 0 auto;
}
.hero-stat {
  flex: 1; padding: 22px 16px; text-align: center;
  border-right: 1px solid rgba(79,156,249,.15);
}
.hero-stat:last-child { border-right: none; }
.hs-num { font-family: var(--font-h); font-size: 30px; font-weight: 800; }
.hs-num span { color: var(--accent); }
.hs-label { font-size: 12px; color: var(--gray); margin-top: 2px; }

/* ─── SECTION HELPERS ─── */
.section { padding: 90px 24px; position: relative; }
.container { max-width: 1200px; margin: 0 auto; }
.sec-label { font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--accent); margin-bottom: 10px; }
.sec-title { font-family: var(--font-h); font-size: clamp(28px,4vw,44px); font-weight: 800; line-height: 1.15; letter-spacing: -.02em; margin-bottom: 14px; }
.sec-sub { font-size: 16px; color: var(--gray); line-height: 1.7; max-width: 560px; }
.center { text-align: center; }
.center .sec-sub { margin: 0 auto; }

/* ─── ABOUT ─── */
.about-bg { background: linear-gradient(135deg, var(--navy2), var(--blue-d)); border-top: 1px solid rgba(79,156,249,.1); border-bottom: 1px solid rgba(79,156,249,.1); }
.about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
.about-img-wrap { position: relative; border-radius: 20px; overflow: visible; }
.about-img-wrap img { width: 100%; display: block; border-radius: 20px; box-shadow: 0 30px 70px rgba(0,0,0,.6); }
.exp-badge {
  position: absolute; bottom: -24px; right: -24px;
  background: linear-gradient(135deg, var(--blue-m), var(--accent));
  border-radius: 18px; padding: 22px 28px; text-align: center;
  box-shadow: 0 16px 40px rgba(18,69,204,.5);
}
.exp-badge .num { font-family: var(--font-h); font-size: 42px; font-weight: 800; line-height: 1; }
.exp-badge .lbl { font-size: 13px; font-weight: 600; color: rgba(255,255,255,.85); margin-top: 4px; }
.about-text .sec-sub { max-width: 100%; margin-bottom: 28px; }
.check-list { list-style: none; display: flex; flex-direction: column; gap: 14px; }
.check-list li { display: flex; align-items: center; gap: 12px; font-size: 15px; color: rgba(255,255,255,.85); }
.check-icon {
  width: 28px; height: 28px; border-radius: 8px; flex-shrink: 0;
  background: linear-gradient(135deg, var(--blue-m), var(--sky));
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 13px;
}

/* ─── SERVICES ─── */
.services-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 22px; margin-top: 50px; }
.svc-card {
  background: var(--card-bg); border: 1px solid rgba(79,156,249,.12);
  border-radius: 20px; overflow: hidden; transition: .35s; cursor: default;
}
.svc-card:hover { transform: translateY(-8px); border-color: rgba(0,207,255,.35); box-shadow: 0 24px 60px rgba(0,0,0,.4); }
.svc-img { position: relative; overflow: hidden; height: 200px; }
.svc-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
.svc-card:hover .svc-img img { transform: scale(1.08); }
.svc-img-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 40%, rgba(6,22,64,.95) 100%); }
.svc-price-tag {
  position: absolute; top: 14px; right: 14px;
  background: linear-gradient(135deg, var(--blue-m), var(--sky));
  color: var(--white); font-size: 12px; font-weight: 700;
  padding: 5px 12px; border-radius: 100px; box-shadow: 0 4px 14px rgba(18,69,204,.5);
}
.svc-body { padding: 22px 24px 26px; }
.svc-icon { font-size: 28px; margin-bottom: 10px; }
.svc-title { font-family: var(--font-h); font-size: 18px; font-weight: 700; margin-bottom: 8px; }
.svc-desc { font-size: 14px; color: var(--gray); line-height: 1.65; }

/* ─── HOW IT WORKS ─── */
.how-bg { background: linear-gradient(180deg, var(--navy2), var(--navy)); border-top: 1px solid rgba(79,156,249,.1); border-bottom: 1px solid rgba(79,156,249,.1); }
.how-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-top: 50px; }
.how-img-wrap { border-radius: 20px; overflow: hidden; box-shadow: 0 30px 70px rgba(0,0,0,.6); position: relative; }
.how-img-wrap img { width: 100%; display: block; }
.how-img-wrap::after { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(18,69,204,.15),transparent); }
.steps { display: flex; flex-direction: column; gap: 18px; }
.step-item {
  display: flex; align-items: flex-start; gap: 18px;
  background: var(--card-bg); border: 1px solid rgba(79,156,249,.12);
  border-radius: 16px; padding: 20px; transition: .3s;
}
.step-item:hover { border-color: rgba(0,207,255,.3); transform: translateX(6px); }
.step-num {
  width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
  background: linear-gradient(135deg, var(--blue-d), var(--blue-l));
  display: flex; align-items: center; justify-content: center;
  font-family: var(--font-h); font-size: 20px; font-weight: 800;
  box-shadow: 0 6px 18px rgba(18,69,204,.4);
}
.step-title { font-family: var(--font-h); font-size: 16px; font-weight: 700; margin-bottom: 5px; }
.step-desc  { font-size: 13px; color: var(--gray); line-height: 1.6; }

/* ─── GALLERY ─── */
.gallery-grid {
  display: grid;
  grid-template-columns: 1.6fr 1fr 1fr;
  grid-template-rows: 240px 240px;
  gap: 14px; margin-top: 50px;
}
.gallery-item { position: relative; border-radius: 16px; overflow: hidden; cursor: pointer; }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; display: block; }
.gallery-item:hover img { transform: scale(1.08); }
.gl-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(180deg, transparent 50%, rgba(3,15,43,.85) 100%);
  opacity: 0; transition: opacity .3s;
  display: flex; align-items: flex-end; padding: 18px;
}
.gallery-item:hover .gl-overlay { opacity: 1; }
.gl-label { font-size: 14px; font-weight: 600; }
.gallery-item.tall { grid-row: span 2; }

/* ─── PROMO ─── */
.promo-wrap {
  position: relative; border-radius: 24px; overflow: hidden;
  min-height: 380px; display: flex; align-items: center;
}
.promo-bg {
  position: absolute; inset: 0;
  background-image: url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=1400&q=80');
  background-size: cover; background-position: center;
}
.promo-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(90deg, rgba(6,22,64,.95) 45%, rgba(6,22,64,.55) 100%);
}
.promo-content { position: relative; z-index: 2; padding: 60px; max-width: 580px; }
.promo-tag {
  display: inline-block; background: rgba(255,201,74,.15); color: var(--gold);
  font-size: 12px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
  padding: 6px 16px; border-radius: 100px; border: 1px solid rgba(255,201,74,.3); margin-bottom: 18px;
}
.promo-title { font-family: var(--font-h); font-size: 38px; font-weight: 800; line-height: 1.15; margin-bottom: 14px; }
.promo-title span { color: var(--accent); }
.promo-desc { font-size: 16px; color: rgba(255,255,255,.72); line-height: 1.65; margin-bottom: 28px; }
.promo-badge {
  position: absolute; right: 60px; top: 50%; transform: translateY(-50%);
  z-index: 2; text-align: center;
}
.promo-disc { font-family: var(--font-h); font-size: 90px; font-weight: 800; color: var(--accent); line-height: 1; text-shadow: 0 0 60px rgba(0,207,255,.5); }
.promo-disc-label { font-size: 18px; color: rgba(255,255,255,.7); font-weight: 600; }

/* ─── TESTIMONIALS ─── */
.testi-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; margin-top: 50px; }
.testi-card {
  background: var(--card-bg); border: 1px solid rgba(79,156,249,.12);
  border-radius: 20px; padding: 28px; transition: .3s;
}
.testi-card:hover { border-color: rgba(0,207,255,.3); transform: translateY(-5px); }
.testi-stars { color: var(--gold); font-size: 15px; margin-bottom: 14px; }
.testi-text { font-size: 14px; color: rgba(255,255,255,.75); line-height: 1.75; margin-bottom: 22px; }
.testi-author { display: flex; align-items: center; gap: 14px; }
.testi-av { width: 46px; height: 46px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 2px solid rgba(79,156,249,.3); }
.testi-av img { width: 100%; height: 100%; object-fit: cover; }
.testi-name { font-size: 14px; font-weight: 700; }
.testi-role { font-size: 12px; color: var(--gray); }

/* ─── TEAM ─── */
.team-bg { background: linear-gradient(180deg, var(--navy2), var(--navy)); border-top: 1px solid rgba(79,156,249,.1); }
.team-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; margin-top: 50px; }
.team-card {
  background: var(--card-bg); border: 1px solid rgba(79,156,249,.12);
  border-radius: 20px; overflow: hidden; transition: .35s;
}
.team-card:hover { border-color: rgba(0,207,255,.3); transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.4); }
.team-img { height: 220px; overflow: hidden; }
.team-img img { width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform .5s; }
.team-card:hover .team-img img { transform: scale(1.06); }
.team-body { padding: 20px; }
.team-name { font-family: var(--font-h); font-size: 16px; font-weight: 700; margin-bottom: 4px; }
.team-role { font-size: 13px; color: var(--accent); margin-bottom: 6px; font-weight: 600; }
.team-exp  { font-size: 12px; color: var(--gray); }

/* ─── FAQ ─── */
.faq-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: start; margin-top: 50px; }
.faq-img { border-radius: 20px; overflow: hidden; box-shadow: 0 30px 70px rgba(0,0,0,.5); }
.faq-img img { width: 100%; display: block; }
.faq-list { display: flex; flex-direction: column; gap: 12px; }
.faq-item { border: 1px solid rgba(79,156,249,.15); border-radius: 14px; overflow: hidden; }
.faq-q {
  width: 100%; padding: 18px 22px;
  background: rgba(6,22,64,.6); border: none; color: var(--white);
  font-family: var(--font-b); font-size: 15px; font-weight: 600;
  cursor: pointer; text-align: left; display: flex; justify-content: space-between; align-items: center; transition: .2s;
}
.faq-q:hover { background: rgba(18,69,204,.2); }
.faq-q.open { color: var(--accent); background: rgba(0,207,255,.07); }
.faq-q .arrow { transition: transform .3s; color: var(--gray); font-size: 12px; }
.faq-q.open .arrow { transform: rotate(180deg); color: var(--accent); }
.faq-a { max-height: 0; overflow: hidden; transition: max-height .35s ease, padding .3s ease; font-size: 14px; color: var(--gray); line-height: 1.7; padding: 0 22px; }
.faq-a.open { max-height: 200px; padding: 14px 22px 20px; }

/* ─── CONTACT ─── */
.contact-grid { display: grid; grid-template-columns: 1fr 1.3fr; gap: 50px; align-items: start; margin-top: 50px; }
.contact-map { border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,.5); }
.contact-map img { width: 100%; display: block; height: 280px; object-fit: cover; }
.contact-info { display: flex; flex-direction: column; gap: 14px; margin-top: 20px; }
.ci-row {
  display: flex; gap: 14px; align-items: center;
  background: var(--card-bg); border: 1px solid rgba(79,156,249,.12);
  border-radius: 14px; padding: 16px 20px;
}
.ci-icon { width: 42px; height: 42px; border-radius: 12px; flex-shrink: 0; background: linear-gradient(135deg, var(--blue-d), var(--blue-l)); display: flex; align-items: center; justify-content: center; font-size: 18px; }
.ci-lbl  { font-size: 11px; color: var(--gray); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 3px; }
.ci-val  { font-size: 15px; font-weight: 600; }
.contact-form { background: var(--card-bg); border: 1px solid rgba(79,156,249,.12); border-radius: 20px; padding: 36px; }
.form-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.fg { margin-bottom: 16px; }
.fg label { font-size: 13px; font-weight: 600; color: var(--light); display: block; margin-bottom: 7px; }
.fc { width: 100%; padding: 12px 16px; background: rgba(255,255,255,.06); border: 1px solid rgba(79,156,249,.18); border-radius: 10px; color: var(--white); font-family: var(--font-b); font-size: 14px; transition: .2s; }
.fc::placeholder { color: rgba(143,167,201,.5); }
.fc:focus { outline: none; border-color: var(--sky); box-shadow: 0 0 0 3px rgba(79,156,249,.15); }
textarea.fc { resize: vertical; min-height: 110px; }
select.fc option { background: var(--navy2); }

/* ─── FOOTER ─── */
footer { background: var(--navy2); border-top: 1px solid rgba(79,156,249,.1); padding: 60px 24px 28px; }
.footer-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
.footer-about p { font-size: 14px; color: var(--gray); line-height: 1.72; margin: 14px 0; }
.socials { display: flex; gap: 10px; }
.soc-btn { width: 38px; height: 38px; border-radius: 9px; background: rgba(79,156,249,.1); border: 1px solid rgba(79,156,249,.2); display: flex; align-items: center; justify-content: center; color: var(--gray); text-decoration: none; font-size: 16px; transition: .2s; }
.soc-btn:hover { background: var(--blue-m); border-color: var(--blue-l); color: var(--white); }
.footer-col h6 { font-family: var(--font-h); font-size: 14px; font-weight: 700; margin-bottom: 16px; }
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
.footer-col a { font-size: 14px; color: var(--gray); text-decoration: none; transition: color .2s; }
.footer-col a:hover { color: var(--accent); }
.footer-bottom { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding-top: 22px; border-top: 1px solid rgba(79,156,249,.08); font-size: 13px; color: var(--gray); }
.footer-bottom em { font-style: normal; color: var(--accent); }

/* ─── SCROLL TOP ─── */
.scroll-top { position: fixed; bottom: 28px; right: 28px; z-index: 200; width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, var(--blue-m), var(--accent)); border: none; color: var(--white); font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 26px rgba(18,69,204,.5); transition: .25s; opacity: 0; pointer-events: none; }
.scroll-top.show { opacity: 1; pointer-events: all; }
.scroll-top:hover { transform: translateY(-3px); }

/* ─── FADE UP ─── */
.fade-up { opacity: 0; transform: translateY(32px); transition: opacity .65s ease, transform .65s ease; }
.fade-up.visible { opacity: 1; transform: translateY(0); }

/* ─── RESPONSIVE ─── */
@media (max-width: 1024px) {
  .services-grid { grid-template-columns: repeat(2,1fr); }
  .team-grid { grid-template-columns: repeat(2,1fr); }
  .gallery-grid { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
  .gallery-item.tall { grid-row: span 1; height: 220px; }
  .faq-grid { grid-template-columns: 1fr; }
  .faq-img { display: none; }
}
@media (max-width: 768px) {
  .hero h1 { font-size: 36px; }
  .nav-menu, .nav-btns { display: none; }
  .services-grid, .team-grid, .testi-grid { grid-template-columns: 1fr; }
  .about-grid, .how-grid, .contact-grid { grid-template-columns: 1fr; }
  .gallery-grid { grid-template-columns: 1fr; }
  .gallery-item { height: 200px; }
  .promo-badge { display: none; }
  .promo-content { padding: 36px 24px; }
  .promo-title { font-size: 28px; }
  .footer-inner { grid-template-columns: 1fr 1fr; }
  .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
  .hero-stats { flex-direction: column; }
  .form-row2 { grid-template-columns: 1fr; }
  .exp-badge { display: none; }
}
</style>
</head>
<body>

<!-- ANNOUNCE BAR -->
<div class="announce">
  🎉 <strong>Promo Spesial April!</strong> Diskon 30% untuk servis perdana — <a href="#promo">Klaim Sekarang →</a>
</div>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="#" class="brand">
      <div class="brand-logo">🔧</div>
      <span class="brand-name">Bengkel<em>Ku</em></span>
    </a>
    <ul class="nav-menu">
      <li><a href="#">Home</a></li>
      <li><a href="#about">Tentang</a></li>
      <li><a href="#services">Layanan</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#testi">Testimoni</a></li>
      <li><a href="#contact">Kontak</a></li>
    </ul>
    <div class="nav-btns">
      <a href="/login" class="btn-o">Login</a>
      <a href="/register" class="btn-p">Daftar</a>
    </div>
  </div>
</nav>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content fade-up">
    <div class="hero-badge"><span class="dot"></span> Bengkel Digital Terpercaya #1 Indonesia</div>
    <h1>Servis Mobil Anda<br>Lebih <em>Cepat</em> & <em>Cerdas</em></h1>
    <p>Booking online, pantau progres real-time, teknisi bersertifikasi.<br>Perawatan kendaraan terbaik dalam genggaman tangan Anda.</p>
    <div class="hero-cta">
      <a href="/booking" class="btn-p btn-big">🚗 Booking Sekarang</a>
      <a href="#services" class="btn-accent-big">Lihat Layanan</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><div class="hs-num">12K<span>+</span></div><div class="hs-label">Mobil Diservice</div></div>
      <div class="hero-stat"><div class="hs-num">4.9<span>★</span></div><div class="hs-label">Rating Pelanggan</div></div>
      <div class="hero-stat"><div class="hs-num">98<span>%</span></div><div class="hs-label">Kepuasan Klien</div></div>
      <div class="hero-stat"><div class="hs-num">10<span>+</span></div><div class="hs-label">Tahun Pengalaman</div></div>
    </div>
  </div>
</section>

<!-- ══════════════════ ABOUT ══════════════════ -->
<section id="about" class="section about-bg">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-wrap fade-up">
        <img src="https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=700&q=80" alt="Interior Bengkel">
        <div class="exp-badge">
          <div class="num">10+</div>
          <div class="lbl">Tahun<br>Pengalaman</div>
        </div>
      </div>
      <div class="fade-up" style="transition-delay:.15s">
        <div class="sec-label">Tentang Kami</div>
        <div class="sec-title">Bengkel Modern dengan<br>Standar Internasional</div>
        <p class="sec-sub" style="margin-bottom:28px">BengkelKu hadir sebagai solusi perawatan kendaraan modern. Dilengkapi peralatan diagnostik terkini dan teknisi bersertifikasi, kami menjamin setiap kendaraan ditangani dengan standar tertinggi.</p>
        <ul class="check-list">
          <li><span class="check-icon">✓</span> Teknisi bersertifikasi internasional (ASE & ISO)</li>
          <li><span class="check-icon">✓</span> Peralatan diagnostik komputer terbaru</li>
          <li><span class="check-icon">✓</span> Spare parts original bergaransi resmi</li>
          <li><span class="check-icon">✓</span> Laporan servis digital & tracking real-time</li>
          <li><span class="check-icon">✓</span> Garansi pekerjaan 30 hari / 1.000 km</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ SERVICES ══════════════════ -->
<section id="services" class="section">
  <div class="container">
    <div class="fade-up">
      <div class="sec-label">Layanan Kami</div>
      <div class="sec-title">Semua Kebutuhan Mobilmu<br>Ada di Sini</div>
      <div class="sec-sub">Teknisi berpengalaman dan spare parts original untuk hasil servis terbaik.</div>
    </div>
    <div class="services-grid">
      <div class="svc-card fade-up">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=600&q=80" alt="Service Mesin">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 150.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">🔧</div>
          <div class="svc-title">Service Mesin</div>
          <div class="svc-desc">Perawatan mesin komprehensif oleh teknisi bersertifikasi. Cek seluruh komponen vital kendaraan Anda.</div>
        </div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.1s">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?w=600&q=80" alt="Ganti Oli">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 85.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">💧</div>
          <div class="svc-title">Ganti Oli</div>
          <div class="svc-desc">Penggantian oli mesin dengan produk premium. Tersedia oli synthetic, semi-synthetic, dan mineral.</div>
        </div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.2s">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=600&q=80" alt="Tune Up">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 200.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">⚡</div>
          <div class="svc-title">Tune Up</div>
          <div class="svc-desc">Optimasi performa mesin secara menyeluruh. Busi, filter udara, dan sistem bahan bakar dikalibrasi ulang.</div>
        </div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.1s">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&q=80" alt="Balancing">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 120.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">🛞</div>
          <div class="svc-title">Balancing & Spooring</div>
          <div class="svc-desc">Stabilisasi ban dan geometri kendaraan untuk kenyamanan dan keamanan berkendara optimal.</div>
        </div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.2s">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1520175480921-4edfa2983e0f?w=600&q=80" alt="AC Mobil">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 180.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">❄️</div>
          <div class="svc-title">AC Mobil</div>
          <div class="svc-desc">Isi freon, cuci evaporator, perbaikan kompresor, dan pengecekan kebocoran sistem pendingin.</div>
        </div>
      </div>
      <div class="svc-card fade-up" style="transition-delay:.3s">
        <div class="svc-img">
          <img src="https://images.unsplash.com/photo-1601362840469-51e4d8d58785?w=600&q=80" alt="Aki">
          <div class="svc-img-overlay"></div>
          <span class="svc-price-tag">Mulai Rp 95.000</span>
        </div>
        <div class="svc-body">
          <div class="svc-icon">🔋</div>
          <div class="svc-title">Aki & Kelistrikan</div>
          <div class="svc-desc">Pengecekan dan penggantian aki, serta perbaikan sistem kelistrikan kendaraan secara menyeluruh.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ HOW IT WORKS ══════════════════ -->
<section class="section how-bg">
  <div class="container">
    <div class="fade-up center">
      <div class="sec-label">Cara Kerja</div>
      <div class="sec-title">Booking Mudah dalam 4 Langkah</div>
    </div>
    <div class="how-grid">
      <div class="how-img-wrap fade-up">
        <img src="https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=700&q=80" alt="Mekanik Profesional">
      </div>
      <div class="steps fade-up" style="transition-delay:.15s">
        <div class="step-item">
          <div class="step-num">1</div>
          <div><div class="step-title">Pilih Layanan</div><div class="step-desc">Pilih jenis servis dari menu lengkap kami sesuai kebutuhan kendaraan Anda.</div></div>
        </div>
        <div class="step-item">
          <div class="step-num">2</div>
          <div><div class="step-title">Tentukan Jadwal</div><div class="step-desc">Pilih tanggal dan jam yang paling nyaman untuk Anda datang ke bengkel.</div></div>
        </div>
        <div class="step-item">
          <div class="step-num">3</div>
          <div><div class="step-title">Konfirmasi Booking</div><div class="step-desc">Terima konfirmasi otomatis via WhatsApp dan email beserta nomor antrian.</div></div>
        </div>
        <div class="step-item">
          <div class="step-num">4</div>
          <div><div class="step-title">Terima Laporan & Bayar</div><div class="step-desc">Terima laporan servis digital dan bayar via transfer, QRIS, atau tunai.</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ GALLERY ══════════════════ -->
<section id="gallery" class="section">
  <div class="container">
    <div class="fade-up">
      <div class="sec-label">Gallery</div>
      <div class="sec-title">Fasilitas & Aktivitas Bengkel</div>
      <div class="sec-sub">Peralatan modern, ruang tunggu nyaman, dan teknisi profesional siap melayani.</div>
    </div>
    <div class="gallery-grid fade-up">
      <div class="gallery-item tall">
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80" alt="Workshop Utama">
        <div class="gl-overlay"><span class="gl-label">Workshop Utama</span></div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=600&q=80" alt="Bay Servis">
        <div class="gl-overlay"><span class="gl-label">Bay Servis</span></div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1519642918688-7e43b19245d8?w=600&q=80" alt="Peralatan Diagnostik">
        <div class="gl-overlay"><span class="gl-label">Peralatan Diagnostik</span></div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1484732258765-1b983888884e?w=600&q=80" alt="Teknisi Bekerja">
        <div class="gl-overlay"><span class="gl-label">Teknisi Bekerja</span></div>
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=600&q=80" alt="Ruang Tunggu">
        <div class="gl-overlay"><span class="gl-label">Ruang Tunggu</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ PROMO ══════════════════ -->
<section id="promo" class="section" style="padding-top:0">
  <div class="container">
    <div class="promo-wrap fade-up">
      <div class="promo-bg"></div>
      <div class="promo-overlay"></div>
      <div class="promo-content">
        <div class="promo-tag">🔥 Promo Terbatas — April 2026</div>
        <div class="promo-title">Servis Pertama?<br>Hemat <span>Lebih Banyak!</span></div>
        <div class="promo-desc">Dapatkan diskon spesial untuk kunjungan perdana. Berlaku untuk semua jenis servis mesin dan tune up. Jangan lewatkan!</div>
        <a href="/booking" class="btn-p btn-big">Klaim Promo Sekarang →</a>
      </div>
      <div class="promo-badge">
        <div class="promo-disc">30%</div>
        <div class="promo-disc-label">OFF pelanggan baru</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ TESTIMONIALS ══════════════════ -->
<section id="testi" class="section">
  <div class="container">
    <div class="fade-up center">
      <div class="sec-label">Testimoni</div>
      <div class="sec-title">Apa Kata Pelanggan Kami</div>
      <div class="sec-sub">Lebih dari 12.000 mobil telah kami tangani dengan kepuasan tertinggi.</div>
    </div>
    <div class="testi-grid">
      <div class="testi-card fade-up">
        <div class="testi-stars">★★★★★</div>
        <div class="testi-text">"Pelayanan super cepat dan transparan! Saya bisa lihat progres servis langsung dari HP. Teknisinya sangat profesional dan ramah."</div>
        <div class="testi-author">
          <div class="testi-av"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80" alt="Andi"></div>
          <div><div class="testi-name">Andi Kusuma</div><div class="testi-role">Toyota Avanza • Jakarta</div></div>
        </div>
      </div>
      <div class="testi-card fade-up" style="transition-delay:.1s">
        <div class="testi-stars">★★★★★</div>
        <div class="testi-text">"Harga sangat transparan, tidak ada biaya tersembunyi. Laporan servis digitalnya sangat membantu untuk tracking kondisi mobil saya."</div>
        <div class="testi-author">
          <div class="testi-av"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80" alt="Rina"></div>
          <div><div class="testi-name">Rina Sari</div><div class="testi-role">Honda Jazz • Bogor</div></div>
        </div>
      </div>
      <div class="testi-card fade-up" style="transition-delay:.2s">
        <div class="testi-stars">★★★★★</div>
        <div class="testi-text">"Booking online sangat mudah, estimasi waktu akurat. Sudah 3 kali ke sini dan selalu puas. Recommended banget buat semua!"</div>
        <div class="testi-author">
          <div class="testi-av"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&q=80" alt="Dimas"></div>
          <div><div class="testi-name">Dimas Pratama</div><div class="testi-role">Mitsubishi Xpander • Depok</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ TEAM ══════════════════ -->
<section class="section team-bg">
  <div class="container">
    <div class="fade-up center">
      <div class="sec-label">Tim Kami</div>
      <div class="sec-title">Teknisi Bersertifikasi</div>
      <div class="sec-sub">Semua teknisi telah tersertifikasi dan berpengalaman lebih dari 5 tahun.</div>
    </div>
    <div class="team-grid">
      <div class="team-card fade-up">
        <div class="team-img"><img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80" alt="Budi"></div>
        <div class="team-body"><div class="team-name">Budi Santoso</div><div class="team-role">Master Teknisi</div><div class="team-exp">⭐ 12 tahun pengalaman</div></div>
      </div>
      <div class="team-card fade-up" style="transition-delay:.1s">
        <div class="team-img"><img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80" alt="Hendra"></div>
        <div class="team-body"><div class="team-name">Hendra Wijaya</div><div class="team-role">Spesialis AC & Kelistrikan</div><div class="team-exp">⭐ 8 tahun pengalaman</div></div>
      </div>
      <div class="team-card fade-up" style="transition-delay:.2s">
        <div class="team-img"><img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&q=80" alt="Fajar"></div>
        <div class="team-body"><div class="team-name">Fajar Nugraha</div><div class="team-role">Spesialis Transmisi</div><div class="team-exp">⭐ 7 tahun pengalaman</div></div>
      </div>
      <div class="team-card fade-up" style="transition-delay:.3s">
        <div class="team-img"><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&q=80" alt="Surya"></div>
        <div class="team-body"><div class="team-name">Surya Ramadhan</div><div class="team-role">Teknisi Mekanik</div><div class="team-exp">⭐ 5 tahun pengalaman</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ FAQ ══════════════════ -->
<section class="section">
  <div class="container">
    <div class="faq-grid">
      <div class="faq-img fade-up">
        <img src="https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=700&q=80" alt="FAQ">
      </div>
      <div class="fade-up" style="transition-delay:.15s">
        <div class="sec-label">FAQ</div>
        <div class="sec-title" style="margin-bottom:28px">Pertanyaan yang<br>Sering Ditanya</div>
        <div class="faq-list">
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">Berapa lama waktu servis rata-rata? <span class="arrow">▼</span></button>
            <div class="faq-a">Tergantung jenis layanan. Ganti oli 30–45 menit, service mesin 1–2 jam, dan tune up lengkap 2–4 jam. Estimasi akurat diberikan saat konfirmasi booking.</div>
          </div>
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">Apakah suku cadang yang digunakan original? <span class="arrow">▼</span></button>
            <div class="faq-a">Ya, kami hanya menggunakan spare parts original (OEM) bergaransi resmi dari supplier terpercaya.</div>
          </div>
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">Bagaimana cara melacak progres servis? <span class="arrow">▼</span></button>
            <div class="faq-a">Setelah booking dikonfirmasi, Anda mendapat link tracking eksklusif via WhatsApp untuk memantau setiap tahap servis secara real-time.</div>
          </div>
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">Metode pembayaran apa saja yang diterima? <span class="arrow">▼</span></button>
            <div class="faq-a">Kami menerima tunai, transfer bank, QRIS, GoPay, OVO, Dana, dan ShopeePay.</div>
          </div>
          <div class="faq-item">
            <button class="faq-q" onclick="toggleFaq(this)">Apakah ada garansi setelah servis? <span class="arrow">▼</span></button>
            <div class="faq-a">Ya! Setiap pekerjaan bergaransi 30 hari atau 1.000 km. Masalah terkait servis kami tangani tanpa biaya tambahan.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ CONTACT ══════════════════ -->
<section id="contact" class="section how-bg">
  <div class="container">
    <div class="fade-up">
      <div class="sec-label">Hubungi Kami</div>
      <div class="sec-title">Ada Pertanyaan?<br>Kami Siap Membantu</div>
    </div>
    <div class="contact-grid">
      <div class="fade-up">
        <div class="contact-map">
          <img src="https://images.unsplash.com/photo-1569336415962-a4bd9f69c07b?w=700&q=80" alt="Lokasi">
        </div>
        <div class="contact-info">
          <div class="ci-row"><div class="ci-icon">📍</div><div><div class="ci-lbl">Alamat</div><div class="ci-val">Jl. Raya Bengkel No. 99, Cibinong, Jawa Barat</div></div></div>
          <div class="ci-row"><div class="ci-icon">📞</div><div><div class="ci-lbl">Telepon</div><div class="ci-val">0812-3456-7890</div></div></div>
          <div class="ci-row"><div class="ci-icon">📧</div><div><div class="ci-lbl">Email</div><div class="ci-val">halo@bengkelku.id</div></div></div>
          <div class="ci-row"><div class="ci-icon">🕐</div><div><div class="ci-lbl">Jam Operasional</div><div class="ci-val">Senin – Sabtu, 08.00 – 18.00 WIB</div></div></div>
        </div>
      </div>
      <div class="contact-form fade-up" style="transition-delay:.2s">
        <h5 style="font-family:var(--font-h);font-size:22px;font-weight:800;margin-bottom:26px;">Kirim Pesan 💬</h5>
        <div class="form-row2">
          <div class="fg"><label>Nama Lengkap</label><input type="text" class="fc" placeholder="Nama Anda"></div>
          <div class="fg"><label>Nomor HP</label><input type="text" class="fc" placeholder="08xx-xxxx-xxxx"></div>
        </div>
        <div class="fg"><label>Email</label><input type="email" class="fc" placeholder="email@anda.com"></div>
        <div class="fg">
          <label>Jenis Layanan</label>
          <select class="fc"><option>Pilih layanan...</option><option>Service Mesin</option><option>Ganti Oli</option><option>Tune Up</option><option>Balancing & Spooring</option><option>AC Mobil</option><option>Aki & Kelistrikan</option></select>
        </div>
        <div class="fg"><label>Pesan</label><textarea class="fc" placeholder="Ceritakan kondisi kendaraan Anda..."></textarea></div>
        <button class="btn-p btn-big" style="width:100%">Kirim Pesan →</button>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ FOOTER ══════════════════ -->
<footer>
  <div class="footer-inner">
    <div class="footer-about">
      <a href="#" class="brand"><div class="brand-logo">🔧</div><span class="brand-name">Bengkel<em>Ku</em></span></a>
      <p>Solusi servis mobil modern yang cepat, transparan, dan terpercaya. Teknisi berpengalaman siap melayani kendaraan Anda.</p>
      <div class="socials">
        <a class="soc-btn" href="#"><i class="bi bi-instagram"></i></a>
        <a class="soc-btn" href="#"><i class="bi bi-facebook"></i></a>
        <a class="soc-btn" href="#"><i class="bi bi-whatsapp"></i></a>
        <a class="soc-btn" href="#"><i class="bi bi-twitter-x"></i></a>
        <a class="soc-btn" href="#"><i class="bi bi-tiktok"></i></a>
      </div>
    </div>
    <div class="footer-col">
      <h6>Layanan</h6>
      <ul><li><a href="#">Service Mesin</a></li><li><a href="#">Ganti Oli</a></li><li><a href="#">Tune Up</a></li><li><a href="#">Balancing</a></li><li><a href="#">AC Mobil</a></li><li><a href="#">Aki & Kelistrikan</a></li></ul>
    </div>
    <div class="footer-col">
      <h6>Perusahaan</h6>
      <ul><li><a href="#">Tentang Kami</a></li><li><a href="#">Tim Teknisi</a></li><li><a href="#">Karir</a></li><li><a href="#">Blog</a></li><li><a href="#">Press</a></li></ul>
    </div>
    <div class="footer-col">
      <h6>Bantuan</h6>
      <ul><li><a href="#">FAQ</a></li><li><a href="#">Kebijakan Privasi</a></li><li><a href="#">Syarat & Ketentuan</a></li><li><a href="#">Garansi Servis</a></li><li><a href="#">Hubungi Kami</a></li></ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 <em>BengkelKu</em>. All Rights Reserved.</span>
    <span>Made with ❤️ in Indonesia 🇮🇩</span>
  </div>
</footer>

<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

<script>
const obs = new IntersectionObserver(e => e.forEach(x => { if(x.isIntersecting) x.target.classList.add('visible'); }), { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));
window.addEventListener('scroll', () => document.getElementById('scrollTop').classList.toggle('show', scrollY > 500));
function toggleFaq(btn) {
  const open = btn.classList.contains('open');
  document.querySelectorAll('.faq-q').forEach(q => { q.classList.remove('open'); q.nextElementSibling.classList.remove('open'); });
  if(!open) { btn.classList.add('open'); btn.nextElementSibling.classList.add('open'); }
}
</script>
</body>
</html>
