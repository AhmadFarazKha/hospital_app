<!DOCTYPE html>
<html lang="en" dir="ltr" id="htmlRoot">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Noor Clinic &amp; Maternity — Bani Gala • G-11 Markaz, Islamabad</title>
<meta name="description" content="Noor Clinic & Maternity Centre, Bani Gala and G-11 Markaz Islamabad. Maternity and women's health, 24/7 emergency, digital lab, Mustafa Pharmacy. Book a token, confirm on WhatsApp.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Noto+Nastaliq+Urdu:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --teal:#0b5563; --teal2:#0e7c86; --teal3:#14b8a6;
  --rose:#e11d63; --rose2:#f472b6; --gold:#f5b942; --gold2:#fde68a;
  --ink:#12303a; --muted:#5b7280; --bg:#fff8f5; --card:#ffffff;
  --grad:linear-gradient(120deg,var(--teal),var(--teal2) 45%,var(--rose));
  --grad2:linear-gradient(120deg,var(--rose),var(--gold));
  --shadow:0 18px 45px rgba(11,85,99,.16);
  --radius:24px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Poppins',system-ui,sans-serif;background:var(--bg);color:var(--ink);overflow-x:hidden;padding-bottom:78px}
body.ur{font-family:'Noto Nastaliq Urdu','Poppins',serif;line-height:2}
img,svg{max-width:100%}
a{text-decoration:none;color:inherit}
.wrap{max-width:1180px;margin:0 auto;padding:0 18px}
section{padding:64px 0}
h2.sec{font-size:clamp(1.7rem,4.5vw,2.6rem);font-weight:800;text-align:center}
p.sub{text-align:center;color:var(--muted);max-width:680px;margin:12px auto 34px}
.grad-text{background:var(--grad2);-webkit-background-clip:text;background-clip:text;color:transparent}
.reveal{opacity:0;transform:translateY(34px);transition:opacity .7s ease,transform .7s ease}
.reveal.in{opacity:1;transform:none}

