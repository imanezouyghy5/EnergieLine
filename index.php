<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Energie Smart Line – Portail d'accès</title>
<meta name="description" content="Energie Smart Line – Solutions solaires, électriques et hydrauliques au Maroc. Accédez à l'espace client ou à l'administration.">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --green:#16a34a;--green-light:#22c55e;--green-dark:#15803d;
  --gold:#f59e0b;--blue:#3b82f6;
  --bg:#0a0f0c;--bg2:#0f1511;--card:#121a15;
  --text:#f4f4f4;--text2:#a8b5ad;--text3:#6b7a72;
  --border:#1e2a22;--border2:#2a3d32;
  --shadow:0 24px 80px rgba(0,0,0,.45);
  --font:'Inter',sans-serif;
}
html,body{min-height:100%}
body{
  font-family:var(--font);
  background:var(--bg);
  color:var(--text);
  line-height:1.6;
  overflow-x:hidden;
}
body::before{
  content:'';
  position:fixed;inset:0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 10%, rgba(22,163,74,.18), transparent 55%),
    radial-gradient(ellipse 60% 50% at 85% 80%, rgba(245,158,11,.08), transparent 50%),
    linear-gradient(180deg, #0a0f0c 0%, #0d1210 50%, #0a0f0c 100%);
  z-index:0;
  pointer-events:none;
}
.grid-bg{
  position:fixed;inset:0;z-index:0;opacity:.04;
  background-image:
    linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px);
  background-size:48px 48px;
  pointer-events:none;
}
.shell{
  position:relative;z-index:1;
  min-height:100vh;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  padding:32px 20px;
}
.card{
  width:100%;max-width:520px;
  background:rgba(18,26,21,.85);
  border:1px solid var(--border2);
  border-radius:24px;
  padding:48px 40px 40px;
  box-shadow:var(--shadow);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  text-align:center;
  animation:fadeUp .6s ease;
}
@keyframes fadeUp{
  from{opacity:0;transform:translateY(24px)}
  to{opacity:1;transform:translateY(0)}
}
.logo-wrap{
  width:120px;height:120px;
  margin:0 auto 24px;
  border-radius:24px;
  background:linear-gradient(145deg, rgba(22,163,74,.15), rgba(22,163,74,.05));
  border:1px solid rgba(34,197,94,.25);
  display:flex;align-items:center;justify-content:center;
  padding:16px;
}
.logo-wrap img{
  max-width:100%;max-height:100%;
  object-fit:contain;
}
.brand-name{
  font-size:clamp(1.5rem,4vw,1.85rem);
  font-weight:900;
  letter-spacing:-.5px;
  margin-bottom:6px;
}
.brand-tag{
  font-size:11px;font-weight:700;
  letter-spacing:2px;text-transform:uppercase;
  color:var(--green-light);
  margin-bottom:20px;
}
.desc{
  font-size:15px;color:var(--text2);
  max-width:380px;margin:0 auto 36px;
  line-height:1.7;
}
.actions{
  display:flex;flex-direction:column;gap:14px;
}
.btn{
  display:flex;align-items:center;justify-content:center;gap:12px;
  width:100%;padding:16px 24px;
  border-radius:14px;
  font-family:var(--font);font-size:15px;font-weight:700;
  text-decoration:none;cursor:pointer;
  transition:transform .2s, box-shadow .2s, background .2s, border-color .2s;
  border:1.5px solid transparent;
}
.btn svg{flex-shrink:0;opacity:.9}
.btn-client{
  background:var(--green);color:#fff;
  box-shadow:0 8px 32px rgba(22,163,74,.35);
}
.btn-client:hover{
  background:var(--green-light);
  transform:translateY(-2px);
  box-shadow:0 12px 40px rgba(22,163,74,.45);
}
.btn-admin{
  background:transparent;color:var(--text);
  border-color:var(--border2);
}
.btn-admin:hover{
  border-color:var(--gold);
  color:var(--gold);
  transform:translateY(-2px);
  background:rgba(245,158,11,.06);
}
.pills{
  display:flex;flex-wrap:wrap;justify-content:center;gap:8px;
  margin-top:32px;padding-top:28px;
  border-top:1px solid var(--border);
}
.pill{
  font-size:11px;font-weight:600;
  padding:6px 14px;border-radius:99px;
  border:1px solid var(--border2);
  color:var(--text3);
}
.pill.g{color:var(--green-light);border-color:rgba(34,197,94,.3);background:rgba(22,163,74,.08)}
.pill.y{color:var(--gold);border-color:rgba(245,158,11,.3);background:rgba(245,158,11,.06)}
.pill.b{color:var(--blue);border-color:rgba(59,130,246,.3);background:rgba(59,130,246,.06)}
.footer-note{
  margin-top:28px;font-size:12px;color:var(--text3);
}
@media(max-width:480px){
  .card{padding:36px 24px 32px;border-radius:20px}
  .logo-wrap{width:96px;height:96px}
}
</style>
</head>
<body>
<div class="grid-bg" aria-hidden="true"></div>
<main class="shell">
  <div class="card">
    <div class="logo-wrap">
      <img src="LOGO_SMART_LINE-04-removebg-preview.png" alt="Logo Energie Smart Line" onerror="this.style.display='none';this.parentElement.innerHTML='⚡'">
    </div>
    <h1 class="brand-name">Energie Smart Line</h1>
    <p class="brand-tag">Solutions Énergétiques</p>
    <p class="desc">
      Spécialiste de la vente et de l'installation d'équipements solaires, électriques et hydrauliques professionnels au Maroc.
    </p>
    <div class="actions">
      <a class="btn btn-client" href="client/">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Espace Client
      </a>
      <a class="btn btn-admin" href="admin/login.php">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Espace Administrateur
      </a>
    </div>
    <div class="pills">
      <span class="pill g">☀️ Solaire</span>
      <span class="pill b">⚡ Électrique</span>
      <span class="pill y">💧 Hydraulique</span>
    </div>
    <p class="footer-note">© <?php echo date('Y'); ?> Energie Smart Line · Agadir, Maroc</p>
  </div>
</main>
</body>
</html>
