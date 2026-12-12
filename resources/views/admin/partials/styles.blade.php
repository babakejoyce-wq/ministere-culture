{{-- Style de l'administration : même identité que le site public (bordeaux, or, crème).
     Les sélecteurs sont limités à .adm-main / .adm-guest pour ne pas toucher au site public. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{
    --adm-primary:#6B1A2E; --adm-primary-deep:#400013; --adm-primary-hover:#7D283B; --adm-primary-container:#FFECED;
    --adm-gold:#C9A227; --adm-gold-light:#ECC246; --adm-gold-soft:#FFEFCE; --adm-gold-text:#755B00;
    --adm-surface:#FAF6EF; --adm-card:#FFFFFF; --adm-muted:#F4F0E9; --adm-on-muted:#484742; --adm-text:#1C1C18;
    --adm-outline:#C9C6C0; --adm-outline-subtle:#E6E2DB; --adm-success:#165133; --adm-error:#BA1A1A;
    --adm-gold-line:rgba(201,162,39,.35); --adm-shadow:0 8px 24px rgba(107,26,46,.08);
    --adm-ease:cubic-bezier(.22,1,.36,1);
}
[x-cloak]{display:none!important}
.adm-body{margin:0;background:var(--adm-surface);color:var(--adm-text);font-family:'Inter',ui-sans-serif,system-ui,sans-serif;-webkit-font-smoothing:antialiased}
.adm-serif{font-family:'Playfair Display',Georgia,serif}

/* ---------- Structure ---------- */
.adm-shell{display:flex;min-height:100vh}
.adm-sidebar{position:fixed;inset:0 auto 0 0;width:272px;z-index:40;display:flex;flex-direction:column;overflow:hidden;color:#fff;
    background:linear-gradient(170deg,var(--adm-primary-deep) 0%,var(--adm-primary) 100%);
    border-right:1px solid rgba(201,162,39,.45);transform:translateX(-100%);transition:transform .35s var(--adm-ease)}
.adm-sidebar.is-open{transform:none}
.adm-content{flex:1;min-width:0;display:flex;flex-direction:column}
.adm-overlay{position:fixed;inset:0;z-index:35;background:rgba(64,0,19,.55)}
@media(min-width:1024px){
    .adm-sidebar{transform:none}
    .adm-content{margin-left:272px}
    .adm-burger{display:none!important}
    .adm-overlay{display:none!important}
}
.adm-stars{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
.adm-stars .tw{animation:adm-twinkle 3.2s ease-in-out infinite}
@keyframes adm-twinkle{0%,100%{opacity:.25}50%{opacity:1}}
.adm-side-inner{position:relative;z-index:1;display:flex;flex-direction:column;height:100%;padding:24px 16px;overflow-y:auto}

/* ---------- Barre latérale ---------- */
.adm-brand{display:flex;align-items:center;gap:12px;padding:4px 8px 20px;border-bottom:1px solid var(--adm-gold-line);color:#fff;text-decoration:none}
.adm-brand-title{font-family:'Playfair Display',Georgia,serif;font-size:16px;line-height:20px;font-weight:600}
.adm-brand-sub{margin-top:2px;font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--adm-gold-light)}
.adm-group{margin:22px 12px 8px;font-size:11px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--adm-gold-light);opacity:.85}
.adm-link{display:flex;align-items:center;gap:12px;width:100%;padding:10px 12px;border:0;border-radius:10px;background:transparent;color:rgba(255,255,255,.82);
    font:500 14px/20px 'Inter',sans-serif;text-decoration:none;text-align:left;cursor:pointer;
    transition:background .2s var(--adm-ease),color .2s var(--adm-ease),transform .2s var(--adm-ease)}
.adm-link:hover{background:rgba(255,255,255,.08);color:#fff;transform:translateX(2px)}
.adm-link.is-active{background:rgba(201,162,39,.18);color:#fff;box-shadow:inset 3px 0 0 var(--adm-gold)}
.adm-ico{width:20px;height:20px;flex:none;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.adm-link.is-active .adm-ico{color:var(--adm-gold-light)}
.adm-side-foot{margin-top:auto;padding-top:16px;border-top:1px solid var(--adm-gold-line)}

/* ---------- Barre du haut ---------- */
.adm-topbar{position:sticky;top:0;z-index:30;display:flex;align-items:center;gap:16px;padding:14px 24px;
    background:rgba(250,246,239,.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--adm-gold-line)}
.adm-burger{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border:1px solid var(--adm-gold-line);border-radius:10px;background:#fff;color:var(--adm-primary);cursor:pointer}
.adm-topbar-label{font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--adm-gold-text)}
.adm-user{margin-left:auto;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:500}
.adm-avatar{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:9999px;background:var(--adm-primary);color:var(--adm-gold-light);font-weight:600;font-size:13px;border:1px solid var(--adm-gold)}

/* ---------- Contenu ---------- */
.adm-main{width:100%;max-width:1200px;margin:0 auto;padding:32px 24px 24px;animation:adm-in .5s cubic-bezier(.16,1,.3,1) both}
@keyframes adm-in{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
.adm-note{padding:0 24px 28px;text-align:center;font-size:12px;color:var(--adm-on-muted)}
.adm-alert{display:flex;align-items:center;gap:10px;margin-bottom:20px;padding:12px 16px;border-radius:14px;font-size:14px;font-weight:500;border:1px solid transparent;animation:adm-in .4s var(--adm-ease) both}
.adm-alert-success{background:#E3F1E8;color:var(--adm-success);border-color:rgba(22,81,51,.25)}
.adm-alert-error{background:#FDECEC;color:var(--adm-error);border-color:rgba(186,26,26,.25)}

/* Titres */
.adm-main h1{position:relative;margin:0;padding-bottom:12px;font-family:'Playfair Display',Georgia,serif;font-size:2rem;line-height:2.4rem;font-weight:700;letter-spacing:-.25px;color:var(--adm-primary)}
.adm-main h1::after{content:"";position:absolute;left:0;bottom:0;width:56px;height:3px;border-radius:3px;background:linear-gradient(90deg,var(--adm-gold),var(--adm-gold-light))}

/* Cartes (tableaux et formulaires existants) */
.adm-main .bg-white.rounded.shadow-sm{border:1px solid var(--adm-gold-line);border-radius:20px;box-shadow:var(--adm-shadow)}
.adm-main .overflow-x-auto{overflow-y:hidden}

/* Tableaux */
.adm-main .bg-gray-50{background:var(--adm-muted)}
.adm-main thead th{padding-top:14px;padding-bottom:14px;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--adm-primary-deep)}
.adm-main .divide-y>:not([hidden])~:not([hidden]){border-color:var(--adm-outline-subtle)}
.adm-main tbody tr{transition:background .2s var(--adm-ease)}
.adm-main tbody tr:hover{background:var(--adm-surface)}
.adm-main img.object-cover,.adm-main td img{border:1px solid var(--adm-gold-line)}

/* Liens et actions */
.adm-main .text-blue-700{color:var(--adm-primary);font-weight:500;text-decoration-color:var(--adm-gold)}
.adm-main .text-blue-700:hover{text-decoration:underline;text-underline-offset:3px}
.adm-main .text-red-700{color:var(--adm-error);font-weight:500}
.adm-main .text-gray-500,.adm-main .text-gray-600{color:var(--adm-on-muted)}

/* Boutons */
.adm-main .bg-gray-900{background:var(--adm-primary);color:#fff;border-radius:10px;font-weight:600;letter-spacing:.2px;
    transition:transform .2s var(--adm-ease),box-shadow .25s var(--adm-ease),background .2s var(--adm-ease)}
.adm-main .bg-gray-900:hover{background:var(--adm-primary-hover);transform:translateY(-1px);box-shadow:0 6px 18px rgba(201,162,39,.35)}
.adm-main a.border,.adm-main .rounded.border{border-color:var(--adm-outline);border-radius:10px;color:var(--adm-primary-deep);background:#fff;transition:background .2s var(--adm-ease),border-color .2s var(--adm-ease)}
.adm-main a.border:hover{background:var(--adm-muted);border-color:var(--adm-gold)}

/* Pastilles de statut */
.adm-main span.rounded.bg-green-100{border-radius:9999px;padding:2px 10px;background:#E3F1E8;color:var(--adm-success);font-size:12px;font-weight:600}
.adm-main span.rounded.bg-yellow-100{border-radius:9999px;padding:2px 10px;background:var(--adm-gold-soft);color:var(--adm-gold-text);font-size:12px;font-weight:600}

/* Formulaires */
.adm-main label.block{margin-bottom:6px;font-size:13px;font-weight:600;color:var(--adm-primary-deep)}
.adm-main input[type=text],.adm-main input[type=number],.adm-main input[type=date],.adm-main input[type=datetime-local],
.adm-main input[type=email],.adm-main input[type=password],.adm-main select,.adm-main textarea{
    border:1px solid var(--adm-outline);border-radius:10px;background:#fff;color:var(--adm-text);
    transition:border-color .2s var(--adm-ease),box-shadow .2s var(--adm-ease)}
.adm-main input[type=text]:focus,.adm-main input[type=number]:focus,.adm-main input[type=date]:focus,.adm-main input[type=datetime-local]:focus,
.adm-main input[type=email]:focus,.adm-main input[type=password]:focus,.adm-main select:focus,.adm-main textarea:focus{
    outline:none;border-color:var(--adm-gold);box-shadow:0 0 0 3px rgba(201,162,39,.25)}
.adm-main input[type=file]{font-size:13px;color:var(--adm-on-muted)}
.adm-main input[type=file]::file-selector-button{margin-right:12px;padding:8px 14px;border:0;border-radius:9999px;background:var(--adm-primary-container);color:var(--adm-primary-deep);font-weight:600;cursor:pointer;transition:background .2s var(--adm-ease)}
.adm-main input[type=file]::file-selector-button:hover{background:var(--adm-gold-soft)}
.adm-main .text-red-600{color:var(--adm-error)}

/* Pagination */
.adm-main nav[role="navigation"] [aria-current="page"]>span{background:var(--adm-primary);border-color:var(--adm-primary);color:#fff}
.adm-main nav[role="navigation"] a:hover{color:var(--adm-primary)}

/* ---------- Tableau de bord ---------- */
.adm-hero{position:relative;overflow:hidden;margin-bottom:28px;padding:32px;border-radius:20px;color:#fff;border:1px solid rgba(201,162,39,.5);
    background:linear-gradient(135deg,var(--adm-primary-deep),var(--adm-primary));box-shadow:var(--adm-shadow)}
.adm-hero .adm-stars{opacity:.8}
.adm-hero-inner{position:relative;z-index:1}
.adm-hero-date{font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--adm-gold-light)}
.adm-hero-title{margin:8px 0 6px;font-family:'Playfair Display',Georgia,serif;font-size:2rem;line-height:2.4rem;font-weight:700}
.adm-hero-text{max-width:560px;font-size:15px;line-height:24px;color:rgba(255,255,255,.85)}
.adm-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}
.adm-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;
    background:var(--adm-gold);color:#241A00;transition:transform .2s var(--adm-ease),box-shadow .25s var(--adm-ease),background .2s var(--adm-ease)}
.adm-btn:hover{background:var(--adm-gold-light);transform:translateY(-1px);box-shadow:0 6px 18px rgba(0,0,0,.25)}
.adm-btn-ghost{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.45)}
.adm-btn-ghost:hover{background:rgba(255,255,255,.12)}
.adm-stats{display:grid;gap:20px;grid-template-columns:repeat(auto-fit,minmax(170px,1fr))}
.adm-stat{position:relative;display:block;padding:22px;border-radius:20px;background:var(--adm-card);border:1px solid var(--adm-gold-line);box-shadow:var(--adm-shadow);
    text-decoration:none;color:inherit;animation:adm-in .55s var(--adm-ease) both;
    transition:transform .35s var(--adm-ease),box-shadow .35s var(--adm-ease),border-color .35s var(--adm-ease)}
.adm-stat:nth-child(2){animation-delay:.06s}.adm-stat:nth-child(3){animation-delay:.12s}.adm-stat:nth-child(4){animation-delay:.18s}.adm-stat:nth-child(5){animation-delay:.24s}
.adm-stat:hover{transform:translateY(-4px);border-color:var(--adm-gold);box-shadow:0 14px 32px rgba(107,26,46,.14),0 0 0 3px rgba(201,162,39,.18)}
.adm-stat-ico{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:14px;background:var(--adm-primary-container);color:var(--adm-primary)}
.adm-stat-ico svg{width:22px;height:22px}
.adm-stat-num{margin:14px 0 0;font-family:'Playfair Display',Georgia,serif;font-size:2.5rem;line-height:1;font-weight:700;color:var(--adm-primary)}
.adm-stat-label{margin:6px 0 0;font-size:14px;font-weight:500;color:var(--adm-on-muted)}

/* ---------- Page de connexion ---------- */
.adm-guest-wrap{position:relative;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 16px;overflow:hidden;
    background:linear-gradient(160deg,var(--adm-primary-deep),var(--adm-primary))}
.adm-guest-wrap .adm-stars{opacity:.9}
.adm-guest-card{position:relative;z-index:1;width:100%;max-width:420px;padding:32px;border-radius:20px;background:var(--adm-card);border:1px solid rgba(201,162,39,.6);
    box-shadow:0 24px 60px rgba(0,0,0,.35);animation:adm-in .6s cubic-bezier(.16,1,.3,1) both}
.adm-guest-head{margin-bottom:24px;text-align:center}
.adm-guest-head h1{margin:14px 0 4px;font-family:'Playfair Display',Georgia,serif;font-size:1.75rem;line-height:2.1rem;font-weight:700;color:var(--adm-primary)}
.adm-guest-head p{margin:0;font-size:14px;color:var(--adm-on-muted)}
.adm-guest-card label{font-size:13px;font-weight:600;color:var(--adm-primary-deep)}
.adm-guest-card input[type=email],.adm-guest-card input[type=password],.adm-guest-card input[type=text]{border:1px solid var(--adm-outline);border-radius:10px}
.adm-guest-card input[type=email]:focus,.adm-guest-card input[type=password]:focus,.adm-guest-card input[type=text]:focus{outline:none;border-color:var(--adm-gold);box-shadow:0 0 0 3px rgba(201,162,39,.25)}
.adm-guest-card input[type=checkbox]{color:var(--adm-primary);border-radius:4px}
.adm-guest-card input[type=checkbox]:focus{box-shadow:0 0 0 3px rgba(201,162,39,.25)}
.adm-guest-card button[type=submit]{justify-content:center;background:var(--adm-primary);border-radius:10px;padding:12px 16px;font-size:14px;letter-spacing:0;text-transform:none;font-weight:600;
    transition:transform .2s var(--adm-ease),box-shadow .25s var(--adm-ease),background .2s var(--adm-ease)}
.adm-guest-card button[type=submit]:hover,.adm-guest-card button[type=submit]:focus{background:var(--adm-primary-hover);transform:translateY(-1px);box-shadow:0 6px 18px rgba(201,162,39,.4)}
.adm-guest-error{margin-bottom:16px;padding:10px 14px;border-radius:10px;background:#FDECEC;color:var(--adm-error);font-size:14px}
.adm-back{position:relative;z-index:1;margin-top:20px;font-size:14px;font-weight:500;color:var(--adm-gold-light);text-decoration:none}
.adm-back:hover{text-decoration:underline;text-underline-offset:3px}
.adm-guest-note{position:relative;z-index:1;margin-top:10px;max-width:420px;text-align:center;font-size:12px;color:rgba(255,255,255,.7)}

@media (prefers-reduced-motion:reduce){
    .adm-main,.adm-alert,.adm-stat,.adm-guest-card,.adm-stars .tw{animation:none!important}
    .adm-link,.adm-sidebar,.adm-stat,.adm-btn,.adm-main .bg-gray-900{transition:none!important}
}
</style>