/* ---------- Header ---------- */
header{position:sticky;top:0;z-index:900;background:rgba(255,255,255,.97);border-bottom:2px solid rgba(11,85,99,.18);box-shadow:0 6px 18px rgba(11,85,99,.12)}
.nav{display:flex;align-items:center;gap:16px;padding:12px 0}
.logo{display:flex;align-items:center;gap:10px;font-weight:800;font-size:1.08rem;line-height:1.25}
.logo .flower{font-size:1.9rem;filter:drop-shadow(0 4px 8px rgba(225,29,99,.35));animation:sway 4s ease-in-out infinite}
@keyframes sway{0%,100%{transform:rotate(-6deg)}50%{transform:rotate(8deg) scale(1.08)}}
.logo small{display:block;font-weight:600;color:var(--muted);font-size:.68rem;letter-spacing:.04em}
nav.links{margin-inline-start:auto;display:flex;gap:22px;font-weight:600;font-size:.95rem}
nav.links a{position:relative;padding:4px 0}
nav.links a::after{content:"";position:absolute;inset-inline-start:0;bottom:0;height:3px;width:0;border-radius:3px;background:var(--grad2);transition:width .3s}
nav.links a:hover::after{width:100%}
.lang-btn{border:2px solid var(--teal2);background:#fff;color:var(--teal);font-weight:700;border-radius:999px;padding:7px 16px;cursor:pointer;font-family:inherit;transition:.25s}
.lang-btn:hover{background:var(--teal);color:#fff;transform:translateY(-1px)}
@media(max-width:760px){nav.links{display:none}.logo{font-size:.98rem}}

/* ---------- Hero ---------- */
.hero{position:relative;color:#fff;overflow:hidden;background:linear-gradient(135deg,#07333d 0%,var(--teal) 38%,var(--teal2) 62%,#9d174d 115%);padding:74px 0 92px}
.hero::before{content:"";position:absolute;inset:0;background:radial-gradient(620px 340px at 85% -10%,rgba(245,185,66,.35),transparent 60%),radial-gradient(560px 380px at 5% 110%,rgba(244,114,182,.32),transparent 60%)}
.orb{position:absolute;border-radius:50%;opacity:.92;border:3px solid rgba(255,255,255,.65);box-shadow:inset -14px -18px 0 rgba(0,0,0,.14),inset 10px 12px 0 rgba(255,255,255,.38),0 16px 30px rgba(0,0,0,.28);animation:float 9s ease-in-out infinite}
.orb.a{width:150px;height:150px;background:radial-gradient(circle at 32% 32%,#fde68a,#f5b942);top:8%;inset-inline-end:6%}
.orb.b{width:90px;height:90px;background:radial-gradient(circle at 32% 32%,#fbcfe8,#e11d63);bottom:16%;inset-inline-end:20%;animation-delay:-3s}
.orb.c{width:64px;height:64px;background:radial-gradient(circle at 32% 32%,#99f6e4,#14b8a6);top:22%;inset-inline-start:4%;animation-delay:-5s}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-26px)}}
.hero .wrap{position:relative;z-index:2}
.badge{display:inline-flex;align-items:center;gap:8px;background:rgba(7,51,61,.72);border:2px solid rgba(253,230,138,.75);box-shadow:0 8px 20px rgba(0,0,0,.28);padding:8px 18px;border-radius:999px;font-weight:600;font-size:.9rem}
.badge .dot{width:9px;height:9px;border-radius:50%;background:#4ade80;box-shadow:0 0 0 0 rgba(74,222,128,.7);animation:pulse 1.8s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 10px rgba(74,222,128,0)}100%{box-shadow:0 0 0 0 rgba(74,222,128,0)}}
.hero h1{font-size:clamp(2.1rem,6vw,3.9rem);font-weight:900;line-height:1.18;margin:22px 0 16px;max-width:820px}
body.ur .hero h1{line-height:1.9}
.hero h1 .shine{background:linear-gradient(100deg,#fde68a,#f472b6,#fde68a);background-size:200% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 4s linear infinite}
@keyframes shine{to{background-position:200% center}}
.hero p.lead{font-size:clamp(1rem,2.4vw,1.2rem);opacity:.94;max-width:680px}
.cta-row{display:flex;flex-wrap:wrap;gap:14px;margin-top:32px}
.btn{display:inline-flex;align-items:center;gap:9px;font-weight:700;border-radius:999px;padding:15px 30px;font-size:1rem;transition:.25s;border:2px solid transparent;cursor:pointer;font-family:inherit}
.btn:hover{transform:translateY(-3px) scale(1.02)}
.btn:active{transform:scale(.97)}
.btn-gold{background:linear-gradient(120deg,var(--gold),#f59e0b);color:#3a2403;box-shadow:0 14px 30px rgba(245,185,66,.45)}
.btn-wa{background:#22c55e;color:#fff;box-shadow:0 14px 30px rgba(34,197,94,.4)}
.btn-ghost{background:rgba(7,51,61,.78);color:#fff;border-color:rgba(255,255,255,.9);box-shadow:0 12px 26px rgba(0,0,0,.3)}
.btn-rose{background:var(--grad2);color:#fff;box-shadow:0 14px 30px rgba(225,29,99,.35)}
.btn-teal{background:var(--grad);color:#fff;box-shadow:0 14px 30px rgba(14,124,134,.35)}
.ecg{margin-top:38px;opacity:.95}
.ecg path{stroke-dasharray:1200;stroke-dashoffset:1200;animation:ecgdraw 4.5s linear infinite}
@keyframes ecgdraw{0%{stroke-dashoffset:1200}55%{stroke-dashoffset:0}100%{stroke-dashoffset:-1200}}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:26px}
.stat{background:linear-gradient(160deg,rgba(255,255,255,.24),rgba(7,51,61,.62));border:2px solid rgba(253,230,138,.55);box-shadow:0 14px 28px rgba(0,0,0,.26),inset 0 1px 0 rgba(255,255,255,.65);border-radius:20px;padding:20px 14px;text-align:center;transition:.3s}
.stat:hover{transform:translateY(-5px);background:linear-gradient(160deg,rgba(255,255,255,.34),rgba(7,51,61,.55));border-color:#fde68a}
.stat .num{font-size:clamp(1.5rem,4vw,2.2rem);font-weight:900;color:var(--gold2)}
.stat .lbl{font-size:.86rem;opacity:.92;font-weight:600}
@media(max-width:640px){.stats{grid-template-columns:repeat(2,1fr)}}

/* ---------- Location switcher + services ---------- */
.switcher{display:flex;justify-content:center;gap:0;background:#fff;border-radius:999px;padding:6px;box-shadow:var(--shadow);max-width:560px;margin:0 auto 16px}
.switcher button{flex:1;border:0;background:transparent;font-family:inherit;font-weight:700;font-size:1rem;padding:14px 10px;border-radius:999px;cursor:pointer;color:var(--muted);transition:.3s}
.switcher button.active{background:var(--grad);color:#fff;box-shadow:0 10px 24px rgba(14,124,134,.35)}
.addr-line{text-align:center;font-weight:600;color:var(--teal);margin-bottom:36px;font-size:1.02rem}
.grid{display:grid;gap:22px}
.grid.c4{grid-template-columns:repeat(4,1fr)}
.grid.c3{grid-template-columns:repeat(3,1fr)}
@media(max-width:980px){.grid.c4{grid-template-columns:repeat(2,1fr)}.grid.c3{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.grid.c4,.grid.c3{grid-template-columns:1fr}}
.card{background:var(--card);border-radius:var(--radius);padding:30px 26px;box-shadow:0 10px 30px rgba(11,85,99,.09);border:1px solid rgba(11,85,99,.06);transition:transform .35s,box-shadow .35s;position:relative;overflow:hidden}
.card::before{content:"";position:absolute;top:0;inset-inline:0;height:6px;background:var(--grad2)}
.card:hover{transform:translateY(-9px) rotate(-.4deg);box-shadow:var(--shadow)}
.card .icon{font-size:2.5rem;width:76px;height:76px;display:grid;place-items:center;border-radius:22px;background:linear-gradient(140deg,#fef3c7,#fce7f3);margin-bottom:18px;transition:.35s}
.card:hover .icon{transform:scale(1.12) rotate(-6deg)}
.card h3{font-size:1.22rem;font-weight:800;margin-bottom:9px}
.card p{color:var(--muted);font-size:.96rem}
.tag{display:inline-block;margin-top:15px;background:#fef3c7;color:#92400e;font-weight:700;font-size:.78rem;padding:6px 13px;border-radius:999px}
.tag.teal{background:#ccfbf1;color:#115e59}
.tag.rose{background:#fce7f3;color:#9d174d}
.card .go{display:inline-block;margin-top:16px;font-weight:700;color:var(--rose)}
.card .go:hover{text-decoration:underline}

/* ---------- Booking ---------- */
.book-panel{border-radius:32px;padding:clamp(24px,4vw,46px);color:#fff;background:linear-gradient(135deg,#07333d,var(--teal) 45%,#9d174d 130%);box-shadow:0 30px 70px rgba(7,51,61,.35);position:relative;overflow:hidden}
.book-panel::before{content:"";position:absolute;inset:0;background:radial-gradient(480px 260px at 95% 0%,rgba(245,185,66,.32),transparent 60%)}
.book-panel>*{position:relative;z-index:1}
.steps{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:20px 0 30px}
.step{display:flex;align-items:center;gap:9px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.3);padding:9px 18px;border-radius:999px;font-weight:700;font-size:.92rem}
.step b{width:26px;height:26px;border-radius:50%;background:var(--grad2);display:grid;place-items:center;font-size:.85rem}
.book-grid{display:grid;grid-template-columns:1.25fr .85fr;gap:30px}
@media(max-width:860px){.book-grid{grid-template-columns:1fr}}
.field{margin-bottom:20px}
.field label{display:block;font-weight:700;margin-bottom:10px;font-size:.96rem}
.chips{display:flex;flex-wrap:wrap;gap:10px}
.chip{border:2px solid rgba(255,255,255,.45);background:rgba(255,255,255,.1);color:#fff;font-family:inherit;font-weight:600;padding:11px 18px;border-radius:999px;cursor:pointer;transition:.25s;font-size:.94rem}
.chip:hover{transform:translateY(-2px);border-color:#fff}
.chip.active{background:linear-gradient(120deg,var(--gold),#f59e0b);color:#3a2403;border-color:transparent;box-shadow:0 10px 22px rgba(245,185,66,.45)}
.two{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:560px){.two{grid-template-columns:1fr}}
input,select{width:100%;padding:15px 17px;border-radius:16px;border:2px solid transparent;font-family:inherit;font-size:1rem;background:#fff;color:var(--ink);outline:none;transition:.25s}
input:focus,select:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(245,185,66,.3)}
.queue{display:grid;gap:16px;align-content:start}
.qbox{background:linear-gradient(160deg,rgba(255,255,255,.24),rgba(7,51,61,.6));border:2px solid rgba(253,230,138,.55);box-shadow:0 14px 28px rgba(0,0,0,.24),inset 0 1px 0 rgba(255,255,255,.65);border-radius:22px;padding:24px;text-align:center}
.qbox .big{font-size:2.3rem;font-weight:900;color:var(--gold2);line-height:1.15}
.qbox .cap{font-weight:600;opacity:.92;font-size:.92rem}
.token-card{display:none;margin-top:26px;background:#fff;color:var(--ink);border-radius:24px;padding:28px;text-align:center;box-shadow:0 24px 50px rgba(0,0,0,.25);animation:pop .5s cubic-bezier(.2,1.6,.4,1)}
.token-card.show{display:block}
@keyframes pop{from{transform:scale(.8);opacity:0}to{transform:scale(1);opacity:1}}
.token-no{font-size:clamp(2.2rem,7vw,3.4rem);font-weight:900;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;letter-spacing:.03em}
.token-card p{color:var(--muted);margin:8px 0 18px}
.note{font-size:.88rem;opacity:.88;text-align:center;margin-top:18px}

/* ---------- Doctor / Fatima ---------- */
.fatima{display:grid;grid-template-columns:auto 1fr;gap:34px;align-items:center;background:#fff;border-radius:32px;padding:clamp(26px,4vw,48px);box-shadow:var(--shadow);border:1px solid rgba(225,29,99,.1)}
@media(max-width:700px){.fatima{grid-template-columns:1fr;text-align:center;justify-items:center}}
.mono{width:168px;height:168px;border-radius:50%;display:grid;place-items:center;font-size:3.4rem;font-weight:900;color:#fff;background:conic-gradient(from 210deg,var(--teal2),var(--rose),var(--gold),var(--teal2));box-shadow:0 22px 45px rgba(225,29,99,.35);animation:float 7s ease-in-out infinite;border:6px solid #fff}
.fatima h3{font-size:clamp(1.6rem,4vw,2.3rem);font-weight:900}
.fatima .role{color:var(--rose);font-weight:700;margin:6px 0 14px}
.fatima p{color:var(--muted);max-width:640px}
.tribute{margin-top:18px;padding:16px 20px;border-radius:18px;background:linear-gradient(135deg,rgba(14,124,134,.08),rgba(225,29,99,.08),rgba(242,181,68,.14));border:1px solid rgba(242,181,68,.45);font-weight:600;color:var(--ink)}
.achieve{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-top:26px}
.achieve .acard{background:#fff;border-radius:24px;padding:24px;box-shadow:0 14px 36px rgba(11,85,99,.10);border-top:6px solid var(--teal2);transition:.35s}
.achieve .acard:nth-child(2n){border-top-color:var(--rose)}
.achieve .acard:nth-child(3n){border-top-color:var(--gold)}
.achieve .acard:hover{transform:translateY(-8px);box-shadow:0 24px 48px rgba(11,85,99,.18)}
.achieve .aico{font-size:2rem;margin-bottom:10px}
.achieve h4{font-size:1.05rem;margin-bottom:8px}
.achieve p{color:var(--muted);font-size:.93rem}
.doc-card{text-align:center}
.avatar{width:96px;height:96px;margin:0 auto 18px;border-radius:50%;display:grid;place-items:center;font-size:2.2rem;font-weight:900;color:#fff;background:var(--grad);box-shadow:0 16px 34px rgba(14,124,134,.35);border:5px solid #fff;transition:.35s}
.doc-card:hover .avatar{transform:scale(1.1) rotate(5deg)}
.spec{color:var(--teal2);font-weight:700;font-size:.9rem}

/* ---------- FAQ / footer / bars ---------- */
.faq{max-width:820px;margin:0 auto;display:grid;gap:14px}
.faq-item{background:#fff;border-radius:20px;box-shadow:0 8px 24px rgba(11,85,99,.08);overflow:hidden}
.faq-q{width:100%;text-align:start;background:none;border:0;font-family:inherit;font-weight:700;font-size:1.02rem;padding:20px 24px;cursor:pointer;display:flex;justify-content:space-between;gap:14px;color:var(--ink)}
.faq-q span.arr{color:var(--rose);transition:.3s;font-size:1.2rem}
.faq-item.open .faq-q span.arr{transform:rotate(180deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .45s ease;color:var(--muted)}
.faq-a div{padding:0 24px 22px}
footer{background:linear-gradient(135deg,#07333d,var(--teal));color:#fff;padding:56px 0 40px;text-align:center}
footer .flower{font-size:2.4rem}
footer p{opacity:.9;margin:7px 0}
footer a{font-weight:700;color:var(--gold2)}
.bottom-bar{position:fixed;bottom:0;inset-inline:0;z-index:950;display:grid;grid-template-columns:1fr 1fr 1fr;background:#ffffff;border-top:2px solid rgba(11,85,99,.2);box-shadow:0 -8px 22px rgba(11,85,99,.2)}
.bottom-bar a{padding:15px 6px;text-align:center;font-weight:800;font-size:.95rem}
.bottom-bar a.wa{background:#22c55e;color:#fff}
.bottom-bar a.book{background:var(--grad2);color:#fff}

/* ---------- AI assistant ---------- */
.ai-fab{position:fixed;bottom:92px;inset-inline-end:18px;z-index:960;width:64px;height:64px;border-radius:50%;border:0;font-size:1.8rem;cursor:pointer;background:var(--grad);color:#fff;box-shadow:0 18px 40px rgba(14,124,134,.45);animation:float 5s ease-in-out infinite}
.ai-box{position:fixed;bottom:168px;inset-inline-end:18px;z-index:961;width:min(360px,calc(100vw - 36px));background:#fff;border-radius:26px;box-shadow:0 30px 70px rgba(7,51,61,.35);overflow:hidden;display:none;animation:pop .4s cubic-bezier(.2,1.5,.4,1)}
.ai-box.show{display:block}
.ai-head{background:var(--grad);color:#fff;padding:18px 22px;font-weight:800}
.ai-head small{display:block;font-weight:500;opacity:.9}
.ai-body{padding:18px;max-height:320px;overflow:auto;display:grid;gap:12px}
.msg{background:#f0fdfa;border:1px solid #ccfbf1;border-radius:16px;padding:13px 16px;font-size:.93rem;line-height:1.65}
.msg.me{background:#fdf2f8;border-color:#fbcfe8;justify-self:end}
.ai-chips{display:flex;flex-wrap:wrap;gap:8px;padding:0 18px 18px}
.ai-chips button{border:2px solid var(--teal2);color:var(--teal);background:#fff;font-family:inherit;font-weight:700;border-radius:999px;padding:8px 15px;cursor:pointer;transition:.25s;font-size:.88rem}
.ai-chips button:hover{background:var(--teal);color:#fff;transform:translateY(-2px)}
.calc-result{display:none;margin-top:18px;background:linear-gradient(140deg,#fef3c7,#fce7f3);border-radius:18px;padding:20px;font-weight:600;line-height:1.8}
.calc-result.show{display:block;animation:pop .45s cubic-bezier(.2,1.6,.4,1)}

/* ---------- Lightning, roses & sunflowers layer ---------- */
.hero{background:linear-gradient(135deg,#052a33 0%,var(--teal) 36%,var(--teal2) 60%,#7f1239 118%)}
.aurora{position:absolute;inset:-25% -10%;pointer-events:none;z-index:0;opacity:.5;background:
  radial-gradient(46% 34% at 18% 22%,rgba(20,184,166,.5),transparent 70%),
  radial-gradient(42% 32% at 82% 16%,rgba(245,185,66,.45),transparent 70%),
  radial-gradient(50% 38% at 68% 88%,rgba(225,29,99,.42),transparent 72%),
  radial-gradient(36% 30% at 28% 86%,rgba(244,114,182,.34),transparent 70%);
  animation:auroraMove 16s ease-in-out infinite alternate}
@keyframes auroraMove{0%{transform:translate3d(-2%,-1%,0) scale(1) rotate(0deg)}50%{transform:translate3d(2%,2%,0) scale(1.08) rotate(2deg)}100%{transform:translate3d(-1%,3%,0) scale(1.04) rotate(-2deg)}}
.sunburst{position:absolute;top:-190px;inset-inline-end:-150px;width:560px;height:560px;border-radius:50%;pointer-events:none;z-index:0;opacity:.5;
  background:repeating-conic-gradient(from 0deg,rgba(253,230,138,.30) 0deg 5deg,transparent 5deg 14deg);
  -webkit-mask-image:radial-gradient(circle,#000 0%,transparent 68%);mask-image:radial-gradient(circle,#000 0%,transparent 68%);
  animation:sunSpin 70s linear infinite}
@keyframes sunSpin{to{transform:rotate(360deg)}}
.bolt{position:absolute;z-index:1;pointer-events:none;filter:drop-shadow(0 0 14px rgba(253,230,138,.95)) drop-shadow(0 0 34px rgba(245,185,66,.65));opacity:0}
.bolt path{fill:url(#boltGrad)}
.bolt.b1{top:26px;inset-inline-end:12%;width:54px;animation:boltFlash 7s ease-in-out infinite}
.bolt.b2{top:120px;inset-inline-start:5%;width:36px;animation:boltFlash 9s ease-in-out 2.6s infinite}
.bolt.b3{bottom:70px;inset-inline-end:30%;width:28px;animation:boltFlash 11s ease-in-out 5s infinite}
@keyframes boltFlash{0%,86%,100%{opacity:0;transform:translateY(-6px) scale(.96)}88%{opacity:.95}90%{opacity:.25}92%{opacity:.85}95%{opacity:0;transform:translateY(4px) scale(1.02)}}
.hero-flash{position:absolute;inset:0;z-index:1;pointer-events:none;background:radial-gradient(70% 60% at 78% 8%,rgba(255,248,214,.85),transparent 65%);opacity:0;animation:softFlash 7s ease-in-out infinite}
@keyframes softFlash{0%,86%,100%{opacity:0}88%{opacity:.34}90%{opacity:.08}92%{opacity:.26}95%{opacity:0}}
.decor-layer{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:1}
.petal{position:absolute;top:-46px;border-radius:90% 4px 90% 4px;pointer-events:none;will-change:transform,opacity;
  background:radial-gradient(circle at 30% 30%,#fda4af 0%,#e11d48 46%,#881337 100%);
  box-shadow:inset -3px -4px 8px rgba(76,5,25,.45),0 4px 10px rgba(136,19,55,.28);animation:petalFall linear infinite}
.petal.rose-red{background:radial-gradient(circle at 30% 30%,#fb7185 0%,#be123c 48%,#67071f 100%)}
.petal.rose-soft{background:radial-gradient(circle at 30% 30%,#ffe4e6 0%,#f472b6 52%,#be185d 100%)}
@keyframes petalFall{0%{transform:translate3d(0,-46px,0) rotate(0deg);opacity:0}8%{opacity:.95}48%{transform:translate3d(var(--sway,38px),46vh,0) rotate(210deg)}100%{transform:translate3d(calc(var(--sway,38px) * -0.6),104vh,0) rotate(430deg);opacity:0}}
.sparkle{position:absolute;pointer-events:none;color:#fde68a;text-shadow:0 0 10px rgba(253,230,138,.95),0 0 22px rgba(245,185,66,.7);animation:twinkle ease-in-out infinite;line-height:1}
@keyframes twinkle{0%,100%{opacity:.12;transform:scale(.65) rotate(0deg)}50%{opacity:1;transform:scale(1.22) rotate(35deg)}}
.firefly{position:absolute;width:7px;height:7px;border-radius:50%;pointer-events:none;background:#fef9c3;
  box-shadow:0 0 12px 4px rgba(253,224,71,.75),0 0 30px 10px rgba(245,185,66,.32);animation:fireflyFloat ease-in-out infinite alternate}
@keyframes fireflyFloat{0%{transform:translate(0,0);opacity:.25}35%{opacity:1}65%{transform:translate(26px,-34px);opacity:.55}100%{transform:translate(-18px,-58px);opacity:.95}}
.flower-decor{position:absolute;z-index:1;pointer-events:none;filter:drop-shadow(0 12px 22px rgba(0,0,0,.30))}
.flower-decor.rose-hero{width:150px;bottom:-34px;inset-inline-end:2.5%;animation:flowerSway 6s ease-in-out infinite}
.flower-decor.rose-hero2{width:92px;top:34px;inset-inline-start:1.5%;animation:flowerSway 7.5s ease-in-out -2s infinite}
.flower-decor.sun-hero{width:138px;top:-30px;inset-inline-end:15%;animation:sunSway 9s ease-in-out infinite}
.flower-decor.sun-hero2{width:84px;bottom:26px;inset-inline-start:3%;animation:sunSway 8s ease-in-out -3s infinite}
@keyframes flowerSway{0%,100%{transform:rotate(-4deg) translateY(0)}50%{transform:rotate(4deg) translateY(-9px)}}
@keyframes sunSway{0%,100%{transform:rotate(-7deg)}50%{transform:rotate(9deg) scale(1.04)}}
.hero h1{text-shadow:0 2px 0 rgba(0,0,0,.35),0 6px 18px rgba(0,0,0,.28)}
.hero h1 .shine{background:linear-gradient(100deg,#f59e0b,#fde68a 28%,#fff7ed 46%,#f472b6 66%,#fde68a);background-size:220% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 4.5s linear infinite;filter:drop-shadow(0 2px 0 rgba(120,53,15,.45))}
.btn{position:relative;overflow:hidden}
.btn::after{content:"";position:absolute;top:0;bottom:0;width:46%;left:-70%;transform:skewX(-22deg);background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);transition:left .65s ease;pointer-events:none}
.btn:hover::after{left:125%}
h2.sec .grad-text{background:linear-gradient(100deg,var(--rose),#b91c1c 34%,var(--gold) 58%,var(--rose2));background-size:220% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 6s linear infinite}
.card:hover,.achieve .acard:hover{box-shadow:0 22px 48px rgba(11,85,99,.18),0 0 0 2px rgba(245,185,66,.55),0 0 28px rgba(225,29,99,.24)}
.fatima{position:relative;overflow:hidden;background:linear-gradient(145deg,#fff 55%,#fff1f2 82%,#fef3c7)}
.fatima .flower-decor.rose-fatima{width:118px;top:-26px;inset-inline-end:-18px;opacity:.95;animation:flowerSway 7s ease-in-out infinite}
.fatima .flower-decor.sun-fatima{width:96px;bottom:-24px;inset-inline-start:-14px;opacity:.95;animation:sunSway 9s ease-in-out infinite}
.mono{box-shadow:0 22px 45px rgba(225,29,99,.35),0 0 0 8px rgba(253,230,138,.55),0 0 42px rgba(245,185,66,.55)}
.flower-divider{display:flex;align-items:center;justify-content:center;gap:14px;margin:8px auto 4px;pointer-events:none}
.flower-divider::before,.flower-divider::after{content:"";height:3px;width:min(180px,28vw);border-radius:99px;background:linear-gradient(90deg,transparent,var(--rose),var(--gold),transparent)}
.flower-divider svg{width:52px;height:52px;filter:drop-shadow(0 8px 14px rgba(225,29,99,.30))}
.flower-divider .sun-mini{animation:sunSway 8s ease-in-out infinite}
.flower-divider .rose-mini{animation:flowerSway 6s ease-in-out infinite}
body.anim-paused .petal,body.anim-paused .sparkle,body.anim-paused .firefly,body.anim-paused .bolt,body.anim-paused .hero-flash,body.anim-paused .aurora{animation-play-state:paused}
@media(max-width:640px){
  .flower-decor.rose-hero{width:96px;bottom:-24px}
  .flower-decor.sun-hero{width:92px;inset-inline-end:4%}
  .flower-decor.rose-hero2{width:64px}
  .flower-decor.sun-hero2{width:60px}
  .sunburst{width:360px;height:360px;top:-140px;inset-inline-end:-120px}
  .bolt.b1{width:38px}.bolt.b2{width:26px}
  .fatima .flower-decor.rose-fatima{width:82px}
  .fatima .flower-decor.sun-fatima{width:68px}
}
@media(prefers-reduced-motion:reduce){
  .aurora,.sunburst,.bolt,.hero-flash,.petal,.sparkle,.firefly,.flower-decor,.flower-divider svg,
  .hero h1 .shine,h2.sec .grad-text,.orb,.logo .flower,.mono,.ai-fab{animation:none !important}
  .bolt,.hero-flash,.petal{display:none !important}
  .btn::after{display:none}
  html{scroll-behavior:auto}
}

/* ---------- 4K razor-sharp layer ---------- */
html{-webkit-text-size-adjust:100%}
body{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;text-rendering:optimizeLegibility;font-kerning:normal}
h1,h2,h3,h4{letter-spacing:-.01em;text-rendering:optimizeLegibility}
img{image-rendering:auto}
svg{shape-rendering:geometricPrecision;text-rendering:optimizeLegibility}
.card,.achieve .acard,.faq-item,.fatima,.book-panel,.token-card,.ai-box{border:2px solid rgba(11,85,99,.14)}
.card{box-shadow:0 10px 24px rgba(11,85,99,.14),0 2px 0 rgba(11,85,99,.08)}
.chip,.step{border-width:2px}
.bolt path{stroke:#ffffff;stroke-width:2.2;stroke-linejoin:round}
.bolt{filter:drop-shadow(0 0 6px rgba(253,230,138,1)) drop-shadow(0 0 18px rgba(245,185,66,.8))}
.sparkle{text-shadow:0 0 4px rgba(253,230,138,1),0 0 12px rgba(245,185,66,.85)}
.firefly{box-shadow:0 0 6px 2px rgba(253,224,71,.9),0 0 16px 5px rgba(245,185,66,.4)}
.petal{border:1px solid rgba(136,19,55,.55)}
.petal::after{content:"";position:absolute;inset:8% 46% 8% 46%;border-radius:99px;background:linear-gradient(180deg,rgba(255,255,255,.75),rgba(136,19,55,.55));transform:rotate(38deg)}
.flower-decor,.flower-divider svg{filter:drop-shadow(0 6px 10px rgba(0,0,0,.32))}
@media(min-resolution:2dppx){.card,.fatima,.book-panel{border-width:1.5px}}

/* ===== Award polish + Mother's Smart Tools (2026-12-24) ===== */
.eyebrow{display:inline-block;letter-spacing:.22em;text-transform:uppercase;font-size:.72rem;font-weight:800;color:var(--rose);background:#fff;border:2px solid #fbcfe8;padding:7px 16px;border-radius:999px;margin-bottom:16px;box-shadow:0 8px 20px rgba(225,29,99,.12)}
.center{text-align:center}
.trust-strip{background:linear-gradient(90deg,#07333d,var(--teal) 40%,#9d174d);color:#fff;overflow:hidden;padding:14px 0;border-top:3px solid var(--gold);border-bottom:3px solid var(--gold)}
.trust-track{display:flex;gap:44px;width:max-content;animation:marquee 34s linear infinite;font-weight:700;white-space:nowrap}
.trust-track span{display:inline-flex;gap:10px;align-items:center}
@keyframes marquee{to{transform:translateX(-50%)}}
body.ur .trust-track{animation-direction:reverse}
.journey{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:20px;margin-top:8px}
.jstep{background:#fff;border:2px solid rgba(11,85,99,.14);border-radius:26px;padding:28px 24px;position:relative;box-shadow:0 14px 34px rgba(11,85,99,.10);transition:.3s}
.jstep:hover{transform:translateY(-7px);border-color:var(--gold);box-shadow:0 24px 44px rgba(225,29,99,.16)}
.jstep .n{position:absolute;top:-16px;inset-inline-start:22px;width:38px;height:38px;border-radius:50%;background:var(--grad2);color:#fff;font-weight:900;display:grid;place-items:center;border:3px solid #fff;box-shadow:0 8px 18px rgba(225,29,99,.35)}
.jstep .ico{font-size:2.1rem;margin:8px 0 10px}
.jstep p{color:var(--muted);font-size:.94rem}
.tools-sec{background:radial-gradient(700px 360px at 90% 0%,#fde68a66,transparent 60%),radial-gradient(700px 420px at 0% 100%,#fbcfe866,transparent 60%),linear-gradient(180deg,#fff8f5,#fff1f2 55%,#ecfdf5)}
.tool-filters{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin:6px 0 30px}
.tool-filters button{border:2px solid var(--teal2);background:#fff;color:var(--teal);font-family:inherit;font-weight:800;padding:11px 22px;border-radius:999px;cursor:pointer;min-height:48px;transition:.25s}
.tool-filters button:hover{transform:translateY(-2px)}
.tool-filters button.on{background:var(--grad);color:#fff;border-color:transparent;box-shadow:0 12px 26px rgba(11,85,99,.28)}
.tools-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:22px}
.tool{background:#fff;border:2px solid rgba(11,85,99,.14);border-radius:28px;padding:28px;box-shadow:0 16px 38px rgba(11,85,99,.10);transition:.3s;position:relative;overflow:hidden}
.tool::before{content:"";position:absolute;inset:0 0 auto;height:7px;background:linear-gradient(90deg,var(--teal3),var(--rose),var(--gold))}
.tool:hover{transform:translateY(-6px);border-color:var(--gold);box-shadow:0 26px 50px rgba(225,29,99,.16)}
.tool.hide{display:none}
.tool .ico{width:62px;height:62px;border-radius:20px;display:grid;place-items:center;font-size:1.9rem;background:linear-gradient(140deg,#ecfdf5,#fce7f3);border:2px solid #fbcfe8;margin-bottom:14px}
.tool h3{font-size:1.18rem;margin-bottom:6px}
.tool p{color:var(--muted);font-size:.93rem;margin-bottom:14px}
.tool .field{margin-bottom:12px}
.tool label{display:block;font-weight:700;font-size:.86rem;margin-bottom:6px;color:var(--teal)}
.tool input,.tool select{width:100%;padding:13px 15px;border:2px solid #d7e8e4;border-radius:14px;font-family:inherit;font-size:1rem;background:#fff;color:var(--ink);min-height:50px}
.tool input:focus,.tool select:focus{outline:3px solid #fde68a;border-color:var(--rose)}
.tool .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:420px){.tool .row2{grid-template-columns:1fr}}
.tool .go-btn{width:100%;justify-content:center;margin-top:4px}
.tresult{display:none;margin-top:16px;background:linear-gradient(140deg,#fef3c7,#fce7f3);border:2px solid #fcd34d;border-radius:18px;padding:18px;font-weight:600;line-height:1.85;font-size:.95rem}
.tresult.show{display:block;animation:pop .45s cubic-bezier(.2,1.6,.4,1)}
.tresult b{color:#9d174d}
.disc{font-size:.8rem;color:var(--muted);margin-top:12px;line-height:1.6}
.pbar{height:16px;background:#fff;border:2px solid #f9a8d4;border-radius:999px;overflow:hidden;margin:10px 0}
.pbar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--teal3),var(--rose),var(--gold));border-radius:999px;transition:width .9s cubic-bezier(.2,1.2,.4,1)}
input[type=range]{accent-color:var(--rose);padding:0!important;border:0!important;min-height:44px}
.big-tap{width:100%;min-height:74px;border:0;border-radius:22px;background:var(--grad2);color:#fff;font-family:inherit;font-size:1.15rem;font-weight:900;cursor:pointer;box-shadow:0 16px 32px rgba(225,29,99,.32);transition:.18s}
.big-tap:active{transform:scale(.97)}
.big-tap:disabled{opacity:.55}
.kick-num{font-size:3rem;font-weight:900;text-align:center;color:var(--rose);line-height:1.15}
.check-list{display:grid;gap:9px;margin-top:6px}
.check-list label{display:flex;gap:11px;align-items:center;background:#fff8f5;border:2px solid #fde8ef;border-radius:14px;padding:11px 14px;cursor:pointer;font-weight:600;color:var(--ink);margin:0}
.check-list input{width:22px;height:22px;min-height:22px;accent-color:var(--rose)}
.symptom-chips{display:flex;flex-wrap:wrap;gap:9px;margin-bottom:6px}
.symptom-chips button{border:2px solid #f9a8d4;background:#fff;color:#9d174d;font-family:inherit;font-weight:700;border-radius:999px;padding:10px 16px;cursor:pointer;min-height:46px;transition:.2s}
.symptom-chips button:hover,.symptom-chips button.on{background:var(--rose);color:#fff;transform:translateY(-2px)}
.symptom-chips button.red{border-color:#dc2626;color:#b91c1c}
.symptom-chips button.red:hover{background:#dc2626;color:#fff}
.mini-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
.mini-actions a{flex:1;text-align:center;padding:13px 10px;border-radius:999px;font-weight:800;min-height:50px}
@media(prefers-reduced-motion:reduce){.trust-track{animation:none}.tool,.jstep{transition:none}}

</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <linearGradient id="boltGrad" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#fffbeb"/><stop offset=".55" stop-color="#fde68a"/><stop offset="1" stop-color="#f59e0b"/>
    </linearGradient>
    <radialGradient id="roseOuter" cx="42%" cy="38%" r="72%">
      <stop offset="0" stop-color="#fb7185"/><stop offset=".55" stop-color="#e11d48"/><stop offset="1" stop-color="#881337"/>
    </radialGradient>
    <radialGradient id="roseInner" cx="45%" cy="40%" r="70%">
      <stop offset="0" stop-color="#fecdd3"/><stop offset=".5" stop-color="#f43f5e"/><stop offset="1" stop-color="#9f1239"/>
    </radialGradient>
    <linearGradient id="leafGrad" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#34d399"/><stop offset="1" stop-color="#065f46"/>
    </linearGradient>
    <radialGradient id="sunPetal" cx="50%" cy="88%" r="90%">
      <stop offset="0" stop-color="#f59e0b"/><stop offset=".62" stop-color="#fbbf24"/><stop offset="1" stop-color="#fde68a"/>
    </radialGradient>
    <radialGradient id="sunCentre" cx="42%" cy="38%" r="75%">
      <stop offset="0" stop-color="#92400e"/><stop offset=".65" stop-color="#78350f"/><stop offset="1" stop-color="#451a03"/>
    </radialGradient>
    <symbol id="roseBloom" viewBox="0 0 120 120">
      <path d="M24 88 C8 78 6 58 14 46 C28 50 40 62 42 78 C36 88 30 92 24 88Z" fill="url(#leafGrad)"/>
      <path d="M96 88 C112 78 114 58 106 46 C92 50 80 62 78 78 C84 88 90 92 96 88Z" fill="url(#leafGrad)"/>
      <path d="M60 108 C58 92 58 82 60 70" stroke="#065f46" stroke-width="5" stroke-linecap="round" fill="none"/>
      <g fill="url(#roseOuter)">
        <ellipse cx="60" cy="30" rx="21" ry="25"/>
        <ellipse cx="34" cy="48" rx="22" ry="20" transform="rotate(-38 34 48)"/>
        <ellipse cx="86" cy="48" rx="22" ry="20" transform="rotate(38 86 48)"/>
        <ellipse cx="42" cy="72" rx="21" ry="18" transform="rotate(24 42 72)"/>
        <ellipse cx="78" cy="72" rx="21" ry="18" transform="rotate(-24 78 72)"/>
      </g>
      <g fill="url(#roseInner)">
        <ellipse cx="60" cy="42" rx="16" ry="18"/>
        <ellipse cx="45" cy="58" rx="15" ry="14" transform="rotate(-30 45 58)"/>
        <ellipse cx="75" cy="58" rx="15" ry="14" transform="rotate(30 75 58)"/>
        <circle cx="60" cy="58" r="14"/>
      </g>
      <path d="M49 58 C49 49 58 44 65 48 C73 52 72 63 64 66 C57 69 51 64 53 57 C55 51 62 50 65 54" fill="none" stroke="#881337" stroke-width="3.4" stroke-linecap="round"/>
      <g fill="none" stroke="#881337" stroke-width="1.6" opacity=".55" stroke-linecap="round"><path d="M60 14 C58 26 58 36 60 46"/><path d="M26 40 C36 46 44 52 50 60"/><path d="M94 40 C84 46 76 52 70 60"/><path d="M34 80 C42 74 50 70 58 68"/><path d="M86 80 C78 74 70 70 62 68"/></g>
      <path d="M38 36 C46 27 56 24 65 27" fill="none" stroke="#fecdd3" stroke-width="3" stroke-linecap="round" opacity=".8"/>
    </symbol>
    <symbol id="sunflowerBloom" viewBox="0 0 120 120">
      <g fill="url(#sunPetal)">
        <ellipse cx="60" cy="22" rx="10" ry="24"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(30 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(60 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(90 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(120 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(150 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(180 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(210 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(240 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(270 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(300 60 60)"/>
        <ellipse cx="60" cy="22" rx="10" ry="24" transform="rotate(330 60 60)"/>
      </g>
      <circle cx="60" cy="60" r="25" fill="url(#sunCentre)"/>
      <g fill="#fbbf24" opacity=".85">
        <circle cx="49" cy="51" r="2.4"/><circle cx="60" cy="47" r="2.4"/><circle cx="71" cy="51" r="2.4"/>
        <circle cx="46" cy="62" r="2.4"/><circle cx="57" cy="59" r="2.4"/><circle cx="68" cy="62" r="2.4"/>
        <circle cx="52" cy="72" r="2.4"/><circle cx="64" cy="72" r="2.4"/><circle cx="54" cy="53" r="1.7"/><circle cx="66" cy="54" r="1.7"/><circle cx="51" cy="66" r="1.7"/><circle cx="63" cy="66" r="1.7"/><circle cx="74" cy="70" r="1.7"/><circle cx="46" cy="54" r="1.7"/>
      </g>
      <circle cx="60" cy="60" r="25" fill="none" stroke="#f59e0b" stroke-width="2.5" opacity=".65"/>
    </symbol>
  </defs>
</svg>

<header>
  <div class="wrap nav">
    <a class="logo" href="#top"><span class="flower">🌸</span><span><span data-en="Noor Clinic &amp; Maternity" data-ur="نور کلینک و میٹرنٹی سینٹر">Noor Clinic &amp; Maternity</span><small data-en="BANI GALA • G-11 MARKAZ • ISLAMABAD" data-ur="بنی گالہ • جی الیون مرکز • اسلام آباد">BANI GALA • G-11 MARKAZ • ISLAMABAD</small></span></a>
    <nav class="links">
      <a href="#services" data-en="Services" data-ur="خدمات">Services</a>
      <a href="#book" data-en="Book" data-ur="بکنگ">Book</a>
      <a href="#doctors" data-en="Doctors" data-ur="ڈاکٹرز">Doctors</a>
      <a href="#lab" data-en="Lab &amp; Pharmacy" data-ur="لیب اور فارمیسی">Lab &amp; Pharmacy</a>
      <a href="#tools" data-en="Smart Tools" data-ur="سمارٹ ٹولز">Smart Tools</a>
    </nav>
    <button class="lang-btn" id="langBtn" type="button">اردو</button>
  </div>
</header>

<div class="hero" id="top">
  <div class="aurora" aria-hidden="true"></div>
  <div class="sunburst" aria-hidden="true"></div>
  <div class="hero-flash" aria-hidden="true"></div>
  <svg class="bolt b1" viewBox="0 0 60 120" aria-hidden="true"><path d="M38 2 L10 66 L28 66 L18 118 L52 46 L33 46 Z"/></svg>
  <svg class="bolt b2" viewBox="0 0 60 120" aria-hidden="true"><path d="M38 2 L10 66 L28 66 L18 118 L52 46 L33 46 Z"/></svg>
  <svg class="bolt b3" viewBox="0 0 60 120" aria-hidden="true"><path d="M38 2 L10 66 L28 66 L18 118 L52 46 L33 46 Z"/></svg>
  <svg class="flower-decor sun-hero" viewBox="0 0 120 120" aria-hidden="true"><use href="#sunflowerBloom"/></svg>
  <svg class="flower-decor rose-hero2" viewBox="0 0 120 120" aria-hidden="true"><use href="#roseBloom"/></svg>
  <svg class="flower-decor rose-hero" viewBox="0 0 120 120" aria-hidden="true"><use href="#roseBloom"/></svg>
  <svg class="flower-decor sun-hero2" viewBox="0 0 120 120" aria-hidden="true"><use href="#sunflowerBloom"/></svg>
  <div class="decor-layer" id="heroDecor" aria-hidden="true"></div>
  <div class="orb a"></div><div class="orb b"></div><div class="orb c"></div>
  <div class="wrap">
    <span class="badge"><span class="dot"></span><span data-en="Bani Gala • G-11 Markaz, Islamabad" data-ur="بنی گالہ • جی الیون مرکز، اسلام آباد">Bani Gala • G-11 Markaz, Islamabad</span></span>
    <h1><span data-en="Gentle, trusted care for" data-ur="ماں اور بچے کی">Gentle, trusted care for</span> <span class="shine" data-en="mother &amp; baby" data-ur="نرم اور قابلِ اعتماد دیکھ بھال">mother &amp; baby</span></h1>
    <p class="lead" data-en="Two locations, one caring team. Maternity and women's health, 24/7 emergency, digital lab and Mustafa Pharmacy — book your token in seconds and confirm on WhatsApp." data-ur="دو مقامات، ایک ہی خیال رکھنے والی ٹیم۔ میٹرنٹی اور خواتین کی صحت، چوبیس گھنٹے ایمرجنسی، ڈیجیٹل لیب اور مصطفیٰ فارمیسی — چند سیکنڈ میں ٹوکن لیں اور واٹس ایپ پر تصدیق کریں۔">Two locations, one caring team. Maternity and women's health, 24/7 emergency, digital lab and Mustafa Pharmacy — book your token in seconds and confirm on WhatsApp.</p>
    <div class="cta-row">
      <a class="btn btn-gold" href="#book">🎟️ <span data-en="Book my token" data-ur="میرا ٹوکن بک کریں">Book my token</span></a>
      <a class="btn btn-wa" href="https://wa.me/923335371687" target="_blank" rel="noopener">💬 WhatsApp</a>
      <a class="btn btn-ghost" href="tel:+92512362908">🚑 <span data-en="Emergency" data-ur="ایمرجنسی">Emergency</span> 051 2362908</a>
    </div>
    <svg class="ecg" viewBox="0 0 900 70" width="100%" height="56" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0,35 L120,35 L150,35 L168,12 L190,58 L208,35 L320,35 L350,35 L368,8 L392,62 L410,35 L540,35 L570,35 L588,14 L610,56 L628,35 L760,35 L790,35 L808,10 L830,60 L848,35 L900,35" fill="none" stroke="#fde68a" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <div class="stats">
      <div class="stat"><div class="num" data-count="2">0</div><div class="lbl" data-en="Locations in Islamabad" data-ur="اسلام آباد میں مقامات">Locations in Islamabad</div></div>
      <div class="stat"><div class="num">24/7</div><div class="lbl" data-en="Emergency care" data-ur="ایمرجنسی سہولت">Emergency care</div></div>
      <div class="stat"><div class="num" data-count="4">0</div><div class="lbl" data-en="Core services" data-ur="بنیادی خدمات">Core services</div></div>
      <div class="stat"><div class="num">1-tap</div><div class="lbl" data-en="WhatsApp booking" data-ur="واٹس ایپ بکنگ">WhatsApp booking</div></div>
    </div>
  </div>
</div>


<div class="trust-strip" aria-hidden="true"><div class="trust-track" id="trustTrack">
  <span>🌸 Bani Gala + G-11 Markaz</span><span>🚑 24/7 Emergency 051 2362908</span><span>🤰 Maternity &amp; women's health</span><span>🧪 Digital lab reports</span><span>💊 Mustafa Pharmacy G-11</span><span>🎟️ Smart token booking</span><span>💬 WhatsApp 0333 5371687</span><span>👩‍⚕️ Led by Dr. Fatima, Director (Administration) NIRM</span>
</div></div>

<section id="journey" style="padding-bottom:20px">
  <div class="wrap">
    <div class="center reveal"><span class="eyebrow" data-en="What happens next" data-ur="آگے کیا ہوگا">What happens next</span></div>
    <h2 class="sec reveal"><span data-en="Your visit," data-ur="آپ کی ملاقات،">Your visit,</span> <span class="grad-text" data-en="step by step" data-ur="قدم بہ قدم">step by step</span></h2>
    <p class="sub reveal" data-en="No confusion, no long waiting in the dark. Here is exactly how care flows at Noor Clinic." data-ur="کوئی الجھن نہیں، اندھیرے میں لمبا انتظار نہیں۔ نور کلینک میں دیکھ بھال کا طریقہ یہ ہے۔">No confusion, no long waiting in the dark. Here is exactly how care flows at Noor Clinic.</p>
    <div class="journey">
      <div class="jstep reveal"><span class="n">1</span><div class="ico">💬</div><h3 data-en="Reach out" data-ur="رابطہ کریں">Reach out</h3><p data-en="Book your token here in seconds, or message us on WhatsApp. Choose Bani Gala or G-11 — whichever is nearer." data-ur="یہاں چند سیکنڈ میں ٹوکن بک کریں یا واٹس ایپ پر پیغام بھیجیں۔ بنی گالہ یا جی الیون — جو قریب ہو منتخب کریں۔">Book your token here in seconds, or message us on WhatsApp. Choose Bani Gala or G-11 — whichever is nearer.</p></div>
      <div class="jstep reveal"><span class="n">2</span><div class="ico">👜</div><h3 data-en="Prepare calmly" data-ur="سکون سے تیاری">Prepare calmly</h3><p data-en="Use the Mother's Smart Tools below — due date, hospital bag, reminders — and bring your previous reports if you have them." data-ur="نیچے ماں کے سمارٹ ٹولز استعمال کریں — متوقع تاریخ، ہسپتال بیگ، یاد دہانی — اور پچھلی رپورٹس ہوں تو ساتھ لائیں۔">Use the Mother's Smart Tools below — due date, hospital bag, reminders — and bring your previous reports if you have them.</p></div>
      <div class="jstep reveal"><span class="n">3</span><div class="ico">🌸</div><h3 data-en="Visit &amp; be heard" data-ur="آئیں اور سنی جائیں">Visit &amp; be heard</h3><p data-en="Show your token, watch the live queue, and meet the team. Every mother is listened to with respect and clear guidance." data-ur="اپنا ٹوکن دکھائیں، لائیو قطار دیکھیں اور ٹیم سے ملیں۔ ہر ماں کی بات عزت اور واضح رہنمائی کے ساتھ سنی جاتی ہے۔">Show your token, watch the live queue, and meet the team. Every mother is listened to with respect and clear guidance.</p></div>
      <div class="jstep reveal"><span class="n">4</span><div class="ico">🏡</div><h3 data-en="Aftercare at home" data-ur="گھر پر دیکھ بھال">Aftercare at home</h3><p data-en="Digital lab reports, pharmacy refills on WhatsApp and visit reminders keep your care going after you go home." data-ur="ڈیجیٹل لیب رپورٹس، واٹس ایپ پر فارمیسی ریفل اور ملاقات کی یاد دہانی گھر جانے کے بعد بھی دیکھ بھال جاری رکھتی ہے۔">Digital lab reports, pharmacy refills on WhatsApp and visit reminders keep your care going after you go home.</p></div>
    </div>
  </div>
</section>

<section id="services">
  <div class="wrap">
    <div class="flower-divider" aria-hidden="true"><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg><svg class="sun-mini" viewBox="0 0 120 120"><use href="#sunflowerBloom"/></svg><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg></div>
    <h2 class="sec reveal"><span data-en="Our" data-ur="ہماری">Our</span> <span class="grad-text" data-en="services" data-ur="خدمات">services</span></h2>
    <p class="sub reveal" data-en="Choose your nearest location — services and booking update together." data-ur="اپنا قریبی مقام منتخب کریں — خدمات اور بکنگ ساتھ ساتھ اپڈیٹ ہوں گی۔">Choose your nearest location — services and booking update together.</p>
    <div class="switcher reveal" role="tablist">
      <button type="button" class="loc-switch active" data-loc="Bani Gala">🌿 <span data-en="Bani Gala" data-ur="بنی گالہ">Bani Gala</span></button>
      <button type="button" class="loc-switch" data-loc="G-11 Markaz">🏙️ <span data-en="G-11 Markaz" data-ur="جی الیون مرکز">G-11 Markaz</span></button>
    </div>
    <p class="addr-line reveal" id="addrLine">📍 Noor Maternity Centre, Bani Gala, Islamabad</p>
    <div class="grid c4">
      <div class="card reveal">
        <div class="icon">🤰</div>
        <h3 data-en="Maternity &amp; women's health" data-ur="میٹرنٹی اور خواتین کی صحت">Maternity &amp; women's health</h3>
        <p data-en="Antenatal checkups, delivery care and gynaecology consultation with a caring, experienced team." data-ur="حمل کے معائنے، ڈیلیوری کی دیکھ بھال اور گائنی مشورہ، خیال رکھنے والی تجربہ کار ٹیم کے ساتھ۔">Antenatal checkups, delivery care and gynaecology consultation with a caring, experienced team.</p>
        <span class="tag" data-en="Confirm timings by phone" data-ur="اوقات فون پر تصدیق کریں">Confirm timings by phone</span>
      </div>
      <div class="card reveal">
        <div class="icon">🚑</div>
        <h3 data-en="24/7 Emergency" data-ur="چوبیس گھنٹے ایمرجنسی">24/7 Emergency</h3>
        <p data-en="Day or night, emergency help is one call away. Save our number in your phone today." data-ur="دن ہو یا رات، ایمرجنسی مدد ایک کال کی دوری پر ہے۔ آج ہی ہمارا نمبر محفوظ کریں۔">Day or night, emergency help is one call away. Save our number in your phone today.</p>
        <a class="go" href="tel:+92512362908">📞 051 2362908</a>
      </div>
      <div class="card reveal">
        <div class="icon">🔬</div>
        <h3 data-en="Digital Lab" data-ur="ڈیجیٹل لیب">Digital Lab</h3>
        <p data-en="Accurate tests with digital reports. Request a home sample collection on WhatsApp." data-ur="درست ٹیسٹ، ڈیجیٹل رپورٹ کے ساتھ۔ گھر سے سیمپل کے لیے واٹس ایپ پر درخواست کریں۔">Accurate tests with digital reports. Request a home sample collection on WhatsApp.</p>
        <span class="tag teal" data-en="Digital reports" data-ur="ڈیجیٹل رپورٹس">Digital reports</span>
      </div>
      <div class="card reveal">
        <div class="icon">💊</div>
        <h3 data-en="Mustafa Pharmacy" data-ur="مصطفیٰ فارمیسی">Mustafa Pharmacy</h3>
        <p data-en="At G-11 Markaz. Send your prescription on WhatsApp and collect your medicines easily." data-ur="جی الیون مرکز میں۔ اپنا نسخہ واٹس ایپ پر بھیجیں اور ادویات آسانی سے حاصل کریں۔">At G-11 Markaz. Send your prescription on WhatsApp and collect your medicines easily.</p>
        <span class="tag rose">G-11 Markaz</span>
      </div>
    </div>
  </div>
</section>

<section id="book" style="padding-top:10px">
  <div class="wrap">
    <div class="book-panel reveal">
      <h2 class="sec" style="color:#fff"><span data-en="Smart booking —" data-ur="سمارٹ بکنگ —">Smart booking —</span> <span class="grad-text" data-en="token in seconds" data-ur="ٹوکن چند سیکنڈ میں">token in seconds</span></h2>
      <div class="steps">
        <span class="step"><b>1</b><span data-en="Location" data-ur="مقام">Location</span></span>
        <span class="step"><b>2</b><span data-en="Service" data-ur="خدمت">Service</span></span>
        <span class="step"><b>3</b><span data-en="Time" data-ur="وقت">Time</span></span>
        <span class="step"><b>4</b><span data-en="Token" data-ur="ٹوکن">Token</span></span>
      </div>
      <div class="book-grid">
        <div>
          <div class="field">
            <label data-en="1 · Choose location" data-ur="۱ · مقام منتخب کریں">1 · Choose location</label>
            <div class="chips" id="locChips">
              <button type="button" class="chip active" data-val="Bani Gala">🌿 <span data-en="Bani Gala" data-ur="بنی گالہ">Bani Gala</span></button>
              <button type="button" class="chip" data-val="G-11 Markaz">🏙️ <span data-en="G-11 Markaz" data-ur="جی الیون مرکز">G-11 Markaz</span></button>
            </div>
          </div>
          <div class="field">
            <label data-en="2 · Choose service" data-ur="۲ · خدمت منتخب کریں">2 · Choose service</label>
            <div class="chips" id="svcChips">
              <button type="button" class="chip active" data-val="Maternity / Antenatal" data-en="🤰 Maternity / Antenatal" data-ur="🤰 میٹرنٹی / حمل معائنہ">🤰 Maternity / Antenatal</button>
              <button type="button" class="chip" data-val="Gynaecology consultation" data-en="🌸 Gynaecology consultation" data-ur="🌸 گائنی مشورہ">🌸 Gynaecology consultation</button>
              <button type="button" class="chip" data-val="General consultation" data-en="🩺 General consultation" data-ur="🩺 عمومی مشورہ">🩺 General consultation</button>
              <button type="button" class="chip" data-val="Lab test" data-en="🔬 Lab test" data-ur="🔬 لیب ٹیسٹ">🔬 Lab test</button>
              <button type="button" class="chip" data-val="Pharmacy" data-en="💊 Pharmacy" data-ur="💊 فارمیسی">💊 Pharmacy</button>
            </div>
          </div>
          <div class="two">
            <div class="field"><label for="bkDate" data-en="3 · Date" data-ur="۳ · تاریخ">3 · Date</label><input type="date" id="bkDate"></div>
            <div class="field"><label for="bkTime" data-en="Preferred time" data-ur="پسندیدہ وقت">Preferred time</label>
              <select id="bkTime">
                <option>10:00 AM</option><option>11:00 AM</option><option>12:00 PM</option>
                <option>2:00 PM</option><option>4:00 PM</option><option>6:00 PM</option>
                <option>7:00 PM</option><option>8:00 PM</option>
              </select>
            </div>
          </div>
          <div class="two">
            <div class="field"><label for="bkName" data-en="Your name" data-ur="آپ کا نام">Your name</label><input type="text" id="bkName" placeholder="e.g. Fatima Bibi" autocomplete="name"></div>
            <div class="field"><label for="bkPhone" data-en="Mobile number" data-ur="موبائل نمبر">Mobile number</label><input type="tel" id="bkPhone" placeholder="03xx xxxxxxx" autocomplete="tel"></div>
          </div>
          <button type="button" class="btn btn-gold" id="tokenBtn" style="width:100%;justify-content:center;font-size:1.08rem">🎟️ <span data-en="Get my token" data-ur="میرا ٹوکن حاصل کریں">Get my token</span></button>
          <div class="token-card" id="tokenCard">
            <div data-en="Your token number" data-ur="آپ کا ٹوکن نمبر" style="font-weight:700;color:var(--muted)">Your token number</div>
            <div class="token-no" id="tokenNo">NC-000</div>
            <p id="tokenDetail"></p>
            <a class="btn btn-wa" id="tokenWa" href="https://wa.me/923335371687" target="_blank" rel="noopener">💬 <span data-en="Confirm on WhatsApp" data-ur="واٹس ایپ پر تصدیق کریں">Confirm on WhatsApp</span></a>
          </div>
          <p class="note" data-en="Your token is a booking request — final confirmation is given by the clinic on WhatsApp or phone." data-ur="آپ کا ٹوکن بکنگ کی درخواست ہے — حتمی تصدیق کلینک واٹس ایپ یا فون پر دے گا۔">Your token is a booking request — final confirmation is given by the clinic on WhatsApp or phone.</p>
        </div>
        <div class="queue">
          <div class="qbox"><div class="big" id="nowServing">NC-104</div><div class="cap" data-en="Now serving (live queue)" data-ur="ابھی نمبر چل رہا ہے">Now serving (live queue)</div></div>
          <div class="qbox"><div class="big" id="waitEst">~15 min</div><div class="cap" data-en="Estimated waiting time" data-ur="متوقع انتظار کا وقت">Estimated waiting time</div></div>
          <div class="qbox"><div class="big">24/7 🚑</div><div class="cap"><span data-en="Emergency — call" data-ur="ایمرجنسی — کال کریں">Emergency — call</span> <a href="tel:+92512362908" style="color:#fde68a;font-weight:800">051 2362908</a></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="doctors" style="padding-top:10px">
  <div class="wrap">
    <div class="flower-divider" aria-hidden="true"><svg class="sun-mini" viewBox="0 0 120 120"><use href="#sunflowerBloom"/></svg><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg><svg class="sun-mini" viewBox="0 0 120 120"><use href="#sunflowerBloom"/></svg></div>
    <h2 class="sec reveal"><span data-en="Meet" data-ur="ملاقات کریں">Meet</span> <span class="grad-text" data-en="Dr. Fatima" data-ur="ڈاکٹر فاطمہ سے">Dr. Fatima</span></h2>
    <p class="sub reveal" data-en="The heart behind Noor Clinic &amp; Maternity Centre." data-ur="نور کلینک و میٹرنٹی سینٹر کے پیچھے دل کی دھڑکن۔">The heart behind Noor Clinic &amp; Maternity Centre.</p>
    <div class="fatima reveal">
      <svg class="flower-decor rose-fatima" viewBox="0 0 120 120" aria-hidden="true"><use href="#roseBloom"/></svg>
      <svg class="flower-decor sun-fatima" viewBox="0 0 120 120" aria-hidden="true"><use href="#sunflowerBloom"/></svg>
      <div class="mono">FM</div>
      <div>
        <h3>Dr. Fatima Mashal</h3>
        <div class="role" data-en="Director (Administration), NIRM Islamabad · Chief Administrator, Noor Clinic" data-ur="ڈائریکٹر (ایڈمنسٹریشن)، این آئی آر ایم اسلام آباد · چیف ایڈمنسٹریٹر، نور کلینک">Director (Administration), NIRM Islamabad · Chief Administrator, Noor Clinic</div>
        <p data-en="Dr. Fatima is not an ordinary lady doctor — she is a senior officer and administrator at NIRM, the National Institute of Rehabilitation Medicine, G-8/2 Islamabad, Pakistan's federal tertiary rehabilitation institute under the Ministry of National Health Services, and the guiding heart of Noor Clinic at Bani Gala and G-11." data-ur="ڈاکٹر فاطمہ کوئی عام لیڈی ڈاکٹر نہیں — وہ این آئی آر ایم، نیشنل انسٹی ٹیوٹ آف ری ہیبلیٹیشن میڈیسن، جی-8/2 اسلام آباد میں سینئر افسر اور ایڈمنسٹریٹر ہیں، جو وزارتِ قومی صحت کے تحت پاکستان کا وفاقی بحالی کا ادارہ ہے، اور بنی گالہ و جی الیون میں نور کلینک کی رہنما روح ہیں۔">Dr. Fatima is not an ordinary lady doctor — she is a senior officer and administrator at NIRM, the National Institute of Rehabilitation Medicine, G-8/2 Islamabad, Pakistan's federal tertiary rehabilitation institute under the Ministry of National Health Services, and the guiding heart of Noor Clinic at Bani Gala and G-11.</p>
        <p style="margin-top:12px" data-en="“Every mother who walks through our door deserves respect, clear guidance and safe, gentle care — at Bani Gala and at G-11 Markaz alike. That is the promise of Noor Clinic.”" data-ur="”ہر ماں جو ہمارے دروازے سے آئے، عزت، واضح رہنمائی اور محفوظ، نرم دیکھ بھال کی حقدار ہے — بنی گالہ میں بھی اور جی الیون مرکز میں بھی۔ یہی نور کلینک کا وعدہ ہے۔“">“Every mother who walks through our door deserves respect, clear guidance and safe, gentle care — at Bani Gala and at G-11 Markaz alike. That is the promise of Noor Clinic.”</p>
        <div class="tribute" data-en="🌸 A lifetime of service — countless patients and families have found hope, recovery and new life through her care and leadership." data-ur="🌸 خدمت بھری زندگی — بے شمار مریضوں اور خاندانوں کو ان کی دیکھ بھال اور قیادت سے امید، صحت یابی اور نئی زندگی ملی۔">🌸 A lifetime of service — countless patients and families have found hope, recovery and new life through her care and leadership.</div>
        <p style="margin-top:12px"><span class="tag" data-en="Please confirm sitting days &amp; timings by phone" data-ur="براہ کرم بیٹھنے کے دن اور اوقات فون پر تصدیق کریں">Please confirm sitting days &amp; timings by phone</span></p>
        <div class="cta-row" style="margin-top:22px">
          <a class="btn btn-rose" href="#book">🎟️ <span data-en="Book a visit" data-ur="ملاقات بک کریں">Book a visit</span></a>
          <a class="btn btn-wa" href="https://wa.me/923335371687?text=Assalamualaikum%2C%20I%20want%20to%20book%20a%20visit%20at%20Noor%20Clinic." target="_blank" rel="noopener">💬 WhatsApp</a>
        </div>
      </div>
    </div>

    <h3 class="reveal" style="margin:44px 0 6px;font-size:1.5rem;font-weight:800;text-align:center">🏆 <span data-en="Her leadership &amp; achievements" data-ur="ان کی قیادت اور کامیابیاں">Her leadership &amp; achievements</span></h3>
    <p class="sub reveal" data-en="A well-experienced doctor and administrator, honoured for service at national level." data-ur="ایک تجربہ کار ڈاکٹر اور ایڈمنسٹریٹر، قومی سطح پر خدمات کے لیے معزز۔">A well-experienced doctor and administrator, honoured for service at national level.</p>
    <div class="achieve">
      <div class="acard reveal"><div class="aico">🏛️</div><h4 data-en="Director (Administration), NIRM" data-ur="ڈائریکٹر (ایڈمنسٹریشن)، این آئی آر ایم">Director (Administration), NIRM</h4><p data-en="Senior leadership of a national institute serving around 160,000 outpatients in 10 months (institute scale)." data-ur="قومی ادارے کی سینئر قیادت، جہاں 10 ماہ میں تقریباً 160,000 بیرونی مریض آئے (ادارے کا پیمانہ)۔">Senior leadership of a national institute serving around 160,000 outpatients in 10 months (institute scale).</p></div>
      <div class="acard reveal"><div class="aico">🛡️</div><h4 data-en="Patient-safety leadership" data-ur="مریض کی حفاظت کی قیادت">Patient-safety leadership</h4><p data-en="Part of the leadership reviewing surgical services to improve coordination, patient safety and quality of care." data-ur="جراحی خدمات کا جائزہ لینے والی قیادت کا حصہ، تاکہ ہم آہنگی، مریض کی حفاظت اور دیکھ بھال کا معیار بہتر ہو۔">Part of the leadership reviewing surgical services to improve coordination, patient safety and quality of care.</p></div>
      <div class="acard reveal"><div class="aico">💊</div><h4 data-en="Pharmacovigilance champion" data-ur="ادویات کی حفاظت کی علمبردار">Pharmacovigilance champion</h4><p data-en="Presented staff training on adverse drug reaction reporting — “patient safety always comes first.”" data-ur="ادویات کے مضر اثرات کی رپورٹنگ پر عملے کی تربیت پیش کی — ”مریض کی حفاظت ہمیشہ سب سے پہلے۔“">Presented staff training on adverse drug reaction reporting — “patient safety always comes first.”</p></div>
      <div class="acard reveal"><div class="aico">🎤</div><h4 data-en="National voice for rehabilitation" data-ur="بحالی کے لیے قومی آواز">National voice for rehabilitation</h4><p data-en="Speaker at the ICRC STEP-PAK national consultation on equitable physical rehabilitation in Pakistan." data-ur="پاکستان میں منصفانہ جسمانی بحالی پر آئی سی آر سی اسٹیپ-پاک قومی مشاورت میں مقرر۔">Speaker at the ICRC STEP-PAK national consultation on equitable physical rehabilitation in Pakistan.</p></div>
      <div class="acard reveal"><div class="aico">🌟</div><h4 data-en="Staff development &amp; safety" data-ur="عملے کی ترقی اور حفاظت">Staff development &amp; safety</h4><p data-en="Opened firefighting and fire-prevention training, honoured physiotherapists on World Physiotherapy Day, and is advancing physiotherapy recognition and house-job plans." data-ur="آگ بجھانے اور آگ سے بچاؤ کی تربیت کا افتتاح کیا، ورلڈ فزیوتھراپی ڈے پر فزیوتھراپسٹس کو سراہا، اور فزیوتھراپی کی شناخت و ہاؤس جاب منصوبوں کو آگے بڑھا رہی ہیں۔">Opened firefighting and fire-prevention training, honoured physiotherapists on World Physiotherapy Day, and is advancing physiotherapy recognition and house-job plans.</p></div>
      <div class="acard reveal"><div class="aico">🤝</div><h4 data-en="Trusted by the Health Ministry" data-ur="وزارتِ صحت کا اعتماد">Trusted by the Health Ministry</h4><p data-en="Briefed Health Ministry officials on NIRM facilities and operations during an official inspection." data-ur="سرکاری معائنے کے دوران وزارتِ صحت کے افسران کو این آئی آر ایم کی سہولتوں اور امور پر بریفنگ دی۔">Briefed Health Ministry officials on NIRM facilities and operations during an official inspection.</p></div>
    </div>

    @if(!empty($groups) && count($groups))
      @foreach($groups as $spec => $doctors)
        <h3 class="reveal" style="margin:52px 0 22px;font-size:1.5rem;font-weight:800">✚ {{ $spec }}</h3>
        <div class="grid c3">
          @foreach($doctors as $doctor)
            <div class="card doc-card reveal">
              <div class="avatar">{{ mb_substr(trim($doctor->name), 0, 1) }}</div>
              <h3>{{ $doctor->name }}</h3>
              <div class="spec">{{ $spec }}</div>
              @if(!empty($doctor->description))
                <p style="margin-top:10px">{{ $doctor->description }}</p>
              @endif
              <a class="btn btn-teal" style="margin-top:20px;padding:12px 26px" target="_blank" rel="noopener"
                 href="https://wa.me/923335371687?text={{ urlencode('Assalamualaikum, I want to book an appointment with ' . $doctor->name . ' (' . $spec . ') at Noor Clinic.') }}">
                💬 <span data-en="Book on WhatsApp" data-ur="واٹس ایپ پر بک کریں">Book on WhatsApp</span>
              </a>
            </div>
          @endforeach
        </div>
      @endforeach
    @endif
  </div>
</section>

<section id="lab" style="padding-top:10px">
  <div class="wrap">
    <div class="flower-divider" aria-hidden="true"><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg><svg class="sun-mini" viewBox="0 0 120 120"><use href="#sunflowerBloom"/></svg><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg></div>
    <h2 class="sec reveal"><span data-en="Lab, pharmacy &amp;" data-ur="لیب، فارمیسی اور">Lab, pharmacy &amp;</span> <span class="grad-text" data-en="smart tools" data-ur="سمارٹ سہولتیں">smart tools</span></h2>
    <p class="sub reveal" data-en="Small automations that save your time and your trips." data-ur="چھوٹی سہولتیں جو آپ کا وقت اور چکر بچائیں۔">Small automations that save your time and your trips.</p>
    <div class="grid c3">
      <div class="card reveal">
        <div class="icon">🧪</div>
        <h3 data-en="Lab home sample" data-ur="لیب ہوم سیمپل">Lab home sample</h3>
        <p data-en="Send your test name and address on WhatsApp — request home sample collection and get your digital report." data-ur="ٹیسٹ کا نام اور پتہ واٹس ایپ پر بھیجیں — گھر سے سیمپل کی درخواست کریں اور ڈیجیٹل رپورٹ حاصل کریں۔">Send your test name and address on WhatsApp — request home sample collection and get your digital report.</p>
        <a class="go" target="_blank" rel="noopener" href="https://wa.me/923335371687?text=Assalamualaikum%2C%20I%20want%20a%20lab%20home%20sample%20from%20Noor%20Clinic.%20Test%3A%20%20Address%3A%20"><span data-en="Request on WhatsApp →" data-ur="واٹس ایپ پر درخواست کریں ←">Request on WhatsApp →</span></a>
      </div>
      <div class="card reveal">
        <div class="icon">💊</div>
        <h3 data-en="Pharmacy refill" data-ur="فارمیسی ریفل">Pharmacy refill</h3>
        <p data-en="Send your prescription photo to Mustafa Pharmacy on WhatsApp and collect without waiting." data-ur="اپنے نسخے کی تصویر مصطفیٰ فارمیسی کو واٹس ایپ پر بھیجیں اور بغیر انتظار حاصل کریں۔">Send your prescription photo to Mustafa Pharmacy on WhatsApp and collect without waiting.</p>
        <a class="go" target="_blank" rel="noopener" href="https://wa.me/923335371687?text=Assalamualaikum%2C%20Mustafa%20Pharmacy%20(G-11)%2C%20please%20prepare%20my%20prescription.%20I%20am%20sending%20the%20photo."><span data-en="Send prescription →" data-ur="نسخہ بھیجیں ←">Send prescription →</span></a>
      </div>
      <div class="card reveal">
        <div class="icon">🔔</div>
        <h3 data-en="Visit reminders" data-ur="ملاقات کی یاد دہانی">Visit reminders</h3>
        <p data-en="Book once and ask us on WhatsApp to remind you before your next antenatal or follow-up visit." data-ur="ایک بار بک کریں اور واٹس ایپ پر کہیں کہ اگلی ملاقات سے پہلے یاد دلا دیں۔">Book once and ask us on WhatsApp to remind you before your next antenatal or follow-up visit.</p>
        <a class="go" target="_blank" rel="noopener" href="https://wa.me/923335371687?text=Assalamualaikum%2C%20please%20remind%20me%20before%20my%20next%20visit%20at%20Noor%20Clinic."><span data-en="Set a reminder →" data-ur="یاد دہانی لگائیں ←">Set a reminder →</span></a>
      </div>
    </div>

    <div class="card reveal" style="margin-top:26px">
      <div class="icon">👶</div>
      <h3 data-en="Pregnancy due-date calculator" data-ur="ڈیلیوری کی متوقع تاریخ">Pregnancy due-date calculator</h3>
      <p data-en="Enter the first day of your last period (LMP). We estimate your due date, current week and upcoming antenatal visit weeks." data-ur="آخری ماہواری کا پہلا دن درج کریں۔ ہم متوقع تاریخ، موجودہ ہفتہ اور آئندہ معائنوں کے ہفتے بتائیں گے۔">Enter the first day of your last period (LMP). We estimate your due date, current week and upcoming antenatal visit weeks.</p>
      <div class="two" style="margin-top:18px;align-items:end">
        <div class="field" style="margin:0"><label for="lmp" style="color:var(--ink)" data-en="First day of last period" data-ur="آخری ماہواری کا پہلا دن">First day of last period</label><input type="date" id="lmp" style="border:2px solid #fbcfe8"></div>
        <button type="button" class="btn btn-rose" id="calcBtn" style="justify-content:center">✨ <span data-en="Calculate" data-ur="حساب کریں">Calculate</span></button>
      </div>
      <div class="calc-result" id="calcResult"></div>
      <p style="margin-top:14px;font-size:.88rem" data-en="General information only — please confirm your dates and visit plan with your doctor at Noor Clinic." data-ur="یہ عمومی معلومات ہے — براہ کرم اپنی تاریخیں اور ملاقاتوں کا منصوبہ نور کلینک میں ڈاکٹر سے تصدیق کریں۔">General information only — please confirm your dates and visit plan with your doctor at Noor Clinic.</p>
    </div>
  </div>
</section>


<section id="tools" class="tools-sec">
  <div class="wrap">
    <div class="flower-divider" aria-hidden="true"><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg><svg class="sun-mini" viewBox="0 0 120 120"><use href="#sunflowerBloom"/></svg><svg class="rose-mini" viewBox="0 0 120 120"><use href="#roseBloom"/></svg></div>
    <div class="center reveal"><span class="eyebrow" data-en="Free • Private • Instant" data-ur="مفت • نجی • فوری">Free • Private • Instant</span></div>
    <h2 class="sec reveal"><span data-en="Mother's" data-ur="ماں کے">Mother's</span> <span class="grad-text" data-en="Smart Tools" data-ur="سمارٹ ٹولز">Smart Tools</span> 🌻</h2>
    <p class="sub reveal" data-en="Beautiful little automations for every mother — calculate, count, prepare and plan. Everything runs privately on your phone; nothing is sent anywhere." data-ur="ہر ماں کے لیے خوبصورت چھوٹی سہولتیں — حساب کریں، گنیں، تیاری کریں اور منصوبہ بنائیں۔ سب کچھ آپ کے فون پر نجی طور پر چلتا ہے۔">Beautiful little automations for every mother — calculate, count, prepare and plan. Everything runs privately on your phone; nothing is sent anywhere.</p>

    <div class="tool-filters" id="toolFilters">
      <button type="button" class="on" data-filter="all" data-en="All tools" data-ur="تمام ٹولز">All tools</button>
      <button type="button" data-filter="pregnancy" data-en="🤰 Pregnancy" data-ur="🤰 حمل">🤰 Pregnancy</button>
      <button type="button" data-filter="baby" data-en="👶 Baby" data-ur="👶 بچہ">👶 Baby</button>
      <button type="button" data-filter="health" data-en="💚 Health" data-ur="💚 صحت">💚 Health</button>
      <button type="button" data-filter="planning" data-en="📅 Planning" data-ur="📅 منصوبہ بندی">📅 Planning</button>
    </div>

    <div class="tools-grid">
      <!-- 1 Ovulation -->
      <div class="tool reveal" data-cat="planning pregnancy">
        <div class="ico">🌸</div><h3 data-en="Ovulation &amp; fertile window" data-ur="اوویولیشن اور زرخیز دن">Ovulation &amp; fertile window</h3>
        <p data-en="Planning a baby? Find your most fertile days from your last period and cycle length." data-ur="بچے کا منصوبہ ہے؟ آخری ماہواری اور سائیکل سے زرخیز دن معلوم کریں۔">Planning a baby? Find your most fertile days from your last period and cycle length.</p>
        <div class="field"><label data-en="First day of last period" data-ur="آخری ماہواری کا پہلا دن">First day of last period</label><input type="date" id="ovLmp"></div>
        <div class="field"><label data-en="Cycle length (days)" data-ur="سائیکل کی لمبائی (دن)">Cycle length (days)</label><input type="number" id="ovCycle" value="28" min="21" max="40"></div>
        <button type="button" class="btn btn-rose go-btn" id="ovBtn">✨ <span data-en="Calculate" data-ur="حساب کریں">Calculate</span></button>
        <div class="tresult" id="ovResult"></div>
        <p class="disc" data-en="General information only — cycles vary. Confirm with your doctor." data-ur="عمومی معلومات — سائیکل مختلف ہو سکتے ہیں۔ ڈاکٹر سے تصدیق کریں۔">General information only — cycles vary. Confirm with your doctor.</p>
      </div>

      <!-- 2 Baby size -->
      <div class="tool reveal" data-cat="pregnancy baby">
        <div class="ico">🍋</div><h3 data-en="Baby size by week" data-ur="ہفتے کے حساب سے بچے کا سائز">Baby size by week</h3>
        <p data-en="Slide to your week and see how big your baby is — compared to a fruit!" data-ur="اپنے ہفتے تک سلائیڈ کریں اور دیکھیں بچہ کتنا بڑا ہے — پھل سے موازنہ!">Slide to your week and see how big your baby is — compared to a fruit!</p>
        <div class="field"><label><span data-en="Week" data-ur="ہفتہ">Week</span>: <b id="bsWeekLbl">20</b></label><input type="range" id="bsWeek" min="4" max="40" value="20"></div>
        <div class="tresult show" id="bsResult"></div>
        <p class="disc" data-en="Approximate averages — every baby grows at its own pace." data-ur="تقریبی اوسط — ہر بچہ اپنی رفتار سے بڑھتا ہے۔">Approximate averages — every baby grows at its own pace.</p>
      </div>

      <!-- 3 Kick counter -->
      <div class="tool reveal" data-cat="pregnancy baby">
        <div class="ico">👣</div><h3 data-en="Kick counter" data-ur="بچے کی حرکت گنیں">Kick counter</h3>
        <p data-en="Sit comfortably and tap for every kick or roll. Aim: 10 movements, usually within 2 hours." data-ur="آرام سے بیٹھیں اور ہر حرکت پر ٹیپ کریں۔ ہدف: 10 حرکات، عموماً 2 گھنٹے میں۔">Sit comfortably and tap for every kick or roll. Aim: 10 movements, usually within 2 hours.</p>
        <div class="kick-num" id="kickNum">0</div>
        <div class="pbar"><i id="kickBar"></i></div>
        <p class="center" style="margin:0 0 12px"><span data-en="Session time" data-ur="وقت">Session time</span>: <b id="kickTime">0:00</b></p>
        <button type="button" class="big-tap" id="kickBtn">👣 <span data-en="Tap — baby kicked!" data-ur="ٹیپ — بچے نے حرکت کی!">Tap — baby kicked!</span></button>
        <div class="mini-actions"><button type="button" class="btn btn-ghost" id="kickReset" style="flex:1;justify-content:center;color:var(--teal);border:2px solid var(--teal2)" data-en="Reset" data-ur="دوبارہ شروع">Reset</button><a href="tel:+92512362908" style="background:#dc2626;color:#fff" data-en="📞 Call clinic" data-ur="📞 کلینک کال">📞 Call clinic</a></div>
        <div class="tresult" id="kickResult"></div>
        <p class="disc" data-en="If movements feel much less than usual, do not wait — call Noor Clinic 051 2362908." data-ur="اگر حرکات معمول سے بہت کم لگیں تو انتظار نہ کریں — نور کلینک 051 2362908 پر کال کریں۔">If movements feel much less than usual, do not wait — call Noor Clinic 051 2362908.</p>
      </div>

      <!-- 4 Contraction timer -->
      <div class="tool reveal" data-cat="pregnancy">
        <div class="ico">⏱️</div><h3 data-en="Contraction timer" data-ur="درد کا ٹائمر">Contraction timer</h3>
        <p data-en="Tap start when a contraction begins, stop when it ends. We track duration and gap for you." data-ur="درد شروع ہو تو اسٹارٹ، ختم ہو تو اسٹاپ دبائیں۔ ہم دورانیہ اور وقفہ گنیں گے۔">Tap start when a contraction begins, stop when it ends. We track duration and gap for you.</p>
        <button type="button" class="big-tap" id="conBtn">▶ <span data-en="Contraction started" data-ur="درد شروع ہوا">Contraction started</span></button>
        <div class="tresult" id="conResult"></div>
        <div class="mini-actions"><a href="tel:+92512362908" style="background:#dc2626;color:#fff" data-en="📞 Call clinic now" data-ur="📞 ابھی کال کریں">📞 Call clinic now</a></div>
        <p class="disc" data-en="Guide: contractions every 5 minutes, lasting 1 minute, for 1 hour (5-1-1) — call the clinic. In doubt, always call." data-ur="رہنمائی: ہر 5 منٹ بعد، 1 منٹ کا درد، 1 گھنٹے تک — کلینک کال کریں۔ شک ہو تو ہمیشہ کال کریں۔">Guide: contractions every 5 minutes, lasting 1 minute, for 1 hour (5-1-1) — call the clinic. In doubt, always call.</p>
      </div>

      <!-- 5 BMI -->
      <div class="tool reveal" data-cat="health">
        <div class="ico">⚖️</div><h3 data-en="BMI calculator" data-ur="بی ایم آئی کیلکولیٹر">BMI calculator</h3>
        <p data-en="Know your Body Mass Index — a helpful starting point for healthy pregnancy planning." data-ur="اپنا باڈی ماس انڈیکس جانیں — صحت مند حمل کی منصوبہ بندی کا آغاز۔">Know your Body Mass Index — a helpful starting point for healthy pregnancy planning.</p>
        <div class="row2">
          <div class="field"><label data-en="Height (cm)" data-ur="قد (سینٹی میٹر)">Height (cm)</label><input type="number" id="bmiH" placeholder="160"></div>
          <div class="field"><label data-en="Weight (kg)" data-ur="وزن (کلو)">Weight (kg)</label><input type="number" id="bmiW" placeholder="60"></div>
        </div>
        <button type="button" class="btn btn-rose go-btn" id="bmiBtn">✨ <span data-en="Calculate" data-ur="حساب کریں">Calculate</span></button>
        <div class="tresult" id="bmiResult"></div>
        <p class="disc" data-en="General guide for adults. In pregnancy, use your pre-pregnancy weight and ask your doctor." data-ur="بالغوں کے لیے عمومی رہنمائی۔ حمل میں حمل سے پہلے کا وزن استعمال کریں اور ڈاکٹر سے پوچھیں۔">General guide for adults. In pregnancy, use your pre-pregnancy weight and ask your doctor.</p>
      </div>

      <!-- 6 Weight gain -->
      <div class="tool reveal" data-cat="pregnancy health">
        <div class="ico">📈</div><h3 data-en="Pregnancy weight-gain guide" data-ur="حمل میں وزن بڑھنے کی رہنمائی">Pregnancy weight-gain guide</h3>
        <p data-en="See the generally recommended total weight-gain range for your starting BMI." data-ur="اپنے ابتدائی بی ایم آئی کے مطابق تجویز کردہ وزن کی حد دیکھیں۔">See the generally recommended total weight-gain range for your starting BMI.</p>
        <div class="field"><label data-en="Pre-pregnancy BMI" data-ur="حمل سے پہلے بی ایم آئی">Pre-pregnancy BMI</label><input type="number" step="0.1" id="wgBmi" placeholder="e.g. 22"></div>
        <div class="field"><label><span data-en="Current week" data-ur="موجودہ ہفتہ">Current week</span>: <b id="wgWeekLbl">20</b></label><input type="range" id="wgWeek" min="4" max="40" value="20"></div>
        <button type="button" class="btn btn-rose go-btn" id="wgBtn">✨ <span data-en="Show my guide" data-ur="رہنمائی دکھائیں">Show my guide</span></button>
        <div class="tresult" id="wgResult"></div>
        <p class="disc" data-en="General ranges for a single baby. Your doctor will personalise your target." data-ur="ایک بچے کے لیے عمومی حد۔ ڈاکٹر آپ کا ہدف ذاتی طور پر طے کریں گے۔">General ranges for a single baby. Your doctor will personalise your target.</p>
      </div>

      <!-- 7 Vaccination -->
      <div class="tool reveal" data-cat="baby planning">
        <div class="ico">💉</div><h3 data-en="Baby vaccination schedule" data-ur="بچے کے ٹیکوں کا شیڈول">Baby vaccination schedule</h3>
        <p data-en="Enter baby's birth date and get milestone vaccination dates to confirm with the clinic." data-ur="بچے کی پیدائش کی تاریخ درج کریں اور ٹیکوں کی تاریخیں حاصل کریں۔">Enter baby's birth date and get milestone vaccination dates to confirm with the clinic.</p>
        <div class="field"><label data-en="Baby's birth date" data-ur="بچے کی پیدائش کی تاریخ">Baby's birth date</label><input type="date" id="vacDob"></div>
        <button type="button" class="btn btn-rose go-btn" id="vacBtn">✨ <span data-en="Make schedule" data-ur="شیڈول بنائیں">Make schedule</span></button>
        <div class="tresult" id="vacResult"></div>
        <p class="disc" data-en="Milestone guide only — confirm the exact EPI schedule and availability with Noor Clinic." data-ur="صرف رہنمائی — درست شیڈول نور کلینک سے تصدیق کریں۔">Milestone guide only — confirm the exact EPI schedule and availability with Noor Clinic.</p>
      </div>

      <!-- 8 Hospital bag -->
      <div class="tool reveal" data-cat="pregnancy planning">
        <div class="ico">👜</div><h3 data-en="Hospital bag checklist" data-ur="ہسپتال بیگ چیک لسٹ">Hospital bag checklist</h3>
        <p data-en="Tick items as you pack. Watch your progress grow to 100%!" data-ur="پیک کرتے ہوئے نشان لگائیں۔ پیش رفت 100٪ تک دیکھیں!">Tick items as you pack. Watch your progress grow to 100%!</p>
        <div class="pbar"><i id="bagBar"></i></div>
        <p class="center" style="margin:0 0 12px"><b id="bagPct">0%</b> <span data-en="packed" data-ur="پیک ہو گیا">packed</span></p>
        <div class="check-list" id="bagList">
          <label><input type="checkbox"> <span data-en="CNIC &amp; clinic reports / ultrasound" data-ur="شناختی کارڈ اور رپورٹس / الٹراساؤنڈ">CNIC &amp; clinic reports / ultrasound</span></label>
          <label><input type="checkbox"> <span data-en="Comfortable clothes for mother" data-ur="ماں کے آرام دہ کپڑے">Comfortable clothes for mother</span></label>
          <label><input type="checkbox"> <span data-en="Baby clothes, cap &amp; blanket" data-ur="بچے کے کپڑے، ٹوپی اور کمبل">Baby clothes, cap &amp; blanket</span></label>
          <label><input type="checkbox"> <span data-en="Diapers &amp; wipes" data-ur="ڈائپر اور وائپس">Diapers &amp; wipes</span></label>
          <label><input type="checkbox"> <span data-en="Toiletries &amp; sanitary pads" data-ur="ضروریات اور پیڈز">Toiletries &amp; sanitary pads</span></label>
          <label><input type="checkbox"> <span data-en="Phone charger &amp; some cash" data-ur="فون چارجر اور کچھ نقدی">Phone charger &amp; some cash</span></label>
          <label><input type="checkbox"> <span data-en="Snacks &amp; water bottle" data-ur="ہلکی خوراک اور پانی کی بوتل">Snacks &amp; water bottle</span></label>
          <label><input type="checkbox"> <span data-en="Medicines you are taking" data-ur="جو دوائیں لے رہی ہیں">Medicines you are taking</span></label>
        </div>
        <div class="mini-actions"><a id="bagWa" target="_blank" rel="noopener" href="https://wa.me/923335371687" style="background:#25d366;color:#06351f" data-en="💬 Share on WhatsApp" data-ur="💬 واٹس ایپ پر بھیجیں">💬 Share on WhatsApp</a></div>
      </div>

      <!-- 9 Water -->
      <div class="tool reveal" data-cat="health pregnancy">
        <div class="ico">💧</div><h3 data-en="Water intake calculator" data-ur="پانی پینے کا حساب">Water intake calculator</h3>
        <p data-en="How many glasses of water a day? A simple guide from your body weight." data-ur="روزانہ کتنے گلاس پانی؟ آپ کے وزن سے سادہ رہنمائی۔">How many glasses of water a day? A simple guide from your body weight.</p>
        <div class="field"><label data-en="Your weight (kg)" data-ur="آپ کا وزن (کلو)">Your weight (kg)</label><input type="number" id="watW" placeholder="60"></div>
        <button type="button" class="btn btn-rose go-btn" id="watBtn">💧 <span data-en="Calculate" data-ur="حساب کریں">Calculate</span></button>
        <div class="tresult" id="watResult"></div>
        <p class="disc" data-en="General guide — needs rise in heat, fever, breastfeeding and pregnancy. Ask your doctor if unsure." data-ur="عمومی رہنمائی — گرمی، بخار، دودھ پلانے اور حمل میں ضرورت بڑھتی ہے۔">General guide — needs rise in heat, fever, breastfeeding and pregnancy. Ask your doctor if unsure.</p>
      </div>

      <!-- 10 Period tracker -->
      <div class="tool reveal" data-cat="planning health">
        <div class="ico">🌙</div><h3 data-en="Period tracker" data-ur="ماہواری ٹریکر">Period tracker</h3>
        <p data-en="See your next three expected period dates at a glance." data-ur="اگلی تین متوقع ماہواری کی تاریخیں ایک نظر میں دیکھیں۔">See your next three expected period dates at a glance.</p>
        <div class="field"><label data-en="First day of last period" data-ur="آخری ماہواری کا پہلا دن">First day of last period</label><input type="date" id="perLmp"></div>
        <div class="field"><label data-en="Cycle length (days)" data-ur="سائیکل کی لمبائی (دن)">Cycle length (days)</label><input type="number" id="perCycle" value="28" min="21" max="40"></div>
        <button type="button" class="btn btn-rose go-btn" id="perBtn">🌙 <span data-en="Show my dates" data-ur="تاریخیں دکھائیں">Show my dates</span></button>
        <div class="tresult" id="perResult"></div>
        <p class="disc" data-en="Estimates only. Irregular or missed periods — please talk to the doctor." data-ur="صرف اندازہ۔ بے قاعدہ یا چھوٹی ہوئی ماہواری پر ڈاکٹر سے بات کریں۔">Estimates only. Irregular or missed periods — please talk to the doctor.</p>
      </div>

      <!-- 11 Reminder maker -->
      <div class="tool reveal" data-cat="planning">
        <div class="ico">🔔</div><h3 data-en="Appointment reminder maker" data-ur="ملاقات کی یاد دہانی بنائیں">Appointment reminder maker</h3>
        <p data-en="Pick date, time and service — we prepare a WhatsApp reminder request for you." data-ur="تاریخ، وقت اور خدمت منتخب کریں — ہم واٹس ایپ یاد دہانی تیار کریں گے۔">Pick date, time and service — we prepare a WhatsApp reminder request for you.</p>
        <div class="row2">
          <div class="field"><label data-en="Date" data-ur="تاریخ">Date</label><input type="date" id="remDate"></div>
          <div class="field"><label data-en="Time" data-ur="وقت">Time</label><input type="time" id="remTime" value="11:00"></div>
        </div>
        <div class="field"><label data-en="Service" data-ur="خدمت">Service</label>
          <select id="remSvc"><option>Antenatal check-up</option><option>Gynaecology consultation</option><option>General consultation</option><option>Lab test</option><option>Pharmacy refill</option><option>Baby vaccination</option></select></div>
        <button type="button" class="btn btn-rose go-btn" id="remBtn">🔔 <span data-en="Make my reminder" data-ur="یاد دہانی بنائیں">Make my reminder</span></button>
        <div class="tresult" id="remResult"></div>
      </div>

      <!-- 12 Symptom navigator -->
      <div class="tool reveal" data-cat="health pregnancy">
        <div class="ico">🩺</div><h3 data-en="Symptom quick-help" data-ur="علامات میں فوری رہنمائی">Symptom quick-help</h3>
        <p data-en="Tap your concern for calm guidance on what to do next. This does not diagnose." data-ur="اپنی پریشانی پر ٹیپ کریں اور اگلا قدم جانیں۔ یہ تشخیص نہیں ہے۔">Tap your concern for calm guidance on what to do next. This does not diagnose.</p>
        <div class="symptom-chips" id="symChips">
          <button type="button" data-sym="nausea">🤢 Nausea</button>
          <button type="button" data-sym="backpain">🦴 Back pain</button>
          <button type="button" data-sym="swelling">🦶 Swelling</button>
          <button type="button" data-sym="headache">🤕 Headache</button>
          <button type="button" data-sym="fever">🌡️ Fever</button>
          <button type="button" class="red" data-sym="bleeding">🩸 Bleeding</button>
          <button type="button" class="red" data-sym="lessmove">👣 Baby moving less</button>
          <button type="button" class="red" data-sym="water">💦 Water leaking</button>
        </div>
        <div class="tresult" id="symResult"></div>
        <div class="mini-actions"><a href="#book" style="background:var(--teal2);color:#fff" data-en="🎟️ Book a visit" data-ur="🎟️ ملاقات بک کریں">🎟️ Book a visit</a><a href="tel:+92512362908" style="background:#dc2626;color:#fff" data-en="📞 Emergency call" data-ur="📞 ایمرجنسی کال">📞 Emergency call</a></div>
        <p class="disc" data-en="Red-flag symptoms need immediate care — call 051 2362908 or come to Noor Clinic at once." data-ur="خطرے کی علامات میں فوری دیکھ بھال ضروری ہے — 051 2362908 پر کال کریں یا فوراً نور کلینک آئیں۔">Red-flag symptoms need immediate care — call 051 2362908 or come to Noor Clinic at once.</p>
      </div>

      <!-- 13 Lab report status -->
      <div class="tool reveal" data-cat="health planning">
        <div class="ico">🧪</div><h3 data-en="Lab report status" data-ur="لیب رپورٹ کی صورتحال">Lab report status</h3>
        <p data-en="Enter your lab token to check status, or ask for your digital report on WhatsApp." data-ur="اپنا لیب ٹوکن درج کریں یا واٹس ایپ پر ڈیجیٹل رپورٹ مانگیں۔">Enter your lab token to check status, or ask for your digital report on WhatsApp.</p>
        <div class="field"><label data-en="Lab token (e.g. LAB-1234)" data-ur="لیب ٹوکن">Lab token (e.g. LAB-1234)</label><input type="text" id="labToken" placeholder="LAB-1234"></div>
        <button type="button" class="btn btn-rose go-btn" id="labBtn">🧪 <span data-en="Check status" data-ur="صورتحال دیکھیں">Check status</span></button>
        <div class="tresult" id="labResult"></div>
        <p class="disc" data-en="Demo lookup on this page — final report confirmation is always from the clinic on WhatsApp/phone." data-ur="یہ ڈیمو تلاش ہے — حتمی تصدیق ہمیشہ کلینک سے واٹس ایپ/فون پر ہوگی۔">Demo lookup on this page — final report confirmation is always from the clinic on WhatsApp/phone.</p>
      </div>

      <!-- 14 Pharmacy refill date -->
      <div class="tool reveal" data-cat="health planning">
        <div class="ico">💊</div><h3 data-en="Pharmacy refill reminder" data-ur="دوائی ریفل یاد دہانی">Pharmacy refill reminder</h3>
        <p data-en="Tell us your tablets and daily dose — we calculate your refill date." data-ur="گولیاں اور روزانہ خوراک بتائیں — ہم ریفل کی تاریخ گنیں گے۔">Tell us your tablets and daily dose — we calculate your refill date.</p>
        <div class="row2">
          <div class="field"><label data-en="Tablets you have" data-ur="موجود گولیاں">Tablets you have</label><input type="number" id="refTabs" placeholder="30"></div>
          <div class="field"><label data-en="Tablets per day" data-ur="روزانہ گولیاں">Tablets per day</label><input type="number" id="refDose" placeholder="1"></div>
        </div>
        <button type="button" class="btn btn-rose go-btn" id="refBtn">💊 <span data-en="Calculate refill date" data-ur="ریفل تاریخ گنیں">Calculate refill date</span></button>
        <div class="tresult" id="refResult"></div>
        <p class="disc" data-en="Never stop or change prescribed medicine without your doctor's advice." data-ur="ڈاکٹر کے مشورے کے بغیر دوائی بند یا تبدیل نہ کریں۔">Never stop or change prescribed medicine without your doctor's advice.</p>
      </div>

      <!-- 15 Due date shortcut card -->
      <div class="tool reveal" data-cat="pregnancy">
        <div class="ico">👶</div><h3 data-en="Pregnancy due-date calculator" data-ur="ڈیلیوری کی متوقع تاریخ">Pregnancy due-date calculator</h3>
        <p data-en="Our most-loved tool: due date, current week, trimester, days left and visit weeks — with progress bar." data-ur="سب سے پسندیدہ ٹول: متوقع تاریخ، موجودہ ہفتہ، سہ ماہی، باقی دن اور معائنوں کے ہفتے۔">Our most-loved tool: due date, current week, trimester, days left and visit weeks — with progress bar.</p>
        <div class="field"><label data-en="First day of last period" data-ur="آخری ماہواری کا پہلا دن">First day of last period</label><input type="date" id="dueLmp2"></div>
        <button type="button" class="btn btn-rose go-btn" id="dueBtn2">👶 <span data-en="Calculate my due date" data-ur="متوقع تاریخ گنیں">Calculate my due date</span></button>
        <div class="tresult" id="dueResult2"></div>
        <p class="disc" data-en="General information only — confirm dates and visit plan with your doctor." data-ur="عمومی معلومات — تاریخیں اور منصوبہ ڈاکٹر سے تصدیق کریں۔">General information only — confirm dates and visit plan with your doctor.</p>
      </div>
    </div>
  </div>
</section>

<section style="padding-top:10px">
  <div class="wrap">
    <h2 class="sec reveal"><span data-en="Common" data-ur="عام">Common</span> <span class="grad-text" data-en="questions" data-ur="سوالات">questions</span></h2>
    <p class="sub reveal" data-en="Tap a question to open the answer." data-ur="جواب دیکھنے کے لیے سوال پر کلک کریں۔">Tap a question to open the answer.</p>
    <div class="faq">
      <div class="faq-item reveal">
        <button type="button" class="faq-q"><span data-en="Where are your two locations?" data-ur="آپ کے دونوں مقامات کہاں ہیں؟">Where are your two locations?</span><span class="arr">▾</span></button>
        <div class="faq-a"><div data-en="Noor Maternity Centre at Bani Gala, Islamabad, and Noor Clinic with Mustafa Pharmacy &amp; Noor Maternity Centre at G-11 Markaz, Islamabad. Choose whichever is nearer when you book." data-ur="نور میٹرنٹی سینٹر بنی گالہ، اسلام آباد میں ہے، اور نور کلینک مصطفیٰ فارمیسی و نور میٹرنٹی سینٹر کے ساتھ جی الیون مرکز، اسلام آباد میں ہے۔ بکنگ کے وقت جو قریب ہو وہ منتخب کریں۔">Noor Maternity Centre at Bani Gala, Islamabad, and Noor Clinic with Mustafa Pharmacy &amp; Noor Maternity Centre at G-11 Markaz, Islamabad. Choose whichever is nearer when you book.</div></div>
      </div>
      <div class="faq-item reveal">
        <button type="button" class="faq-q"><span data-en="How do I book an appointment?" data-ur="ملاقات کیسے بک کروں؟">How do I book an appointment?</span><span class="arr">▾</span></button>
        <div class="faq-a"><div data-en="Use the smart booking above to get a token, then confirm on WhatsApp (0333 5371687). You can also simply call 051 2362908." data-ur="اوپر سمارٹ بکنگ سے ٹوکن لیں، پھر واٹس ایپ (0333 5371687) پر تصدیق کریں۔ آپ 051 2362908 پر کال بھی کر سکتے ہیں۔">Use the smart booking above to get a token, then confirm on WhatsApp (0333 5371687). You can also simply call 051 2362908.</div></div>
      </div>
      <div class="faq-item reveal">
        <button type="button" class="faq-q"><span data-en="What if there is an emergency at night?" data-ur="رات کو ایمرجنسی ہو تو؟">What if there is an emergency at night?</span><span class="arr">▾</span></button>
        <div class="faq-a"><div data-en="Call our 24/7 emergency number 051 2362908 immediately, or message us on WhatsApp. Please do not wait for a token in an emergency." data-ur="فوراً ہمارے چوبیس گھنٹے ایمرجنسی نمبر 051 2362908 پر کال کریں، یا واٹس ایپ پر پیغام بھیجیں۔ ایمرجنسی میں ٹوکن کا انتظار نہ کریں۔">Call our 24/7 emergency number 051 2362908 immediately, or message us on WhatsApp. Please do not wait for a token in an emergency.</div></div>
      </div>
      <div class="faq-item reveal">
        <button type="button" class="faq-q"><span data-en="Can the lab take a sample from home?" data-ur="کیا لیب گھر سے سیمپل لے سکتی ہے؟">Can the lab take a sample from home?</span><span class="arr">▾</span></button>
        <div class="faq-a"><div data-en="Yes — send your test name and address on WhatsApp to request home sample collection, and receive your report digitally. Please confirm availability for your area with the clinic." data-ur="جی ہاں — ٹیسٹ کا نام اور پتہ واٹس ایپ پر بھیج کر گھر سے سیمپل کی درخواست کریں، اور رپورٹ ڈیجیٹل حاصل کریں۔ اپنے علاقے کی سہولت کلینک سے تصدیق کر لیں۔">Yes — send your test name and address on WhatsApp to request home sample collection, and receive your report digitally. Please confirm availability for your area with the clinic.</div></div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="flower">🌸</div>
    <h3 style="font-size:1.5rem;font-weight:900" data-en="Noor Clinic &amp; Maternity Centre" data-ur="نور کلینک و میٹرنٹی سینٹر">Noor Clinic &amp; Maternity Centre</h3>
    <p>📍 <span data-en="Bani Gala, Islamabad" data-ur="بنی گالہ، اسلام آباد">Bani Gala, Islamabad</span> &nbsp;•&nbsp; 📍 <span data-en="G-11 Markaz, Islamabad" data-ur="جی الیون مرکز، اسلام آباد">G-11 Markaz, Islamabad</span></p>
    <p>📞 <a href="tel:+92512362908">051 2362908</a> &nbsp;•&nbsp; 💬 <a href="https://wa.me/923335371687" target="_blank" rel="noopener">WhatsApp 0333 5371687</a></p>
    <p style="font-size:.88rem;opacity:.8" data-en="Please confirm services, fees and timings with the clinic. In an emergency, always call first." data-ur="براہ کرم خدمات، فیس اور اوقات کلینک سے تصدیق کریں۔ ایمرجنسی میں ہمیشہ پہلے کال کریں۔">Please confirm services, fees and timings with the clinic. In an emergency, always call first.</p>
  </div>
</footer>

<button type="button" class="ai-fab" id="aiFab" aria-label="Assistant">💬</button>
<div class="ai-box" id="aiBox">
  <div class="ai-head">🌸 <span data-en="Noor Assistant" data-ur="نور اسسٹنٹ">Noor Assistant</span><small data-en="Locations, booking, lab &amp; pharmacy help" data-ur="مقامات، بکنگ، لیب اور فارمیسی کی رہنمائی">Locations, booking, lab &amp; pharmacy help</small></div>
  <div class="ai-body" id="aiBody">
    <div class="msg" data-en="Assalamualaikum! I can guide you to our locations, booking, emergency, lab and pharmacy. Tap a topic below." data-ur="السلام علیکم! میں مقامات، بکنگ، ایمرجنسی، لیب اور فارمیسی کی رہنمائی کر سکتا ہوں۔ نیچے موضوع منتخب کریں۔">Assalamualaikum! I can guide you to our locations, booking, emergency, lab and pharmacy. Tap a topic below.</div>
  </div>
  <div class="ai-chips">
    <button type="button" data-q="locations" data-en="📍 Locations" data-ur="📍 مقامات">📍 Locations</button>
    <button type="button" data-q="booking" data-en="🎟️ Booking" data-ur="🎟️ بکنگ">🎟️ Booking</button>
    <button type="button" data-q="emergency" data-en="🚑 Emergency" data-ur="🚑 ایمرجنسی">🚑 Emergency</button>
    <button type="button" data-q="lab" data-en="🔬 Lab" data-ur="🔬 لیب">🔬 Lab</button>
    <button type="button" data-q="pharmacy" data-en="💊 Pharmacy" data-ur="💊 فارمیسی">💊 Pharmacy</button>
  </div>
</div>

<div class="bottom-bar">
  <a href="tel:+92512362908">📞 <span data-en="Call clinic" data-ur="کلینک کال">Call clinic</span></a>
  <a class="wa" href="https://wa.me/923335371687" target="_blank" rel="noopener">💬 WhatsApp</a>
  <a class="book" href="#book">🎟️ <span data-en="Book token" data-ur="ٹوکن بک کریں">Book token</span></a>
</div>

<script>
(function(){
  var lang = 'en';
  var addresses = {
    'Bani Gala': '📍 Noor Maternity Centre, Bani Gala, Islamabad',
    'G-11 Markaz': '📍 Noor Clinic, Mustafa Pharmacy & Noor Maternity Centre, G-11 Markaz, Islamabad'
  };
  var addressesUr = {
    'Bani Gala': '📍 نور میٹرنٹی سینٹر، بنی گالہ، اسلام آباد',
    'G-11 Markaz': '📍 نور کلینک، مصطفیٰ فارمیسی و نور میٹرنٹی سینٹر، جی الیون مرکز، اسلام آباد'
  };
  var selectedLoc = 'Bani Gala';
  var selectedSvc = 'Maternity / Antenatal';

  /* Language toggle */
  var langBtn = document.getElementById('langBtn');
  function applyLang(next){
    lang = next;
    var root = document.getElementById('htmlRoot');
    root.lang = (lang === 'ur') ? 'ur' : 'en';
    root.dir = (lang === 'ur') ? 'rtl' : 'ltr';
    document.body.classList.toggle('ur', lang === 'ur');
    langBtn.textContent = (lang === 'ur') ? 'English' : 'اردو';
    document.querySelectorAll('[data-en]').forEach(function(el){
      var txt = (lang === 'ur' && el.getAttribute('data-ur')) ? el.getAttribute('data-ur') : el.getAttribute('data-en');
      el.innerHTML = txt;
    });
    document.getElementById('addrLine').textContent = (lang === 'ur' ? addressesUr : addresses)[selectedLoc];
  }
  langBtn.addEventListener('click', function(){ applyLang(lang === 'en' ? 'ur' : 'en'); });

  /* Animated counters */
  document.querySelectorAll('[data-count]').forEach(function(el){
    var target = parseInt(el.getAttribute('data-count'), 10), n = 0;
    var iv = setInterval(function(){
      n++; el.textContent = n;
      if(n >= target) clearInterval(iv);
    }, 450);
  });

  /* Scroll reveals */
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
  }, {threshold: .12});
  document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });

  /* Location switcher <-> booking chips sync */
  function setLocation(loc){
    selectedLoc = loc;
    document.querySelectorAll('.loc-switch').forEach(function(b){ b.classList.toggle('active', b.getAttribute('data-loc') === loc); });
    document.querySelectorAll('#locChips .chip').forEach(function(b){ b.classList.toggle('active', b.getAttribute('data-val') === loc); });
    document.getElementById('addrLine').textContent = (lang === 'ur' ? addressesUr : addresses)[loc];
  }
  document.querySelectorAll('.loc-switch').forEach(function(b){
    b.addEventListener('click', function(){ setLocation(b.getAttribute('data-loc')); });
  });
  document.querySelectorAll('#locChips .chip').forEach(function(b){
    b.addEventListener('click', function(){ setLocation(b.getAttribute('data-val')); });
  });
  document.querySelectorAll('#svcChips .chip').forEach(function(b){
    b.addEventListener('click', function(){
      selectedSvc = b.getAttribute('data-val');
      document.querySelectorAll('#svcChips .chip').forEach(function(x){ x.classList.toggle('active', x === b); });
    });
  });

  /* Booking date default = today */
  var dateInput = document.getElementById('bkDate');
  var today = new Date();
  dateInput.value = today.toISOString().slice(0, 10);
  dateInput.min = dateInput.value;

  /* Live queue simulation */
  var serving = 104;
  setInterval(function(){
    serving++;
    document.getElementById('nowServing').textContent = 'NC-' + serving;
    document.getElementById('waitEst').textContent = '~' + (10 + (serving % 4) * 5) + ' min';
  }, 45000);

  /* Token generation */
  document.getElementById('tokenBtn').addEventListener('click', function(){
    var name = document.getElementById('bkName').value.trim() || 'Patient';
    var phone = document.getElementById('bkPhone').value.trim() || '-';
    var date = dateInput.value || today.toISOString().slice(0, 10);
    var time = document.getElementById('bkTime').value;
    var token = 'NC-' + (serving + 3 + Math.floor(Math.random() * 6));
    document.getElementById('tokenNo').textContent = token;
    document.getElementById('tokenDetail').textContent =
      name + ' • ' + selectedSvc + ' • ' + selectedLoc + ' • ' + date + ' • ' + time;
    var msg = 'Assalamualaikum, Noor Clinic. My booking token is ' + token +
      '. Name: ' + name + '. Service: ' + selectedSvc + '. Location: ' + selectedLoc +
      '. Date: ' + date + '. Time: ' + time + '. Mobile: ' + phone +
      '. Please confirm my appointment.';
    document.getElementById('tokenWa').href = 'https://wa.me/923335371687?text=' + encodeURIComponent(msg);
    var card = document.getElementById('tokenCard');
    card.classList.remove('show');
    void card.offsetWidth;
    card.classList.add('show');
    card.scrollIntoView({behavior:'smooth', block:'center'});
  });

  /* Due-date calculator */
  document.getElementById('calcBtn').addEventListener('click', function(){
    var val = document.getElementById('lmp').value;
    var box = document.getElementById('calcResult');
    if(!val){
      box.innerHTML = (lang === 'ur') ? 'براہ کرم پہلے آخری ماہواری کا پہلا دن منتخب کریں۔' : 'Please select the first day of your last period first.';
      box.classList.add('show'); return;
    }
    var lmp = new Date(val + 'T00:00:00');
    var due = new Date(lmp.getTime() + 280 * 86400000);
    var days = Math.floor((Date.now() - lmp.getTime()) / 86400000);
    var week = Math.max(0, Math.floor(days / 7));
    var visits = [12, 16, 20, 24, 28, 32, 36, 38, 40].filter(function(w){ return w > week; });
    var fmt = function(d){ return d.toLocaleDateString('en-GB', {weekday:'long', day:'numeric', month:'long', year:'numeric'}); };
    if(lang === 'ur'){
      box.innerHTML = '👶 متوقع ڈیلیوری کی تاریخ: <b>' + fmt(due) + '</b><br>🤰 آپ اس وقت تقریباً <b>ہفتہ ' + week + '</b> میں ہیں۔' +
        (visits.length ? '<br>📅 آئندہ معائنوں کے ہفتے: ' + visits.join('، ') : '');
    } else {
      box.innerHTML = '👶 Estimated due date: <b>' + fmt(due) + '</b><br>🤰 You are approximately in <b>week ' + week + '</b>.' +
        (visits.length ? '<br>📅 Upcoming antenatal visit weeks: ' + visits.join(', ') : '');
    }
    box.classList.add('show');
  });

  /* FAQ accordion */
  document.querySelectorAll('.faq-item').forEach(function(item){
    item.querySelector('.faq-q').addEventListener('click', function(){
      var ans = item.querySelector('.faq-a');
      var open = item.classList.toggle('open');
      ans.style.maxHeight = open ? ans.scrollHeight + 'px' : '0px';
    });
  });

  /* AI assistant */
  var aiBox = document.getElementById('aiBox');
  document.getElementById('aiFab').addEventListener('click', function(){ aiBox.classList.toggle('show'); });
  var answers = {
    locations: {
      en: '📍 We have two locations: Noor Maternity Centre, Bani Gala, Islamabad — and Noor Clinic, Mustafa Pharmacy & Noor Maternity Centre, G-11 Markaz, Islamabad. Use the location switcher above to pick yours.',
      ur: '📍 ہمارے دو مقامات ہیں: نور میٹرنٹی سینٹر، بنی گالہ، اسلام آباد — اور نور کلینک، مصطفیٰ فارمیسی و نور میٹرنٹی سینٹر، جی الیون مرکز، اسلام آباد۔'
    },
    booking: {
      en: '🎟️ Tap "Book my token", choose location, service, date and time, then confirm on WhatsApp (0333 5371687). Final confirmation comes from the clinic.',
      ur: '🎟️ ”میرا ٹوکن بک کریں“ پر کلک کریں، مقام، خدمت، تاریخ اور وقت منتخب کریں، پھر واٹس ایپ (0333 5371687) پر تصدیق کریں۔'
    },
    emergency: {
      en: '🚑 For any emergency, call 051 2362908 right away — 24/7. Please do not wait for a token.',
      ur: '🚑 کسی بھی ایمرجنسی میں فوراً 051 2362908 پر کال کریں — چوبیس گھنٹے۔ ٹوکن کا انتظار نہ کریں۔'
    },
    lab: {
      en: '🔬 Our digital lab gives digital reports. Send your test name and address on WhatsApp to request a home sample.',
      ur: '🔬 ہماری ڈیجیٹل لیب ڈیجیٹل رپورٹ دیتی ہے۔ گھر سے سیمپل کے لیے ٹیسٹ کا نام اور پتہ واٹس ایپ پر بھیجیں۔'
    },
    pharmacy: {
      en: '💊 Mustafa Pharmacy is at G-11 Markaz. Send your prescription photo on WhatsApp and collect without waiting.',
      ur: '💊 مصطفیٰ فارمیسی جی الیون مرکز میں ہے۔ نسخے کی تصویر واٹس ایپ پر بھیجیں اور بغیر انتظار حاصل کریں۔'
    }
  };
  document.querySelectorAll('.ai-chips button').forEach(function(btn){
    btn.addEventListener('click', function(){
      var key = btn.getAttribute('data-q');
      var body = document.getElementById('aiBody');
      var me = document.createElement('div');
      me.className = 'msg me';
      me.textContent = btn.textContent;
      body.appendChild(me);
      var reply = document.createElement('div');
      reply.className = 'msg';
      reply.textContent = '…';
      body.appendChild(reply);
      body.scrollTop = body.scrollHeight;
      setTimeout(function(){
        reply.textContent = answers[key][lang];
        body.scrollTop = body.scrollHeight;
      }, 650);
    });
  });

  /* Lightning garden: falling red-rose petals, sparkles & fireflies (capped, gentle) */
  var decor = document.getElementById('heroDecor');
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(decor && !reduced){
    var petalCount = window.innerWidth < 640 ? 14 : 22;
    var tones = ['', ' rose-red', ' rose-soft'];
    for(var i = 0; i < petalCount; i++){
      var petal = document.createElement('span');
      petal.className = 'petal' + tones[i % tones.length];
      var size = 13 + Math.random() * 17;
      petal.style.width = size + 'px';
      petal.style.height = (size * 1.28) + 'px';
      petal.style.left = (Math.random() * 98) + '%';
      petal.style.setProperty('--sway', ((Math.random() * 90) - 45) + 'px');
      petal.style.animationDuration = (9 + Math.random() * 9) + 's';
      petal.style.animationDelay = (-Math.random() * 16) + 's';
      petal.style.opacity = '0';
      decor.appendChild(petal);
    }
    for(var s = 0; s < 20; s++){
      var spark = document.createElement('span');
      spark.className = 'sparkle';
      spark.textContent = '✦';
      spark.style.left = (Math.random() * 97) + '%';
      spark.style.top = (Math.random() * 88) + '%';
      spark.style.fontSize = (10 + Math.random() * 16) + 'px';
      spark.style.animationDuration = (2.2 + Math.random() * 3.4) + 's';
      spark.style.animationDelay = (-Math.random() * 4) + 's';
      decor.appendChild(spark);
    }
    for(var f = 0; f < 12; f++){
      var fly = document.createElement('span');
      fly.className = 'firefly';
      fly.style.left = (Math.random() * 96) + '%';
      fly.style.top = (18 + Math.random() * 74) + '%';
      fly.style.animationDuration = (4.5 + Math.random() * 5) + 's';
      fly.style.animationDelay = (-Math.random() * 6) + 's';
      decor.appendChild(fly);
    }
    document.addEventListener('visibilitychange', function(){
      document.body.classList.toggle('anim-paused', document.hidden);
    });
  }

  /* ===== Mother's Smart Tools ===== */
  function $(id){ return document.getElementById(id); }
  function fmtD(d){ return d.toLocaleDateString('en-GB',{weekday:'short',day:'numeric',month:'short',year:'numeric'}); }
  function addDays(d,n){ return new Date(d.getTime()+n*86400000); }
  function show(id,html){ var b=$(id); if(!b) return; b.innerHTML=html; b.classList.remove('show'); void b.offsetWidth; b.classList.add('show'); }
  function needDate(id){ show(id, lang==='ur' ? 'براہ کرم پہلے تاریخ منتخب کریں۔' : 'Please select a date first. 🌸'); }
  function waLink(msg){ return 'https://wa.me/923335371687?text='+encodeURIComponent(msg); }

  /* Trust marquee: duplicate for seamless loop */
  var tt=$('trustTrack'); if(tt){ tt.innerHTML += tt.innerHTML; }

  /* Tool filters */
  document.querySelectorAll('#toolFilters button').forEach(function(btn){
    btn.addEventListener('click',function(){
      document.querySelectorAll('#toolFilters button').forEach(function(b){b.classList.remove('on')});
      btn.classList.add('on');
      var f=btn.getAttribute('data-filter');
      document.querySelectorAll('.tools-grid .tool').forEach(function(card){
        var cats=(card.getAttribute('data-cat')||'').split(' ');
        card.classList.toggle('hide', f!=='all' && cats.indexOf(f)===-1);
      });
    });
  });

  /* Due date (enhanced, both cards share logic) */
  function dueCalc(inputId,resultId){
    var v=$(inputId).value; if(!v){ needDate(resultId); return; }
    var lmp=new Date(v+'T00:00:00'), due=addDays(lmp,280);
    var days=Math.floor((Date.now()-lmp.getTime())/86400000);
    var week=Math.max(0,Math.min(42,Math.floor(days/7)));
    var left=Math.max(0,280-days);
    var tri=week<14?1:(week<28?2:3);
    var pct=Math.max(0,Math.min(100,Math.round(days/280*100)));
    var visits=[12,16,20,24,28,32,36,38,40].filter(function(w){return w>week});
    var html=(lang==='ur'
      ? '👶 متوقع ڈیلیوری: <b>'+fmtD(due)+'</b><br>🤰 ہفتہ <b>'+week+'</b> • سہ ماہی <b>'+tri+'</b> • باقی دن <b>'+left+'</b>'
      : '👶 Estimated due date: <b>'+fmtD(due)+'</b><br>🤰 Week <b>'+week+'</b> • Trimester <b>'+tri+'</b> • <b>'+left+' days</b> to go');
    html+='<div class="pbar"><i id="dueBar'+resultId+'"></i></div>';
    if(visits.length) html+=(lang==='ur'?'📅 آئندہ معائنوں کے ہفتے: ':'📅 Upcoming antenatal visit weeks: ')+'<b>'+visits.join(', ')+'</b>';
    show(resultId,html);
    setTimeout(function(){ var bar=$('dueBar'+resultId); if(bar) bar.style.width=pct+'%'; },60);
  }
  if($('dueBtn2')) $('dueBtn2').addEventListener('click',function(){ dueCalc('dueLmp2','dueResult2'); });

  /* Ovulation */
  if($('ovBtn')) $('ovBtn').addEventListener('click',function(){
    var v=$('ovLmp').value; if(!v){ needDate('ovResult'); return; }
    var cycle=Math.max(21,Math.min(40,parseInt($('ovCycle').value,10)||28));
    var lmp=new Date(v+'T00:00:00');
    var ov=addDays(lmp,cycle-14), fStart=addDays(ov,-5), fEnd=addDays(ov,1);
    var nextP=addDays(lmp,cycle), test=addDays(nextP,1);
    show('ovResult', lang==='ur'
      ? '🌸 زرخیز دن: <b>'+fmtD(fStart)+' — '+fmtD(fEnd)+'</b><br>🥚 اوویولیشن: <b>'+fmtD(ov)+'</b><br>🌙 اگلی ماہواری: <b>'+fmtD(nextP)+'</b><br>🧪 حمل ٹیسٹ کا دن: <b>'+fmtD(test)+'</b>'
      : '🌸 Fertile window: <b>'+fmtD(fStart)+' — '+fmtD(fEnd)+'</b><br>🥚 Ovulation day: <b>'+fmtD(ov)+'</b><br>🌙 Next period: <b>'+fmtD(nextP)+'</b><br>🧪 Pregnancy test day: <b>'+fmtD(test)+'</b>');
  });

  /* Baby size */
  var babySizes={4:['🌱 Poppy seed','~2 mm','—'],6:['🫘 Lentil','~6 mm','—'],8:['🫐 Raspberry','1.6 cm','1 g'],10:['🍓 Strawberry','3.1 cm','4 g'],12:['🍋 Lime','5.4 cm','14 g'],14:['🍋 Lemon','8.7 cm','43 g'],16:['🥑 Avocado','11.6 cm','100 g'],18:['🫑 Bell pepper','14.2 cm','190 g'],20:['🍌 Banana','25.7 cm','300 g'],22:['🥭 Mango','27.8 cm','430 g'],24:['🌽 Corn cob','30 cm','600 g'],26:['🥬 Lettuce head','35.6 cm','760 g'],28:['🍆 Eggplant','37.6 cm','1 kg'],30:['🥥 Coconut','39.9 cm','1.3 kg'],32:['🍍 Pineapple','42.4 cm','1.7 kg'],34:['🍈 Melon','45 cm','2.1 kg'],36:['🥬 Romaine lettuce','47.4 cm','2.6 kg'],38:['🎃 Small pumpkin','49.8 cm','3.1 kg'],40:['🍉 Watermelon','51.2 cm','3.5 kg']};
  function babySize(){
    var w=parseInt($('bsWeek').value,10); $('bsWeekLbl').textContent=w;
    var keys=Object.keys(babySizes).map(Number).sort(function(a,b){return a-b});
    var k=keys[0]; keys.forEach(function(x){ if(x<=w) k=x; });
    var s=babySizes[k];
    show('bsResult','<span style="font-size:1.5rem">'+s[0]+'</span><br>'+(lang==='ur'?'تقریبی لمبائی':'Approx. length')+': <b>'+s[1]+'</b> • '+(lang==='ur'?'وزن':'Weight')+': <b>'+s[2]+'</b>');
  }
  if($('bsWeek')){ $('bsWeek').addEventListener('input',babySize); babySize(); }

  /* Kick counter */
  var kicks=0,kickStart=null,kickTimer=null;
  function kickTick(){
    if(!kickStart) return;
    var s=Math.floor((Date.now()-kickStart)/1000);
    $('kickTime').textContent=Math.floor(s/60)+':'+('0'+(s%60)).slice(-2);
  }
  if($('kickBtn')) $('kickBtn').addEventListener('click',function(){
    if(!kickStart){ kickStart=Date.now(); kickTimer=setInterval(kickTick,1000); }
    kicks++; $('kickNum').textContent=kicks;
    $('kickBar').style.width=Math.min(100,kicks*10)+'%';
    if(kicks>=10){
      clearInterval(kickTimer);
      var mins=Math.max(1,Math.round((Date.now()-kickStart)/60000));
      show('kickResult', lang==='ur'
        ? '🎉 ماشاءاللہ! 10 حرکات تقریباً <b>'+mins+' منٹ</b> میں مکمل۔ بچہ فعال ہے۔'
        : '🎉 MashAllah! 10 movements in about <b>'+mins+' minutes</b>. Baby is active and well.');
    }
  });
  if($('kickReset')) $('kickReset').addEventListener('click',function(){
    kicks=0; kickStart=null; clearInterval(kickTimer);
    $('kickNum').textContent='0'; $('kickBar').style.width='0'; $('kickTime').textContent='0:00';
    $('kickResult').classList.remove('show');
  });

  /* Contraction timer */
  var conStart=null,conLastStart=null,conCount=0;
  if($('conBtn')) $('conBtn').addEventListener('click',function(){
    var btn=$('conBtn');
    if(!conStart){
      conStart=Date.now(); conCount++;
      var gap=conLastStart?Math.round((conStart-conLastStart)/60000):null;
      conLastStart=conStart;
      btn.innerHTML='⏹ <span>'+(lang==='ur'?'درد ختم ہوا':'Contraction ended')+'</span>';
      show('conResult',(lang==='ur'?'⏱️ درد نمبر ':'⏱️ Contraction #')+'<b>'+conCount+'</b> '+(lang==='ur'?'شروع…':'started…')+(gap!==null?'<br>'+(lang==='ur'?'پچھلے درد سے وقفہ':'Gap since last')+': <b>'+gap+' min</b>':''));
    } else {
      var dur=Math.round((Date.now()-conStart)/1000); conStart=null;
      btn.innerHTML='▶ <span>'+(lang==='ur'?'درد شروع ہوا':'Contraction started')+'</span>';
      show('conResult',(lang==='ur'?'✅ درد نمبر ':'✅ Contraction #')+'<b>'+conCount+'</b> • '+(lang==='ur'?'دورانیہ':'Duration')+': <b>'+dur+' '+(lang==='ur'?'سیکنڈ':'seconds')+'</b><br>'+(lang==='ur'?'اگلے درد پر دوبارہ اسٹارٹ دبائیں۔ 5-1-1 ہو تو کلینک کال کریں۔':'Tap start at the next contraction. If 5-1-1, call the clinic.'));
    }
  });

  /* BMI */
  if($('bmiBtn')) $('bmiBtn').addEventListener('click',function(){
    var h=parseFloat($('bmiH').value),w=parseFloat($('bmiW').value);
    if(!h||!w){ show('bmiResult',lang==='ur'?'براہ کرم قد اور وزن درج کریں۔':'Please enter height and weight. 🌸'); return; }
    var bmi=w/Math.pow(h/100,2);
    var cat=bmi<18.5?'Underweight':(bmi<25?'Healthy range':(bmi<30?'Overweight':'Obese range'));
    var catUr=bmi<18.5?'کم وزن':(bmi<25?'صحت مند حد':(bmi<30?'زیادہ وزن':'موٹاپے کی حد'));
    show('bmiResult','⚖️ BMI: <b>'+bmi.toFixed(1)+'</b> — <b>'+(lang==='ur'?catUr:cat)+'</b>');
  });

  /* Weight gain */
  if($('wgWeek')) $('wgWeek').addEventListener('input',function(){ $('wgWeekLbl').textContent=$('wgWeek').value; });
  if($('wgBtn')) $('wgBtn').addEventListener('click',function(){
    var bmi=parseFloat($('wgBmi').value);
    if(!bmi){ show('wgResult',lang==='ur'?'براہ کرم بی ایم آئی درج کریں۔':'Please enter your BMI. 🌸'); return; }
    var range=bmi<18.5?'12.5–18 kg':(bmi<25?'11.5–16 kg':(bmi<30?'7–11.5 kg':'5–9 kg'));
    show('wgResult', lang==='ur'
      ? '📈 تجویز کردہ کل وزن: <b>'+range+'</b><br>زیادہ تر وزن دوسری اور تیسری سہ ماہی میں بڑھتا ہے۔'
      : '📈 Generally recommended total gain: <b>'+range+'</b><br>Most gain comes in the 2nd and 3rd trimesters, steady and gradual.');
  });

  /* Vaccination */
  if($('vacBtn')) $('vacBtn').addEventListener('click',function(){
    var v=$('vacDob').value; if(!v){ needDate('vacResult'); return; }
    var dob=new Date(v+'T00:00:00');
    var miles=[[0,'At birth — BCG, OPV-0, Hep-B'],[42,'6 weeks — Penta-1, OPV-1, PCV-1, Rota-1'],[70,'10 weeks — Penta-2, OPV-2, PCV-2, Rota-2'],[98,'14 weeks — Penta-3, OPV-3, PCV-3, IPV'],[270,'9 months — Measles-1'],[450,'15 months — Measles-2']];
    var html='💉 <b>'+(lang==='ur'?'ٹیکوں کے مراحل':'Vaccination milestones')+':</b><br>';
    miles.forEach(function(m){ html+='• <b>'+fmtD(addDays(dob,m[0]))+'</b> — '+m[1]+'<br>'; });
    html+='<a target="_blank" rel="noopener" style="color:#9d174d;text-decoration:underline" href="'+waLink('Assalamualaikum Noor Clinic, please confirm my baby vaccination schedule. Birth date: '+v)+'">'+(lang==='ur'?'واٹس ایپ پر تصدیق کریں':'Confirm on WhatsApp')+'</a>';
    show('vacResult',html);
  });

  /* Hospital bag */
  function bagUpdate(){
    var boxes=document.querySelectorAll('#bagList input[type=checkbox]');
    var done=0,left=[];
    boxes.forEach(function(b){
      if(b.checked) done++;
      else left.push(b.parentElement.textContent.trim());
    });
    var pct=boxes.length?Math.round(done/boxes.length*100):0;
    $('bagBar').style.width=pct+'%'; $('bagPct').textContent=pct+'%';
    var msg=pct===100
      ? 'Assalamualaikum Noor Clinic, my hospital bag is 100% packed and ready. Please guide me for admission.'
      : 'Assalamualaikum Noor Clinic, I am packing my hospital bag ('+pct+'% done). Still to pack: '+left.join(', ')+'.';
    $('bagWa').href=waLink(msg);
  }
  document.querySelectorAll('#bagList input[type=checkbox]').forEach(function(b){ b.addEventListener('change',bagUpdate); });
  if($('bagList')) bagUpdate();

  /* Water */
  if($('watBtn')) $('watBtn').addEventListener('click',function(){
    var w=parseFloat($('watW').value);
    if(!w){ show('watResult',lang==='ur'?'براہ کرم وزن درج کریں۔':'Please enter your weight. 🌸'); return; }
    var litres=(w*0.033), glasses=Math.round(litres*1000/250);
    show('watResult', lang==='ur'
      ? '💧 تقریباً <b>'+litres.toFixed(1)+' لیٹر</b> روزانہ — یعنی <b>'+glasses+' گلاس</b> (250 ملی لیٹر فی گلاس)۔'
      : '💧 About <b>'+litres.toFixed(1)+' litres</b> a day — roughly <b>'+glasses+' glasses</b> (250 ml each). Sip through the day. 🌸');
  });

  /* Period tracker */
  if($('perBtn')) $('perBtn').addEventListener('click',function(){
    var v=$('perLmp').value; if(!v){ needDate('perResult'); return; }
    var cycle=Math.max(21,Math.min(40,parseInt($('perCycle').value,10)||28));
    var lmp=new Date(v+'T00:00:00'), html='🌙 <b>'+(lang==='ur'?'اگلی متوقع تاریخیں':'Next expected periods')+':</b><br>';
    for(var i=1;i<=3;i++) html+='• <b>'+fmtD(addDays(lmp,cycle*i))+'</b><br>';
    show('perResult',html);
  });

  /* Reminder maker */
  if($('remBtn')) $('remBtn').addEventListener('click',function(){
    var d=$('remDate').value; if(!d){ needDate('remResult'); return; }
    var t=$('remTime').value||'11:00', svc=$('remSvc').value;
    var msg='Assalamualaikum Noor Clinic, please remind me about my '+svc+' on '+d+' at '+t+'. JazakAllah.';
    show('remResult','🔔 <b>'+svc+'</b><br>📅 '+fmtD(new Date(d+'T00:00:00'))+' • 🕐 '+t+
      '<br><a target="_blank" rel="noopener" style="color:#9d174d;text-decoration:underline" href="'+waLink(msg)+'">'+(lang==='ur'?'واٹس ایپ پر یاد دہانی بھیجیں':'Send reminder request on WhatsApp')+'</a>');
  });

  /* Symptom navigator (guidance only, no diagnosis) */
  var symGuide={
    nausea:{en:'🤢 Small frequent meals, ginger tea and rest often help. If you cannot keep fluids down for 24 hours, book a visit or call us.',ur:'🤢 تھوڑا تھوڑا کھانا، ادرک کی چائے اور آرام مدد کرتا ہے۔ اگر 24 گھنٹے پانی نہ رکے تو ملاقات بک کریں یا کال کریں۔',red:false},
    backpain:{en:'🦴 Gentle walking, warm compress and good posture help. Severe or one-sided pain with fever needs a visit.',ur:'🦴 ہلکی چہل قدمی، گرم ٹکور اور درست نشست مدد کرتی ہے۔ شدید درد یا بخار ہو تو معائنہ ضروری ہے۔',red:false},
    swelling:{en:'🦶 Rest with feet raised and drink water. Sudden swelling of face/hands with headache is a red flag — call at once.',ur:'🦶 پاؤں اونچے رکھ کر آرام کریں اور پانی پئیں۔ چہرے/ہاتھوں کی اچانک سوجن اور سر درد خطرہ ہے — فوراً کال کریں۔',red:false},
    headache:{en:'🤕 Rest in a quiet dark room and drink water. Severe headache, vision changes or high BP — call immediately.',ur:'🤕 پرسکون کمرے میں آرام اور پانی پئیں۔ شدید سر درد، نظر کی تبدیلی یا بلند بلڈ پریشر — فوراً کال کریں۔',red:false},
    fever:{en:'🌡️ Fever in pregnancy should always be checked. Call Noor Clinic today for guidance.',ur:'🌡️ حمل میں بخار ہمیشہ چیک ہونا چاہیے۔ آج ہی نور کلینک کال کریں۔',red:false},
    bleeding:{en:'🩸 RED FLAG: Any bleeding in pregnancy needs immediate care. Call 051 2362908 now or come to Noor Clinic at once.',ur:'🩸 خطرہ: حمل میں خون آنا فوری دیکھ بھال مانگتا ہے۔ ابھی 051 2362908 پر کال کریں یا فوراً نور کلینک آئیں۔',red:true},
    lessmove:{en:'👣 RED FLAG: Baby moving much less than usual needs same-day checking. Call 051 2362908 now — do not wait till morning.',ur:'👣 خطرہ: بچے کی حرکت معمول سے بہت کم ہو تو اسی دن معائنہ ضروری ہے۔ ابھی 051 2362908 پر کال کریں۔',red:true},
    water:{en:'💦 RED FLAG: Water leaking before labour needs immediate care. Note the colour/time and call 051 2362908 now.',ur:'💦 خطرہ: درد سے پہلے پانی آنا فوری دیکھ بھال مانگتا ہے۔ رنگ اور وقت نوٹ کریں اور ابھی 051 2362908 پر کال کریں۔',red:true}
  };
  document.querySelectorAll('#symChips button').forEach(function(btn){
    btn.addEventListener('click',function(){
      document.querySelectorAll('#symChips button').forEach(function(b){b.classList.remove('on')});
      btn.classList.add('on');
      var g=symGuide[btn.getAttribute('data-sym')];
      show('symResult',(g.red?'<b style="color:#b91c1c">':'')+g[lang]+(g.red?'</b>':''));
    });
  });

  /* Lab report status (demo lookup, honest) */
  if($('labBtn')) $('labBtn').addEventListener('click',function(){
    var tok=($('labToken').value||'').trim().toUpperCase();
    if(!tok){ show('labResult',lang==='ur'?'براہ کرم لیب ٹوکن درج کریں۔':'Please enter your lab token. 🌸'); return; }
    var msg='Assalamualaikum Noor Clinic, please share my lab report status. Token: '+tok;
    show('labResult','🧪 '+(lang==='ur'?'ٹوکن':'Token')+': <b>'+tok+'</b><br>'+
      (lang==='ur'?'آپ کی رپورٹ کی حتمی تصدیق کلینک سے ہوگی۔':'Final confirmation comes from the clinic.')+
      '<br><a target="_blank" rel="noopener" style="color:#9d174d;text-decoration:underline" href="'+waLink(msg)+'">'+(lang==='ur'?'واٹس ایپ پر رپورٹ مانگیں':'Ask for report on WhatsApp')+'</a>');
  });

  /* Pharmacy refill */
  if($('refBtn')) $('refBtn').addEventListener('click',function(){
    var tabs=parseFloat($('refTabs').value),dose=parseFloat($('refDose').value);
    if(!tabs||!dose){ show('refResult',lang==='ur'?'براہ کرم گولیاں اور خوراک درج کریں۔':'Please enter tablets and daily dose. 🌸'); return; }
    var days=Math.floor(tabs/dose), refill=addDays(new Date(),Math.max(0,days-2)), runsOut=addDays(new Date(),days);
    var msg='Assalamualaikum Mustafa Pharmacy (Noor Clinic G-11), please prepare my refill. I will need it by '+fmtD(refill)+'.';
    show('refResult', (lang==='ur'
      ? '💊 دوائی ختم ہوگی: <b>'+fmtD(runsOut)+'</b><br>🔔 ریفل کی تاریخ: <b>'+fmtD(refill)+'</b>'
      : '💊 Medicine runs out: <b>'+fmtD(runsOut)+'</b><br>🔔 Refill by: <b>'+fmtD(refill)+'</b>')+
      '<br><a target="_blank" rel="noopener" style="color:#9d174d;text-decoration:underline" href="'+waLink(msg)+'">'+(lang==='ur'?'واٹس ایپ پر ریفل آرڈر کریں':'Order refill on WhatsApp')+'</a>');
  });

})();
</script>
</body>
</html>
