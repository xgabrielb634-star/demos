<?php
$d=json_decode(file_get_contents(__DIR__.'/dados/site.json'),true);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function foto($f){return (strpos($f,'up/')===0?'':'img/').$f;}
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($d['nome'])?></title>
<meta name="description" content="Estilótica Green, ótica no Santa Rita em Macapá: óculos de grau e de sol, lentes com filtro azul, antirreflexo e fotossensíveis, sobrelentes e consertos. Óculos a partir de R$ 249,99.">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;600;800&family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark;--bg:#04130b;--bg2:#071d11;--card:#0b2617cc;--ink:#eef6f0;--mut:#9fbaa8;--g:#16a34a;--g2:#4ade80;--gold:#e0b23c;--gold2:#ffe08a;--line:#ffffff1a}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{margin:0;background:var(--bg);color:var(--ink);font:16.5px/1.6 Manrope,system-ui,sans-serif;overflow-x:clip}
img{max-width:100%;display:block}
a{color:inherit}
h1,h2,h3{font-family:Sora,Manrope,sans-serif;line-height:1.06;margin:0;letter-spacing:-.02em}
h2{font-size:clamp(32px,4.6vw,52px);font-weight:800}
.gold{background:linear-gradient(100deg,var(--gold) 0%,var(--gold2) 45%,var(--gold) 90%);background-size:200% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 6s linear infinite}
@keyframes shine{to{background-position:-200% 0}}
.band{position:relative;padding-block:clamp(56px,8vw,120px);padding-left:max(5vw,16px);padding-right:max(5vw,16px)}
.in{max-width:1240px;margin:0 auto;position:relative}
.kick{display:inline-flex;align-items:center;gap:8px;color:var(--g2);font-weight:800;font-size:14px;margin-bottom:14px}
.kick::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--g2);box-shadow:0 0 0 0 #4ade8099;animation:ping 2s infinite}
@keyframes ping{70%{box-shadow:0 0 0 10px #4ade8000}100%{box-shadow:0 0 0 0 #4ade8000}}
.lead{color:var(--mut);font-size:18px;max-width:42em;margin:16px 0 0}
.btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:50px;padding:0 24px;border-radius:999px;font-weight:800;text-decoration:none;border:0;cursor:pointer;overflow:hidden;transition:transform .25s,box-shadow .25s}
.btn.wa{background:linear-gradient(120deg,var(--gold),var(--gold2));color:#1b1404;box-shadow:0 10px 30px #e0b23c40}
.btn.wa::after{content:"";position:absolute;inset:0;background:linear-gradient(100deg,transparent 30%,#ffffff90 50%,transparent 70%);transform:translateX(-120%);animation:sweep 3.5s ease-in-out infinite}
@keyframes sweep{60%,100%{transform:translateX(120%)}}
.btn.ghost{border:1px solid var(--line);background:#ffffff0d;color:var(--ink);backdrop-filter:blur(8px)}
.btn:hover{transform:translateY(-3px)}
a:focus-visible,.btn:focus-visible,button:focus-visible{outline:3px solid var(--gold);outline-offset:3px}
/* fundo vivo */
.aurora{position:fixed;inset:0;z-index:-1;overflow:hidden;background:radial-gradient(60% 50% at 80% 0%,#0f3d24 0,transparent 70%),var(--bg)}
.aurora i{position:absolute;width:46vmax;height:46vmax;border-radius:50%;opacity:.35;mix-blend-mode:screen}
.aurora i:nth-child(1){background:radial-gradient(circle,#16a34a 0,transparent 65%);left:-12vmax;top:10vh;animation:drift 18s ease-in-out infinite alternate}
.aurora i:nth-child(2){background:radial-gradient(circle,#e0b23c 0,transparent 65%);right:-16vmax;top:40vh;opacity:.18;animation:drift 22s ease-in-out infinite alternate-reverse}
@keyframes drift{to{transform:translate(8vmax,-6vmax) scale(1.15)}}
.grid-bg{position:fixed;inset:0;z-index:-1;background-image:linear-gradient(#ffffff08 1px,transparent 1px),linear-gradient(90deg,#ffffff08 1px,transparent 1px);background-size:56px 56px;mask-image:radial-gradient(ellipse at 50% 0%,#000 0,transparent 75%)}
/* barra de progresso + nav */
#prog{position:fixed;top:0;left:0;height:3px;width:0;z-index:20;background:linear-gradient(90deg,var(--g2),var(--gold2))}
nav{position:sticky;top:0;z-index:10;padding:12px max(5vw,16px);transition:background .3s,backdrop-filter .3s}
nav.on{background:#04130bcc;backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
nav .in{display:flex;align-items:center;gap:20px}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;font-family:Sora,sans-serif;font-weight:800;font-size:19px}
.brand img{width:42px;height:42px;border-radius:50%;box-shadow:0 0 0 2px var(--gold),0 0 24px #e0b23c66}
.links{display:flex;gap:6px;margin-left:auto}
.links a{text-decoration:none;font-weight:600;font-size:15px;padding:8px 14px;border-radius:999px;color:var(--mut);transition:.2s}
.links a:hover,.links a.act{color:var(--ink);background:#ffffff12}
nav .btn{min-height:42px;padding:0 18px;font-size:14px}
@media(max-width:820px){.links{display:none}.brand{margin-right:auto}}
/* hero */
.hero{padding-top:clamp(20px,4vw,48px);min-height:calc(100svh - 70px);display:grid;align-items:center}
.hero .in{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(24px,4vw,56px);align-items:center;width:100%}
.hero h1{font-size:clamp(42px,6.4vw,82px);font-weight:800}
.hero h1 .l{display:block;overflow:hidden}
.hero h1 .l span{display:inline-block;animation:up 1s cubic-bezier(.2,.8,.2,1) both}
.hero h1 .l:nth-child(2) span{animation-delay:.12s}.hero h1 .l:nth-child(3) span{animation-delay:.24s}
@keyframes up{from{transform:translateY(105%)}}
.hero p{font-size:18.5px;color:var(--mut);max-width:32em;margin:22px 0 30px;animation:fade 1s .4s both}
.hero .cta{display:flex;flex-wrap:wrap;gap:12px;animation:fade 1s .55s both}
@keyframes fade{from{opacity:0;transform:translateY(16px)}}
.stats{display:flex;flex-wrap:wrap;gap:28px;margin-top:38px;animation:fade 1s .7s both}
.stats div{border-left:2px solid var(--gold);padding-left:14px}
.stats b{display:block;font-family:Sora,sans-serif;font-size:26px}
.stats span{color:var(--mut);font-size:14px}
.stage{position:relative;aspect-ratio:4/5;max-height:76svh;justify-self:center;width:100%;perspective:1200px}
.stage .ph{position:absolute;inset:6% 4% 0 14%;border-radius:32px;overflow:hidden;box-shadow:0 40px 80px #000a,0 0 0 1px var(--line);transform-style:preserve-3d;transition:transform .2s ease-out;animation:fade 1.1s .2s both}
.stage .ph img{width:100%;height:100%;object-fit:cover;transform:scale(1.08)}
.stage .ph::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,#04130bcc)}
.ring{position:absolute;inset:-2% -2% -6% 4%;border-radius:50%;border:1px dashed #e0b23c55;animation:spin 40s linear infinite}
.ring::before{content:"";position:absolute;top:-6px;left:50%;width:12px;height:12px;border-radius:50%;background:var(--gold2);box-shadow:0 0 20px var(--gold)}
@keyframes spin{to{transform:rotate(360deg)}}
.chip{position:absolute;display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:18px;background:#0b2617d9;backdrop-filter:blur(10px);border:1px solid var(--line);font-weight:700;font-size:14px;box-shadow:0 14px 34px #0008;animation:float 5s ease-in-out infinite}
.chip small{display:block;color:var(--mut);font-weight:600;font-size:12px}
.chip .dot{width:36px;height:36px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--g),#0c5f2c)}
.chip .dot svg{width:20px;height:20px;stroke:#fff;fill:none;stroke-width:2.4}
.c1{left:0;top:16%}.c2{right:-2%;top:42%;animation-delay:-1.6s}.c3{left:6%;bottom:8%;animation-delay:-3s}
@keyframes float{50%{transform:translateY(-12px)}}
.glasses{position:absolute;right:4%;top:-2%;width:44%;filter:drop-shadow(0 12px 22px #000a);animation:float 6s ease-in-out infinite,tilt 9s ease-in-out infinite}
@keyframes tilt{50%{rotate:-8deg}}
@media(max-width:860px){.hero{min-height:0}.hero .in{grid-template-columns:1fr}.stage{max-width:460px}}
/* letreiro */
.marq{border-block:1px solid var(--line);background:#071d11;overflow:hidden;padding:18px 0}
.marq .t{display:flex;gap:48px;width:max-content;animation:mq 28s linear infinite;font-family:Sora,sans-serif;font-weight:600;font-size:clamp(18px,2.4vw,26px);white-space:nowrap}
.marq .t span{display:flex;align-items:center;gap:48px}.marq .t span::after{content:"✦";color:var(--gold)}
@keyframes mq{to{transform:translateX(-50%)}}
/* serviços */
.svcs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:18px;margin-top:40px}
.svc{position:relative;padding:28px;border-radius:24px;background:var(--card);border:1px solid var(--line);overflow:hidden;transition:transform .3s,border-color .3s}
.svc::before{content:"";position:absolute;inset:0;background:radial-gradient(400px circle at var(--x,50%) var(--y,0%),#e0b23c26,transparent 45%);opacity:0;transition:opacity .3s}
.svc:hover{transform:translateY(-6px);border-color:#e0b23c66}.svc:hover::before{opacity:1}
.svc .ic{width:56px;height:56px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(135deg,#16a34a33,#e0b23c33);border:1px solid var(--line)}
.svc .ic svg{width:30px;height:30px;stroke:var(--gold2);fill:none;stroke-width:2.2}
.svc h3{font-size:22px;margin:18px 0 8px}
.svc p{margin:0;color:var(--mut)}
.svc .n{position:absolute;right:20px;top:16px;font-family:Sora,sans-serif;font-size:44px;font-weight:800;color:#ffffff0d}
/* simulador */
.sim .in{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(24px,5vw,64px);align-items:center}
.lab{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/3;border:1px solid var(--line);box-shadow:0 30px 70px #000a;user-select:none;touch-action:pan-y}
.lab img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.lab .fx{position:absolute;inset:0;clip-path:inset(0 0 0 var(--cut,50%));transition:filter .5s}
.lab .fx img{transition:filter .5s}
.lab .bar{position:absolute;top:0;bottom:0;left:var(--cut,50%);width:2px;background:var(--gold2);box-shadow:0 0 18px var(--gold)}
.lab .knob{position:absolute;top:50%;left:var(--cut,50%);width:48px;height:48px;margin:-24px 0 0 -24px;border-radius:50%;background:var(--gold);display:grid;place-items:center;color:#1b1404;font-weight:800;cursor:ew-resize;box-shadow:0 8px 24px #0009}
.lab .tag{position:absolute;top:14px;padding:6px 12px;border-radius:999px;background:#000a;font-size:13px;font-weight:700}
.lab .tl{left:14px}.lab .tr{right:14px;color:var(--gold2)}
.scan{position:absolute;left:0;right:0;height:80px;background:linear-gradient(180deg,transparent,#4ade8033,transparent);animation:scan 3.5s ease-in-out infinite;pointer-events:none}
@keyframes scan{0%{top:-80px}100%{top:100%}}
.modes{display:flex;flex-wrap:wrap;gap:10px;margin:26px 0}
.modes button{min-height:46px;padding:0 18px;border-radius:999px;border:1px solid var(--line);background:#ffffff0d;color:var(--ink);font:700 15px Manrope,sans-serif;cursor:pointer;transition:.25s}
.modes button[aria-pressed=true]{background:linear-gradient(120deg,var(--gold),var(--gold2));color:#1b1404;border-color:transparent}
.desc{min-height:3.4em;color:var(--mut);font-size:17px}
@media(max-width:860px){.sim .in{grid-template-columns:1fr}}
/* vitrine carrossel */
.rail{display:flex;gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;padding:40px 0 18px;scrollbar-width:none}
.rail::-webkit-scrollbar{display:none}
.card{flex:0 0 clamp(240px,28vw,320px);scroll-snap-align:start;position:relative;border-radius:26px;overflow:hidden;aspect-ratio:3/4;border:1px solid var(--line);transform-style:preserve-3d;transition:transform .2s ease-out}
.card img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.card:hover img{transform:scale(1.07)}
.card figcaption{position:absolute;left:14px;right:14px;bottom:14px;padding:12px 16px;border-radius:16px;background:#04130bcc;backdrop-filter:blur(8px);border:1px solid var(--line);font-weight:700}
.card figcaption small{display:block;color:var(--gold2);font-weight:600}
.arrows{display:flex;gap:10px}
.arrows button{width:48px;height:48px;border-radius:50%;border:1px solid var(--line);background:#ffffff0d;color:var(--ink);font-size:20px;cursor:pointer}
.arrows button:hover{background:var(--gold);color:#1b1404}
.head{display:flex;flex-wrap:wrap;gap:20px;justify-content:space-between;align-items:end}
/* oferta */
.offer{border-radius:32px;padding:clamp(28px,5vw,60px);background:linear-gradient(120deg,#0e3a22,#0a2616 50%,#2a2208);border:1px solid #e0b23c44;display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:30px;align-items:center;overflow:hidden;position:relative}
.offer::before{content:"";position:absolute;width:520px;height:520px;right:-160px;top:-200px;border-radius:50%;background:radial-gradient(circle,#e0b23c40,transparent 65%)}
.price{font-family:Sora,sans-serif;font-weight:800;font-size:clamp(54px,8vw,104px);line-height:1}
.price small{font-size:.32em;color:var(--mut);display:block;font-weight:600;margin-bottom:8px}
.offer ul{list-style:none;padding:0;margin:0;display:grid;gap:12px;position:relative}
.offer li{display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:16px;background:#ffffff0d;border:1px solid var(--line)}
.offer li::before{content:"✓";color:var(--g2);font-weight:800}
@media(max-width:860px){.offer{grid-template-columns:1fr}}
/* passos */
.steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-top:44px;position:relative}
.steps::before{content:"";position:absolute;top:27px;left:28px;right:28px;height:2px;background:linear-gradient(90deg,var(--g2),var(--gold));transform-origin:left;transform:scaleX(var(--p,0));transition:transform 1.4s ease}
.step .k{position:relative;width:56px;height:56px;border-radius:50%;display:grid;place-items:center;font-family:Sora,sans-serif;font-weight:800;background:var(--bg2);border:2px solid var(--gold);color:var(--gold2)}
.step h3{font-size:20px;margin:18px 0 6px}.step p{margin:0;color:var(--mut)}
@media(max-width:860px){.steps{grid-template-columns:1fr 1fr}.steps::before{display:none}}
@media(max-width:480px){.steps{grid-template-columns:1fr}}
/* visita */
.visit{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(24px,4vw,48px);align-items:stretch}
.info{display:grid;gap:14px;margin:26px 0}
.info div{padding:18px 20px;border-radius:18px;background:var(--card);border:1px solid var(--line)}
.info small{display:block;color:var(--mut);font-weight:600}.info strong{font-size:18px}
.mapc{position:relative;display:block;min-height:380px;border-radius:28px;overflow:hidden;border:1px solid var(--line);text-decoration:none}
.mapc img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s}
.mapc:hover img{transform:scale(1.05)}
.pin{position:absolute;left:50%;top:42%;width:64px;height:64px;margin-left:-32px;border-radius:50% 50% 50% 0;rotate:-45deg;background:linear-gradient(135deg,var(--gold2),var(--gold));box-shadow:0 0 0 0 #e0b23c88;animation:bounce 2s ease-in-out infinite,ping2 2s infinite}
.pin::after{content:"";position:absolute;inset:20px;border-radius:50%;background:#04130b}
@keyframes bounce{50%{translate:0 -12px}}
@keyframes ping2{70%{box-shadow:0 0 0 26px #e0b23c00}100%{box-shadow:0 0 0 0 #e0b23c00}}
.mapc .btn{position:absolute;left:50%;bottom:24px;transform:translateX(-50%);white-space:nowrap}
@media(max-width:860px){.visit{grid-template-columns:1fr}}
footer{border-top:1px solid var(--line);padding:40px max(5vw,16px) 110px;color:var(--mut)}
footer .in{display:flex;flex-wrap:wrap;gap:20px 40px;justify-content:space-between;align-items:center}
footer img{width:60px;height:60px;border-radius:50%;box-shadow:0 0 0 2px var(--gold)}
.float{position:fixed;right:18px;bottom:18px;z-index:15;width:62px;height:62px;border-radius:50%;background:#25d366;display:grid;place-items:center;box-shadow:0 10px 30px #0007;animation:ping3 2.4s infinite}
@keyframes ping3{70%{box-shadow:0 0 0 16px #25d36600}100%{box-shadow:0 0 0 0 #25d36600}}
.float svg{width:32px;height:32px;fill:#fff}
.previa{background:#000;color:#bbb;text-align:center;font-size:13px;padding:6px 16px}
/* revelar ao rolar */
.js .rv{opacity:0;transform:translateY(40px);transition:opacity .9s ease,transform .9s cubic-bezier(.2,.8,.2,1)}
.js .rv.vis{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}.js .rv{opacity:1;transform:none}}
</style>
</head>
<body>
<div class="aurora"><i></i><i></i></div><div class="grid-bg"></div>
<div id="prog"></div>
<?php if(trim($d['aviso'])!==''): ?><div class="previa"><?=e($d['aviso'])?></div><?php endif; ?>

<nav id="nav"><div class="in">
  <a class="brand" href="#inicio"><img src="img/logo.jpg" alt="Logo Estilótica">Estilótica Green</a>
  <div class="links"><a href="#servicos">Serviços</a><a href="#lentes">Lentes</a><a href="#vitrine">Vitrine</a><a href="#oferta">Ofertas</a><a href="#visita">Contato</a></div>
  <a class="btn wa" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20saber%20mais%20sobre%20os%20%C3%B3culos." target="_blank" rel="noopener">WhatsApp</a>
</div></nav>

<header class="band hero" id="inicio"><div class="in">
  <div>
    <div class="kick">Ótica no Santa Rita · Macapá</div>
    <h1><span class="l"><span>Veja o mundo</span></span><span class="l"><span>com <em class="gold" style="font-style:normal">estilo</em></span></span><span class="l"><span>e nitidez.</span></span></h1>
    <p><?=e($d['descricao'])?></p>
    <div class="cta">
      <a class="btn wa" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Quero%20fazer%20um%20or%C3%A7amento%20de%20%C3%B3culos." target="_blank" rel="noopener">Fazer orçamento</a>
      <a class="btn ghost" href="#lentes">Testar as lentes</a>
    </div>
    <div class="stats">
      <div><b><?=e($d['preco'])?></b><span>óculos a partir de</span></div>
      <div><b>3 tipos</b><span>de lente tecnológica</span></div>
      <div><b>Crédito e débito</b><span>formas de pagamento</span></div>
    </div>
  </div>
  <div class="stage" id="stage">
    <div class="ring"></div>
    <div class="ph" id="ph"><img src="<?=e(foto($d['foto_principal']))?>" alt="Foto principal da <?=e($d['nome'])?>"></div>
    <svg class="glasses" viewBox="0 0 220 90" aria-hidden="true"><defs><linearGradient id="gg" x1="0" x2="1"><stop offset="0" stop-color="#ffe08a"/><stop offset="1" stop-color="#c8931f"/></linearGradient><linearGradient id="lens" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4ade80" stop-opacity=".55"/><stop offset="1" stop-color="#0c5f2c" stop-opacity=".85"/></linearGradient></defs><path d="M12 30h196" stroke="url(#gg)" stroke-width="6" stroke-linecap="round"/><rect x="18" y="24" width="78" height="54" rx="24" fill="url(#lens)" stroke="url(#gg)" stroke-width="7"/><rect x="124" y="24" width="78" height="54" rx="24" fill="url(#lens)" stroke="url(#gg)" stroke-width="7"/><path d="M96 40q14-10 28 0" fill="none" stroke="url(#gg)" stroke-width="6"/><path d="M30 34l14 0M136 34l14 0" stroke="#fff" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/></svg>
    <div class="chip c1"><span class="dot"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></span><div>Filtro azul<small>para telas</small></div></div>
    <div class="chip c2"><span class="dot"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/></svg></span><div>Fotossensível<small>escurece no sol</small></div></div>
    <div class="chip c3"><span class="dot"><svg viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg></span><div>Consertos<small>e ajustes</small></div></div>
  </div>
</div></header>

<div class="marq" aria-hidden="true"><div class="t">
  <span>Óculos de grau</span><span>Óculos de sol</span><span>Filtro de luz azul</span><span>Antirreflexo</span><span>Lentes fotossensíveis</span><span>Sobrelentes</span><span>Consertos</span>
  <span>Óculos de grau</span><span>Óculos de sol</span><span>Filtro de luz azul</span><span>Antirreflexo</span><span>Lentes fotossensíveis</span><span>Sobrelentes</span><span>Consertos</span>
</div></div>

<section class="band" id="servicos"><div class="in">
  <div class="rv"><div class="kick">Serviços</div><h2>Tudo para os seus olhos<br><span class="gold">num lugar só</span></h2>
  <p class="lead">Do óculos do dia a dia ao de sol, a gente ajuda você a escolher a armação que valoriza o seu rosto e faz a lente certa para a sua receita.</p></div>
  <div class="svcs" id="svcs"></div>
</div></section>

<section class="band sim" id="lentes"><div class="in">
  <div class="rv">
    <div class="lab" id="lab">
      <img src="img/sobrelente.jpg" alt="Cliente com óculos e sobrelente">
      <div class="fx" id="fx"><img src="img/sobrelente.jpg" alt="" id="fximg"></div>
      <div class="scan"></div>
      <span class="tag tl">Sem tratamento</span><span class="tag tr" id="tagr">Filtro azul</span>
      <div class="bar"></div><div class="knob" id="knob" role="slider" tabindex="0" aria-label="Comparar antes e depois" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">⇆</div>
    </div>
  </div>
  <div class="rv">
    <div class="kick">Simulador de lentes</div>
    <h2>Teste a lente<br><span class="gold">antes de levar</span></h2>
    <p class="lead">Arraste a barra na foto e troque o tipo de lente para ver a diferença.</p>
    <div class="modes" id="modes"></div>
    <p class="desc" id="desc"></p>
    <a class="btn wa" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Quero%20saber%20o%20valor%20das%20lentes%20para%20a%20minha%20receita." target="_blank" rel="noopener">Mandar minha receita</a>
  </div>
</div></section>

<section class="band" id="vitrine"><div class="in">
  <div class="head rv"><div><div class="kick">Vitrine</div><h2>Modelos que <span class="gold">saíram da loja</span></h2></div>
  <div class="arrows"><button id="prev" aria-label="Anterior">←</button><button id="next" aria-label="Próximo">→</button></div></div>
  <div class="rail" id="rail"></div>
</div></section>

<section class="band" id="oferta"><div class="in">
  <div class="offer rv">
    <div>
      <div class="kick">Oferta</div>
      <div class="price"><small>Óculos a partir de</small><span class="gold"><?=e($d['preco'])?></span></div>
      <p class="lead"><?=e($d['promocao'])?>*</p>
      <p style="margin-top:24px"><a class="btn wa" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Quero%20aproveitar%20a%20promo%C3%A7%C3%A3o." target="_blank" rel="noopener">Quero aproveitar</a></p>
    </div>
    <ul><li>Armações modernas para todos os estilos</li><li>Lentes com filtro azul, antirreflexo e fotossensíveis</li><li>Pagamento no cartão de crédito ou débito</li><li>Sobrelentes e consertos de óculos</li></ul>
  </div>
</div></section>

<section class="band" id="passos"><div class="in">
  <div class="rv"><div class="kick">Como funciona</div><h2>Seu óculos novo em <span class="gold">4 passos</span></h2></div>
  <div class="steps" id="steps"></div>
</div></section>

<section class="band" id="visita"><div class="in visit">
  <div class="rv">
    <div class="kick">Contato</div>
    <h2>Venha <span class="gold">experimentar</span></h2>
    <div class="info">
      <div><small>Endereço</small><strong><?=e($d['endereco'])?></strong><br><?=e($d['referencia'])?></div>
      <div><small>Horário</small><strong><?=e($d['horario'])?></strong></div>
      <div><small>WhatsApp e telefone</small><strong><?=e($d['telefone'])?></strong></div>
      <div><small>Instagram</small><strong><a href="https://www.instagram.com/<?=e($d['instagram'])?>/" target="_blank" rel="noopener">@<?=e($d['instagram'])?></a></strong></div>
    </div>
    <a class="btn wa" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Qual%20o%20hor%C3%A1rio%20de%20hoje%3F" target="_blank" rel="noopener">Falar com a loja</a>
  </div>
  <a class="mapc rv" href="https://www.google.com/maps/search/?api=1&query=<?=urlencode($d['endereco'].' Macapá AP')?>" target="_blank" rel="noopener" aria-label="Abrir o endereço no Google Maps">
    <img src="img/reinauguracao.jpg" alt="">
    <span class="pin"></span>
    <span class="btn wa">Abrir no Google Maps</span>
  </a>
</div></section>

<footer><div class="in">
  <img src="img/logo.jpg" alt="Logo Estilótica">
  <div><strong style="color:var(--ink)">Estilótica Green</strong><br><?=e($d['endereco'])?> · Macapá, AP</div>
  <small>*Consulte as condições da promoção na loja.<br>Site por Gabri Edits · Macapá</small>
</div></footer>

<a class="float" href="https://wa.me/<?=e($d['whatsapp'])?>?text=Ol%C3%A1!%20Vim%20pelo%20site." target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><svg viewBox="0 0 32 32"><path d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6a10.6 10.6 0 0 1-5.4-1.5l-.4-.2-3.9 1 1-3.8-.2-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.5 6.5 0 0 0 1.3 3.4 14.6 14.6 0 0 0 5.6 5c2.1.9 2.9 1 4 .8a3.4 3.4 0 0 0 2.2-1.6 2.8 2.8 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3z"/></svg></a>

<script>
{
const $=s=>document.querySelector(s);
const ICON={grau:'<circle cx="7" cy="14" r="4.5"/><circle cx="17" cy="14" r="4.5"/><path d="M11.5 13.5q.5-1 1 0M2.5 13l1.5-5h3M21.5 13l-1.5-5h-3"/>',sol:'<path d="M2 11h20l-1.6 5a3 3 0 0 1-3 2h-1.6a3 3 0 0 1-2.8-2.4 3 3 0 0 1-2.8 2.4H8.6a3 3 0 0 1-3-2z"/><path d="M12 4v3M6 5l1.4 2M18 5l-1.4 2"/>',sobre:'<circle cx="7" cy="14" r="4.5"/><circle cx="17" cy="14" r="4.5"/><path d="M2 8h20" stroke-dasharray="2 2"/><path d="M7 9V6M17 9V6"/>',conserto:'<path d="M15 3a5 5 0 0 0-4.6 6.8L3 17.2a2 2 0 0 0 2.8 2.8l7.4-7.4A5 5 0 0 0 20 8l-3 1-2-2z"/>'};
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const SV=<?=json_encode(array_map(fn($s)=>[$s['icone'],$s['titulo'],$s['texto']],$d['servicos']),JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
$('#svcs').innerHTML=SV.map((s,i)=>`<div class="svc rv" style="transition-delay:${i*.1}s"><span class="n">0${i+1}</span><div class="ic"><svg viewBox="0 0 24 24">${ICON[s[0]]||ICON.grau}</svg></div><h3>${esc(s[1])}</h3><p>${esc(s[2])}</p></div>`).join('');
document.querySelectorAll('.svc').forEach(c=>c.addEventListener('pointermove',e=>{const r=c.getBoundingClientRect();c.style.setProperty('--x',e.clientX-r.left+'px');c.style.setProperty('--y',e.clientY-r.top+'px')}));

const MODES=[['Filtro azul','sepia(.25) saturate(1.15) hue-rotate(-8deg) brightness(1.04)','Bloqueia parte da luz azul do celular e do computador. Menos cansaço no fim do dia.'],['Antirreflexo','contrast(1.18) saturate(1.1) brightness(1.06)','Tira o brilho da lente: mais nitidez dirigindo à noite e nas fotos, e seus olhos aparecem.'],['Fotossensível','brightness(.62) contrast(1.15) saturate(.9)','Escurece sozinha no sol e clareia na sombra. Um óculos só para o dia todo.']];
let m=0;const fx=$('#fximg');
function setMode(i){m=i;fx.style.filter=MODES[i][1];$('#tagr').textContent=MODES[i][0];$('#desc').textContent=MODES[i][2];document.querySelectorAll('#modes button').forEach((b,k)=>b.setAttribute('aria-pressed',k===i))}
$('#modes').innerHTML=MODES.map((x,i)=>`<button type="button" id="mode${i}" data-i="${i}">${x[0]}</button>`).join('');
$('#modes').addEventListener('click',e=>{const b=e.target.closest('button');if(b)setMode(+b.dataset.i)});
setMode(0);
const lab=$('#lab'),knob=$('#knob');let drag=false;
function cut(p){p=Math.max(4,Math.min(96,p));lab.style.setProperty('--cut',p+'%');knob.setAttribute('aria-valuenow',Math.round(p))}
const at=e=>{const r=lab.getBoundingClientRect();cut((e.clientX-r.left)/r.width*100)};
lab.addEventListener('pointerdown',e=>{drag=true;lab.setPointerCapture(e.pointerId);at(e)});
lab.addEventListener('pointermove',e=>{if(drag)at(e)});
lab.addEventListener('pointerup',()=>drag=false);
knob.addEventListener('keydown',e=>{const v=+knob.getAttribute('aria-valuenow');if(e.key==='ArrowLeft')cut(v-5);if(e.key==='ArrowRight')cut(v+5)});
let auto=true;lab.addEventListener('pointerdown',()=>auto=false,{once:true});
const still=matchMedia('(prefers-reduced-motion:reduce)').matches;
if(!still){let t=0;(function loop(){if(!auto)return;t+=.012;cut(50+28*Math.sin(t));requestAnimationFrame(loop)})()}

const V=<?=json_encode(array_map(fn($v)=>[foto($v['foto']),$v['titulo'],$v['etiqueta']],$d['vitrine']),JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
$('#rail').innerHTML=V.map(v=>`<figure class="card"><img src="${esc(v[0])}" alt="${esc(v[1])}"><figcaption><small>${esc(v[2])}</small>${esc(v[1])}</figcaption></figure>`).join('');
const rail=$('#rail');const step=()=>rail.querySelector('.card').offsetWidth+18;
$('#next').onclick=()=>rail.scrollBy({left:step(),behavior:'smooth'});$('#prev').onclick=()=>rail.scrollBy({left:-step(),behavior:'smooth'});
const tilt=(el,amt)=>{el.addEventListener('pointermove',e=>{if(e.pointerType!=='mouse')return;const r=el.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;el.style.transform=`rotateY(${x*amt}deg) rotateX(${-y*amt}deg)`});el.addEventListener('pointerleave',()=>el.style.transform='')};
if(!still){document.querySelectorAll('.card').forEach(c=>tilt(c,10));tilt($('#ph'),8)}

const ST=[['Mande a receita','Pelo WhatsApp ou trazendo na loja.'],['Escolha a armação','A gente ajuda com o modelo que valoriza o seu rosto.'],['Escolha a lente','Filtro azul, antirreflexo ou fotossensível.'],['Retire pronto','Pronto para usar, no crédito ou no débito.']];
$('#steps').innerHTML=ST.map((s,i)=>`<div class="step rv" style="transition-delay:${i*.15}s"><div class="k">${i+1}</div><h3>${s[0]}</h3><p>${s[1]}</p></div>`).join('');

document.documentElement.classList.add('js');
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('vis');if(e.target.id==='steps')e.target.style.setProperty('--p',1);io.unobserve(e.target)}}),{threshold:.12});
document.querySelectorAll('.rv,#steps').forEach(el=>io.observe(el));
setTimeout(()=>document.querySelectorAll('.rv').forEach(el=>{if(el.getBoundingClientRect().top<innerHeight)el.classList.add('vis')}),60);

const nav=$('#nav'),prog=$('#prog'),secs=[...document.querySelectorAll('section[id]')];
addEventListener('scroll',()=>{const h=document.documentElement;prog.style.width=(h.scrollTop/(h.scrollHeight-innerHeight)*100)+'%';nav.classList.toggle('on',h.scrollTop>20);
  const cur=secs.filter(s=>s.getBoundingClientRect().top<160).pop();document.querySelectorAll('.links a').forEach(a=>a.classList.toggle('act',cur&&a.getAttribute('href')==='#'+cur.id))},{passive:true});
}
</script>
</body>
</html>
