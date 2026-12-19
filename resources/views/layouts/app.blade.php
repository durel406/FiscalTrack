@php
    $layoutSectionPermissions = [
        'dashboard' => ['admin', 'comptable', 'fiscal'],
        'contribuables' => ['admin', 'comptable'],
        'documents' => ['admin', 'comptable'],
        'archives' => ['admin', 'comptable', 'fiscal'],
        'declarations' => ['admin', 'comptable', 'fiscal'],
        'declarationTypes' => ['admin', 'comptable', 'fiscal'],
        'notifications' => ['admin', 'comptable', 'fiscal'],
        'comptes' => ['admin'],
        'profile' => ['admin', 'comptable', 'fiscal'],
        'settings' => ['admin', 'comptable', 'fiscal'],
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FiscalTrack — @yield('title', 'Tableau de bord')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('vendor/xlsx/xlsx.full.min.js') }}"></script>
<style>
/* ============ TOKENS ============ */
:root{
  --navy-900:#223967;
  --navy-800:#344c7e;
  --indigo-600:#4b6094;
  --blue-600:#526fb0;
  --blue-500:#7088c8;
  --blue-400:#a0b0da;
  --ice-200:#e0e3f2;
  --ice-100:#f0eff7;
  --rose-400:#d7a0bd;
  --topbar-bg:#74639c;
  --sidebar-bg:#f6f7f9;
  --sidebar-text:#29364d;
  --sidebar-muted:#69758a;
  --sidebar-line:#e2e5eb;
  --sidebar-hover:#eceff4;
  --sidebar-active:#d8eaf7;
  --sidebar-active-text:#223967;
  --bg:#f4f4f9;
  --bg-subtle:#faf9fc;
  --surface:#ffffff;
  --kpi-surface:rgba(255,255,255,.76);
  --line:#e4e5ef;
  --text-900:#202d45;
  --text-600:#596780;
  --text-400:#8792a8;
  --amber:#d78a2c;
  --amber-bg:#fff3e3;
  --green:#2d8b68;
  --green-bg:#ebf7f2;
  --red:#d65552;
  --red-bg:#fdeceb;
  --table-header-bg:#f1eff7;
  --table-header-border:#e1ddec;
  --table-header-text:#405274;
  --title-navy:#223967;
  --dossier-orange:#d78a2c;
  --dossier-orange-dark:#b8761e;
  --radius:8px;
  --shadow-sm:0 1px 2px rgba(38,60,109,.05);
  --shadow-md:0 16px 28px rgba(38,60,109,.11);
}
/* ============ MODE SOMBRE ============
   Bascule via .dark sur <body> (voir bouton lune/soleil de l'appbar).
   Comme la plupart des composants utilisent déjà var(--bg), var(--surface),
   var(--line), var(--text-...), les redéfinir ici assombrit toute l'application. */
body.dark{
  --navy-900:#172442;
  --navy-800:#22345a;
  --indigo-600:#364d7d;
  --blue-600:#8da5e0;
  --blue-500:#7792d1;
  --blue-400:#526b9f;
  --ice-200:#394768;
  --ice-100:#293550;
  --rose-400:#c18aaa;
  --topbar-bg:#594a78;
  --sidebar-bg:#20283a;
  --sidebar-text:#e5e9f2;
  --sidebar-muted:#a8b2c7;
  --sidebar-line:#36415a;
  --sidebar-hover:#2a3449;
  --sidebar-active:#303d59;
  --sidebar-active-text:#f0f2f8;
  --bg:#171c2b;
  --bg-subtle:#1d2436;
  --surface:#222a3e;
  --kpi-surface:rgba(34,42,62,.86);
  --line:#36415a;
  --text-900:#edf0f8;
  --text-600:#b4bfd6;
  --text-400:#8793ad;
  --amber:#e0a174;
  --amber-bg:#3b2b27;
  --green:#83c29b;
  --green-bg:#26392f;
  --red:#e17c70;
  --red-bg:#3b282b;
  --table-header-bg:#29344b;
  --table-header-border:#3b4965;
  --table-header-text:#c7d2ea;
  --title-navy:#aebde0;
  --dossier-orange:#c47a53;
  --dossier-orange-dark:#a85f3b;
  --shadow-sm:0 1px 2px rgba(0,0,0,.2);
  --shadow-md:0 12px 28px rgba(0,0,0,.32);
}
body.dark ::-webkit-scrollbar-thumb{background:#324061;}
body.dark input, body.dark select, body.dark textarea{color:var(--text-900);}
/* Les <input type="date"> gardent un rendu natif clair (texte noir sur fond clair) même en
   mode sombre : le calendrier natif du navigateur ne se restylise pas proprement en sombre. */
body.dark input[type="date"]{color-scheme:light;background:#f4f6fa;color:#111827;border-color:#c7cfdd;}
body.dark #f-obl-deadline{color:#000 !important;color-scheme:light;background:#f4f6fa;}
body.dark .filter-select, body.dark .search-box, body.dark .field input, body.dark .field select,
body.dark #f-trackeddoc-nom{background:var(--bg);}
body.dark .btn-primary{filter:brightness(.95);}
body.dark .avatar{filter:brightness(.95);}
body.dark .lock-overlay{background:var(--navy-900);}
body.dark .badge.b-inactive{background:#232c42;color:var(--text-600);}
body.compact-ui table td, body.compact-ui table th{padding-top:7px!important;padding-bottom:7px!important;}
body.compact-ui .panel-head{padding-top:10px;padding-bottom:10px;}

body{transition:background-color .2s ease, color .2s ease;}
.panel,.modal,.appbar,.dropdown,.kpi{transition:background-color .2s ease, border-color .2s ease;}
*{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;}
body{
  font-family:'Segoe UI',Arial,sans-serif;
  background:var(--bg);
  color:var(--text-900);
  -webkit-font-smoothing:antialiased;
  overflow:hidden;
}
h1,h2,h3,.display{font-family:'Segoe UI',Arial,sans-serif;}
.num{font-family:Consolas,'Courier New',monospace;}
button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit;}
input,select{font-family:inherit;}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}
::-webkit-scrollbar{width:8px;height:8px;}
::-webkit-scrollbar-thumb{background:#c7d3e6;border-radius:8px;}
::-webkit-scrollbar-track{background:transparent;}

/* ============ SHELL ============ */
.shell{display:grid;grid-template-columns:248px minmax(0,1fr);grid-template-rows:54px 58px minmax(0,1fr);height:100vh;height:100dvh;transition:grid-template-columns .22s ease;}
.sidebar-backdrop{display:none;}

/* ============ SIDEBAR ============ */
.sidebar{
  grid-row:3;
  min-width:0;
  background:var(--sidebar-bg);
  color:var(--sidebar-text);
  border-right:1px solid var(--sidebar-line);
  display:flex;flex-direction:column;
  padding:16px 12px;
  position:relative;
  z-index:20;
  transition:transform .25s ease;
  overflow:hidden;
}
.sidebar-nav-scroll{
  flex:1;
  min-height:0;
  overflow-y:auto;
  overflow-x:hidden;
  padding-right:2px;
  margin-right:-2px;
}
.sidebar-nav-scroll::-webkit-scrollbar{width:4px;}
.sidebar-nav-scroll::-webkit-scrollbar-thumb{background:rgba(105,117,138,.35);border-radius:4px;}
.appbar-global-search{position:relative;z-index:40;display:flex;width:100%;min-width:150px;max-width:440px;justify-self:center;margin:0;}
.appbar-search-control{display:flex;align-items:center;gap:8px;width:100%;padding:0 12px;border:1px solid var(--line);border-radius:22px;background:var(--surface);box-shadow:0 1px 3px rgba(27,35,56,.06);}
.appbar-search-control>svg{width:15px;height:15px;flex:none;color:var(--text-400);}
.appbar-search-control input{width:100%;min-width:0;height:36px;border:0;outline:0;background:transparent;color:var(--text-900);font-size:12px;}
.appbar-search-control input::placeholder{color:var(--text-400);}
.appbar-search-control input::-webkit-search-cancel-button{-webkit-appearance:none;}
.appbar-search-clear{display:flex;align-items:center;justify-content:center;flex:none;width:22px;height:22px;color:var(--text-400);}
.appbar-search-clear[hidden]{display:none;}
.appbar-search-clear svg{width:14px;height:14px;}
.appbar-search-results{position:absolute;top:calc(100% + 5px);left:0;right:0;max-height:min(50vh,360px);overflow-y:auto;padding:4px;background:var(--surface);border:1px solid var(--line);border-radius:4px;box-shadow:var(--shadow-md);}
.appbar-search-results[hidden]{display:none;}
.appbar-search-result{display:flex;flex-direction:column;gap:3px;width:100%;padding:9px 10px;border-radius:3px;text-align:left;color:var(--text-900);}
.appbar-search-result:hover,.appbar-search-result:focus{background:var(--ice-100);outline:none;}
.appbar-search-result strong{font-size:12px;font-weight:600;line-height:1.35;}
.appbar-search-result span{font-size:10.5px;color:var(--text-600);line-height:1.35;}
.appbar-search-empty{padding:10px;font-size:11.5px;color:var(--text-600);}
/* .brand{display:flex;align-items:center;gap:10px;padding:0 8px 22px 8px;}
.brand-mark{width:34px;height:34px;position:relative;flex:none;}
.brand-mark svg{width:100%;height:100%;display:block;}
.brand-word{font-family:'Segoe UI',Arial,sans-serif;font-weight:700;font-size:17px;line-height:1;}
.brand-word span{font-weight:400;color:var(--ice-200);} */
.role-pill{display:none;}

.nav-group{margin-bottom:4px;}
.nav-label{font-size:10.5px;text-transform:uppercase;letter-spacing:.09em;color:var(--sidebar-muted);padding:14px 12px 6px;}
.nav-item{
  display:flex;align-items:center;gap:11px;
  padding:10px 12px;margin:2px 0;border-radius:4px;
  font-size:13.5px;font-weight:500;color:var(--sidebar-text);
  position:relative;transition:background .15s;
  text-decoration:none;cursor:pointer;
}
.nav-item svg{width:18px;height:18px;flex:none;opacity:.85;}
.nav-item .badge{
  margin-left:auto;background:var(--blue-500);color:#fff;font-size:10.5px;font-weight:700;
  min-width:18px;height:18px;border-radius:20px;display:flex;align-items:center;justify-content:center;padding:0 5px;
}
.nav-item:hover{background:var(--sidebar-hover);color:var(--sidebar-active-text);}
.nav-item.active{background:var(--sidebar-active);color:var(--sidebar-active-text);}
.nav-item.active::before{
  content:'';position:absolute;left:-14px;top:8px;bottom:8px;width:3px;border-radius:3px;
  background:var(--topbar-bg);
}
.nav-item.hidden{display:none;}
.nav-sub.hidden{display:none;}
.nav-item.nav-parent{cursor:pointer;opacity:.95;font-weight:600;}
.nav-item.nav-parent:hover{background:var(--sidebar-hover);color:var(--sidebar-active-text);}
.nav-item.nav-parent.active::before{display:none;}
.nav-parent .nav-parent-chevron{margin-left:auto;width:14px;height:14px;transition:transform .2s ease;}
.nav-parent.open .nav-parent-chevron{transform:rotate(180deg);}
.nav-sub{display:none;flex-direction:column;gap:1px;margin:0 0 6px 8px;padding-left:10px;border-left:1px solid var(--sidebar-line);}
.nav-sub.open{display:flex;}
.nav-item.nav-sub-item{padding:8px 10px;font-size:12.5px;color:var(--sidebar-muted);}
.nav-item.nav-sub-item svg{width:15px;height:15px;}

.sidebar-foot{margin-top:auto;padding-top:14px;border-top:1px solid var(--sidebar-line);}
.sidebar-profile{display:flex;align-items:center;gap:10px;padding:10px 8px;color:var(--sidebar-text);text-decoration:none;border-radius:4px;}
.sidebar-profile:hover{background:var(--sidebar-hover);}
.sidebar-profile-copy{display:flex;flex-direction:column;min-width:0;gap:3px;}
.sidebar-profile-copy strong,.sidebar-profile-copy span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.sidebar-profile-copy strong{font-size:12.5px;}
.sidebar-profile-copy span{font-size:11px;color:var(--sidebar-muted);}
.sidebar-logout{display:flex;align-items:center;gap:9px;width:100%;padding:9px 10px;color:var(--sidebar-muted);font-size:12px;text-align:left;border-radius:4px;}
.sidebar-logout:hover{background:var(--sidebar-hover);color:var(--sidebar-active-text);}
.sidebar-logout svg{width:15px;height:15px;}
.nav-item:focus-visible,.sidebar-profile:focus-visible,.sidebar-logout:focus-visible{outline:2px solid var(--blue-600);outline-offset:2px;}

/* ============ APPBAR ============ */
.appbar{
  grid-column:1 / -1;grid-row:1;
  background:var(--topbar-bg);border-bottom:1px solid rgba(0,0,0,.08);color:#fff;
  display:flex;align-items:center;gap:16px;
  padding:0 24px;position:relative;z-index:15;
}
.appbar-brand{display:flex;align-items:center;gap:9px;min-width:0;color:#fff;text-decoration:none;}
.appbar-brand:hover{color:#fff;}
.appbar-brand-logo{display:block;width:32px;height:32px;flex:none;object-fit:contain;background:#fff;border:1px solid rgba(255,255,255,.7);border-radius:8px;}
.appbar-brand-name{font-size:13px;font-weight:700;white-space:nowrap;}
.appbar-brand-separator{height:22px;margin:0 2px;border-left:1px solid rgba(255,255,255,.34);}
.appbar-brand-context{color:rgba(255,255,255,.82);font-size:11.5px;white-space:nowrap;}
.menu-toggle{display:flex;width:34px;height:34px;flex:none;border-radius:4px;align-items:center;justify-content:center;color:rgba(255,255,255,.9);}
.menu-toggle:hover{background:rgba(255,255,255,.12);}
.menu-toggle svg{width:18px;height:18px;}
.appbar-title{display:flex;flex-direction:column;gap:1px;}
.appbar-title h1{font-size:16px;font-weight:700;}
.appbar-title .crumb{font-size:11px;color:var(--text-400);}
.app-toolbar{
  grid-column:1 / -1;grid-row:2;
  display:grid;grid-template-columns:minmax(180px,1fr) minmax(250px,440px) minmax(180px,1fr);
  align-items:center;gap:18px;min-height:58px;padding:8px 22px;
  background:var(--surface);border-bottom:1px solid var(--line);position:relative;z-index:10;
}
.app-toolbar .appbar-title{min-width:0;}
.app-toolbar .appbar-title h1{overflow:hidden;color:var(--text-900);text-overflow:ellipsis;white-space:nowrap;}
.app-toolbar .appbar-global-search{grid-column:2;}
.app-toolbar .appbar-search-control{min-height:38px;}
.icon-btn{
  width:38px;height:38px;border-radius:4px;display:flex;align-items:center;justify-content:center;
  color:rgba(255,255,255,.92);position:relative;flex:none;
}
.icon-btn:hover{background:rgba(255,255,255,.12);}
.icon-btn svg{width:19px;height:19px;}
.menu-toggle:focus-visible,.icon-btn:focus-visible,.user-chip:focus-visible{outline:2px solid #fff;outline-offset:2px;}
.appbar-search-control:focus-within{outline:2px solid rgba(94,71,190,.35);outline-offset:2px;}
@media (min-width:761px){
  .shell.sidebar-collapsed{grid-template-columns:0 minmax(0,1fr);}
  .shell.sidebar-collapsed .sidebar{visibility:hidden;padding:0;border-right:0;pointer-events:none;}
}
.language-select{
  height:34px;padding:0 9px;border:1px solid rgba(255,255,255,.35);border-radius:4px;
  background:rgba(255,255,255,.1);color:#fff;font-size:11.5px;font-weight:600;
  cursor:pointer;outline:none;
}
.language-select:hover,.language-select:focus{border-color:#fff;color:#fff;}
.language-select option{color:var(--text-900);background:var(--surface);}
.dot{position:absolute;top:7px;right:7px;width:8px;height:8px;border-radius:50%;background:var(--red);border:2px solid var(--topbar-bg);display:none;}
.user-chip{display:flex;align-items:center;gap:9px;padding:6px 10px 6px 6px;border-radius:11px;}
.user-chip:hover{background:rgba(255,255,255,.12);}
.avatar{
  width:32px;height:32px;border-radius:4px;flex:none;
  background:var(--navy-800);
  color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12.5px;overflow:hidden;position:relative;
}
.avatar img{width:100%;height:100%;object-fit:cover;border-radius:inherit;}
.user-chip .who{text-align:left;line-height:1.25;}
.user-chip .who .name{font-size:12.5px;font-weight:600;}
.user-chip .who .role{font-size:10.5px;color:rgba(255,255,255,.72);}

/* dropdowns */
.dropdown{
  position:absolute;top:56px;right:24px;width:340px;background:var(--surface);border:1px solid var(--line);
  border-radius:5px;box-shadow:var(--shadow-md);display:none;overflow:hidden;z-index:50;
}
.dropdown.open{display:block;}
.dropdown-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid var(--line);}
.dropdown-head h3{font-size:13.5px;}
.link-btn{font-size:11.5px;color:var(--blue-600);font-weight:600;}
.notif-list{max-height:340px;overflow-y:auto;}
.notif-item{display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid var(--line);}
.notif-item:last-child{border-bottom:none;}
.notif-item .ic{width:30px;height:30px;border-radius:9px;flex:none;display:flex;align-items:center;justify-content:center;}
.notif-item .ic svg{width:15px;height:15px;}
.notif-item.warn .ic{background:var(--amber-bg);color:var(--amber);}
.notif-item.late .ic{background:var(--red-bg);color:var(--red);}
.notif-item.ok .ic{background:var(--green-bg);color:var(--green);}
.notif-item .txt{font-size:12.5px;line-height:1.45;}
.notif-item .txt b{font-weight:600;}
.notif-item .txt .when{color:var(--text-400);font-size:11px;margin-top:2px;}
.notif-item.unread{background:var(--bg-subtle);}
.user-dropdown{width:200px;padding:6px;}
.user-dropdown button{
  width:100%;text-align:left;padding:9px 10px;border-radius:8px;font-size:13px;font-weight:500;
  display:flex;align-items:center;gap:9px;color:var(--text-900);
}
.user-dropdown svg{width:16px;height:16px;color:var(--text-400);}
.user-dropdown button:hover{background:var(--bg);}
.user-dropdown button.danger{color:var(--red);}
.user-dropdown button.danger svg{color:var(--red);}
.user-dropdown hr{border:none;border-top:1px solid var(--line);margin:6px 2px;}

/* ============ MAIN ============ */
.main{grid-column:2;grid-row:3;min-width:0;overflow-y:auto;overflow-x:hidden;padding:24px;}
.section{display:block;width:100%;min-width:0;animation:fade .25s ease;}
@keyframes fade{from{opacity:0;transform:translateY(4px);}to{opacity:1;transform:translateY(0);}}

.section-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:18px;gap:12px;flex-wrap:wrap;}
.section-head h2{font-size:21px;font-weight:700;}
.section-head p{font-size:12.5px;color:var(--text-600);margin-top:3px;}
.btn{
  display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:4px;
  font-size:13px;font-weight:600;white-space:nowrap;
}
.btn svg{width:15px;height:15px;}
.btn-primary{background:var(--topbar-bg);color:#fff;border:1px solid var(--topbar-bg);}
.btn-primary:hover{filter:brightness(1.06);}
.btn-ghost{background:var(--surface);border:1px solid var(--line);color:var(--text-900);}
.btn-ghost:hover{background:var(--bg);}
.btn:focus-visible,.filter-select:focus-visible,.search-box:focus-within{outline:2px solid var(--blue-600);outline-offset:2px;}

/* KPI cards */
.kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px;}
.kpi{background:var(--kpi-surface);backdrop-filter:blur(8px);border:1px solid var(--line);border-radius:var(--radius);padding:17px 18px;box-shadow:none;}
.kpi-link{display:block;color:inherit;text-decoration:none;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;}
.kpi-link:hover{transform:translateY(-2px);border-color:var(--blue-400);box-shadow:0 10px 24px rgba(34,57,103,.12);}
.kpi-link:focus-visible{outline:3px solid var(--blue-600);outline-offset:3px;}
.kpi-link:active{transform:translateY(0);}
.kpi .top{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.kpi .ic{width:34px;height:34px;border-radius:4px;display:flex;align-items:center;justify-content:center;}
.kpi .ic svg{width:17px;height:17px;}
.kpi .trend{font-size:11px;font-weight:700;padding:3px 7px;border-radius:20px;}
.kpi .trend.up{color:var(--green);background:var(--green-bg);}
.kpi .trend.warn{color:var(--amber);background:var(--amber-bg);}
.kpi .value{font-family:Consolas,'Courier New',monospace;font-size:25px;font-weight:600;}
.kpi .label{font-size:12px;color:var(--text-600);margin-top:3px;}

.tone-blue{background:var(--ice-100);color:var(--blue-600);}
.tone-navy{background:var(--ice-100);color:var(--blue-600);}
.tone-amber{background:var(--amber-bg);color:var(--amber);}
.tone-green{background:var(--green-bg);color:var(--green);}

.grid-2{display:grid;grid-template-columns:1.5fr 1fr;gap:14px;}

/* panel / table card */
.panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:none;overflow:hidden;}
.panel-head{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid var(--line);gap:10px;flex-wrap:wrap;}
.panel-head h3{font-size:14.5px;font-weight:700;}
.panel-head .sub{font-size:11.5px;color:var(--text-400);margin-top:1px;}
.toolbar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.search-box{display:flex;align-items:center;gap:7px;background:var(--surface);border:1px solid var(--line);border-radius:4px;padding:7px 10px;min-width:190px;}
.search-box svg{width:14px;height:14px;color:var(--text-400);flex:none;}
.search-box input{border:none;background:none;outline:none;font-size:12.5px;width:100%;}
.filter-select{background:var(--surface);border:1px solid var(--line);border-radius:4px;padding:7px 26px 7px 10px;font-size:12.5px;color:var(--text-900);appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%235d6a62' stroke-width='3'><path d='M6 9l6 6 6-6'/></svg>");background-repeat:no-repeat;background-position:right 9px center;}
.reset-btn{
  display:flex;align-items:center;justify-content:center;gap:6px;
  background:var(--surface);border:1px solid var(--line);border-radius:4px;
  padding:7px 11px;font-size:12.5px;font-weight:600;color:var(--text-600);flex:none;
}
.reset-btn svg{width:14px;height:14px;transition:transform .35s ease;}
.reset-btn:hover{background:#eef1f7;color:var(--blue-600);border-color:var(--blue-400);}
.reset-btn:hover svg{transform:rotate(-140deg);}

/* toolbar autonome au-dessus d'un tableau */
.table-toolbar{
  background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:none;
  padding:12px 16px;margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
}
.export-group{display:flex;gap:8px;flex:none;}
.export-btn{
  display:flex;align-items:center;gap:7px;padding:8px 13px;border-radius:4px;font-size:12.5px;font-weight:600;
  background:var(--surface);border:1px solid var(--line);white-space:nowrap;
}
.export-btn svg{width:14.5px;height:14.5px;}
.export-btn.pdf{color:var(--blue-600);}
.export-btn.pdf:hover{background:var(--ice-100);border-color:var(--blue-400);}
.export-btn.excel{color:#1f9d63;}
.export-btn.excel:hover{background:var(--green-bg);border-color:#a8e2c4;}
.count-below{margin-top:10px;font-size:11.5px;color:var(--text-400);text-align:right;}

/* ---- export PDF via impression native du navigateur ---- */
@media print{
  body.print-contribuables .sidebar,
  body.print-contribuables .appbar,
  body.print-contribuables .app-toolbar,
  body.print-contribuables #sec-contribuables .section-head,
  body.print-contribuables #sec-contribuables .table-toolbar,
  body.print-contribuables .print-hide{ display:none !important; }
  body.print-contribuables .shell{ display:block; height:auto; }
  body.print-contribuables .main{ overflow:visible; padding:0; }
  body.print-contribuables .section{ display:none !important; }
  body.print-contribuables #sec-contribuables{ display:block !important; }
  body.print-contribuables .dossier-panel{ box-shadow:none; border:none; }
  body.print-contribuables .dossier-scroll{ overflow:visible !important; max-height:none !important; }
  body.print-contribuables .sticky-col{ position:static !important; box-shadow:none !important; }
  body.print-contribuables .dossier-table{
    font-size:6.5px; width:100% !important; min-width:0 !important; max-width:100%;
    table-layout:fixed; border-collapse:collapse;
  }
  body.print-contribuables .dossier-table th,
  body.print-contribuables .dossier-table td{
    padding:3px 3px; white-space:normal !important; word-break:break-word; overflow-wrap:anywhere;
  }
  body.print-contribuables .dossier-titlebar{ font-size:13px; padding:10px 14px; }
  @page{ size:A3 landscape; margin:8mm; }
}

/* mise en évidence d'une ligne fraîchement ajoutée */
@keyframes rowFlash{0%{background:var(--ice-100);}100%{background:transparent;}}
tbody tr.row-new td{animation:rowFlash 2.4s ease-out;}

table{width:100%;border-collapse:collapse;}
thead th{
  text-align:left;font-size:10.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--table-header-text);
  padding:10px 18px;border-bottom:1px solid var(--table-header-border);background:var(--table-header-bg);font-weight:700;
}
tbody td{padding:12px 18px;font-size:13px;border-bottom:1px solid var(--line);color:var(--text-900);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr:hover{background:var(--bg-subtle);}
.cell-strong{font-weight:600;}
.cell-sub{font-size:11px;color:var(--text-400);margin-top:1px;}
.mono{font-family:Consolas,'Courier New',monospace;font-size:12.5px;}

.badge{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:4px 8px;border-radius:3px;}
.badge::before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor;}
.badge.b-todo{background:var(--amber-bg);color:var(--amber);}
.badge.b-progress{background:var(--ice-100);color:var(--blue-600);}
.badge.b-done{background:var(--green-bg);color:var(--green);}
.badge.b-late{background:var(--red-bg);color:var(--red);}
.badge.b-active{background:var(--green-bg);color:var(--green);}
.badge.b-inactive{background:#eef0f4;color:var(--text-600);}

.row-actions{display:flex;gap:5px;justify-content:flex-end;}
.verification-actions{display:flex;align-items:center;gap:6px;min-width:max-content;}
.verification-action{display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:6px 8px;border:1px solid var(--line);border-radius:4px;color:var(--blue-600);font-size:11px;font-weight:600;white-space:nowrap;}
.verification-action:hover{background:var(--ice-100);}
.verification-action.primary{background:var(--blue-500);border-color:var(--blue-500);color:#fff;}
.verification-action.primary:hover{filter:brightness(1.05);}
.verification-action svg{width:13px;height:13px;flex:none;}
.mini-btn{width:29px;height:29px;border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--text-400);}
.mini-btn-active{color:var(--blue-600);background:var(--ice-100);}
.mini-btn:hover{background:var(--bg);color:var(--blue-600);}
.mini-btn svg{width:14.5px;height:14.5px;}

.tag{display:inline-flex;align-items:center;gap:5px;background:var(--bg);border:1px solid var(--line);padding:3px 8px;border-radius:3px;font-size:11px;font-weight:600;color:var(--text-600);}

.empty{padding:50px 20px;text-align:center;color:var(--text-400);font-size:12.5px;}

/* setup form (configuration du dossier contribuables) */
.setup-wrap{display:flex;align-items:center;justify-content:center;min-height:calc(100vh - 160px);}
.setup-card{
  background:var(--surface);border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow-md);
  width:400px;max-width:92vw;padding:30px 28px;text-align:center;
}
.setup-mark{width:52px;height:52px;margin:0 auto 16px;}
.setup-mark svg{width:100%;height:100%;}
.setup-card h2{font-size:18px;margin-bottom:8px;}
.setup-card p{font-size:12.5px;color:var(--text-600);line-height:1.6;margin-bottom:20px;}
.setup-card .field{text-align:left;margin-bottom:14px;}

/* dossier (tableau excel) */
.dossier-panel{padding:0;overflow:hidden;}
.dossier-titlebar{
  background:var(--title-navy);
  color:#fff;padding:20px 24px;font-family:'Segoe UI',Arial,sans-serif;font-weight:700;
  font-size:19px;letter-spacing:.01em;text-align:center;
}
.panel-toolbar{
  display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;
  padding:12px 18px;border-bottom:1px solid var(--line);background:var(--bg-subtle);
}
.dossier-scroll,.docs-table-scroll,.archives-table-scroll,.users-table-scroll,.tracked-types-table-scroll{overflow-x:auto;overflow-y:auto;max-width:100%;-webkit-overflow-scrolling:touch;}
.dossier-scroll{max-height:62vh;}
table.dossier-table{width:max-content;min-width:100%;border-collapse:separate;border-spacing:0;}
.dossier-table thead th{
  background:var(--table-header-bg);color:var(--table-header-text);border:1px solid var(--table-header-border);
  font-size:10.5px;text-transform:uppercase;letter-spacing:.03em;font-weight:700;
  padding:9px 12px;white-space:nowrap;text-align:center;position:sticky;top:0;z-index:3;
}
.dossier-table thead tr:first-child th{top:0;}
.dossier-table-2row thead tr:last-child th{top:32px;background:var(--table-header-bg);color:var(--table-header-text);}
.dossier-table tbody td{
  padding:10px 12px;font-size:12.5px;white-space:nowrap;border:1px solid var(--line);color:var(--text-900);text-align:center;
}
.dossier-table tbody tr:hover td{background:var(--bg-subtle);}
.dossier-table td.name-cell{text-align:left;font-weight:600;}
.sticky-col{position:sticky;left:0;z-index:4;text-align:left !important;}
th.sticky-col{z-index:5;}
.dossier-table tbody td.sticky-col{background:var(--surface);box-shadow:2px 0 4px rgba(16,29,71,.06);}
.dossier-table tbody tr:hover td.sticky-col{background:var(--bg-subtle);}

/* échéances timeline (dashboard signature widget) */
.timeline{padding:6px 18px 14px;}
.tl-row{display:grid;grid-template-columns:70px 1fr auto;align-items:center;gap:12px;padding:11px 0;border-bottom:1px dashed var(--line);}
.tl-row:last-child{border-bottom:none;}
.tl-date{text-align:center;}
.tl-date .d{font-family:Consolas,'Courier New',monospace;font-weight:700;font-size:16px;line-height:1;}
.tl-date .m{font-size:9.5px;text-transform:uppercase;color:var(--text-400);letter-spacing:.05em;}
.tl-bar{position:relative;height:6px;background:var(--bg);border-radius:6px;overflow:hidden;}
.tl-bar i{position:absolute;left:0;top:0;bottom:0;border-radius:2px;background:var(--blue-500);}
.tl-info b{font-size:12.5px;font-weight:600;display:block;}
.tl-info span{font-size:11px;color:var(--text-400);}

/* activity feed */
.feed{padding:4px 18px 14px;}
.feed-item{display:flex;gap:11px;padding:11px 0;border-bottom:1px solid var(--line);}
.feed-item:last-child{border-bottom:none;}
.feed-dot{width:8px;height:8px;border-radius:50%;margin-top:5px;flex:none;background:var(--blue-500);}
.feed-item p{font-size:12.5px;line-height:1.5;}
.feed-item p b{font-weight:600;}
.feed-item time{font-size:10.5px;color:var(--text-400);}

/* modal */
.overlay{position:fixed;inset:0;padding:16px;background:rgba(17,29,22,.58);display:none;align-items:center;justify-content:center;overflow-y:auto;z-index:100;}
.overlay.open{display:flex;}
.modal{display:flex;flex-direction:column;margin:auto;background:var(--surface);border:1px solid var(--line);border-radius:5px;width:min(460px,100%);max-height:calc(100vh - 32px);max-height:calc(100dvh - 32px);box-shadow:var(--shadow-md);overflow:hidden;}
.modal-head{display:flex;flex:0 0 auto;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--line);}
.modal-head h3{font-size:15px;font-weight:700;}
.modal-body{flex:1 1 auto;min-height:0;padding:18px 20px;display:flex;flex-direction:column;gap:13px;max-height:60vh;overflow-y:auto;}
.field label{font-size:11.5px;font-weight:600;color:var(--text-600);display:block;margin-bottom:5px;}
.field input,.field select{width:100%;padding:9px 11px;border:1px solid var(--line);border-radius:4px;font-size:13px;outline:none;background:var(--surface);}
.field input:focus,.field select:focus{border-color:var(--blue-500);background:var(--surface);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.field-row-3{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.field-row-5{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;}
.field-row-5 .field label,.field-row-3 .field label{font-size:10px;}
.field-row-5 .field input,.field-row-3 .field input{padding:8px 8px;font-size:12px;}
.multi-select-list{max-height:170px;overflow-y:auto;border:1px solid var(--line);border-radius:9px;background:var(--bg);padding:6px;display:flex;flex-direction:column;gap:2px;}
.multi-select-item{display:flex;align-items:center;gap:8px;padding:6px 7px;border-radius:7px;font-size:12.5px;color:var(--text-900);cursor:pointer;}
.multi-select-item:hover{background:var(--surface);}
.multi-select-item input{width:14px;height:14px;accent-color:var(--blue-600);cursor:pointer;flex:none;}
.org-links{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin:14px 0 16px;}
.org-link{
  display:flex;flex:1 1 270px;min-width:0;align-items:center;gap:9px;background:var(--surface);border:1px solid var(--line);
  border-radius:12px;padding:12px 16px;font-size:12.5px;font-weight:600;color:var(--text-900);
  box-shadow:var(--shadow-sm);transition:border-color .15s,box-shadow .15s;
}
.org-link:hover{border-color:var(--blue-500);box-shadow:var(--shadow-md);}
.org-link .ic{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex:none;background:var(--ice-100);color:var(--blue-600);}
.org-link .ic svg{width:17px;height:17px;}
.org-link .meta{display:flex;flex-direction:column;gap:1px;}
.org-link .meta .sub{font-size:10.5px;font-weight:500;color:var(--text-400);}
.inline-select{border:1px solid var(--line);border-radius:8px;padding:5px 8px;font-size:12px;background:var(--bg);color:var(--text-900);outline:none;cursor:pointer;}
.inline-select:focus{border-color:var(--blue-500);background:var(--surface);}
.cal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.cal-head .label{font-size:13px;font-weight:700;color:var(--text-900);text-transform:capitalize;}
.cal-nav{display:flex;gap:6px;}
.cal-dow{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:4px;}
.cal-dow span{text-align:center;font-size:10.5px;font-weight:700;color:var(--text-400);text-transform:uppercase;}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;}
.cal-cell{position:relative;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;border-radius:8px;font-size:12px;color:var(--text-600);background:var(--bg);}
.cal-cell.empty{background:transparent;}
.cal-cell.has-event{cursor:pointer;background:var(--amber-bg);color:var(--text-900);font-weight:700;}
.cal-cell.has-event:hover{filter:brightness(0.96);}
.cal-cell.is-today{outline:2px solid var(--blue-500);outline-offset:-2px;}
.cal-cell .dot{position:absolute;bottom:4px;width:5px;height:5px;border-radius:50%;background:var(--amber);}
.cal-legend{display:flex;gap:14px;margin-top:10px;font-size:11px;color:var(--text-400);}
.cal-legend span{display:inline-flex;align-items:center;gap:5px;}
.cal-legend i{width:8px;height:8px;border-radius:50%;display:inline-block;}
.cal-details{margin-top:12px;border-top:1px solid var(--line);padding-top:10px;}
.cal-details-head{font-size:11.5px;font-weight:700;color:var(--text-600);margin-bottom:6px;}
.cal-details-item{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:12.5px;padding:6px 0;border-bottom:1px solid var(--line);}
.cal-details-item:last-child{border-bottom:none;}

/* Calendrier fiscal professionnel */
.cal-fiscal{padding:0 18px 18px;}
.cal-fiscal-toolbar{
  display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
  margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--line);
}
.cal-fiscal-toolbar .cal-month-title{
  font-family:'Segoe UI',Arial,sans-serif;font-size:18px;font-weight:700;color:var(--text-900);
  min-width:160px;text-align:center;
}
.cal-fiscal-toolbar .cal-nav{display:flex;align-items:center;gap:6px;}
.cal-fiscal-toolbar .cal-nav .mini-btn{width:32px;height:32px;}
.cal-btn-today{
  border:1px solid var(--line);background:var(--surface);color:var(--text-600);
  font-size:12px;font-weight:600;padding:7px 12px;border-radius:8px;cursor:pointer;
}
.cal-btn-today:hover{border-color:var(--blue-500);color:var(--blue-600);}
.cal-month-kpis{
  display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;margin-bottom:14px;
}
.cal-kpi-chip{
  display:flex;flex-direction:column;gap:2px;padding:10px 12px;border-radius:10px;
  border:1px solid var(--line);background:var(--bg-subtle);
}
.cal-kpi-chip .n{font-family:Consolas,'Courier New',monospace;font-size:18px;font-weight:700;line-height:1.1;}
.cal-kpi-chip .l{font-size:10.5px;font-weight:600;color:var(--text-400);text-transform:uppercase;letter-spacing:.04em;}
.cal-kpi-chip.late{background:var(--red-bg);border-color:#f2c9c9;}
.cal-kpi-chip.late .n{color:var(--red);}
.cal-kpi-chip.today{background:var(--amber-bg);border-color:#f0d9a8;}
.cal-kpi-chip.today .n{color:var(--amber);}
.cal-kpi-chip.soon{background:var(--ice-100);border-color:#c5daf5;}
.cal-kpi-chip.soon .n{color:var(--blue-600);}
.cal-kpi-chip.ok .n{color:var(--text-900);}
.cal-fiscal-layout{
  display:grid;grid-template-columns:minmax(0,1.15fr) minmax(280px,0.85fr);gap:16px;align-items:start;
}
.cal-board{
  background:var(--bg-subtle);border:1px solid var(--line);border-radius:12px;padding:12px;
}
.cal-board .cal-dow{gap:3px;margin-bottom:6px;}
.cal-board .cal-dow span{font-size:10px;padding:4px 0;}
.cal-board .cal-grid{gap:3px;}
.cal-day{
  position:relative;min-height:64px;aspect-ratio:auto;border-radius:9px;padding:6px 6px 8px;
  display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-start;
  background:var(--surface);border:1px solid transparent;color:var(--text-600);font-size:12px;
  transition:border-color .15s, box-shadow .15s, background .15s;
}
.cal-day.empty{background:transparent;min-height:64px;pointer-events:none;}
.cal-day .cal-day-num{font-weight:600;font-size:12px;line-height:1;color:var(--text-900);}
.cal-day.is-weekend .cal-day-num{color:var(--text-400);}
.cal-day.is-today{
  outline:none;border-color:var(--blue-500);box-shadow:inset 0 0 0 1px var(--blue-500);
}
.cal-day.is-today .cal-day-num{color:var(--blue-600);font-weight:800;}
.cal-day.is-selected{border-color:var(--navy-800);box-shadow:0 0 0 2px rgba(21,39,97,.12);}
.cal-day.has-items{cursor:pointer;}
.cal-day.has-items:hover{border-color:var(--line);box-shadow:var(--shadow-sm);}
.cal-day.sev-late{background:var(--red-bg);}
.cal-day.sev-today{background:var(--amber-bg);}
.cal-day.sev-proche{background:var(--ice-100);}
.cal-day.sev-ok{background:#eef6f1;}
.cal-day-meta{margin-top:auto;width:100%;display:flex;align-items:center;justify-content:space-between;gap:4px;}
.cal-day-count{
  font-family:Consolas,'Courier New',monospace;font-size:10px;font-weight:700;
  min-width:18px;height:18px;padding:0 5px;border-radius:20px;
  display:inline-flex;align-items:center;justify-content:center;background:rgba(16,29,71,.08);color:var(--text-900);
}
.cal-day.sev-late .cal-day-count{background:var(--red);color:#fff;}
.cal-day.sev-today .cal-day-count{background:var(--amber);color:#fff;}
.cal-day.sev-proche .cal-day-count{background:var(--blue-600);color:#fff;}
.cal-day-dots{display:flex;gap:3px;flex-wrap:wrap;}
.cal-day-dots i{width:6px;height:6px;border-radius:50%;display:inline-block;background:var(--amber);}
.cal-day-dots i.late{background:var(--red);}
.cal-day-dots i.today{background:var(--amber);}
.cal-day-dots i.proche{background:var(--blue-500);}
.cal-day-dots i.ok{background:var(--green);}
.cal-legend-pro{
  display:flex;flex-wrap:wrap;gap:12px 16px;margin-top:10px;padding:0 2px;
  font-size:11px;color:var(--text-400);font-weight:500;
}
.cal-legend-pro span{display:inline-flex;align-items:center;gap:6px;}
.cal-legend-pro i{width:9px;height:9px;border-radius:3px;display:inline-block;}
.cal-agenda{
  border:1px solid var(--line);border-radius:5px;background:var(--surface);
  min-height:320px;display:flex;flex-direction:column;overflow:hidden;
}
.cal-agenda-head{
  padding:12px 14px;border-bottom:1px solid var(--line);background:var(--bg-subtle);
}
.cal-agenda-head .eyebrow{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-400);margin-bottom:2px;}
.cal-agenda-head h4{font-size:14px;font-weight:700;color:var(--text-900);margin:0;}
.cal-agenda-body{padding:10px 12px 14px;overflow-y:auto;max-height:420px;flex:1;}
.cal-agenda-empty{
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;
  min-height:220px;text-align:center;color:var(--text-400);font-size:12.5px;padding:24px;
}
.cal-agenda-empty svg{width:28px;height:28px;opacity:.45;}
.cal-card{
  border:1px solid var(--line);border-radius:4px;padding:11px 12px;margin-bottom:8px;
  background:var(--surface);transition:border-color .15s;
}
.cal-card:last-child{margin-bottom:0;}
.cal-card:hover{border-color:#c5d2e8;}
.cal-card.sev-late{border-left:3px solid var(--red);}
.cal-card.sev-today{border-left:3px solid var(--amber);}
.cal-card.sev-proche{border-left:3px solid var(--blue-500);}
.cal-card.sev-ok{border-left:3px solid var(--green);}
.cal-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:6px;}
.cal-card-top .title{font-size:13px;font-weight:700;color:var(--text-900);line-height:1.3;}
.cal-card-meta{display:flex;flex-wrap:wrap;gap:6px 10px;font-size:11.5px;color:var(--text-600);margin-bottom:8px;}
.cal-card-meta span{display:inline-flex;align-items:center;gap:4px;}
.cal-card-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;}
.cal-card-foot .mono{font-family:Consolas,'Courier New',monospace;font-size:12px;font-weight:600;color:var(--text-900);}
@media (max-width:980px){
  .cal-fiscal-layout{grid-template-columns:1fr;}
  .cal-month-kpis{grid-template-columns:repeat(2,minmax(0,1fr));}
  .cal-day{min-height:52px;}
}
.modal-subtitle{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--blue-600);padding-top:12px;margin-top:2px;border-top:1px solid var(--line);}
.modal-subtitle:first-child{border-top:none;padding-top:0;margin-top:0;}
.modal-foot{display:flex;flex:0 0 auto;justify-content:center;flex-wrap:wrap;gap:10px;padding:16px 20px;border-top:1px solid var(--line);}
.modal-foot .btn{justify-content:center;}
.app-toast{position:fixed;right:24px;top:122px;z-index:320;display:flex;align-items:flex-start;gap:10px;width:min(380px,calc(100vw - 32px));padding:14px 16px;background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--blue-500);border-radius:6px;box-shadow:var(--shadow-md);color:var(--text-900);font-size:13px;line-height:1.45;opacity:0;transform:translateY(-8px);pointer-events:none;transition:opacity .18s ease,transform .18s ease;}
.app-toast.open{opacity:1;transform:translateY(0);pointer-events:auto;}
.app-toast.success{border-left-color:var(--green);}
.app-toast.error{border-left-color:var(--red);}
.app-toast-close{margin-left:auto;flex:none;font-size:17px;line-height:1;color:var(--text-400);}
.app-loading-bar{position:fixed;top:0;left:0;right:0;height:3px;z-index:500;pointer-events:none;opacity:0;overflow:hidden;background:rgba(116,99,156,.18);transition:opacity .15s ease;}
.app-loading-bar.active{opacity:1;}
.app-loading-bar>span{display:block;height:100%;width:42%;background:linear-gradient(90deg,#7088c8,#d7a0bd,#526fb0);border-radius:0 3px 3px 0;animation:appLoadingSlide 1.05s ease-in-out infinite;}
.app-loading-badge{position:fixed;bottom:20px;left:50%;transform:translate(-50%,12px);z-index:500;display:inline-flex;align-items:center;gap:9px;padding:9px 15px;border-radius:999px;background:var(--navy-900);color:#fff;font-size:12.5px;font-weight:600;box-shadow:var(--shadow-md);opacity:0;pointer-events:none;transition:opacity .16s ease,transform .16s ease;max-width:calc(100vw - 24px);}
.app-loading-badge.active{opacity:1;transform:translate(-50%,0);}
.app-loading-spinner{width:14px;height:14px;border:2px solid rgba(255,255,255,.32);border-top-color:#fff;border-radius:50%;animation:appSpin .65s linear infinite;flex:none;}
.is-loading{position:relative;cursor:wait!important;opacity:.84;}
.btn.is-loading::before,.export-btn.is-loading::before,.verification-action.is-loading::before,.reset-btn.is-loading::before,.app-dialog-actions button.is-loading::before{content:'';display:inline-block;width:13px;height:13px;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;animation:appSpin .65s linear infinite;flex:none;}
.mini-btn.is-loading svg{opacity:.15;}
.mini-btn.is-loading::after{content:'';position:absolute;inset:0;margin:auto;width:13px;height:13px;border:2px solid var(--blue-600);border-right-color:transparent;border-radius:50%;animation:appSpin .65s linear infinite;}
@keyframes appSpin{to{transform:rotate(360deg);}}
@keyframes appLoadingSlide{0%{transform:translateX(-110%);}100%{transform:translateX(260%);}}

/* logout overlay */
.lock-overlay{position:fixed;inset:0;background:var(--navy-900);display:none;align-items:center;justify-content:center;z-index:200;color:#fff;text-align:center;}
.lock-overlay.open{display:flex;}
.lock-card{max-width:340px;}
.lock-card .brand-mark{width:56px;height:56px;margin:0 auto 18px;}
.lock-card h2{font-size:19px;margin-bottom:8px;}
.lock-card p{font-size:13px;color:rgba(255,255,255,.7);margin-bottom:22px;line-height:1.6;}

@media (max-width:980px){
  .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
  .grid-2{grid-template-columns:1fr;}
  .field-row-3{grid-template-columns:repeat(2,minmax(0,1fr));}
  .field-row-5{grid-template-columns:repeat(3,minmax(0,1fr));}
  .cal-fiscal-layout{grid-template-columns:minmax(0,1fr);}
  .appbar{gap:10px;padding:0 16px;}
  .app-toolbar{grid-template-columns:minmax(0,1fr) minmax(240px,440px) minmax(0,1fr);gap:12px;padding:8px 16px;}
}
@media (max-width:760px){
  .shell{grid-template-columns:1fr;grid-template-rows:54px minmax(56px,auto) minmax(0,1fr);}
  .sidebar{
    grid-row:auto;position:fixed;top:54px;bottom:0;left:0;width:min(280px,84vw);
    z-index:60;transform:translateX(-100%);box-shadow:var(--shadow-md);
  }
  .sidebar.open{transform:translateX(0);}
  .sidebar-backdrop.open{
    display:block;position:fixed;top:54px;right:0;bottom:0;left:0;
    background:rgba(15,23,42,.45);backdrop-filter:blur(2px);z-index:55;
  }
  .menu-toggle{display:flex;}
  .appbar{grid-column:1;grid-row:1;gap:6px;padding:0 10px;min-width:0;z-index:65;}
  .appbar-brand{gap:7px;}
  .appbar-brand-logo{width:30px;height:30px;}
  .appbar-brand-name{font-size:12px;}
  .appbar-brand-context,.appbar-brand-separator{display:none;}
  .app-toolbar{grid-column:1;grid-row:2;grid-template-columns:minmax(0,1fr) minmax(140px,1.2fr);gap:8px;min-height:56px;padding:7px 12px;}
  .appbar-title{min-width:0;overflow:hidden;}
  .appbar-title h1{max-width:100%;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
  .appbar-title .crumb{display:none;}
  .appbar-global-search{min-width:0;max-width:none;}
  .appbar-search-control{min-height:36px;padding:0 9px;}
  .appbar-search-control input{width:100%;min-width:0;height:34px;padding:0;font-size:13px;}
  .appbar-search-results{max-width:calc(100vw - 20px);max-height:min(55vh,340px);}
  #darkModeBtn{margin-left:0!important;}
  .user-chip{flex:none;padding:4px;gap:0;}
  .user-chip .who,.user-chip>svg{display:none;}
  .user-chip .avatar{width:30px;height:30px;}
  .icon-btn{width:34px;height:34px;}
  .language-select{height:32px;padding:0 6px;}
  .dropdown{top:56px;right:10px;max-width:calc(100vw - 20px);}
  .app-toast{right:12px;left:12px;top:116px;width:auto;}
  .main{grid-column:1;grid-row:3;min-width:0;padding:14px;}
  .section{width:100%;min-width:0;}
  .section-head{align-items:flex-start;}
  .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;}
  .kpi{min-width:0;padding:13px;}
  .field-row,.field-row-3,.field-row-5{grid-template-columns:repeat(2,minmax(0,1fr));}
  .org-link{flex-basis:240px;}
  .table-toolbar{flex-direction:column;align-items:stretch;gap:10px;}
  .toolbar{width:100%;min-width:0;gap:8px;}
  .toolbar>*{max-width:100%;min-width:0;}
  .search-box{flex:1 1 200px;min-width:0;}
  .filter-select{flex:1 1 130px;min-width:0;}
  .export-group{width:100%;flex-wrap:wrap;}
  .btn{max-width:100%;white-space:normal;}
  .main table:not(.dossier-table):not(.docs-table):not(.archives-table):not(.users-table):not(.tracked-types-table){display:block;max-width:100%;overflow-x:auto;white-space:nowrap;}
  .docs-table,.archives-table,.users-table,.tracked-types-table{min-width:600px;}
  .docs-table th,.docs-table td,.archives-table th,.archives-table td,.users-table th,.users-table td,.tracked-types-table th,.tracked-types-table td{padding:10px 12px;}
  .dossier-scroll{max-width:100%;}
  .sticky-col{position:static;box-shadow:none;}
  .cal-agenda{min-height:240px;}
  .cal-agenda-body{max-height:320px;}
  .setup-wrap{min-height:calc(100dvh - 180px);padding:16px 0;}
}
@media (max-width:520px){
  #languageSelect,#fullscreenBtn{display:none;}
  .app-toolbar{grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:6px;padding-right:9px;padding-left:9px;}
  .appbar-search-control{gap:5px;padding:0 8px;}
  .appbar-search-control input{font-size:13px;}
  .dropdown{left:10px;right:10px;width:auto!important;max-width:none;}
  .dropdown.user-dropdown{left:auto;right:10px;width:min(230px,calc(100vw - 20px))!important;}
  .main{padding:10px;}
  .section-head{flex-direction:column;align-items:stretch;gap:10px;}
  .section-head h2{font-size:19px;}
  .section-head p{font-size:12px;line-height:1.45;}
  .section-head>.btn,.section-head>div>.btn{width:100%;justify-content:center;}
  .panel-head{padding:12px;align-items:stretch;}
  .panel-head>.btn{width:100%;justify-content:center;}
  .kpi-grid{gap:8px;}
  .kpi{padding:12px 11px;}
  .kpi .value{font-size:22px;}
  .kpi .label{font-size:11px;line-height:1.35;}
  .field-row,.field-row-3,.field-row-5{grid-template-columns:minmax(0,1fr);}
  .field input,.field select,.search-box input{font-size:16px;}
  .org-link{flex-basis:100%;padding:11px 12px;}
  .table-toolbar{padding:10px;gap:8px;}
  .search-box{flex:1 1 100%;}
  .filter-select{flex:1 1 calc(50% - 4px);}
  .reset-btn{flex:1 1 100%;justify-content:center;}
  .export-group{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;}
  .export-btn{width:100%;justify-content:center;}
  .docs-table-scroll,.archives-table-scroll,.users-table-scroll,.tracked-types-table-scroll{padding:0 10px 12px!important;}
  .dossier-titlebar{padding:14px 12px;font-size:15px;}
  .verification-action{padding:5px 7px;font-size:10.5px;}
  .tl-row{grid-template-columns:52px minmax(0,1fr);gap:8px 10px;}
  .tl-row .badge{grid-column:2;justify-self:start;}
  .cal-fiscal{padding:0 10px 12px;}
  .cal-fiscal-toolbar{gap:8px;}
  .cal-fiscal-toolbar .cal-month-title{min-width:0;font-size:15px;flex:1;text-align:left;}
  .cal-month-kpis{gap:6px;}
  .cal-kpi-chip{padding:8px 9px;}
  .cal-kpi-chip .n{font-size:16px;}
  .cal-board{padding:6px;}
  .cal-board .cal-dow span{font-size:8px;}
  .cal-day{min-height:42px;padding:4px 3px;}
  .cal-day .cal-day-num{font-size:10px;}
  .cal-day-count{min-width:16px;height:16px;padding:0 3px;font-size:9px;}
  .cal-day-dots{display:none;}
  .cal-legend-pro{gap:8px;font-size:10px;}
  .overlay{padding:10px;}
  .modal{width:100%;max-height:calc(100dvh - 20px);border-radius:8px;}
  .modal-head,.modal-body{padding-right:14px;padding-left:14px;}
  .modal-body{max-height:68dvh;}
  .modal-foot{flex-wrap:wrap;padding:12px 14px;}
  .modal-foot .btn{flex:1 1 auto;justify-content:center;}
  .app-loading-badge{bottom:14px;padding:8px 13px;font-size:12px;}
  .lock-card{padding:0 18px;}
}
@media (max-width:420px){
  .appbar{gap:4px;padding:0 8px;}
  .appbar-brand-name{font-size:11.5px;}
  .app-toolbar{grid-template-columns:1fr;gap:6px;padding:8px 10px;}
  .app-toolbar .appbar-global-search{grid-column:1;}
  .cal-card-foot{flex-wrap:wrap;}
}
</style>
</head>
<body>

<div class="app-loading-bar" id="appLoadingBar" aria-hidden="true"><span></span></div>
<div class="app-loading-badge" id="appLoadingBadge" role="status" aria-live="polite" aria-atomic="true">
  <span class="app-loading-spinner" aria-hidden="true"></span>
  <span id="appLoadingBadgeText">Chargement en cours…</span>
</div>
<div class="app-toast" id="appToast" role="status" aria-live="polite">
  <span id="appToastMessage"></span>
  <button type="button" class="app-toast-close" aria-label="Fermer" onclick="hideAppToast()">&times;</button>
</div>
@include('partials.app-dialog')
@include('partials.contribuable-fiche-modal')

<!-- SVG ICON SPRITE -->
<svg width="0" height="0" style="position:absolute">
<symbol id="i-grid" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></symbol>
<symbol id="i-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
<symbol id="i-folder" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/></symbol>
<symbol id="i-file" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6M9 9h1"/></symbol>
<symbol id="i-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></symbol>
<symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
<symbol id="i-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></symbol>
<symbol id="i-chevron-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></symbol>
<symbol id="i-chevron-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="i-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="i-download" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></symbol>
<symbol id="i-edit" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
<symbol id="i-trash" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
<symbol id="i-archive" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/></symbol>
<symbol id="i-restore" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
<symbol id="i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></symbol>
<symbol id="i-settings" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></symbol>
<symbol id="i-alert" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.46 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4M12 17h.01"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
<symbol id="i-link" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></symbol>
<symbol id="i-refresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.3-6.4L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.3 6.4L3 16"/><path d="M3 21v-5h5"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
<symbol id="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></symbol>
<symbol id="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></symbol>
<symbol id="i-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M3 16v3a2 2 0 0 0 2 2h3"/></symbol>
<symbol id="i-compress" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3v3a2 2 0 0 1-2 2H4M21 8h-3a2 2 0 0 1-2-2V3M3 16h3a2 2 0 0 1 2 2v3M16 21v-3a2 2 0 0 1 2-2h3"/></symbol>
<symbol id="i-logo" viewBox="0 0 40 40"><defs><linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#dff0fd"/><stop offset="1" stop-color="#7fb4f2"/></linearGradient><linearGradient id="g2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6f89e8"/><stop offset="1" stop-color="#4a5fd6"/></linearGradient></defs><path d="M14 3h18c2 0 2.6 2.4 1 3.6L21 15h9c2.3 0 2.8 3 .9 4L14 24V3Z" fill="url(#g1)"/><rect x="14" y="17" width="15" height="12" rx="6" fill="url(#g2)"/></symbol>
</svg>

<div class="shell">

  <!-- ============ SIDEBAR ============ -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-nav-scroll">
    <nav>
      <div class="nav-group">
        <div class="nav-label">Général</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['dashboard']) }}">
          <svg><use href="#i-grid"/></svg><span>Tableau de bord</span>
        </a>
      </div>
      <div class="nav-group">
        <div class="nav-label">Gestion</div>
        <a href="{{ route('contribuables.index') }}" class="nav-item {{ request()->routeIs('contribuables.*') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['contribuables']) }}">
          <svg><use href="#i-users"/></svg><span>Contribuables</span>
        </a>
        <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['documents']) }}">
          <svg><use href="#i-folder"/></svg><span>Documents (GED)</span>
        </a>
        <a href="{{ route('archives.index') }}" class="nav-item {{ request()->routeIs('archives.*') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['archives']) }}">
          <svg><use href="#i-archive"/></svg><span>Archives</span>
        </a>
        <div class="nav-item nav-parent {{ request()->routeIs('declarations.*') ? 'active open' : '' }}" id="declarationMenu" role="button" tabindex="0" aria-expanded="{{ request()->routeIs('declarations.*') ? 'true' : 'false' }}" data-roles="{{ implode(',', $layoutSectionPermissions['declarations']) }}">
          <svg><use href="#i-file"/></svg><span>Déclaration</span><svg class="nav-parent-chevron"><use href="#i-chevron"/></svg>
        </div>
        <div class="nav-sub {{ request()->routeIs('declarations.*') ? 'open' : '' }}" id="declarationSubmenu" data-roles="{{ implode(',', $layoutSectionPermissions['declarations']) }}">
          <a href="{{ route('declarations.index') }}" class="nav-item nav-sub-item {{ request()->routeIs('declarations.index') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['declarations']) }}">
            <svg><use href="#i-file"/></svg><span>Obligations</span>
          </a>
          <a href="{{ route('declarations.types') }}" class="nav-item nav-sub-item {{ request()->routeIs('declarations.types') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['declarationTypes']) }}">
            <svg><use href="#i-folder"/></svg><span>Types d'obligations</span>
          </a>
        </div>
      </div>
      <div class="nav-group">
        <div class="nav-label">Suivi</div>
        <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['notifications']) }}">
          <svg><use href="#i-bell"/></svg><span>Notifications</span>
        </a>
        <a href="{{ route('comptes.index') }}" class="nav-item {{ request()->routeIs('comptes.*') ? 'active' : '' }}" data-roles="{{ implode(',', $layoutSectionPermissions['comptes']) }}">
          <svg><use href="#i-settings"/></svg><span>Comptes utilisateurs</span>
        </a>
      </div>
    </nav>
    </div>

    <div class="sidebar-foot">
      <a class="sidebar-profile" href="{{ route('profile.index') }}" aria-label="Ouvrir le profil de {{ $authUser['name'] }}">
        <div class="avatar" id="sidebarUserAvatar" aria-label="Photo de profil">
          <img id="sidebarUserPhoto" src="{{ $authUser['photo_url'] ?? '' }}" alt="" style="{{ empty($authUser['photo_url'] ?? null) ? 'display:none;' : '' }}">
          <span id="sidebarPhotoInitials" style="{{ empty($authUser['photo_url'] ?? null) ? '' : 'display:none;' }}">{{ strtoupper(\Illuminate\Support\Str::substr($authUser['name'], 0, 2)) }}</span>
        </div>
        <span class="sidebar-profile-copy"><strong id="sidebarUserName">{{ $authUser['name'] }}</strong><span id="sidebarUserRole">{{ $authUser['role_label'] }}</span></span>
      </a>
      <button class="sidebar-logout" type="submit" form="logout-form"><svg><use href="#i-logout"/></svg><span>Se déconnecter</span></button>
    </div>
  </aside>
  <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

  <!-- ============ APPBAR ============ -->
  <header class="appbar">
    <button class="menu-toggle" id="menuToggle" type="button" aria-controls="sidebar" aria-expanded="true" aria-label="Fermer le menu" title="Fermer le menu"><svg><use id="menuToggleIcon" href="#i-x"/></svg></button>
    <a class="appbar-brand" href="{{ route('accueil') }}" aria-label="FiscalTrack — Applications">
      <img class="appbar-brand-logo" src="{{ asset('images/fiscaltrack-logo.png') }}" alt="">
      <span class="appbar-brand-name">FiscalTrack</span>
      <span class="appbar-brand-separator" aria-hidden="true"></span>
      <span class="appbar-brand-context">Applications</span>
    </a>

    <button class="icon-btn" id="darkModeBtn" title="Mode sombre" style="margin-left:auto;">
      <svg id="darkModeIcon"><use href="#i-moon"/></svg>
    </button>

    <label class="sr-only" for="languageSelect">Langue</label>
    <select class="language-select" id="languageSelect" title="Changer de langue" aria-label="Changer de langue">
      <option value="fr">FR</option>
      <option value="en">EN</option>
    </select>

    <button class="icon-btn" id="fullscreenBtn" title="Plein écran (F11)">
      <svg id="fullscreenIcon"><use href="#i-expand"/></svg>
    </button>

    <button class="icon-btn" id="notifBtn">
      <svg><use href="#i-bell"/></svg>
      <span class="dot" id="notifDot" aria-hidden="true"></span>
    </button>

    <button class="user-chip" id="userBtn">
      <div class="avatar" id="userAvatar" aria-label="Photo de profil de {{ $authUser['name'] }}">
        <img id="userAvatarPhoto" src="{{ $authUser['photo_url'] ?? '' }}" alt="" style="{{ empty($authUser['photo_url'] ?? null) ? 'display:none;' : '' }}">
        <span id="userAvatarInitials" style="{{ empty($authUser['photo_url'] ?? null) ? '' : 'display:none;' }}">{{ strtoupper(\Illuminate\Support\Str::substr($authUser['name'], 0, 2)) }}</span>
      </div>
      <div class="who">
        <div class="name" id="userNameLabel">{{ $authUser['name'] }}</div>
        <div class="role" id="userRoleLabel">{{ $authUser['role_label'] }}</div>
      </div>
      <svg style="width:14px;height:14px;color:rgba(255,255,255,.72)"><use href="#i-chevron"/></svg>
    </button>

    <!-- notifications dropdown -->
    <div class="dropdown" id="notifDropdown">
      <div class="dropdown-head">
        <h3>Notifications</h3>
        <button class="link-btn" id="markAllRead">Tout marquer comme lu</button>
      </div>
      <div class="notif-list" id="notifList"></div>
    </div>

    <!-- user dropdown -->
    <div class="dropdown user-dropdown" id="userDropdown" style="right:24px;width:200px;">
      <button type="button" id="profileMenuBtn"><svg><use href="#i-user"/></svg>Mon profil</button>
      <button type="button" id="settingsMenuBtn"><svg><use href="#i-settings"/></svg>Paramètres</button>
      <hr>
      <button class="danger" id="logoutBtn" type="submit" form="logout-form"><svg><use href="#i-logout"/></svg>Se déconnecter</button>
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;" data-logout-confirm>
      @csrf
    </form>
  </header>

  <div class="app-toolbar">
    <div class="appbar-title">
      <h1 id="pageTitle">@yield('title', 'Tableau de bord')</h1>
      <div class="crumb" id="pageCrumb">@yield('crumb', 'FiscalTrack / Accueil')</div>
    </div>
    <div class="appbar-global-search" id="globalSearch" role="search">
      <label class="sr-only" for="globalSearchInput">Recherche globale dans les pages et données accessibles</label>
      <div class="appbar-search-control">
        <svg aria-hidden="true"><use href="#i-search"/></svg>
        <input id="globalSearchInput" type="search" placeholder="Recherche globale…" autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="globalSearchResults" aria-expanded="false">
        <button class="appbar-search-clear" id="globalSearchClear" type="button" aria-label="Effacer la recherche globale" hidden><svg><use href="#i-x"/></svg></button>
      </div>
      <div class="appbar-search-results" id="globalSearchResults" role="listbox" hidden></div>
    </div>
  </div>

  <!-- ============ MAIN ============ -->

  <main class="main">
    @yield('content')
  </main>
</div>

<!-- déconnexion -->
<div class="lock-overlay" id="lockOverlay">
  <div class="lock-card">
    <div class="brand-mark"><svg><use href="#i-logo"/></svg></div>
    <h2>Vous êtes déconnecté</h2>
    <p>Votre session FiscalTrack a été fermée en toute sécurité. Reconnectez-vous pour accéder à votre espace de travail.</p>
    <a class="btn btn-primary" style="justify-content:center;width:100%;text-decoration:none;" href="{{ route('login') }}">Se reconnecter</a>
  </div>
</div>


<script>
/* ================= DATA ================= */
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const authUser = @json($authUser ?? ['name'=>'Utilisateur','role'=>'admin','role_label'=>'Administrateur']);
let users = @json($initialUsers ?? []);

/* Toutes ces listes sont vides par défaut : dans l'application réelle (Laravel + MySQL),
   elles seront alimentées depuis la base de données. Les exemples ont été retirés. */
   let contribuables = (@json($initialContribuables ?? [])).map(normalizeContrib);
let documents = @json($initialDocuments ?? []);

let archivedDocuments = @json($initialArchives ?? []);
let trashItems = @json($initialTrashItems ?? []);

/* notifications : chargées depuis app_notifications (serveur) puis resynchronisées */
let notifications = (@json($initialNotifications ?? [])).slice();
let notifReadState = {};

const activity = [];

/* Index de l'élément en cours de modification pour chaque tableau.
   null = mode "ajout" ; un nombre = mode "modification" (index réel dans le tableau source). */
let editContribIndex = null;
let editDocIndex = null;
let editUserId = null;

/* ---- Catalogue des types d'obligations (documents à suivre) ---- */
   let trackedDocTypes = (@json($initialTrackedDocTypes ?? [])).map(function(t){
      return { id: t.id, nom: t.nom,
               periodicite: t.periodicite || 'libre',
               organisme_defaut: t.organisme_defaut || null };
    });

/* Matrice héritée (miroir) — clé = contribuable_id||tracked_doc_type_id */
let docStatusMatrix = {};
(@json($initialDeclarationStatuts ?? [])).forEach(function(d){
  docStatusMatrix[d.contribuable_id + '||' + d.tracked_doc_type_id] = { statut: d.statut };
});

/* Source de vérité du suivi fiscal */
let obligations = (@json($initialObligations ?? [])).slice();
let suiviKpis = @json($suiviKpis ?? null);
let contribVerifLink = {};

/* ================= MOTEUR D'ÉCHÉANCES & NOTIFICATIONS ==================
   Règles métier (Cameroun / cabinet) :
   - Mensuelle      : échéance = le 15 de chaque mois.
   - Trimestrielle  : échéance = 15 jours après la fin du trimestre civil.
   - Annuelle       : 15 mars (défaut cabinet).
   Notifications serveur : J-7, J, retard — obligation non clôturée uniquement.
   Une obligation ne peut être marquée déclarée / justificatif déposé SANS pièce GED.
========================================================================= */
function pad2(n){ return String(n).padStart(2,'0'); }
function fmtFR(d){ return d ? `${pad2(d.getDate())}/${pad2(d.getMonth()+1)}/${d.getFullYear()}` : '—'; }
function toISOInput(d){ return d ? `${d.getFullYear()}-${pad2(d.getMonth()+1)}-${pad2(d.getDate())}` : ''; }
function startOfDay(d){ const x=new Date(d); x.setHours(0,0,0,0); return x; }
function parseISODate(s){ return s ? new Date(s + 'T00:00:00') : null; }

function findContrib(id){ return contribuables.find(c=>Number(c.id)===Number(id)); }
function findTrackedDocType(id){ return trackedDocTypes.find(t=>Number(t.id)===Number(id)); }
function findObligation(id){ return obligations.find(o=>Number(o.id)===Number(id)); }

function syncMatrixFromObligations(){
  docStatusMatrix = {};
  obligations.forEach(o=>{
    const key = o.contribuable_id + '||' + o.tracked_doc_type_id;
    const closed = o.statut === 'declare' || o.statut === 'justificatif_depose';
    docStatusMatrix[key] = { statut: closed ? 'declare' : 'non_declare' };
  });
}
syncMatrixFromObligations();

function applySuiviKpis(kpis){
  if(kpis) suiviKpis = kpis;
}

async function refreshNotifications(){
  try{
    const res = await fetch('/api/notifications', { headers: { 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' }});
    if(res.ok){
      const data = await res.json();
      notifications = data.notifications || [];
    }
  }catch(e){ /* garde le snapshot serveur initial */ }
  renderNotifications();
}

function buildNotificationsFromObligations(){
  /* Fallback client si l'API n'est pas dispo */
  const today = startOfDay(new Date());
  const list = [];
  obligations.forEach(o=>{
    if(o.statut === 'declare' || o.statut === 'justificatif_depose') return;
    if(!o.date_limite) return;
    const d = parseISODate(o.date_limite);
    const diff = Math.round((startOfDay(d) - today)/86400000);
    if(diff > 7) return;
    let tone, title, text;
    if(diff >= 1){
      tone='warn'; title='Échéance proche';
      text = `${o.contribuable_nom} — ${o.type_nom} (${o.periode} ${o.annee}) dans ${diff} j.`;
    } else if(diff === 0){
      tone='warn'; title="Échéance aujourd'hui";
      text = `${o.contribuable_nom} — ${o.type_nom} (${o.periode} ${o.annee}) aujourd'hui.`;
    } else {
      tone='late'; title='Échéance dépassée';
      text = `${o.contribuable_nom} — ${o.type_nom} en retard depuis ${-diff} j.`;
    }
    list.push({ key:`obl:${o.id}`, tone, title, text, when: fmtFR(d), unread:true, obligation_id:o.id });
  });
  return list;
}

/* ================= NAV / SECTIONS ================= */
const roleLabels = {admin:'Administrateur', comptable:'Comptable', fiscal:'Responsable fiscal'};
const roleInitials = {admin:'ND', comptable:'AB', fiscal:'CE'};
const sectionPermissions = @json($layoutSectionPermissions);

/* Chaque écran est désormais une vraie page Laravel : goTo() effectue une navigation
   réelle (au lieu de basculer des <div> en JS comme à l'époque de la page unique). */
const sectionRoutes = {
  dashboard:     @json(route('dashboard')),
  contribuables: @json(route('contribuables.index')),
  documents:     @json(route('documents.index')),
  archives:      @json(route('archives.index')),
  declarations:  @json(route('declarations.index')),
  declarationTypes: @json(route('declarations.types')),
  notifications: @json(route('notifications.index')),
  comptes:       @json(route('comptes.index')),
  profile:       @json(route('profile.index')),
  settings:      @json(route('settings.index')),
};
function canAccessSection(section, role=authUser.role || 'admin'){
  return (sectionPermissions[section] || []).includes(role);
}
function goTo(section){
  if(sectionRoutes[section] && canAccessSection(section)) window.location.href = sectionRoutes[section];
}

const globalSearchPages = [
  {label:'Tableau de bord', detail:'Accueil et indicateurs', section:'dashboard'},
  {label:'Contribuables', detail:'Dossiers et coordonnées', section:'contribuables'},
  {label:'Documents (GED)', detail:'Documents et pièces jointes', section:'documents'},
  {label:'Archives (Corbeille)', detail:'Corbeille et éléments archivés', section:'archives', inputId:'archiveSearch'},
  {label:'Déclarations', detail:'Obligations et vérifications', section:'declarations', inputId:'oblSearch'},
  {label:'Types d’obligations', detail:'Catalogue des déclarations', section:'declarationTypes'},
  {label:'Notifications', detail:'Alertes et échéances', section:'notifications'},
  {label:'Comptes utilisateurs', detail:'Utilisateurs et rôles', section:'comptes', inputId:'userSearch'},
  {label:'Mon profil', detail:'Informations du compte', section:'profile'},
  {label:'Paramètres', detail:'Préférences de l’application', section:'settings'},
];
let globalSearchMatches = [];

function normalizeGlobalSearch(value){
  return String(value || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
}

function renderGlobalSearch(query){
  const input = document.getElementById('globalSearchInput');
  const results = document.getElementById('globalSearchResults');
  const clear = document.getElementById('globalSearchClear');
  const normalized = normalizeGlobalSearch(query);
  if(!input || !results || !normalized){
    if(results) results.hidden = true;
    if(input) input.setAttribute('aria-expanded','false');
    if(clear) clear.hidden = true;
    globalSearchMatches = [];
    return;
  }

  const role = authUser.role || 'admin';
  const matches = [];
  globalSearchPages.forEach(page=>{
    if(canAccessSection(page.section, role) && normalizeGlobalSearch(page.label+' '+page.detail).includes(normalized)){
      matches.push({...page, kind:'page'});
    }
  });
  const addRecords = (items, source)=>{
    (Array.isArray(items) ? items : []).forEach(item=>{
      if(matches.length >= 30) return;
      let haystack;
      try{ haystack = normalizeGlobalSearch(JSON.stringify(item)); }catch(e){ return; }
      if(!haystack.includes(normalized)) return;
      matches.push({...source.get(item), section:source.section, inputId:source.inputId, kind:source.kind});
    });
  };

  if(canAccessSection('contribuables', role)){
    addRecords(contribuables, {section:'contribuables',inputId:'contribSearch',kind:'Contribuable',get:item=>({label:item.nomRaisonSociale || item.nom || 'Contribuable',detail:[item.niu,item.activitePrincipale].filter(Boolean).join(' · ')})});
  }
  if(canAccessSection('documents', role)){
    addRecords(documents, {section:'documents',inputId:'docSearch',kind:'Document',get:item=>({label:item.nom || item.fichier || 'Document',detail:[item.type,item.contrib,item.fournisseur].filter(Boolean).join(' · ')})});
  }
  if(canAccessSection('archives', role)){
    const archiveSource = Array.isArray(trashItems) && trashItems.length ? trashItems : archivedDocuments;
    addRecords(archiveSource, {section:'archives',inputId:'archiveSearch',kind:'Corbeille',get:item=>({label:item.title || item.nom || item.fichier || 'Élément archivé',detail:[item.type_label || item.type, item.subtitle || item.contrib].filter(Boolean).join(' · ')})});
  }
  if(canAccessSection('declarations', role)){
    addRecords(obligations, {section:'declarations',inputId:'oblSearch',kind:'Obligation',get:item=>({label:[item.contribuable_nom,item.type_nom].filter(Boolean).join(' · ') || 'Obligation',detail:[item.periode,item.annee,item.statut].filter(Boolean).join(' · ')})});
  }
  if(canAccessSection('declarationTypes', role)){
    addRecords(trackedDocTypes, {section:'declarationTypes',kind:'Type d’obligation',get:item=>({label:item.nom || 'Type d’obligation',detail:[item.organisme_defaut,item.periodicite].filter(Boolean).join(' · ')})});
  }
  if(canAccessSection('comptes', role)){
    addRecords(users, {section:'comptes',inputId:'userSearch',kind:'Compte',get:item=>({label:item.nom || 'Compte utilisateur',detail:[item.email,item.role].filter(Boolean).join(' · ')})});
  }

  globalSearchMatches = matches.slice(0,8);
  results.replaceChildren();
  if(!globalSearchMatches.length){
    const empty = document.createElement('div');
    empty.className = 'appbar-search-empty';
    empty.textContent = 'Aucun résultat';
    results.appendChild(empty);
  }else{
    globalSearchMatches.forEach((match,index)=>{
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'appbar-search-result';
      button.setAttribute('role','option');
      button.setAttribute('aria-selected', index===0 ? 'true' : 'false');
      const title = document.createElement('strong');
      title.textContent = match.label;
      const detail = document.createElement('span');
      detail.textContent = match.kind==='page' ? `Module · ${match.detail}` : `Donnée · ${match.kind} · ${match.detail || 'Ouvrir les résultats'}`;
      button.append(title,detail);
      button.addEventListener('click',()=>openGlobalSearchMatch(match));
      results.appendChild(button);
    });
  }
  results.hidden = false;
  input.setAttribute('aria-expanded','true');
  clear.hidden = false;
}

function openGlobalSearchMatch(match){
  if(match.inputId){
    try{
      sessionStorage.setItem('fiscaltrack-global-search',JSON.stringify({section:match.section,inputId:match.inputId,query:document.getElementById('globalSearchInput').value}));
    }catch(e){}
  }
  document.getElementById('globalSearchResults').hidden = true;
  goTo(match.section);
}

const globalSearchInput = document.getElementById('globalSearchInput');
const globalSearchClear = document.getElementById('globalSearchClear');
const globalSearchResults = document.getElementById('globalSearchResults');
const globalSearchControl = document.querySelector('.appbar-search-control');
if(globalSearchControl) globalSearchControl.addEventListener('click',()=>globalSearchInput.focus());
if(globalSearchInput){
  globalSearchInput.addEventListener('input',()=>renderGlobalSearch(globalSearchInput.value));
  globalSearchInput.addEventListener('focus',()=>renderGlobalSearch(globalSearchInput.value));
  globalSearchInput.addEventListener('keydown',event=>{
    if(event.key==='Escape'){
      globalSearchInput.value='';
      renderGlobalSearch('');
    }else if(event.key==='ArrowDown' && !globalSearchResults.hidden){
      event.preventDefault();
      globalSearchResults.querySelector('.appbar-search-result')?.focus();
    }else if(event.key==='Enter' && globalSearchMatches.length){
      event.preventDefault();
      openGlobalSearchMatch(globalSearchMatches[0]);
    }
  });
}
if(globalSearchClear) globalSearchClear.addEventListener('click',()=>{
  globalSearchInput.value='';
  renderGlobalSearch('');
  globalSearchInput.focus();
});
document.addEventListener('click',event=>{
  if(!document.getElementById('globalSearch')?.contains(event.target)) renderGlobalSearch('');
});
window.addEventListener('load',()=>{
  let pending;
  try{
    pending = JSON.parse(sessionStorage.getItem('fiscaltrack-global-search') || 'null');
    sessionStorage.removeItem('fiscaltrack-global-search');
  }catch(e){ return; }
  if(!pending || new URL(sectionRoutes[pending.section],location.href).pathname!==location.pathname) return;
  const destinationInput = document.getElementById(pending.inputId);
  if(!destinationInput) return;
  destinationInput.value = pending.query;
  destinationInput.dispatchEvent(new Event('input',{bubbles:true}));
  destinationInput.focus();
});

function toggleDeclarationMenu(force){
  const menu = document.getElementById('declarationMenu');
  const submenu = document.getElementById('declarationSubmenu');
  if(!menu || !submenu) return;
  const open = force === undefined ? !menu.classList.contains('open') : force;
  menu.classList.toggle('open', open);
  submenu.classList.toggle('open', open);
  menu.setAttribute('aria-expanded', open ? 'true' : 'false');
}
const declarationMenu = document.getElementById('declarationMenu');
if(declarationMenu){
  declarationMenu.addEventListener('click', ()=>toggleDeclarationMenu());
  declarationMenu.addEventListener('keydown', event=>{
    if(event.key === 'Enter' || event.key === ' '){
      event.preventDefault();
      toggleDeclarationMenu();
    }
  });
}

/* ================= CONTRIBUABLES ================= */
function showContribView(){
  renderContribuables();
}
document.querySelectorAll('.nav-item[data-section]').forEach(el=>{
  el.addEventListener('click', ()=>goTo(el.dataset.section));
});

function applyRole(role){
  document.querySelectorAll('.nav-item[data-roles], .nav-sub[data-roles]').forEach(el=>{
    const allowed = el.dataset.roles.split(',');
    el.classList.toggle('hidden', !allowed.includes(role));
  });
  const active = document.querySelector('.nav-item.active:not(.nav-parent)');
  if(active && active.classList.contains('hidden')) goTo('dashboard');
}
// Rôle issu de la session Laravel
applyRole(authUser.role || 'admin');
document.getElementById('userNameLabel').textContent = authUser.name;
const userAvatarInitials = document.getElementById('userAvatarInitials');
if(userAvatarInitials) userAvatarInitials.textContent = initials(authUser.name);

const menuToggleBtn = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');
const appShell = document.querySelector('.shell');
const compactNavigation = window.matchMedia('(max-width:760px)');
function setMenuOpen(open){
  if(!menuToggleBtn || !sidebar || !appShell) return;
  if(compactNavigation.matches){
    appShell.classList.remove('sidebar-collapsed');
    sidebar.classList.toggle('open', open);
    if(sidebarBackdrop) sidebarBackdrop.classList.toggle('open', open);
  }else{
    sidebar.classList.remove('open');
    if(sidebarBackdrop) sidebarBackdrop.classList.remove('open');
    appShell.classList.toggle('sidebar-collapsed', !open);
  }
  const label = open ? 'Fermer le menu' : 'Ouvrir le menu';
  menuToggleBtn.setAttribute('aria-expanded', String(open));
  menuToggleBtn.setAttribute('aria-label', label);
  menuToggleBtn.title = label;
  const icon = document.getElementById('menuToggleIcon');
  if(icon) icon.setAttribute('href', open ? '#i-x' : '#i-menu');
}
if(menuToggleBtn && sidebar && appShell){
  setMenuOpen(!compactNavigation.matches);
  menuToggleBtn.addEventListener('click', ()=>setMenuOpen(menuToggleBtn.getAttribute('aria-expanded') !== 'true'));
  if(sidebarBackdrop){
    sidebarBackdrop.addEventListener('click', ()=>setMenuOpen(false));
  }
  sidebar.querySelectorAll('a.nav-item, a.sidebar-profile').forEach(link=>{
    link.addEventListener('click', ()=>{
      if(compactNavigation.matches) setMenuOpen(false);
    });
  });
  const syncNavigationOnResize = ()=>setMenuOpen(!compactNavigation.matches);
  if(typeof compactNavigation.addEventListener === 'function'){
    compactNavigation.addEventListener('change', syncNavigationOnResize);
  }else{
    compactNavigation.addListener(syncNavigationOnResize);
  }
  document.addEventListener('click', event=>{
    if(compactNavigation.matches && sidebar.classList.contains('open')
      && !sidebar.contains(event.target) && !menuToggleBtn.contains(event.target)){
      setMenuOpen(false);
    }
  });
  document.addEventListener('keydown', event=>{
    if(event.key === 'Escape' && compactNavigation.matches && sidebar.classList.contains('open')){
      setMenuOpen(false);
    }
  });
}

/* ================= MODE SOMBRE ================= */
function applyDarkMode(on){
  document.body.classList.toggle('dark', on);
  const darkModeIconUse = document.querySelector('#darkModeIcon use');
  if(darkModeIconUse) darkModeIconUse.setAttribute('href', on ? '#i-sun' : '#i-moon');
  const darkModeBtn = document.getElementById('darkModeBtn');
  if(darkModeBtn) darkModeBtn.title = on ? 'Passer en mode clair' : 'Passer en mode sombre';
  try{ localStorage.setItem('fiscaltrack-dark', on ? '1' : '0'); }catch(e){}
}

const translations = {
  en: {
    'Accès autorisé':'Access granted', 'Confirmation':'Confirmation', 'Saisie requise':'Input required',
    'Confirmer':'Confirm', 'Valider':'Submit',
    'La session a expiré ou le jeton de sécurité est invalide. Rechargez la page et reconnectez-vous.':'Your session expired or the security token is invalid. Reload the page and sign in again.',
    'Contribuable modifié avec succès.':'Taxpayer updated successfully.',
    'Contribuable enregistré avec succès.':'Taxpayer saved successfully.',
    'Contribuable supprimé avec succès.':'Taxpayer deleted successfully.',
    'Document modifié avec succès.':'Document updated successfully.',
    'Document enregistré avec succès.':'Document saved successfully.',
    'Document archivé avec succès.':'Document archived successfully.',
    'Document restauré avec succès.':'Document restored successfully.',
    'Document supprimé définitivement avec succès.':'Document permanently deleted successfully.',
    'Déclaration enregistrée avec succès.':'Declaration saved successfully.',
    'Statut de l\'obligation mis à jour avec succès.':'Obligation status updated successfully.',
    'Justificatif enregistré avec succès.':'Supporting document saved successfully.',
    'Obligation supprimée avec succès.':'Obligation deleted successfully.',
    'Déclaration renouvelée avec succès.':'Declaration renewed successfully.',
    'Type d\'obligation modifié avec succès.':'Obligation type updated successfully.',
    'Type d\'obligation ajouté avec succès.':'Obligation type added successfully.',
    'Type d\'obligation supprimé avec succès.':'Obligation type deleted successfully.',
    'Lien de vérification enregistré avec succès.':'Verification link saved successfully.',
    'Organisme mis à jour avec succès.':'Organization updated successfully.',
    'Statut de déclaration enregistré avec succès.':'Declaration status saved successfully.',
    'Compte utilisateur modifié avec succès.':'User account updated successfully.',
    'Compte utilisateur créé avec succès.':'User account created successfully.',
    'Statut du compte mis à jour avec succès.':'Account status updated successfully.',
    'Compte utilisateur supprimé avec succès.':'User account deleted successfully.',
    'Général':'General', 'Tableau de bord':'Dashboard', 'Accueil':'Home',
    'Gestion':'Management', 'Contribuables':'Taxpayers', 'Documents (GED)':'Documents (DMS)',
    'Archives':'Archives', 'Déclaration':'Declarations', 'Obligations':'Obligations',
    "Types d'obligations":'Obligation types', 'Suivi':'Monitoring', 'Notifications':'Notifications',
    'Comptes utilisateurs':'User accounts', 'Mode sombre':'Dark mode',
    'Passer en mode clair':'Switch to light mode', 'Passer en mode sombre':'Switch to dark mode',
    'Changer de langue':'Change language', 'Plein écran (F11)':'Fullscreen (F11)',
    'Quitter le plein écran':'Exit fullscreen', 'Mon profil':'My profile', 'Paramètres':'Settings',
    'Se déconnecter':'Log out', 'Tout marquer comme lu':'Mark all as read',
    'Ajouter un contribuable':'Add taxpayer', 'Modifier le contribuable':'Edit taxpayer',
    'Fiche du contribuable':'Taxpayer details', 'Enregistrer':'Save',
    'Enregistrer les modifications':'Save changes', 'Annuler':'Cancel', 'Fermer':'Close',
    'Réinitialiser':'Reset', 'Toutes catégories':'All categories', 'Tous régimes':'All tax regimes',
    'Ajouter un document':'Add document', 'Modifier le document':'Edit document',
    'Ajouter un document à suivre':'Add tracked document', 'Aperçu':'Preview',
    'Télécharger':'Download', 'Archiver':'Archive', 'Restaurer':'Restore',
    'Supprimer':'Delete', 'Consulter':'View', 'Modifier':'Edit', 'Actions':'Actions',
    'Bonjour,':'Hello,', 'Voir les obligations':'View obligations',
    'Pilotage du suivi fiscal et social — échéances, retards et pièces manquantes.':'Tax and social monitoring — deadlines, delays and missing documents.',
    'Contribuables actifs':'Active taxpayers', 'Obligations en attente':'Pending obligations',
    'En retard':'Overdue', 'Échéance ≤ 7 jours':'Due within 7 days', 'Sans justificatif':'Missing document',
    'Documents dans la GED':'Documents in DMS', 'Taux de conformité':'Compliance rate',
    'Obligations clôturées':'Closed obligations', 'Échéances à venir':'Upcoming deadlines',
    'Prochaines obligations non clôturées':'Next open obligations', 'Alertes prioritaires':'Priority alerts',
    'Retards et échéances proches (J−7)':'Delays and upcoming deadlines (D−7)',
    'Calendrier fiscal':'Tax calendar', 'Vue mensuelle des échéances — cliquez un jour pour le détail opérationnel':'Monthly deadline view — click a day for operational details',
    'Voir le suivi':'View tracking', 'Mois précédent':'Previous month', 'Aujourd’hui':'Today',
    "Aujourd'hui":'Today', 'Mois suivant':'Next month', 'Agenda du jour':'Today\'s agenda',
    'Sélectionnez une date':'Select a date', 'Sélectionnez un jour du calendrier pour afficher les obligations à suivre.':'Select a day on the calendar to view obligations to track.',
    'Échéance du jour':'Due today', 'Proche (≤ 7 j)':'Upcoming (≤ 7 days)', 'À venir':'Upcoming',
    'Documents — Mini-GED':'Documents — Mini-DMS', 'Factures, avis d\'imposition, quittances et justificatifs centralisés.':'Invoices, tax notices, receipts and supporting documents in one place.',
    'Gestion des documents':'Document management', 'Tous contribuables':'All taxpayers', 'Document':'Document',
    'Date de création':'Created on', 'Dernière modification':'Last modified', 'Fichier numérique (PDF, PNG)':'Digital file (PDF, PNG)',
    'Laissez ce champ vide pour conserver le fichier déjà enregistré.':'Leave blank to keep the existing file.',
    'Fiche du document':'Document details', 'Date d\'ajout':'Added on', 'Aperçu du fichier':'File preview',
    'Archives':'Archives', 'Documents archivés — restaurez-les ou supprimez-les définitivement.':'Archived documents — restore or permanently delete them.',
    'Documents archivés':'Archived documents', 'Archivé le':'Archived on', 'Rechercher un document archivé…':'Search archived documents…',
    'Obligations':'Obligations', 'Suivi des obligations fiscales':'Tax obligation tracking',
    'Nouvelle obligation':'New obligation', 'En attente':'Pending', 'Échéance ≤ 7 j':'Due within 7 days',
    'Obligations à suivre':'Obligations to track', 'Filtres opérationnels — le statut se met à jour selon échéance et pièce jointe.':'Operational filters — status updates according to deadline and attachment.',
    'Nom ou NIU…':'Name or tax ID…', 'Toutes années':'All years', 'Toutes périodes':'All periods',
    'Tous types':'All types', 'Tous organismes':'All organizations', 'Tous statuts':'All statuses',
    'À déclarer':'To declare', 'Justificatif déposé':'Document submitted', 'Toutes échéances':'All deadlines',
    'Proches (J−7)':'Upcoming (D−7)', 'Sans date':'No date', 'OK / clôturées':'OK / closed',
    'Pièce : toutes':'Document: all', 'Manquante':'Missing', 'Avec justificatif':'With document',
    'Contribuables non en règle':'Non-compliant taxpayers', 'Au moins une obligation ouverte (sans justificatif / en retard).':'At least one open obligation (missing document / overdue).',
    'Type d\'obligation':'Obligation type', 'Année fiscale':'Tax year', 'Période':'Period', 'Date limite':'Deadline',
    'Organisme':'Organization', 'Montant à payer (FCFA)':'Amount due (XAF)', 'Justificatif (optionnel)':'Supporting document (optional)',
    'Nom du document':'Document name', 'Joindre un justificatif':'Attach supporting document', 'Déposer':'Submit',
    'Comptes utilisateurs':'User accounts', 'Créer et gérer les accès des membres du cabinet.':'Create and manage firm member access.',
    'Créer un compte':'Create account', 'Membres du cabinet':'Firm members', 'Utilisateur':'User',
    'Rôle':'Role', 'Statut':'Status', 'Prénom':'First name', 'Nom':'Last name',
    'Email':'Email', 'Mot de passe temporaire':'Temporary password', 'Créer le compte':'Create account',
    'Nom du contribuable':'Taxpayer name', 'Nom du document':'Document name',
    'Contribuable associé':'Associated taxpayer', 'Fournisseur':'Supplier',
    'Montant (FCFA)':'Amount (XAF)', 'Lieu':'Location', 'Téléphone':'Phone',
    'Régime':'Tax regime', 'Catégorie / classe':'Category / class', 'Mot de passe':'Password',
    'Identification':'Identification', 'Paiements & charges':'Payments & charges',
    'Frais de suivi':'Tracking fees', 'Payé':'Paid', 'Non payé':'Unpaid',
    'Non déclaré':'Not declared', 'Déclaré':'Declared', 'Pénalité':'Penalty', 'Aucun':'None',
    'Actif':'Active', 'Suspendu':'Suspended', 'Tous les types':'All types',
    'Rechercher un document…':'Search documents…', 'Rechercher (nom, NIU…)':'Search (name, tax ID…)',
    "Aucun document à suivre configuré pour le moment.":'No tracked document configured yet.',
    'Répertoire des contribuables suivis par le cabinet.':'Directory of taxpayers managed by the firm.',
    'Rechercher un contribuable…':'Search taxpayers…', 'Filtrer par NIU':'Filter by tax ID',
    'Tous régimes/classes':'All regimes/classes', 'Classe 1':'Class 1', 'Classe 2':'Class 2',
    'Classe 3':'Class 3', 'Classe 4':'Class 4', 'Classe 5':'Class 5', 'Classe 6':'Class 6',
    'Classe 7':'Class 7', 'Classe 8':'Class 8', 'Classe 9':'Class 9', 'NON PROFESSIONNEL':'NON-PROFESSIONAL',
    'Autre':'Other', 'Sélectionner':'Select', 'Nom/Raison sociale':'Name/Company name',
    'Prénom/Sigle':'First name/Acronym', 'Activité principale':'Main activity',
    'Centre de rattachement':'Tax center', 'Ville':'City', 'Quartier':'District', 'Lieux-dit':'Locality',
    'Répertoire des contribuables':'Taxpayer directory', 'Aucun contribuable à exporter.':'No taxpayer to export.',
    'Aucun contribuable ne correspond à votre recherche. Cliquez sur « Ajouter un contribuable » pour commencer.':'No taxpayer matches your search. Click “Add taxpayer” to begin.',
    'Précisez le régime ou la classe':'Specify the regime or class',
    'Documents archivés — restaurez-les ou supprimez-les définitivement.':'Archived documents — restore or permanently delete them.',
    'Rechercher un document archivé…':'Search archived documents…', 'Date de création':'Created on',
    'Dernière modification':'Last modified', 'Archivé le':'Archived on',
    'Aucun document ne correspond à votre recherche.':'No document matches your search.',
    'Aucun document archivé.':'No archived document.', 'Aucune alerte d\'échéance pour le moment.':'No deadline alert at the moment.',
    'Aucune échéance ouverte. Créez des obligations depuis l\'écran Déclaration.':'No open deadline. Create obligations from the Declarations screen.',
    'Aucune alerte prioritaire.':'No priority alert.', 'Aucune échéance':'No deadline',
    'échéance':'deadline', 'échéances':'deadlines', 'ouverte':'open', 'ouvertes':'open',
    'Sélectionnez un jour du calendrier pour afficher les obligations à suivre.':'Select a calendar day to view obligations to track.',
    'Aucune échéance ouverte ce jour-là.':'No open deadline on this day.', 'Ouvrir le suivi':'Open tracking',
    'Pièce OK':'Document OK', 'Pièce manquante':'Document missing', 'Justificatif joint':'Supporting document attached',
    'Manquant':'Missing', 'Joint':'Attached', 'retard':'overdue', 'aujourd\'hui':'today',
    'Échéance proche':'Upcoming deadline', 'Échéance dépassée':'Overdue deadline',
    'Échéance aujourd\'hui':'Deadline today', 'dans':'in', 'jours':'days', 'jour':'day',
    'Formulaire obligation indisponible.':'Obligation form unavailable.', 'Contribuable et type obligatoires.':'Taxpayer and type are required.',
    'Aucune obligation. Cliquez sur « Nouvelle obligation » pour démarrer le suivi.':'No obligation. Click “New obligation” to start tracking.',
    'Aucun résultat pour ces filtres.':'No result for these filters.', 'Joindre justificatif':'Attach document',
    'Renouveler la déclaration':'Renew declaration', 'Supprimer définitivement':'Delete permanently',
    'Ouvrir vérification':'Open verification', 'Éditer le lien':'Edit link',
    'Lien de vérification':'Verification link',
    'Enregistrer le lien de vérification':'Save verification link',
    'Modifier le lien de vérification':'Edit verification link',
    'Ouvrir le lien de vérification':'Open verification link',
    'Lien de vérification retiré.':'Verification link removed.',
    'Vérifier en ligne':'Verify online',
    'URL de vérification':'Verification URL',
    'Ouvrir le lien':'Open link',
    'Créez d\'abord une obligation pour ce contribuable.':'Create an obligation for this taxpayer first.',
    'Aucun lien de vérification enregistré.':'No verification link saved.', 'Précisez l\'organisme :':'Specify the organization:',
    'Le libellé est obligatoire.':'The label is required.', 'Retirer':'Remove', 'Retirer «':'Remove “',
    'des types d\'obligations ?':'from obligation types?', 'Aucun type d\'obligation configuré.':'No obligation type configured.',
    'n\'est pas en règle :':'is not compliant:', 'Tous les contribuables suivis sont en règle.':'All monitored taxpayers are compliant.',
    'Voulez-vous vraiment vous déconnecter ?':'Do you really want to log out?', 'Vous êtes déconnecté':'You are logged out',
    'Votre session FiscalTrack a été fermée en toute sécurité. Reconnectez-vous pour accéder à votre espace de travail.':'Your FiscalTrack session has been securely closed. Log in again to access your workspace.',
    'Se reconnecter':'Log in again', 'Archiver ce document ?':'Archive this document?',
    'Restaurer ce document dans la liste des documents ?':'Restore this document to the document list?',
    'Supprimer définitivement ce document ? Cette action est irréversible.':'Permanently delete this document? This action cannot be undone.',
    'Aucun fichier numérique n\'a été associé à ce document.':'No digital file is associated with this document.',
    'Le nom du contribuable est obligatoire.':'The taxpayer name is required.', 'Le nom du document est obligatoire.':'The document name is required.',
    'Veuillez sélectionner un fichier pour ce document.':'Please select a file for this document.', 'Sélectionnez un fichier.':'Select a file.',
    'Le mot de passe est obligatoire pour créer un compte.':'A password is required to create an account.',
    'Nom, prénom et email sont obligatoires.':'Last name, first name and email are required.',
    'Supprimer ce contribuable du dossier ?':'Delete this taxpayer from the directory?',
    'La bibliothèque Excel n\'a pas pu se charger (vérifiez votre connexion internet).':'The Excel library could not be loaded (check your internet connection).',
    'Archiver ce document ?':'Archive this document?', 'Impossible de clôturer sans justificatif GED. Déposez d\'abord une pièce.':'Cannot close without a supporting document. Upload a document first.',
    'Supprimer cette obligation de suivi ?':'Delete this tracking obligation?', 'Renouveler':'Renew',
    'Erreur enregistrement':'Save error', 'Une erreur est survenue.':'An error occurred.',
    'Retirer ce document des types d\'obligations ?':'Remove this document from obligation types?',
    'Voulez-vous vraiment':'Do you really want to', 'Lien de vérification pour':'Verification link for',
    'Aucun contribuable enregistré.':'No taxpayer registered.', '— Aucun contribuable enregistré —':'— No taxpayer registered —',
    'La liaison':'The link', 'Le dépôt d\'une pièce clôture automatiquement l\'obligation.':'Uploading a document automatically closes the obligation.',
    'Types d\'obligations':'Obligation types', 'Catalogue DGI / CNPS — périodicité et organisme par défaut pour le suivi fiscal.':'DGI / CNPS catalog — frequency and default organization for tax tracking.',
    'Catalogue':'Catalog', 'Utilisé lors de la création d\'une obligation de suivi.':'Used when creating a tracking obligation.',
    'Ajouter un type':'Add type', 'Ajouter un type d\'obligation':'Add an obligation type', 'Libellé':'Label',
    'Périodicité':'Frequency', 'Libre':'Custom', 'Mensuelle':'Monthly', 'Trimestrielle':'Quarterly', 'Annuelle':'Annual',
    'Créer et gérer les accès des membres du cabinet.':'Create and manage firm member access.', 'Rechercher un compte…':'Search accounts…',
    'Profil mis à jour.':'Profile updated.', 'Mot de passe modifié.':'Password changed.', 'Renseignez tous les champs.':'Fill in all fields.',
    'La confirmation ne correspond pas.':'The confirmation does not match.', 'Préférences d\'affichage et d\'alertes pour votre session FiscalTrack.':'Display and alert preferences for your FiscalTrack session.',
    'Apparence':'Appearance', 'Appliquées immédiatement sur cet appareil.':'Applied immediately on this device.',
    'Densité compacte des listes':'Compact list density', 'Réduit l\'espacement des tableaux de suivi.':'Reduces tracking table spacing.',
    'Alertes fiscales':'Tax alerts', 'Rappels d\'échéances J−7 / jour J / retard.':'Deadline reminders D−7 / due date / overdue.',
    'Badge notifications':'Notification badge', 'Prioriser les retards':'Prioritize overdue items',
    'Voir les notifications':'View notifications', 'Compte connecté':'Connected account', 'Modifier mon profil':'Edit my profile',
    'Informations personnelles et sécurité de votre compte FiscalTrack.':'Personal information and FiscalTrack account security.',
    'Identité':'Identity', 'Sécurité':'Security', 'Visible par l\'équipe du cabinet selon vos droits.':'Visible to the firm team according to your permissions.',
    'Nom complet':'Full name', 'Membre depuis':'Member since', 'Mot de passe actuel':'Current password',
    'Nouveau mot de passe':'New password', 'Confirmer le nouveau mot de passe':'Confirm new password', 'Modifier le mot de passe':'Change password',
    'JAN':'JAN', 'FÉV':'FEB', 'MAR':'MAR', 'AVR':'APR', 'MAI':'MAY', 'JUIN':'JUN', 'JUIL':'JUL', 'AOÛT':'AUG', 'SEP':'SEP', 'OCT':'OCT', 'NOV':'NOV', 'DÉC':'DEC',
    'Janvier':'January', 'Février':'February', 'Mars':'March', 'Avril':'April', 'Mai':'May', 'Juin':'June', 'Juillet':'July', 'Août':'August', 'Septembre':'September', 'Octobre':'October', 'Novembre':'November', 'Décembre':'December',
    'Lun':'Mon', 'Mar':'Tue', 'Mer':'Wed', 'Jeu':'Thu', 'Ven':'Fri', 'Sam':'Sat', 'Dim':'Sun'
    ,'Avis d\'imposition':'Tax notice', 'Quittance':'Receipt', 'Reçue':'Receipt', 'Facture':'Invoice',
    'Facture de vente':'Sales invoice', 'Facture d\'achat':'Purchase invoice',
    'Attestation d\'immatriculation':'Registration certificate', 'Autres':'Other', 'ATMP':'ATMP', 'ACS':'ACS', 'ACF':'ACF',
    'T1 (jan–mar)':'Q1 (Jan–Mar)', 'T2 (avr–juin)':'Q2 (Apr–Jun)', 'T3 (juil–sep)':'Q3 (Jul–Sep)', 'T4 (oct–déc)':'Q4 (Oct–Dec)',
    'Annuel':'Annual', 'Janvier':'January', 'Février':'February', 'Mars':'March', 'Avril':'April', 'Juin':'June',
    'Juillet':'July', 'Août':'August', 'Septembre':'September', 'Octobre':'October', 'Novembre':'November', 'Décembre':'December'
    ,'Ex : SARL KOUAM & FILS':'e.g. KOUAM & FILS LLC', 'Ex : K&F':'e.g. K&F', 'M0123456789X':'M0123456789X',
    'Ex : Commerce général':'e.g. General trading', 'Ex : DGI Centre 1':'e.g. Tax center 1', 'Ex : Douala':'e.g. Douala',
    'Ex : Akwa':'e.g. Akwa', 'Ex : près du marché':'e.g. near the market', 'Ex : Quittance IGS T3':'e.g. IGS Q3 receipt',
    'Ex : DGI Cameroun':'e.g. Cameroon tax authority', 'Ex : 150000':'e.g. 150000',
    'Ex : Quittance IGS T1 2026 (si fichier joint)':'e.g. IGS Q1 2026 receipt (if file attached)',
    'Ex : Quittance IGS T2 2026':'e.g. IGS Q2 2026 receipt', 'Précisez le type de document':'Specify the document type',
    'Laissée vide = calcul auto selon périodicité.':'Leave blank to calculate automatically from frequency.',
    'Si joint, le statut passe automatiquement à « Justificatif déposé ».':'When attached, the status automatically becomes “Document submitted”.',
    'Le dépôt d\'une pièce clôture automatiquement l\'obligation.':'Uploading a document automatically closes the obligation.',
    'Chargement en cours…':'Loading…',
    'Chargement de la page…':'Loading page…',
    'Préparation du téléchargement…':'Preparing download…',
    'Préparation de l’export…':'Preparing export…',
    'Déconnexion en cours…':'Signing out…'
  }
};
const originalTextNodes = new WeakMap();
const originalAttributes = new WeakMap();
let currentLanguage = 'fr';
let hasTranslatedFromFrench = false;
function escapeHtml(value){
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}
function safeUrl(url){
  const raw = String(url || '').trim();
  if(!raw) return '';
  if(raw.startsWith('/')) return raw;
  try{
    const parsed = new URL(raw, window.location.origin);
    if(['http:', 'https:'].includes(parsed.protocol)) return parsed.href;
  }catch(e){}
  return '';
}
function translateValue(value, language){
  const table = translations[language] || {};
  if(table[value]) return table[value];
  return Object.keys(table).sort((a,b)=>b.length-a.length).reduce((result, key)=>{
    return result.split(key).join(table[key]);
  }, value);
}
window.translateFiscalTrack = value=>translateValue(String(value), currentLanguage);
function translatePage(language){
  if(language === 'fr' && !hasTranslatedFromFrench) return;
  if(language !== 'fr') hasTranslatedFromFrench = true;
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  const textNodes = [];
  let node;
  while(node = walker.nextNode()){
    if(node.parentElement && !['SCRIPT','STYLE'].includes(node.parentElement.tagName)) textNodes.push(node);
  }
  textNodes.forEach(textNode=>{
    if(!originalTextNodes.has(textNode)) originalTextNodes.set(textNode, textNode.nodeValue);
    const original = originalTextNodes.get(textNode);
    const clean = original.trim();
    if(!clean) return;
    const leading = original.match(/^\s*/)[0];
    const trailing = original.match(/\s*$/)[0];
    const nextValue = leading + translateValue(clean, language) + trailing;
    if(textNode.nodeValue !== nextValue) textNode.nodeValue = nextValue;
  });
  document.querySelectorAll('input[placeholder], textarea[placeholder], [title], [aria-label]').forEach(element=>{
    if(!originalAttributes.has(element)) originalAttributes.set(element, {});
    const saved = originalAttributes.get(element);
    ['placeholder','title','aria-label'].forEach(attribute=>{
      if(!element.hasAttribute(attribute)) return;
      if(!saved[attribute]) saved[attribute] = element.getAttribute(attribute);
      const nextValue = translateValue(saved[attribute], language);
      if(element.getAttribute(attribute) !== nextValue) element.setAttribute(attribute, nextValue);
    });
  });
  if(language === 'fr') hasTranslatedFromFrench = false;
}
function applyLanguage(language){
  const normalized = language === 'en' ? 'en' : 'fr';
  currentLanguage = normalized;
  document.documentElement.lang = normalized;
  const languageSelect = document.getElementById('languageSelect');
  if(languageSelect) languageSelect.value = normalized;
  try{ localStorage.setItem('fiscaltrack-language', normalized); }catch(e){}
  translatePage(normalized);
  if(typeof originalDocumentTitle !== 'undefined') document.title = translateValue(originalDocumentTitle, normalized);
}
const originalDocumentTitle = document.title;
let toastTimer = null;
function apiErrorMessage(response, data, fallback){
  if(response.status === 419){
    return 'La session a expiré ou le jeton de sécurité est invalide. Rechargez la page et reconnectez-vous.';
  }
  if(data.errors && (!data.message || data.message === 'The given data was invalid.')){
    const joined = Object.values(data.errors).flat().join('\n');
    if(joined) return joined;
  }
  return data.message
    || (data.errors && Object.values(data.errors).flat().join('\n'))
    || fallback
    || 'Une erreur est survenue.';
}
function showAppToast(message, type){
  const toast = document.getElementById('appToast');
  const text = document.getElementById('appToastMessage');
  if(!toast || !text) return;
  text.textContent = translateValue(String(message), currentLanguage);
  toast.className = `app-toast ${type || 'info'}`;
  requestAnimationFrame(()=>toast.classList.add('open'));
  clearTimeout(toastTimer);
  toastTimer = setTimeout(hideAppToast, 4200);
}
function hideAppToast(){
  const toast = document.getElementById('appToast');
  if(toast) toast.classList.remove('open');
  clearTimeout(toastTimer);
}
window.alert = message=>showAppToast(message, 'error');
@if (session('app_notice'))
showAppToast(@json(session('app_notice.message')), @json(session('app_notice.type', 'success')));
@endif
const languageSelect = document.getElementById('languageSelect');
let savedLanguage = 'fr';
try{ savedLanguage = localStorage.getItem('fiscaltrack-language') || 'fr'; }catch(e){}
applyLanguage(savedLanguage);
if(languageSelect) languageSelect.addEventListener('change', ()=>applyLanguage(languageSelect.value));
const translationObserver = new MutationObserver(()=>translatePage(document.documentElement.lang || 'fr'));
translationObserver.observe(document.body, { childList:true, subtree:true });
const darkModeBtnEl = document.getElementById('darkModeBtn');
if(darkModeBtnEl) darkModeBtnEl.addEventListener('click', ()=>{
  applyDarkMode(!document.body.classList.contains('dark'));
});
(function(){
  let saved = false;
  try{ saved = localStorage.getItem('fiscaltrack-dark')==='1'; }catch(e){}
  applyDarkMode(saved);
  try{
    if(localStorage.getItem('fiscaltrack-compact')==='1') document.body.classList.add('compact-ui');
  }catch(e){}
})();

const profileMenuBtn = document.getElementById('profileMenuBtn');
if(profileMenuBtn) profileMenuBtn.addEventListener('click', e=>{
  e.stopPropagation();
  goTo('profile');
});
const settingsMenuBtn = document.getElementById('settingsMenuBtn');
if(settingsMenuBtn) settingsMenuBtn.addEventListener('click', e=>{
  e.stopPropagation();
  goTo('settings');
});

/* ================= PLEIN ÉCRAN (F11) ================= */
function updateFullscreenIcon(){
  const use = document.querySelector('#fullscreenIcon use');
  const on = !!document.fullscreenElement;
  use.setAttribute('href', on ? '#i-compress' : '#i-expand');
  document.getElementById('fullscreenBtn').title = on ? 'Quitter le plein écran' : 'Plein écran (F11)';
}
const fullscreenBtn = document.getElementById('fullscreenBtn');
if(fullscreenBtn) fullscreenBtn.addEventListener('click', ()=>{
  if(!document.fullscreenElement){
    document.documentElement.requestFullscreen().catch(()=>{});
  } else {
    document.exitFullscreen().catch(()=>{});
  }
});
document.addEventListener('fullscreenchange', updateFullscreenIcon);

/* ================= DROPDOWNS ================= */
function toggleDropdown(id, others){
  const el = document.getElementById(id);
  const willOpen = !el.classList.contains('open');
  others.forEach(o=>document.getElementById(o).classList.remove('open'));
  el.classList.toggle('open', willOpen);
}
const notifBtn = document.getElementById('notifBtn');
if(notifBtn) notifBtn.addEventListener('click', e=>{e.stopPropagation();toggleDropdown('notifDropdown',['userDropdown']);});
const userBtn = document.getElementById('userBtn');
if(userBtn) userBtn.addEventListener('click', e=>{e.stopPropagation();toggleDropdown('userDropdown',['notifDropdown']);});
document.addEventListener('click', ()=>{
  const notifDropdown = document.getElementById('notifDropdown');
  const userDropdown = document.getElementById('userDropdown');
  if(notifDropdown) notifDropdown.classList.remove('open');
  if(userDropdown) userDropdown.classList.remove('open');
});

/* ================= RENDER: NOTIFICATIONS ================= */
const notifIcons = {warn:'i-alert', late:'i-alert', ok:'i-check'};
function renderNotifications(){
  let list = notifications.slice();
  try{
    if(localStorage.getItem('fiscaltrack-notif-late')==='0'){
      list = list.filter(n=>n.tone!=='late');
    }
  }catch(e){}
  const showBadge = (function(){
    try{ return localStorage.getItem('fiscaltrack-notif-badge')!=='0'; }catch(e){ return true; }
  })();
  const unreadCount = list.filter(n=>n.unread).length;
  const notifDot = document.getElementById('notifDot');
  if(notifDot) notifDot.style.display = (showBadge && unreadCount) ? 'block' : 'none';

  const navBadge = document.getElementById('navNotifBadge');
  if(navBadge){
    navBadge.textContent = unreadCount;
    navBadge.style.display = (showBadge && unreadCount) ? 'flex' : 'none';
  }

  const build = () => list.length ? list.map(n=>`
    <div class="notif-item ${escapeHtml(n.tone)} ${n.unread?'unread':''}" ${n.obligation_id?`onclick="goTo('declarations')" style="cursor:pointer"`:''}>
      <div class="ic"><svg><use href="#${escapeHtml(notifIcons[n.tone]||'i-alert')}"/></svg></div>
      <div class="txt"><b>${escapeHtml(n.title)}</b><br>${escapeHtml(n.text)}<div class="when">${escapeHtml(n.when||'')}</div></div>
    </div>`).join('') : `<div class="empty" style="padding:16px;text-align:center;color:var(--text-400);font-size:12.5px;">Aucune alerte d'échéance pour le moment.</div>`;
  const notifList = document.getElementById('notifList');
  if(notifList) notifList.innerHTML = build();
  const full = document.getElementById('notifListFull');
  if(full) full.innerHTML = build();
}
async function markAllRead(){
  try{
    const res = await fetch('/api/notifications/read-all', {
      method:'POST',
      headers:{ 'Accept':'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With':'XMLHttpRequest' }
    });
    const data = await res.json().catch(()=>({}));
    if(!res.ok){
      throw new Error(data.message || 'Impossible de marquer les notifications comme lues.');
    }
    notifications = Array.isArray(data.notifications) ? data.notifications : [];
    renderNotifications();
  }catch(e){
    showAppToast(e.message || 'Impossible de marquer les notifications comme lues.', 'error');
  }
}
const markAllReadBtn = document.getElementById('markAllRead');
if(markAllReadBtn) markAllReadBtn.addEventListener('click', markAllRead);
const markAllReadSectionBtn = document.getElementById('markAllReadSection');
if(markAllReadSectionBtn) markAllReadSectionBtn.addEventListener('click', markAllRead);
refreshNotifications();

function renderTimeline(){
  if(!document.getElementById('timelineList')) return;
  const open = obligations
    .filter(o=> o.date_limite && o.statut !== 'declare' && o.statut !== 'justificatif_depose')
    .slice()
    .sort((a,b)=> parseISODate(a.date_limite) - parseISODate(b.date_limite))
    .slice(0,6);
  const months=['','JAN','FÉV','MAR','AVR','MAI','JUIN','JUIL','AOÛT','SEP','OCT','NOV','DÉC'];
  document.getElementById('timelineList').innerHTML = open.length ? open.map(o=>{
    const echeance = parseISODate(o.date_limite);
    const eff = o.statut_effectif || o.statut;
    const badge = eff === 'penalite' ? 'penalite' : (eff === 'a_declarer' ? 'non_declare' : eff);
    const piece = o.has_justificatif ? 'Pièce OK' : 'Pièce manquante';
    return `<div class="tl-row">
      <div class="tl-date"><div class="d">${pad2(echeance.getDate())}</div><div class="m">${months[echeance.getMonth()+1]}</div></div>
      <div>
        <div class="tl-info"><b>${escapeHtml(o.contribuable_nom)}</b><span>${escapeHtml(o.type_nom)} · ${escapeHtml(o.periode_label || o.periode)} ${Number(o.annee)||''} · ${piece}</span></div>
        <div class="tl-bar" style="margin-top:6px;"><i style="width:${eff==='penalite'?100:40}%;${eff==='penalite'?'background:var(--red)':''}"></i></div>
      </div>
      <span class="badge ${badgeClass(badge === 'justificatif_depose' ? 'declare' : badge)}">${statutLabel(badge)}</span>
    </div>`;
  }).join('') : `<div class="empty" style="padding:24px 0;text-align:center;color:var(--text-400);font-size:12.5px;">Aucune échéance ouverte. Créez des obligations depuis l'écran Déclaration.</div>`;
}
function renderFeed(){
  if(!document.getElementById('activityFeed')) return;
  const alerts = (notifications.length ? notifications : buildNotificationsFromObligations()).slice(0,8);
  document.getElementById('activityFeed').innerHTML = alerts.length ? alerts.map(a=>`
    <div class="feed-item"><div class="feed-dot"></div>
      <div><p><b>${escapeHtml(a.title)}</b> — ${escapeHtml(a.text)}</p><time>${escapeHtml(a.when||'')}</time></div>
    </div>`).join('') : `<div class="empty" style="padding:24px;text-align:center;color:var(--text-400);font-size:12.5px;">Aucune alerte prioritaire.</div>`;
}
function renderKPIs(){
  if(!document.getElementById('kpiContribuables')) return;
  const k = suiviKpis || {};
  const open = obligations.filter(o=>o.statut!=='declare' && o.statut!=='justificatif_depose');
  const retards = open.filter(o=>o.echeance_bucket==='retard' || o.statut_effectif==='penalite').length;
  const proches = open.filter(o=>o.echeance_bucket==='proche' || o.echeance_bucket==='aujourdhui').length;
  const cloturees = obligations.filter(o=>o.statut==='declare' || o.statut==='justificatif_depose').length;
  const total = obligations.length;
  const metric = (value, denominator)=>`${value} / ${denominator}`;

  setText('kpiContribuables', metric(k.contribuables_actifs != null ? k.contribuables_actifs : contribuables.filter(c=>c.statut==='active').length, k.contribuables_total != null ? k.contribuables_total : contribuables.length));
  setText('kpiDeclarationsEnAttente', metric(k.obligations_en_attente != null ? k.obligations_en_attente : open.length, k.obligations_total != null ? k.obligations_total : total));
  setText('kpiRetards', metric(k.obligations_en_retard != null ? k.obligations_en_retard : retards, k.obligations_total != null ? k.obligations_total : total));
  setText('kpiProches', metric(k.obligations_proches != null ? k.obligations_proches + (k.obligations_aujourdhui||0) : proches, k.obligations_total != null ? k.obligations_total : total));
  setText('kpiDocuments', metric(k.documents_ged != null ? k.documents_ged : documents.length, k.documents_total != null ? k.documents_total : documents.length));
  setText('kpiCloturees', metric(k.obligations_cloturees != null ? k.obligations_cloturees : cloturees, k.obligations_total != null ? k.obligations_total : total));
}
function setText(id, val){
  const el = document.getElementById(id);
  if(el) el.textContent = val;
}
function renderObligationKpis(){
  const open = obligations.filter(o=>o.statut!=='declare' && o.statut!=='justificatif_depose');
  setText('declKpiAttente', open.length);
  setText('declKpiProches', open.filter(o=>o.echeance_bucket==='proche' || o.echeance_bucket==='aujourdhui').length);
  setText('declKpiSansPiece', open.filter(o=>!o.has_justificatif).length);
}

/* ================= CALENDRIER DES ÉCHÉANCES (dashboard) ================= */
let calendarViewDate = new Date();
let calendarSelectedDay = null;
function getMonthMatrix(year, month){
  const first = new Date(year, month, 1);
  const startDow = (first.getDay()+6)%7; // lundi = 0
  const daysInMonth = new Date(year, month+1, 0).getDate();
  const cells = [];
  for(let i=0;i<startDow;i++) cells.push(null);
  for(let d=1; d<=daysInMonth; d++) cells.push(d);
  while(cells.length%7!==0) cells.push(null);
  return cells;
}
function calSeverity(o){
  const bucket = o.echeance_bucket || '';
  if(o.statut_effectif === 'penalite' || bucket === 'retard') return 'late';
  if(bucket === 'aujourdhui') return 'today';
  if(bucket === 'proche') return 'proche';
  return 'ok';
}
function calSeverityRank(sev){
  return { late:0, today:1, proche:2, ok:3 }[sev] ?? 9;
}
function getEcheancesForMonth(year, month){
  const map = {};
  obligations.forEach(t=>{
    if(!t.date_limite) return;
    if(t.statut === 'declare' || t.statut === 'justificatif_depose') return;
    const echeance = parseISODate(t.date_limite);
    if(echeance.getFullYear()===year && echeance.getMonth()===month){
      (map[echeance.getDate()] = map[echeance.getDate()]||[]).push(t);
    }
  });
  Object.keys(map).forEach(d=>{
    map[d].sort((a,b)=> calSeverityRank(calSeverity(a)) - calSeverityRank(calSeverity(b)));
  });
  return map;
}
function dayWorstSeverity(items){
  if(!items || !items.length) return null;
  return items.reduce((worst, o)=>{
    const s = calSeverity(o);
    return calSeverityRank(s) < calSeverityRank(worst) ? s : worst;
  }, 'ok');
}
function renderCalendar(){
  if(!document.getElementById('calendarGrid')) return;
  const year = calendarViewDate.getFullYear();
  const month = calendarViewDate.getMonth();
  const monthNames=['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
  document.getElementById('calMonthLabel').textContent = `${monthNames[month]} ${year}`;
  document.getElementById('calDow').innerHTML = ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'].map(l=>`<span>${l}</span>`).join('');
  const cells = getMonthMatrix(year, month);
  const echMap = getEcheancesForMonth(year, month);
  const today = new Date();
  const isCurrentMonth = today.getFullYear()===year && today.getMonth()===month;

  let nLate=0, nToday=0, nProche=0, nOk=0, nTotal=0;
  Object.values(echMap).forEach(list=>{
    list.forEach(o=>{
      nTotal++;
      const s = calSeverity(o);
      if(s==='late') nLate++;
      else if(s==='today') nToday++;
      else if(s==='proche') nProche++;
      else nOk++;
    });
  });
  const kpisEl = document.getElementById('calMonthKpis');
  if(kpisEl){
    kpisEl.innerHTML = `
      <div class="cal-kpi-chip late"><span class="n">${nLate}</span><span class="l">En retard</span></div>
      <div class="cal-kpi-chip today"><span class="n">${nToday}</span><span class="l">Aujourd'hui</span></div>
      <div class="cal-kpi-chip soon"><span class="n">${nProche}</span><span class="l">≤ 7 jours</span></div>
      <div class="cal-kpi-chip ok"><span class="n">${nOk}</span><span class="l">À venir</span></div>`;
  }
  const hint = document.getElementById('calMonthHint');
  if(hint) hint.textContent = nTotal ? `${nTotal} échéance${nTotal>1?'s':''} ouverte${nTotal>1?'s':''}` : 'Aucune échéance';

  if(calendarSelectedDay == null && isCurrentMonth){
    calendarSelectedDay = today.getDate();
  } else if(calendarSelectedDay != null){
    const dim = new Date(year, month+1, 0).getDate();
    if(calendarSelectedDay > dim) calendarSelectedDay = dim;
  }

  document.getElementById('calendarGrid').innerHTML = cells.map((day, idx)=>{
    if(day===null) return `<div class="cal-day empty"></div>`;
    const items = echMap[day] || [];
    const sev = dayWorstSeverity(items);
    const isToday = isCurrentMonth && day===today.getDate();
    const isSelected = calendarSelectedDay === day;
    const dow = idx % 7;
    const isWeekend = dow >= 5;
    const dots = items.slice(0,3).map(o=>`<i class="${calSeverity(o)}"></i>`).join('');
    const count = items.length > 1 ? `<span class="cal-day-count">${items.length}</span>` : (items.length===1 ? `<span class="cal-day-count">1</span>` : '');
    const classes = [
      'cal-day',
      items.length ? 'has-items' : '',
      sev ? `sev-${sev}` : '',
      isToday ? 'is-today' : '',
      isSelected ? 'is-selected' : '',
      isWeekend ? 'is-weekend' : '',
    ].filter(Boolean).join(' ');
    return `<div class="${classes}" role="button" tabindex="0" onclick="showCalendarDay(${day})" onkeydown="if(event.key==='Enter')showCalendarDay(${day})">
      <span class="cal-day-num">${day}</span>
      <div class="cal-day-meta">${count}<span class="cal-day-dots">${dots}</span></div>
    </div>`;
  }).join('');

  if(calendarSelectedDay != null){
    showCalendarDay(calendarSelectedDay, true);
  } else {
    const details = document.getElementById('calendarDetails');
    const title = document.getElementById('calAgendaTitle');
    if(title) title.textContent = 'Sélectionnez une date';
    if(details) details.innerHTML = `<div class="cal-agenda-empty"><svg><use href="#i-clock"/></svg><div>Sélectionnez un jour du calendrier pour afficher les obligations à suivre.</div></div>`;
  }
}
function calNav(delta){
  calendarViewDate = new Date(calendarViewDate.getFullYear(), calendarViewDate.getMonth()+delta, 1);
  const today = new Date();
  if(calendarViewDate.getFullYear()===today.getFullYear() && calendarViewDate.getMonth()===today.getMonth()){
    calendarSelectedDay = today.getDate();
  } else {
    calendarSelectedDay = 1;
  }
  renderCalendar();
}
function calGoToday(){
  const today = new Date();
  calendarViewDate = new Date(today.getFullYear(), today.getMonth(), 1);
  calendarSelectedDay = today.getDate();
  renderCalendar();
}
function showCalendarDay(day, fromRender){
  calendarSelectedDay = day;
  if(!fromRender){
    document.querySelectorAll('#calendarGrid .cal-day.is-selected').forEach(el=>el.classList.remove('is-selected'));
    const cells = document.querySelectorAll('#calendarGrid .cal-day:not(.empty)');
    cells.forEach(el=>{
      if(Number(el.querySelector('.cal-day-num')?.textContent)===Number(day)) el.classList.add('is-selected');
    });
  }
  const year = calendarViewDate.getFullYear();
  const month = calendarViewDate.getMonth();
  const items = getEcheancesForMonth(year, month)[day] || [];
  const monthNames=['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
  const title = document.getElementById('calAgendaTitle');
  if(title) title.textContent = `${pad2(day)} ${monthNames[month]} ${year}`;
  const details = document.getElementById('calendarDetails');
  if(!details) return;
  if(!items.length){
    details.innerHTML = `<div class="cal-agenda-empty"><svg><use href="#i-check"/></svg><div>Aucune échéance ouverte ce jour-là.</div></div>`;
    return;
  }
  details.innerHTML = items.map(o=>{
    const sev = calSeverity(o);
    const badge = o.statut_effectif === 'penalite' ? 'penalite' : (o.statut === 'a_declarer' ? 'non_declare' : o.statut);
    const jours = o.jours_restants;
    const joursTxt = jours==null ? '—' : (jours<0 ? `Retard ${-jours} j` : (jours===0 ? "Aujourd'hui" : `J−${jours}`));
    const piece = o.has_justificatif ? 'Justificatif joint' : 'Pièce manquante';
    const montant = o.montant != null ? fmtFCFA(o.montant) : '—';
    return `<article class="cal-card sev-${escapeHtml(sev)}">
      <div class="cal-card-top">
        <div class="title">${escapeHtml(o.type_nom)}</div>
        <span class="badge ${badgeClass(badge === 'justificatif_depose' ? 'declare' : badge)}">${escapeHtml(statutLabel(badge))}</span>
      </div>
      <div class="cal-card-meta">
        <span><b>${escapeHtml(o.contribuable_nom)}</b></span>
        <span>${escapeHtml(o.periode_label||o.periode)} ${Number(o.annee)||''}</span>
        <span>${escapeHtml(o.organisme||'—')}</span>
        <span>${escapeHtml(joursTxt)}</span>
        <span>${piece}</span>
      </div>
      <div class="cal-card-foot">
        <span class="mono">${escapeHtml(montant)}</span>
        <a class="btn btn-ghost" href="{{ route('declarations.index') }}" style="padding:5px 10px;font-size:11.5px;text-decoration:none;">Ouvrir le suivi</a>
      </div>
    </article>`;
  }).join('');
}

/* ================= HELPERS ================= */
function statutLabel(s){
  return {
    non_declare:'À déclarer', a_declarer:'À déclarer', declare:'Déclaré',
    justificatif_depose:'Justificatif déposé', penalite:'En retard', aucun:'Aucun'
  }[s] || s;
}
function badgeClass(s){
  return {
    non_declare:'b-todo', a_declarer:'b-todo', declare:'b-done',
    justificatif_depose:'b-done', penalite:'b-late', aucun:'b-inactive'
  }[s] || 'b-todo';
}
function computeCellStatut(contribId, docTypeId){
  const year = new Date().getFullYear();
  const matches = obligations.filter(o =>
    Number(o.contribuable_id)===Number(contribId) &&
    Number(o.tracked_doc_type_id)===Number(docTypeId) &&
    Number(o.annee)===year
  );
  if(!matches.length){
    const entry = docStatusMatrix[contribId+'||'+docTypeId];
    if(!entry) return 'aucun';
    if(entry.statut === 'declare') return 'declare';
    return 'non_declare';
  }
  const open = matches.filter(o=>o.statut!=='declare' && o.statut!=='justificatif_depose');
  if(!open.length){
    return matches.some(o=>o.statut==='justificatif_depose') ? 'justificatif_depose' : 'declare';
  }
  if(open.some(o=>o.statut_effectif==='penalite' || o.echeance_bucket==='retard')) return 'penalite';
  return 'non_declare';
}
function fmtFCFA(n){return n.toLocaleString('fr-FR')+' '+(currentLanguage==='en'?'XAF':'FCFA');}
function initials(name){return name.split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();}

/* ================= RENDER: CONTRIBUABLES (tableau du dossier) ================= */
function money(n){ return (n||0).toLocaleString('fr-FR'); }
function d(v){ return v || '—'; }
function renderContribuables(){
  if(!document.getElementById('contribTbody')) return;
  const q = (document.getElementById('contribSearch')?.value||'').toLowerCase();
  const niu = (document.getElementById('contribFilterNiu')?.value||'').toLowerCase();
  const regime = document.getElementById('contribFilterRegime')?.value || '';
  const standardRegimes = ['Réel','Simplifié','Classe','Classe 1','Classe 2','Classe 3','Classe 4','Classe 5','Classe 6','Classe 7','Classe 8','Classe 9','IGS Classe','NON PROFESSIONNEL'];
  const rows = contribuables.filter(c=>
    [c.nomRaisonSociale,c.prenomSigle,c.email,c.niu,c.activitePrincipale,c.regime,c.centreRattachement,c.ville,c.quartier,c.lieuxDit]
      .some(value=>String(value||'').toLowerCase().includes(q)) &&
    String(c.niu||'').toLowerCase().includes(niu) &&
    (!regime || (regime === 'Autre' ? !standardRegimes.includes(c.regime) : c.regime===regime))
  );
  document.getElementById('contribCount').textContent = rows.length+' résultat(s) sur '+contribuables.length;
  document.getElementById('contribTbody').innerHTML = rows.length ? rows.map(c=>{
    const idx = contribuables.indexOf(c);
    return `
    <tr>
      ${authUser.role==='admin' ? `<td><input class="contrib-select" type="checkbox" value="${Number(c.id)}" aria-label="Sélectionner ${escapeHtml(d(c.nomRaisonSociale))}"></td>` : ''}
      <td class="name-cell">${escapeHtml(d(c.nomRaisonSociale))}</td>
      <td>${escapeHtml(d(c.prenomSigle))}</td>
      <td>${escapeHtml(d(c.email))}</td>
      <td class="mono">${escapeHtml(d(c.niu))}</td>
      <td>${escapeHtml(d(c.activitePrincipale))}</td>
      <td>${escapeHtml(d(c.regime))}</td>
      <td>${escapeHtml(d(c.centreRattachement))}</td>
      <td>${escapeHtml(d(c.ville))}</td>
      <td>${escapeHtml(d(c.quartier))}</td>
      <td>${escapeHtml(d(c.lieuxDit))}</td>
      <td>${Number(c.obligations_count)||0}</td>
      <td>${Number(c.documents_count)||0}</td>
      <td>${c.last_download_at ? 'Téléchargé le '+escapeHtml(c.last_download_at) : 'Non téléchargé'}</td>
      <td class="print-hide">
        <div class="row-actions">
          <button class="mini-btn" title="Consulter la fiche complète" aria-label="Consulter la fiche complète" onclick="consultContribuable(${idx})"><svg><use href="#i-eye"/></svg></button>
          <a class="mini-btn" title="Télécharger la fiche (PDF)" aria-label="Télécharger la fiche (PDF)" href="/contribuables/${Number(c.id)}/fiche/download"><svg><use href="#i-download"/></svg></a>
          <button class="mini-btn" title="Modifier" onclick="editContribuable(${idx})"><svg><use href="#i-edit"/></svg></button>
          ${authUser.role==='admin' ? `<button class="mini-btn" title="Supprimer" onclick="deleteContribuable(${idx})"><svg><use href="#i-trash"/></svg></button>` : ''}
        </div>
      </td>
    </tr>`;
  }).join('') : `<tr><td colspan="${authUser.role==='admin' ? 15 : 14}" class="empty">Aucun contribuable ne correspond à votre recherche. Cliquez sur « Ajouter un contribuable » pour commencer.</td></tr>`;
}
async function deleteContribuable(i){
  if(!await appConfirm('Déplacer ce contribuable vers les archives (corbeille) ? Vous pourrez le restaurer ou le supprimer définitivement depuis Archives.')) return;
  try{
    await apiUsers(`/contribuables/${contribuables[i].id}`, 'DELETE');
    const removed = contribuables[i];
    contribuables.splice(i,1);
    obligations = obligations.filter(o=>Number(o.contribuable_id)!==Number(removed.id));
    documents = documents.filter(d=>Number(d.contribuable_id)!==Number(removed.id));
    renderContribuables();
    renderDocuments();
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Contribuable déplacé dans les archives (corbeille).', 'success');
  }catch(e){ alert(e.message); }
}
async function runContribuableBulkDelete(){
  const ids = Array.from(document.querySelectorAll('#contribTbody .contrib-select:checked')).map(input=>Number(input.value));
  if(!ids.length){ showAppToast('Sélectionnez au moins un contribuable.', 'info'); return; }
  if(!await appConfirm(`Déplacer ${ids.length} contribuable(s) vers les archives (corbeille) ?`)) return;
  try{
    const data = await apiUsers('/contribuables/bulk', 'POST', {ids});
    const selected = new Set(data.ids.map(Number));
    contribuables = contribuables.filter(contribuable=>!selected.has(Number(contribuable.id)));
    obligations = obligations.filter(obligation=>!selected.has(Number(obligation.contribuable_id)));
    documents = documents.filter(document=>!selected.has(Number(document.contribuable_id)));
    renderContribuables();
    renderDocuments();
    renderArchives();
    renderObligationsList();
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast(`${data.count} contribuable(s) déplacé(s) dans les archives (corbeille).`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
function resetContribuables(){
  const search = document.getElementById('contribSearch');
  const niu = document.getElementById('contribFilterNiu');
  const regime = document.getElementById('contribFilterRegime');
  if(search) search.value='';
  if(niu) niu.value='';
  if(regime) regime.selectedIndex=0;
  renderContribuables();
}

/* ---- Export du répertoire contribuables ---- */
function contribExportHeader(){
  return ['Nom/Raison sociale','Prénom/Sigle','E-mail','NIU','Activité principale','Régime',
    'Centre de rattachement','Ville','Quartier','Lieux-dit'];
}
function contribExportRows(){
  return contribuables.map(c=>[
    c.nomRaisonSociale||c.nom||'—', c.prenomSigle||'—', c.email||'—', c.niu||'—', c.activitePrincipale||'—',
    c.regime||'—', c.centreRattachement||'—', c.ville||'—', c.quartier||'—', c.lieuxDit||'—'
  ]);
}
function exportContribuablesExcel(){
  if(typeof XLSX==='undefined'){ alert("La bibliothèque Excel n'a pas pu se charger (vérifiez votre connexion internet)."); return; }
  const header = contribExportHeader();
  const rows = contribExportRows();
  if(!rows.length){ alert('Aucun contribuable à exporter.'); return; }
  const titleRow = ['Répertoire des contribuables'];
  const ws = XLSX.utils.aoa_to_sheet([titleRow, [], header, ...rows]);
  ws['!merges'] = [{ s:{r:0,c:0}, e:{r:0,c:header.length-1} }];
  ws['!cols'] = header.map(h=>({ wch: Math.max(10, Math.min(24, h.length+4)) }));
  ws['!rows'] = [{ hpt:22 }];
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Contribuables');
  XLSX.writeFile(wb, 'Contribuables.xlsx');
}
['contribSearch'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener('input', renderContribuables);
});
['contribFilterNiu'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener('input', renderContribuables);
});
['contribFilterRegime'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener('change', renderContribuables);
});

/* ================= RENDER: DOCUMENTS ================= */
function renderDocuments(){
  if(!document.getElementById('docTbody')) return;
  const q = (document.getElementById('docSearch').value||'').toLowerCase();
  const type = (document.getElementById('docFilterType')||{}).value || '';
  const contribId = (document.getElementById('docFilterContrib')||{}).value || '';
  const rows = documents.filter(d=>{
    if(!(d.nom.toLowerCase().includes(q)||(d.contrib||'').toLowerCase().includes(q))) return false;
    if(type && d.type!==type) return false;
    if(contribId && String(d.contribuable_id)!==String(contribId)) return false;
    return true;
  });
  document.getElementById('docCount').textContent = rows.length+' résultat(s) sur '+documents.length;
  document.getElementById('docTbody').innerHTML = rows.length ? rows.map(d=>{
    const idx = documents.indexOf(d);
    return `
    <tr>
      <td><input class="doc-select" type="checkbox" value="${Number(d.id)}" aria-label="Sélectionner ${escapeHtml(d.nom)}"></td>
      <td><div class="cell-strong">${escapeHtml(d.nom)}</div><div class="cell-sub">${escapeHtml(d.type)}</div></td>
      <td>${escapeHtml(d.contrib)}</td>
      <td>${escapeHtml(d.fournisseur)}</td>
      <td class="mono">${d.montant?escapeHtml(fmtFCFA(d.montant)):'—'}</td>
      <td>${escapeHtml(d.date)}</td>
      <td>${escapeHtml(d.dateModif || d.date)}</td>
      <td><div class="row-actions">
        <button class="mini-btn" title="Aperçu" onclick="viewDocument(${idx})"><svg><use href="#i-eye"/></svg></button>
        <button class="mini-btn" title="Modifier" onclick="editDocument(${idx})"><svg><use href="#i-edit"/></svg></button>
        <button class="mini-btn" title="Archiver" onclick="archiveDocument(${idx})"><svg><use href="#i-archive"/></svg></button>
      </div></td>
    </tr>`;
  }).join('') : `<tr><td colspan="8" class="empty">Aucun document ne correspond à votre recherche.</td></tr>`;
}
function toggleDocumentSelection(tbodyId, checked){
  const tbody = document.getElementById(tbodyId);
  if(tbody) tbody.querySelectorAll('.doc-select').forEach(input=>input.checked=checked);
}
function toggleTableSelection(tbodyId, selector, checked){
  const tbody = document.getElementById(tbodyId);
  if(tbody) tbody.querySelectorAll(selector).forEach(input=>input.checked=checked);
}
async function runDocumentBulk(action, tbodyId){
  if(tbodyId === 'archiveTbody' && document.querySelector('#archiveTbody .trash-select')){
    return runTrashBulk(action);
  }
  const tbody = document.getElementById(tbodyId);
  const ids = tbody ? Array.from(tbody.querySelectorAll('.doc-select:checked')).map(input=>Number(input.value)) : [];
  if(!ids.length){ showAppToast('Sélectionnez au moins un document.', 'info'); return; }
  const labels = {archive:'archiver',restore:'restaurer',delete:'supprimer définitivement'};
  if(!await appConfirm(`Confirmer : ${labels[action]} ${ids.length} document(s) ?`)) return;
  try{
    const data = await apiUsers('/documents/bulk', 'POST', {action, ids});
    const selected = new Set(data.ids.map(Number));
    if(action === 'archive'){
      documents = documents.filter(doc=>!selected.has(Number(doc.id)));
      archivedDocuments = data.documents.concat(archivedDocuments.filter(doc=>!selected.has(Number(doc.id))));
    }else if(action === 'restore'){
      archivedDocuments = archivedDocuments.filter(doc=>!selected.has(Number(doc.id)));
      documents = data.documents.concat(documents.filter(doc=>!selected.has(Number(doc.id))));
    }else{
      documents = documents.filter(doc=>!selected.has(Number(doc.id)));
      archivedDocuments = archivedDocuments.filter(doc=>!selected.has(Number(doc.id)));
    }
    renderDocuments();
    renderArchives();
    renderKPIs();
    showAppToast(`${data.count} document(s) traité(s).`, 'success');
  }catch(error){ showAppToast(error.message, 'error'); }
}
function populateDocContribFilter(){
  const sel = document.getElementById('docFilterContrib');
  if(!sel || sel.options.length>1) return;
  contribuables.slice().sort((a,b)=>String(a.nom).localeCompare(String(b.nom),'fr')).forEach(c=>{
    const opt=document.createElement('option'); opt.value=c.id; opt.textContent=c.nom; sel.appendChild(opt);
  });
}
async function archiveDocument(i){
  if(!await appConfirm('Archiver ce document ?')) return;
  try{
    const data = await apiUsers(`/documents/${documents[i].id}/archive`, 'PATCH');
    documents.splice(i,1);
    archivedDocuments.unshift(data.document);
    renderDocuments();
    renderArchives();
    renderKPIs();
    showAppToast('Document archivé avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
let ficheDocIndex = null;
function viewDocument(i){
  const d = documents[i];
  ficheDocIndex = i;
  document.getElementById('fiche-doc-nom').textContent = d.nom;
  document.getElementById('fiche-doc-type').textContent = d.type;
  document.getElementById('fiche-doc-contrib').textContent = d.contrib;
  document.getElementById('fiche-doc-fournisseur').textContent = d.fournisseur;
  document.getElementById('fiche-doc-montant').textContent = d.montant ? fmtFCFA(d.montant) : '—';
  document.getElementById('fiche-doc-date').textContent = d.date;
  const previewWrap = document.getElementById('fiche-doc-preview-wrap');
  const preview = document.getElementById('fiche-doc-preview');
  const noFile = document.getElementById('fiche-doc-nofile');
  const safeFileUrl = safeUrl(d.fileUrl);
  if(safeFileUrl && (d.fileMime||'').startsWith('image')){
    previewWrap.style.display=''; noFile.style.display='none';
    preview.innerHTML = `<img src="${escapeHtml(safeFileUrl)}" style="max-width:100%;border-radius:8px;border:1px solid var(--line);">`;
  } else if(safeFileUrl){
    previewWrap.style.display=''; noFile.style.display='none';
    preview.innerHTML = `<embed src="${escapeHtml(safeFileUrl)}" type="${escapeHtml(d.fileMime||'application/pdf')}" style="width:100%;height:420px;border-radius:8px;border:1px solid var(--line);">`;
  } else {
    previewWrap.style.display='none'; noFile.style.display='';
  }
  openModal('modalDocumentView');
}
const ficheDocDownloadBtn = document.getElementById('fiche-doc-download-btn');
if(ficheDocDownloadBtn) ficheDocDownloadBtn.addEventListener('click', ()=>{
  if(ficheDocIndex===null) return;
  const d = documents[ficheDocIndex];
  if(d.fileUrl){
    const a = document.createElement('a');
    a.href = d.fileUrl;
    a.download = d.fileName || d.nom;
    document.body.appendChild(a); a.click(); a.remove();
  } else {
    alert("Aucun fichier numérique n'a été associé à ce document.");
  }
});
const docSearchInput = document.getElementById('docSearch');
if(docSearchInput) docSearchInput.addEventListener('input', renderDocuments);
const docFilterType = document.getElementById('docFilterType');
if(docFilterType) docFilterType.addEventListener('change', renderDocuments);
const docFilterContrib = document.getElementById('docFilterContrib');
if(docFilterContrib) docFilterContrib.addEventListener('change', renderDocuments);
function resetDocuments(){
  const search = document.getElementById('docSearch');
  const filter = document.getElementById('docFilterType');
  const contrib = document.getElementById('docFilterContrib');
  if(search) search.value='';
  if(filter) filter.selectedIndex=0;
  if(contrib) contrib.selectedIndex=0;
  renderDocuments();
}

/* ================= RENDER: ARCHIVES (CORBEILLE UNIFIÉE) ================= */
const trashTypeBadges = {
  document:         { label: 'Document',           cls: 'b-progress' },
  contribuable:     { label: 'Contribuable',       cls: 'b-active' },
  obligation:       { label: 'Obligation',         cls: 'b-todo' },
  tracked_doc_type: { label: 'Type d’obligation',  cls: 'b-inactive' },
  user:             { label: 'Compte utilisateur', cls: 'b-late' },
};
const trashFilterAllowed = {
  admin: ['document', 'contribuable', 'obligation', 'tracked_doc_type', 'user'],
  comptable: ['document', 'obligation', 'tracked_doc_type'],
  fiscal: ['obligation', 'tracked_doc_type'],
};
function renderTrashCategoryTabs(){
  const wrap = document.getElementById('trashCategoryTabs');
  const select = document.getElementById('archiveFilterType');
  if(!wrap) return;
  const role = authUser.role || 'comptable';
  const allowed = trashFilterAllowed[role] || ['document'];
  const activeType = select ? select.value : '';
  if(select){
    Array.from(select.options).forEach(opt=>{
      if(opt.value) opt.hidden = !allowed.includes(opt.value);
    });
  }
  const counts = { '': trashItems.length };
  allowed.forEach(t=>{ counts[t] = 0; });
  trashItems.forEach(item=>{
    if(counts[item.type] !== undefined) counts[item.type]++;
  });
  const tabs = [{ key: '', label: 'Tout' }, ...allowed.map(t=>({ key: t, label: (trashTypeBadges[t]||{}).label || t }))];
  wrap.innerHTML = tabs.map(tab=>{
    const isActive = activeType === tab.key;
    return `<button type="button" class="btn ${isActive ? 'btn-primary' : 'btn-ghost'}" style="padding:6px 12px;font-size:12px;" onclick="setTrashTypeFilter('${tab.key}')">${escapeHtml(tab.label)} <span class="num" style="opacity:.85;margin-left:4px;">(${counts[tab.key] || 0})</span></button>`;
  }).join('');
}
function setTrashTypeFilter(type){
  const select = document.getElementById('archiveFilterType');
  if(select) select.value = type || '';
  renderArchives();
}
function renderArchives(){
  const tbody = document.getElementById('archiveTbody');
  if(!tbody) return;
  renderTrashCategoryTabs();
  const q = ((document.getElementById('archiveSearch')||{}).value || '').toLowerCase().trim();
  const typeFilter = (document.getElementById('archiveFilterType')||{}).value || '';
  const rows = trashItems.filter(item=>{
    if(typeFilter && item.type !== typeFilter) return false;
    if(!q) return true;
    return [item.title, item.subtitle, item.details, item.type_label]
      .some(v=>String(v||'').toLowerCase().includes(q));
  });
  const countEl = document.getElementById('archiveCount');
  if(countEl) countEl.textContent = rows.length+' résultat(s) sur '+trashItems.length+' dans la corbeille';
  tbody.innerHTML = rows.length ? rows.map(item=>{
    const badge = trashTypeBadges[item.type] || { label: item.type_label || item.type, cls: 'b-inactive' };
    const safeType = escapeHtml(item.type);
    const numId = Number(item.id);
    const docCls = item.type === 'document' ? ' doc-select' : '';
    return `
    <tr>
      <td><input class="trash-select${docCls}" type="checkbox" value="${numId}" data-type="${safeType}" data-id="${numId}" aria-label="Sélectionner ${escapeHtml(item.title)}"></td>
      <td><span class="badge ${badge.cls}">${escapeHtml(badge.label)}</span></td>
      <td><div class="cell-strong">${escapeHtml(item.title)}</div><div class="cell-sub">${escapeHtml(item.subtitle || '')}</div></td>
      <td style="max-width:340px;white-space:normal;">${escapeHtml(item.details || '—')}</td>
      <td>${escapeHtml(item.archived_at || '—')}</td>
      <td><div class="row-actions">
        <button class="mini-btn" type="button" title="Restaurer" aria-label="Restaurer" onclick="restoreTrashItem('${safeType}', ${numId})"><svg><use href="#i-restore"/></svg></button>
        ${authUser.role==='admin' ? `<button class="mini-btn" type="button" title="Supprimer définitivement" aria-label="Supprimer définitivement" onclick="forceDeleteTrashItem('${safeType}', ${numId})"><svg><use href="#i-trash"/></svg></button>` : ''}
      </div></td>
    </tr>`;
  }).join('') : `<tr><td colspan="6" class="empty">La corbeille est vide pour ces critères.</td></tr>`;
}
async function restoreTrashItem(type, id){
  if(!await appConfirm('Restaurer cet élément vers son module d’origine ?')) return;
  try{
    const data = await apiUsers(`/archives/${encodeURIComponent(type)}/${Number(id)}/restore`, 'PATCH');
    if(Array.isArray(data.items)) trashItems = data.items;
    archivedDocuments = archivedDocuments.filter(d=>!(type==='document' && Number(d.id)===Number(id)));
    if(data.kpis) applySuiviKpis(data.kpis);
    renderArchives();
    renderKPIs();
    showAppToast(data.message || 'Élément restauré avec succès.', 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
async function forceDeleteTrashItem(type, id){
  if(!await appConfirm('Supprimer définitivement cet élément ? Cette action est irréversible.')) return;
  try{
    const data = await apiUsers(`/archives/${encodeURIComponent(type)}/${Number(id)}`, 'DELETE');
    if(Array.isArray(data.items)) trashItems = data.items;
    archivedDocuments = archivedDocuments.filter(d=>!(type==='document' && Number(d.id)===Number(id)));
    if(data.kpis) applySuiviKpis(data.kpis);
    renderArchives();
    renderKPIs();
    showAppToast(data.message || 'Élément supprimé définitivement.', 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
async function runTrashBulk(action){
  const selectedInputs = Array.from(document.querySelectorAll('#archiveTbody .trash-select:checked'));
  const items = selectedInputs.map(input=>({
    type: input.dataset.type,
    id: Number(input.dataset.id),
  })).filter(x=>x.type && x.id);
  if(!items.length){ showAppToast('Sélectionnez au moins un élément dans la corbeille.', 'info'); return; }
  const label = action === 'restore' ? 'restaurer' : 'supprimer définitivement';
  if(!await appConfirm(`Confirmer : ${label} ${items.length} élément(s) ?`)) return;
  try{
    const data = await apiUsers('/archives/bulk', 'POST', { action, items });
    if(Array.isArray(data.items)) trashItems = data.items;
    const deletedDocs = new Set(items.filter(x=>x.type==='document').map(x=>x.id));
    archivedDocuments = archivedDocuments.filter(d=>!deletedDocs.has(Number(d.id)));
    if(data.kpis) applySuiviKpis(data.kpis);
    renderArchives();
    renderKPIs();
    const extra = Array.isArray(data.errors) && data.errors.length ? ` (${data.errors[0]})` : '';
    showAppToast(`${data.count} élément(s) traité(s).${extra}`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
async function emptyTrash(){
  if(!trashItems.length){ showAppToast('La corbeille est déjà vide.', 'info'); return; }
  if(!await appConfirm('Vider définitivement toute la corbeille ? Tous les éléments archivés ou supprimés seront effacés de manière irréversible.')) return;
  try{
    const data = await apiUsers('/archives/empty', 'POST', {});
    trashItems = Array.isArray(data.items) ? data.items : [];
    archivedDocuments = [];
    if(data.kpis) applySuiviKpis(data.kpis);
    renderArchives();
    renderKPIs();
    showAppToast(`Corbeille vidée (${data.count} élément(s) supprimé(s)).`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
const archiveSearchInput = document.getElementById('archiveSearch');
if(archiveSearchInput) archiveSearchInput.addEventListener('input', renderArchives);
const archiveFilterType = document.getElementById('archiveFilterType');
if(archiveFilterType) archiveFilterType.addEventListener('change', renderArchives);
function resetArchives(){
  const archiveSearch = document.getElementById('archiveSearch');
  const filterType = document.getElementById('archiveFilterType');
  if(archiveSearch) archiveSearch.value='';
  if(filterType) filterType.value='';
  renderArchives();
}

/* ================= RENDER: OBLIGATIONS + MATRICE ================= */
function openObligationModal(){
  const selC = document.getElementById('f-obl-contrib');
  const selT = document.getElementById('f-obl-type');
  if(!selC || !selT){ alert('Formulaire obligation indisponible.'); return; }
  selC.innerHTML = '<option value="" selected>Sélectionner un contribuable</option>'
    + contribuables.map(c=>`<option value="${Number(c.id)}">${escapeHtml(c.nom)}</option>`).join('');
  selT.innerHTML = '<option value="" selected>Sélectionner un type d’obligation</option>'
    + trackedDocTypes.map(t=>`<option value="${Number(t.id)}">${escapeHtml(t.nom)}</option>`).join('');
  document.getElementById('f-obl-annee').value = '';
  document.getElementById('f-obl-periode').value = '';
  document.getElementById('f-obl-deadline').value = '';
  document.getElementById('f-obl-org').value = '';
  document.getElementById('f-obl-montant').value = '';
  openModal('modalObligation');
}
async function submitObligation(){
  const contribId = document.getElementById('f-obl-contrib').value;
  const typeId = document.getElementById('f-obl-type').value;
  const annee = document.getElementById('f-obl-annee').value;
  const periode = document.getElementById('f-obl-periode').value;
  if(!contribId || !typeId || !annee || !periode){
    alert('Sélectionnez un contribuable, un type, une année et une période.');
    return;
  }
  const fd = new FormData();
  fd.append('contribuable_id', contribId);
  fd.append('tracked_doc_type_id', typeId);
  fd.append('annee', annee);
  fd.append('periode', periode);
  const deadline = document.getElementById('f-obl-deadline').value;
  if(deadline) fd.append('date_limite', deadline);
  const org = document.getElementById('f-obl-org').value;
  if(org) fd.append('organisme', org);
  const montant = document.getElementById('f-obl-montant').value;
  if(montant !== '') fd.append('montant', montant);
  try{
    const res = await fetch('/obligations', {
      method:'POST',
      headers:{ 'X-CSRF-TOKEN': csrfToken, 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' },
      body: fd
    });
    const data = await res.json().catch(()=>({}));
    if(!res.ok){
      throw new Error(apiErrorMessage(res, data, 'Erreur enregistrement'));
    }
    obligations.push(data.obligation);
    if(data.document) documents.unshift(data.document);
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    closeModal('modalObligation');
    refreshSuiviUI();
    showAppToast('Déclaration enregistrée avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
function filteredObligations(){
  const q = ((document.getElementById('oblSearch')||{}).value||'').toLowerCase();
  const contribId = (document.getElementById('oblFilterContrib')||{}).value || '';
  const annee = (document.getElementById('oblFilterAnnee')||{}).value || '';
  const periode = (document.getElementById('oblFilterPeriode')||{}).value || '';
  const typeId = (document.getElementById('oblFilterType')||{}).value || '';
  const org = (document.getElementById('oblFilterOrg')||{}).value || '';
  const statut = (document.getElementById('oblFilterStatut')||{}).value || '';
  const ech = (document.getElementById('oblFilterEcheance')||{}).value || '';
  const piece = (document.getElementById('oblFilterPiece')||{}).value || '';
  return obligations.filter(o=>{
    if(q && !(String(o.contribuable_nom||'').toLowerCase().includes(q) || String(o.contribuable_niu||'').toLowerCase().includes(q))) return false;
    if(contribId && String(o.contribuable_id)!==String(contribId)) return false;
    if(annee && String(o.annee)!==String(annee)) return false;
    if(periode && o.periode!==periode) return false;
    if(typeId && Number(o.tracked_doc_type_id)!==Number(typeId)) return false;
    if(org && (o.organisme||'')!==org) return false;
    if(statut){
      const eff = o.statut_effectif || o.statut;
      if(statut === 'penalite'){ if(eff !== 'penalite') return false; }
      else if(statut === 'a_declarer'){ if(!(o.statut === 'a_declarer' || eff === 'penalite') || o.has_justificatif) return false; }
      else if(statut === 'justificatif_depose'){ if(o.statut !== 'justificatif_depose' && !o.has_justificatif) return false; }
      else if(o.statut !== statut) return false;
    }
    if(ech && (o.echeance_bucket||'')!==ech) return false;
    if(piece==='manquante' && o.has_justificatif) return false;
    if(piece==='ok' && !o.has_justificatif) return false;
    return true;
  }).slice().sort((a,b)=>{
    const da = a.date_limite ? parseISODate(a.date_limite).getTime() : Infinity;
    const db = b.date_limite ? parseISODate(b.date_limite).getTime() : Infinity;
    return da - db;
  });
}
function populateObligationFilters(){
  const cSel = document.getElementById('oblFilterContrib');
  const ySel = document.getElementById('oblFilterAnnee');
  const tSel = document.getElementById('oblFilterType');
  if(cSel && cSel.options.length<=1){
    contribuables.slice().sort((a,b)=>String(a.nom).localeCompare(String(b.nom),'fr')).forEach(c=>{
      const opt=document.createElement('option'); opt.value=c.id; opt.textContent=c.nom; cSel.appendChild(opt);
    });
  }
  if(ySel && ySel.options.length<=1){
    const years = [...new Set(obligations.map(o=>o.annee))].sort((a,b)=>b-a);
    if(!years.includes(new Date().getFullYear())) years.unshift(new Date().getFullYear());
    years.forEach(y=>{ const opt=document.createElement('option'); opt.value=y; opt.textContent=y; ySel.appendChild(opt); });
  }
  if(tSel && tSel.options.length<=1){
    trackedDocTypes.forEach(t=>{ const opt=document.createElement('option'); opt.value=t.id; opt.textContent=t.nom; tSel.appendChild(opt); });
  }
}
function renderObligationsList(){
  const tbody = document.getElementById('oblTbody');
  if(!tbody){ renderComplianceList(); return; }
  populateObligationFilters();
  const rows = filteredObligations();
  const countEl = document.getElementById('oblCount');
  if(countEl) countEl.textContent = rows.length+' résultat(s) sur '+obligations.length;
  if(!obligations.length){
    tbody.innerHTML = `<tr><td colspan="10" class="empty">Aucune obligation. Cliquez sur « Nouvelle obligation » pour démarrer le suivi.</td></tr>`;
    renderObligationKpis(); renderComplianceList(); return;
  }
  if(!rows.length){
    tbody.innerHTML = `<tr><td colspan="10" class="empty">Aucun résultat pour ces filtres.</td></tr>`;
    renderObligationKpis(); return;
  }
  tbody.innerHTML = rows.map(o=>{
    const eff = o.statut_effectif || o.statut;
    const badge = eff === 'a_declarer' ? 'non_declare' : eff;
    const deadline = o.date_limite ? fmtFR(parseISODate(o.date_limite)) : '—';
    const jours = o.jours_restants;
    const joursTxt = jours==null ? '' : (jours<0 ? ` · retard ${-jours}j` : (jours===0 ? ' · aujourd\'hui' : ` · J-${jours}`));
    const piece = o.has_justificatif
      ? `<span class="badge b-done">Joint</span>`
      : `<span class="badge b-late">Manquant</span>`;
    const montantTxt = o.montant != null ? fmtFCFA(o.montant) : '—';
    const oid = Number(o.id);
    const cid = Number(o.contribuable_id);
    const contrib = findContrib(cid);
    const rawVerifUrl = (contrib && contrib.lien_verification) || o.contribuable_lien_verification || '';
    const verifUrl = /^https?:\/\//i.test(rawVerifUrl) ? rawVerifUrl : '';
    return `<tr>
      <td><input class="obligation-select" type="checkbox" value="${oid}" aria-label="Sélectionner l’obligation ${escapeHtml(o.type_nom)} ${escapeHtml(o.periode)} ${Number(o.annee)||''}"></td>
      <td class="cell-strong sticky-col"><button type="button" onclick="consultContribuableById(${cid})" title="Consulter la fiche complète du contribuable" style="all:unset;cursor:pointer;font-weight:700;color:var(--text-900);">${escapeHtml(o.contribuable_nom)}</button><div style="font-size:11px;color:var(--text-400);">${escapeHtml(o.contribuable_niu||'')}</div>${verifUrl ? `<div style="margin-top:3px;"><a href="${escapeHtml(verifUrl)}" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:var(--blue-600);text-decoration:none;" title="${escapeHtml(verifUrl)}"><svg style="width:11px;height:11px;"><use href="#i-link"/></svg>Vérifier en ligne</a></div>` : ''}</td>
      <td>${escapeHtml(o.type_nom)}</td>
      <td>${escapeHtml(o.periode_label||o.periode)} ${Number(o.annee)||''}</td>
      <td>${escapeHtml(deadline)}<div style="font-size:11px;color:var(--text-400);">${escapeHtml(joursTxt)}</div></td>
      <td class="mono">${escapeHtml(montantTxt)}</td>
      <td>${escapeHtml(o.organisme||'—')}</td>
      <td><span class="badge ${badgeClass(badge)}">${escapeHtml(statutLabel(badge))}</span></td>
      <td>${piece}</td>
      <td>
        <div class="row-actions">
          ${verifUrl
            ? `<button class="mini-btn mini-btn-active" type="button" title="Ouvrir le lien de vérification" aria-label="Ouvrir le lien de vérification" onclick="openVerifLink(${cid}, ${oid})"><svg><use href="#i-link"/></svg></button>
               <button class="mini-btn" type="button" title="Modifier le lien de vérification" aria-label="Modifier le lien de vérification" onclick="editVerifLink(${cid}, ${oid})"><svg><use href="#i-edit"/></svg></button>`
            : `<button class="mini-btn" type="button" title="Enregistrer le lien de vérification" aria-label="Enregistrer le lien de vérification" onclick="editVerifLink(${cid}, ${oid})"><svg><use href="#i-link"/></svg></button>`}
          <button class="mini-btn" type="button" title="Joindre justificatif" onclick="openJustificatifModal(${oid})"><svg><use href="#i-folder"/></svg></button>
          <button class="mini-btn" type="button" title="Renouveler la déclaration" onclick="renewObligation(${oid})"><svg><use href="#i-refresh"/></svg></button>
          <button class="mini-btn" type="button" title="Supprimer" onclick="deleteObligation(${oid})"><svg><use href="#i-x"/></svg></button>
        </div>
      </td>
    </tr>`;
  }).join('');
  renderObligationKpis();
  renderComplianceList();
}
function resetObligationFilters(){
  ['oblSearch','oblFilterContrib','oblFilterAnnee','oblFilterPeriode','oblFilterType','oblFilterOrg','oblFilterStatut','oblFilterEcheance','oblFilterPiece'].forEach(id=>{
    const el = document.getElementById(id);
    if(!el) return;
    if(el.tagName==='INPUT') el.value=''; else el.selectedIndex=0;
  });
  renderObligationsList();
}
async function changeObligationStatut(id, statut){
  const o = findObligation(id);
  if(!o) return;
  if((statut==='declare' || statut==='justificatif_depose') && !o.has_justificatif){
    alert("Impossible de clôturer sans justificatif GED. Déposez d'abord une pièce.");
    openJustificatifModal(id);
    renderObligationsList();
    return;
  }
  try{
    const data = await apiUsers(`/obligations/${id}`, 'PATCH', { statut });
    const idx = obligations.findIndex(x=>Number(x.id)===Number(id));
    if(idx>=0) obligations[idx] = data.obligation;
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Statut de l\'obligation mis à jour avec succès.', 'success');
  }catch(e){ alert(e.message); renderObligationsList(); }
}
function openJustificatifModal(id){
  const o = findObligation(id);
  if(!o) return;
  document.getElementById('f-obl-justif-id').value = id;
  document.getElementById('f-obl-justif-nom').value = `Justificatif — ${o.type_nom} ${o.periode} ${o.annee}`;
  document.getElementById('f-obl-justif-file').value = '';
  document.getElementById('oblJustifHint').textContent =
    `Obligation : ${o.contribuable_nom} — ${o.type_nom} (${o.periode} ${o.annee}). Le fichier est obligatoire pour clôturer.`;
  openModal('modalOblJustificatif');
}
async function submitObligationJustificatif(){
  const id = document.getElementById('f-obl-justif-id').value;
  const fileInput = document.getElementById('f-obl-justif-file');
  if(!fileInput.files || !fileInput.files[0]){ alert('Sélectionnez un fichier.'); return; }
  const fd = new FormData();
  fd.append('nom', document.getElementById('f-obl-justif-nom').value || '');
  fd.append('fichier', fileInput.files[0]);
  try{
    const res = await fetch(`/obligations/${id}/justificatif`, {
      method:'POST',
      headers:{ 'X-CSRF-TOKEN': csrfToken, 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' },
      body: fd
    });
    const data = await res.json().catch(()=>({}));
    if(!res.ok) throw new Error(apiErrorMessage(res, data, 'Erreur dépôt'));
    const idx = obligations.findIndex(x=>Number(x.id)===Number(id));
    if(idx>=0) obligations[idx] = data.obligation;
    if(data.document) documents.unshift(data.document);
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    closeModal('modalOblJustificatif');
    refreshSuiviUI();
    showAppToast('Justificatif enregistré avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
async function deleteObligation(id){
  if(!await appConfirm('Déplacer cette obligation vers les archives (corbeille) ?')) return;
  try{
    const data = await apiUsers(`/obligations/${id}`, 'DELETE');
    obligations = obligations.filter(o=>Number(o.id)!==Number(id));
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Obligation déplacée dans les archives (corbeille).', 'success');
  }catch(e){ alert(e.message); }
}
async function runObligationBulkDelete(){
  const ids = Array.from(document.querySelectorAll('#oblTbody .obligation-select:checked')).map(input=>Number(input.value));
  if(!ids.length){ showAppToast('Sélectionnez au moins une obligation.', 'info'); return; }
  if(!await appConfirm(`Déplacer ${ids.length} obligation(s) vers les archives (corbeille) ?`)) return;
  try{
    const data = await apiUsers('/obligations/bulk', 'POST', {ids});
    const selected = new Set(data.ids.map(Number));
    obligations = obligations.filter(obligation=>!selected.has(Number(obligation.id)));
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast(`${data.count} obligation(s) déplacée(s) dans les archives (corbeille).`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
async function renewObligation(id){
  const o = findObligation(id);
  if(!o) return;
  if(!await appConfirm(`Renouveler « ${o.type_nom} » pour la période suivante ?`)) return;
  try{
    const data = await apiUsers(`/obligations/${id}/renew`, 'POST', {});
    if(data.obligation) obligations.push(data.obligation);
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Déclaration renouvelée avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
function refreshSuiviUI(){
  renderObligationsList();
  renderDeclarations();
  renderObligationKpis();
  renderKPIs();
  renderTimeline();
  renderFeed();
  renderCalendar();
  refreshNotifications();
}

function renderDeclarations(){
  if(!document.getElementById('declTbody')){ renderObligationsList(); renderComplianceList(); return; }
  const q = ((document.getElementById('declSearch')||{}).value||'').toLowerCase();
  const org = ((document.getElementById('declFilterOrg')||{}).value||'');
  const conformite = ((document.getElementById('declFilterStatut')||{}).value||'');
  const year = new Date().getFullYear();

  const isConforme = (c)=>{
    const linked = obligations.filter(o=>Number(o.contribuable_id)===Number(c.id) && Number(o.annee)===year);
    if(!linked.length) return true;
    return linked.every(o=>o.statut==='declare' || o.statut==='justificatif_depose');
  };

  let rows = contribuables.filter(c=>{
    if(!(c.nom||'').toLowerCase().includes(q)) return false;
    if(org && (c.organisme||'') !== org) return false;
    if(conformite==='conforme' && !isConforme(c)) return false;
    if(conformite==='non_conforme' && isConforme(c)) return false;
    return true;
  });

  const orgOptions = ['DGI','CNPS','Autres'];
  document.getElementById('declThead').innerHTML = `<tr>
    <th class="sticky-col">Contribuable</th>
    <th>Organisme</th>
    <th>Vérification</th>
    ${trackedDocTypes.map(t=>`<th>${escapeHtml(t.nom)}</th>`).join('')}
  </tr>`;

  if(!rows.length){
    document.getElementById('declTbody').innerHTML = `<tr><td colspan="${3+trackedDocTypes.length}" class="empty">Aucun contribuable.</td></tr>`;
    renderComplianceList();
    return;
  }

  document.getElementById('declTbody').innerHTML = rows.map(c=>{
    const cid = Number(c.id);
    const orgVal = c.organisme || '';
    const orgSelect = `<select class="inline-select" onchange="updateContribOrganisme(${cid}, this.value)">
      <option value="" ${!orgVal?'selected':''}>—</option>
      ${orgOptions.map(o=>`<option value="${escapeHtml(o)}" ${orgVal===o?'selected':(orgVal && !orgOptions.includes(orgVal) && o==='Autres'?'selected':'')}>${escapeHtml(o)}</option>`).join('')}
    </select>`;
    const cellsHtml = trackedDocTypes.map(t=>{
      const tid = Number(t.id);
      const statut = computeCellStatut(c.id, t.id);
      const ui = statut==='justificatif_depose' ? 'declare' : statut;
      return `<td>
        <select class="inline-select statut-select statut-${escapeHtml(ui)}" onchange="updateCellStatut(${cid}, ${tid}, this.value)">
          <option value="aucun" ${statut==='aucun'?'selected':''}>Aucun</option>
          <option value="non_declare" ${statut==='non_declare'||statut==='penalite'?'selected':''}>À déclarer</option>
          <option value="declare" ${statut==='declare'||statut==='justificatif_depose'?'selected':''}>Déclaré</option>
        </select>
      </td>`;
    }).join('');
    const verifUrl = c.lien_verification || '';
    const verifCell = `
      <div class="verification-actions">
        ${verifUrl
          ? `<button class="verification-action" title="Ouvrir le lien de vérification" onclick="openVerifLink(${cid})"><svg><use href="#i-link"/></svg><span>Ouvrir</span></button>
             <button class="verification-action" title="Modifier le lien de vérification" onclick="editVerifLink(${cid})"><svg><use href="#i-edit"/></svg><span>Modifier</span></button>`
          : `<button class="verification-action primary" title="Enregistrer un lien de vérification" onclick="editVerifLink(${cid})"><svg><use href="#i-link"/></svg><span>Enregistrer le lien</span></button>`}
      </div>`;
    return `<tr>
      <td class="cell-strong sticky-col">${escapeHtml(c.nom)}</td>
      <td>${orgSelect}</td>
      <td>${verifCell}</td>
      ${cellsHtml}
    </tr>`;
  }).join('');

  renderComplianceList();
}

function suggestedVerifUrl(contribId, obligationId){
  const c = findContrib(contribId) || {};
  const o = obligationId ? findObligation(obligationId) : null;
  const org = c.organisme || (o && o.organisme) || '';
  if(org==='DGI') return 'https://www.impots.cm';
  if(org==='CNPS') return 'https://www.cnps.cm';
  return '';
}
function setVerifUrlPreset(url){
  const input = document.getElementById('f-verif-url');
  if(!input) return;
  input.value = url;
  input.focus();
}
async function saveVerifLinkForContrib(contribId, rawUrl){
  const trimmed = String(rawUrl || '').trim();
  if(trimmed !== '' && !/^https?:\/\/.+/i.test(trimmed)){
    showAppToast('Veuillez saisir une URL valide commençant par http:// ou https://.', 'error');
    return false;
  }
  const data = await apiUsers(`/contribuables/${contribId}/lien-verification`, 'PATCH',
    { lien_verification: trimmed || null });
  const savedUrl = data.contribuable ? (data.contribuable.lien_verification || null) : null;
  const c = findContrib(contribId);
  if(c) c.lien_verification = savedUrl;
  obligations.forEach(o=>{
    if(Number(o.contribuable_id) === Number(contribId)){
      o.contribuable_lien_verification = savedUrl;
    }
  });
  renderDeclarations();
  showAppToast(savedUrl ? 'Lien de vérification enregistré avec succès.' : 'Lien de vérification retiré.', 'success');
  return true;
}
async function editVerifLink(contribId, obligationId){
  const c = findContrib(contribId);
  const o = obligationId ? findObligation(obligationId) : null;
  const contribName = (c && c.nom) || (o && o.contribuable_nom) || 'ce contribuable';
  const existing = (c && c.lien_verification) || (o && o.contribuable_lien_verification) || '';
  const initialVal = existing || suggestedVerifUrl(contribId, obligationId);
  const modal = document.getElementById('ov-modalVerifLink');
  if(modal){
    document.getElementById('f-verif-contrib-id').value = contribId;
    document.getElementById('modalVerifLinkTitle').textContent = existing
      ? 'Modifier le lien de vérification'
      : 'Enregistrer le lien de vérification';
    document.getElementById('verifLinkHint').textContent =
      `Lien de vérification des obligations pour ${contribName} (DGI ou CNPS).`;
    const urlInput = document.getElementById('f-verif-url');
    urlInput.value = initialVal;
    const preview = document.getElementById('verifLinkOpenPreview');
    if(preview){
      if(existing && /^https?:\/\//i.test(existing)){
        preview.href = existing;
        preview.style.display = 'inline-flex';
      }else{
        preview.href = '#';
        preview.style.display = 'none';
      }
    }
    openModal('modalVerifLink');
    setTimeout(()=>urlInput.focus(), 20);
    return;
  }
  const url = await appPrompt(`Lien de vérification pour ${contribName} (site DGI ou CNPS) :`, initialVal || 'https://');
  if(url === null) return;
  try{
    await saveVerifLinkForContrib(contribId, url);
  }catch(e){ alert(e.message); }
}
async function submitVerifLink(){
  const contribId = document.getElementById('f-verif-contrib-id').value;
  const rawUrl = document.getElementById('f-verif-url').value;
  if(!contribId) return;
  try{
    const ok = await saveVerifLinkForContrib(contribId, rawUrl);
    if(ok) closeModal('modalVerifLink');
  }catch(e){ showAppToast(e.message, 'error'); }
}
function openVerifLink(contribId, obligationId){
  const c = findContrib(contribId);
  const o = obligationId ? findObligation(obligationId) : null;
  const url = (c && c.lien_verification) || (o && o.contribuable_lien_verification) || '';
  if(!url || !/^https?:\/\//i.test(url)){ showAppToast('Aucun lien de vérification enregistré.', 'error'); return; }
  window.open(url, '_blank', 'noopener,noreferrer');
}
async function updateContribOrganisme(contribId, value){
  const c = findContrib(contribId);
  let finalValue = value;
  if(value==='Autres'){
    const custom = await appPrompt("Précisez l'organisme :", (c.organisme && !['DGI','CNPS'].includes(c.organisme)) ? c.organisme : '');
    finalValue = (custom && custom.trim()) ? custom.trim() : 'Autres';
  }
  try{
    const data = await apiUsers(`/contribuables/${contribId}/organisme`, 'PATCH', { organisme: finalValue || null });
    c.organisme = data.contribuable.organisme;
    renderDeclarations();
    showAppToast('Organisme mis à jour avec succès.', 'success');
  }catch(e){ alert(e.message); renderDeclarations(); }
}
async function updateCellStatut(contribId, docTypeId, value){
  try{
    const data = await apiUsers('/declaration-statuts', 'POST',
      { contribuable_id: contribId, tracked_doc_type_id: docTypeId, statut: value, annee: new Date().getFullYear(), periode: 'AUTRE' });
    if(data.obligation){
      const idx = obligations.findIndex(o=>Number(o.id)===Number(data.obligation.id));
      if(idx>=0) obligations[idx] = data.obligation; else if(value!=='aucun') obligations.push(data.obligation);
    }
    if(value==='aucun'){
      obligations = obligations.filter(o=>!(Number(o.contribuable_id)===Number(contribId) && Number(o.tracked_doc_type_id)===Number(docTypeId) && o.periode==='AUTRE' && Number(o.annee)===new Date().getFullYear()));
    }
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Statut de déclaration enregistré avec succès.', 'success');
  }catch(e){ alert(e.message); renderDeclarations(); }
}
async function addTrackedDocType(){ openTrackedTypeModal(); }
let editTrackedTypeId = null;
const periodiciteLabels = { libre:'Libre', mensuelle:'Mensuelle', trimestrielle:'Trimestrielle', annuelle:'Annuelle' };

function openTrackedTypeModal(id){
  editTrackedTypeId = id ? Number(id) : null;
  const title = document.getElementById('modalTrackedTypeTitle');
  if(title) title.textContent = editTrackedTypeId ? 'Modifier le type d\'obligation' : 'Ajouter un type d\'obligation';
  const t = editTrackedTypeId ? findTrackedDocType(editTrackedTypeId) : null;
  const idEl = document.getElementById('f-tracked-id');
  if(idEl) idEl.value = editTrackedTypeId || '';
  document.getElementById('f-tracked-nom').value = t ? t.nom : '';
  document.getElementById('f-tracked-periodicite').value = t ? (t.periodicite || '') : '';
  document.getElementById('f-tracked-organisme').value = t ? (t.organisme_defaut || '') : '';
  openModal('modalTrackedType');
}
async function submitTrackedType(){
  const nom = (document.getElementById('f-tracked-nom').value || '').trim();
  const periodicite = document.getElementById('f-tracked-periodicite').value;
  if(!nom){ alert('Le libellé est obligatoire.'); return; }
  if(!periodicite){ alert('La périodicité est obligatoire.'); return; }
  const payload = {
    nom,
    periodicite,
    organisme_defaut: document.getElementById('f-tracked-organisme').value || null,
  };
  const isEdit = Boolean(editTrackedTypeId);
  try{
    let data;
    if(editTrackedTypeId){
      data = await apiUsers(`/tracked-doc-types/${editTrackedTypeId}`, 'PUT', payload);
      const idx = trackedDocTypes.findIndex(t=>Number(t.id)===Number(editTrackedTypeId));
      const front = {
        id: data.trackedDocType.id,
        nom: data.trackedDocType.nom,
        periodicite: data.trackedDocType.periodicite || 'libre',
        organisme_defaut: data.trackedDocType.organisme_defaut || null,
      };
      if(idx>=0) trackedDocTypes[idx] = front; else trackedDocTypes.push(front);
    } else {
      data = await apiUsers('/tracked-doc-types', 'POST', payload);
      trackedDocTypes.push({
        id: data.trackedDocType.id,
        nom: data.trackedDocType.nom,
        periodicite: data.trackedDocType.periodicite || 'libre',
        organisme_defaut: data.trackedDocType.organisme_defaut || null,
      });
    }
    trackedDocTypes.sort((a,b)=> a.nom.localeCompare(b.nom, 'fr'));
    closeModal('modalTrackedType');
    editTrackedTypeId = null;
    renderTrackedDocList(); renderDeclarations(); renderObligationsList();
    showAppToast(isEdit ? 'Type d\'obligation modifié avec succès.' : 'Type d\'obligation ajouté avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
async function removeTrackedDocType(id){
  const type = findTrackedDocType(id);
  if(!type) return;
  if(!await appConfirm(`Déplacer « ${type.nom} » vers les archives (corbeille) ?`)) return;
  try{
    await apiUsers(`/tracked-doc-types/${id}`, 'DELETE');
    trackedDocTypes = trackedDocTypes.filter(t=>Number(t.id)!==Number(id));
    obligations = obligations.filter(o=>Number(o.tracked_doc_type_id)!==Number(id));
    syncMatrixFromObligations();
    refreshSuiviUI();
    renderTrackedDocList();
    showAppToast('Type d\'obligation déplacé dans les archives (corbeille).', 'success');
  }catch(e){ alert(e.message); }
}
async function runTrackedTypeBulkDelete(){
  const ids = Array.from(document.querySelectorAll('#trackedDocList .tracked-type-select:checked')).map(input=>Number(input.value));
  if(!ids.length){ showAppToast('Sélectionnez au moins un type d’obligation.', 'info'); return; }
  if(!await appConfirm(`Déplacer ${ids.length} type(s) d’obligation vers les archives (corbeille) ? Les types liés à des obligations actives ne peuvent pas être retirés.`)) return;
  try{
    const data = await apiUsers('/tracked-doc-types/bulk', 'POST', {ids});
    const selected = new Set(data.ids.map(Number));
    trackedDocTypes = trackedDocTypes.filter(type=>!selected.has(Number(type.id)));
    syncMatrixFromObligations();
    renderTrackedDocList();
    renderDeclarations();
    renderObligationsList();
    showAppToast(`${data.count} type(s) déplacé(s) dans les archives (corbeille).`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
function renderTrackedDocList(){
  const el = document.getElementById('trackedDocList');
  if(!el) return;
  if(el.tagName === 'TBODY'){
    el.innerHTML = trackedDocTypes.length ? trackedDocTypes.map(t => {
      const tid = Number(t.id);
      return `
      <tr>
        <td><input class="tracked-type-select" type="checkbox" value="${tid}" aria-label="Sélectionner le type ${escapeHtml(t.nom)}"></td>
        <td class="cell-strong">${escapeHtml(t.nom)}</td>
        <td>${escapeHtml(periodiciteLabels[t.periodicite] || t.periodicite || 'Libre')}</td>
        <td>${escapeHtml(t.organisme_defaut || '—')}</td>
        <td>
          <div class="row-actions">
            <button class="mini-btn" title="Modifier" onclick="openTrackedTypeModal(${tid})"><svg><use href="#i-edit"/></svg></button>
            <button class="mini-btn" title="Supprimer" onclick="removeTrackedDocType(${tid})"><svg><use href="#i-x"/></svg></button>
          </div>
        </td>
      </tr>`;
    }).join('') : `<tr><td colspan="5" class="empty">Aucun type. Lancez le seeder Cameroun ou ajoutez un type.</td></tr>`;
    return;
  }
  el.innerHTML = trackedDocTypes.length ? trackedDocTypes.map(t => {
    const tid = Number(t.id);
    return `
    <span class="tag" style="padding:7px 10px;">
      ${escapeHtml(t.nom)}
      <button class="mini-btn" style="width:18px;height:18px;margin-left:2px;" title="Modifier" onclick="openTrackedTypeModal(${tid})"><svg style="width:11px;height:11px"><use href="#i-edit"/></svg></button>
      <button class="mini-btn" style="width:18px;height:18px;margin-left:2px;" title="Retirer" onclick="removeTrackedDocType(${tid})"><svg style="width:11px;height:11px"><use href="#i-x"/></svg></button>
    </span>`;
  }).join('') : `<span style="font-size:12px;color:var(--text-400);">Aucun type d'obligation configuré.</span>`;
}
function renderTrackedDeadlineList(){
  /* Bloc dates limites par type retiré — échéance gérée sur chaque obligation. */
}
function autoLinkTrackedDoc(doc){
  if(doc.obligation_id){
    const o = findObligation(doc.obligation_id);
    if(o){ o.has_justificatif = true; o.documents_count = (o.documents_count||0)+1; }
  }
}
function renderComplianceList(){
  const el = document.getElementById('complianceList');
  if(!el) return;
  const byContrib = {};
  obligations.forEach(o=>{
    if(o.statut==='declare' || o.statut==='justificatif_depose') return;
    if(!byContrib[o.contribuable_id]) byContrib[o.contribuable_id] = { contrib: o.contribuable_nom, pending: [] };
    byContrib[o.contribuable_id].pending.push({
      nom: `${o.type_nom} ${o.periode} ${o.annee}`,
      statut: o.statut_effectif === 'penalite' ? 'penalite' : 'non_declare'
    });
  });
  const problems = Object.values(byContrib);
  el.innerHTML = problems.length ? problems.map(p=>`
    <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--red-bg);border:1px solid #f2c9c9;border-radius:9px;flex-wrap:wrap;">
      <svg style="width:15px;height:15px;color:var(--red);flex:none;"><use href="#i-alert"/></svg>
      <span class="cell-strong" style="color:var(--red);">${escapeHtml(p.contrib)}</span>
      <span style="font-size:12px;color:var(--text-600);">n'est pas en règle :</span>
      <div style="display:flex;gap:6px;flex-wrap:wrap;">
        ${p.pending.map(e=>`<span class="badge ${badgeClass(e.statut)}">${escapeHtml(e.nom)} · ${escapeHtml(statutLabel(e.statut))}</span>`).join('')}
      </div>
    </div>`).join('') : `<div style="font-size:12.5px;color:var(--green);display:flex;align-items:center;gap:8px;"><svg style="width:15px;height:15px;"><use href="#i-check"/></svg>Tous les contribuables suivis sont en règle.</div>`;
}

['oblSearch','oblFilterContrib','oblFilterAnnee','oblFilterPeriode','oblFilterType','oblFilterOrg','oblFilterStatut','oblFilterEcheance','oblFilterPiece'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener(el.tagName==='INPUT'?'input':'change', renderObligationsList);
});
const declSearchInput = document.getElementById('declSearch');
if(declSearchInput) declSearchInput.addEventListener('input', renderDeclarations);
['declFilterOrg','declFilterStatut'].forEach(id=>{
  const el = document.getElementById(id);
  if(el) el.addEventListener('change', renderDeclarations);
});
function resetDeclarations(){
  const declSearch = document.getElementById('declSearch');
  const declFilterOrg = document.getElementById('declFilterOrg');
  const declFilterStatut = document.getElementById('declFilterStatut');
  if(declSearch) declSearch.value='';
  if(declFilterOrg) declFilterOrg.selectedIndex=0;
  if(declFilterStatut) declFilterStatut.selectedIndex=0;
  renderDeclarations();
}

/* ================= RENDER: USERS ================= */
async function apiUsers(url, method, body){
  const opts = {
    method,
    headers: {
      'X-CSRF-TOKEN': csrfToken,
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
    },
  };
  if(body !== undefined){
    if(body instanceof FormData){
      opts.body = body;
    }else{
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(body);
    }
  }
  const res = await fetch(url, opts);
  const data = await res.json().catch(()=>({}));
  if(!res.ok){
    throw new Error(apiErrorMessage(res, data));
  }
  return data;
}

function renderUsers(){
  if(!document.getElementById('userTbody')) return;
  if(!Array.isArray(users)) users = [];
  const q=(document.getElementById('userSearch').value||'').toLowerCase();
  const rows = users.filter(u=>String(u.nom||'').toLowerCase().includes(q)||String(u.email||'').toLowerCase().includes(q));
  document.getElementById('userCount').textContent = rows.length+' compte(s) sur '+users.length;
  document.getElementById('userTbody').innerHTML = rows.length ? rows.map(u=>{
    const uid = Number(u.id);
    return `
    <tr>
      ${authUser.role==='admin' ? `<td><input class="user-select" type="checkbox" value="${uid}" aria-label="Sélectionner le compte de ${escapeHtml(u.nom||u.email)}"></td>` : ''}
      <td><div style="display:flex;align-items:center;gap:10px;">
        <div class="avatar" style="width:30px;height:30px;font-size:11px;">${escapeHtml(initials(u.nom||'?'))}</div>
        <span class="cell-strong">${escapeHtml(u.nom||'—')}</span>
      </div></td>
      <td>${escapeHtml(u.email||'—')}</td>
      <td>${escapeHtml(u.role||'—')}</td>
      <td><span class="badge ${u.statut==='active'?'b-active':'b-inactive'}">${u.statut==='active'?'Actif':'Suspendu'}</span></td>
      <td><div class="row-actions">
        ${authUser.role==='admin' ? `<button class="mini-btn" title="Modifier" onclick="editUser(${uid})"><svg><use href="#i-edit"/></svg></button>
        <button class="mini-btn" title="${u.statut==='active'?'Suspendre':'Réactiver'}" onclick="toggleUserStatut(${uid})"><svg><use href="#i-alert"/></svg></button>
        <button class="mini-btn" title="Supprimer" onclick="deleteUser(${uid})"><svg><use href="#i-trash"/></svg></button>` : ''}
      </div></td>
    </tr>`;
  }).join('') : `<tr><td colspan="${authUser.role==='admin' ? 6 : 5}" class="empty">Aucun compte utilisateur.</td></tr>`;
}
async function toggleUserStatut(id){
  const u = users.find(x=>Number(x.id)===Number(id));
  if(!u) return;
  const verb = u.statut==='active' ? 'suspendre' : 'réactiver';
  if(!await appConfirm(`Voulez-vous vraiment ${verb} le compte de ${u.nom} ?`)) return;
  try{
    const data = await apiUsers(`/users/${id}/toggle-status`, 'PATCH');
    const idx = users.findIndex(x=>Number(x.id)===Number(id));
    if(idx >= 0) users[idx] = data.user;
    renderUsers();
    showAppToast('Statut du compte mis à jour avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
async function deleteUser(id){
  const u = users.find(x=>Number(x.id)===Number(id));
  if(!u) return;
  if(!await appConfirm(`Déplacer le compte de ${u.nom} vers les archives (corbeille) ?`)) return;
  try{
    await apiUsers(`/users/${id}`, 'DELETE');
    users = users.filter(x=>Number(x.id)!==Number(id));
    renderUsers();
    showAppToast('Compte utilisateur déplacé dans les archives (corbeille).', 'success');
  }catch(e){ alert(e.message); }
}
async function runUserBulkDelete(){
  const ids = Array.from(document.querySelectorAll('#userTbody .user-select:checked')).map(input=>Number(input.value));
  if(!ids.length){ showAppToast('Sélectionnez au moins un compte.', 'info'); return; }
  if(ids.includes(Number(authUser.id))){
    showAppToast('Votre propre compte ne peut pas être supprimé. Retirez-le de la sélection.', 'error');
    return;
  }
  if(!await appConfirm(`Déplacer ${ids.length} compte(s) utilisateur(s) vers les archives (corbeille) ?`)) return;
  try{
    const data = await apiUsers('/users/bulk', 'POST', {ids});
    const selected = new Set(data.ids.map(Number));
    users = users.filter(user=>!selected.has(Number(user.id)));
    renderUsers();
    showAppToast(`${data.count} compte(s) déplacé(s) dans les archives (corbeille).`, 'success');
  }catch(e){ showAppToast(e.message, 'error'); }
}
const userSearchInput = document.getElementById('userSearch');
if(userSearchInput) userSearchInput.addEventListener('input', renderUsers);
function resetUsers(){
  const userSearch = document.getElementById('userSearch');
  if(userSearch) userSearch.value='';
  renderUsers();
}
async function reloadUsers(){
  try{
    const data = await apiUsers('/users', 'GET');
    if(Array.isArray(data.users)) users = data.users;
    renderUsers();
  }catch(e){
    console.error(e);
    renderUsers();
  }
}

/* ================= MODALS ================= */

/* ---- Contribuables : ajout / modification / consultation ---- */
function fillContribForm(c){
  const fields = {
    'f-contrib-nom': c.nomRaisonSociale || c.nom || '', 'f-contrib-prenom': c.prenomSigle || '',
    'f-contrib-email': c.email || '',
    'f-contrib-niu': c.niu || '', 'f-contrib-activite': c.activitePrincipale || '',
    'f-contrib-centre': c.centreRattachement || '',
    'f-contrib-ville': c.ville || '', 'f-contrib-quartier': c.quartier || '',
    'f-contrib-lieux-dit': c.lieuxDit || ''
  };
  Object.entries(fields).forEach(([id, value])=>{
    const input = document.getElementById(id);
    if(input) input.value = value === '—' ? '' : value;
  });
  setSelectValueOrAutre('f-contrib-regime', c.regime || '');
}
function clearContribForm(){
  document.querySelectorAll('#ov-modalContribuable input').forEach(inp=>inp.value='');
  const regime = document.getElementById('f-contrib-regime');
  const autre = document.getElementById('f-contrib-regime-autre');
  if(regime) regime.selectedIndex = 0;
  if(autre) autre.style.display = 'none';
}
function setContribFormDisabled(disabled){
  document.querySelectorAll('#ov-modalContribuable input, #ov-modalContribuable select').forEach(el=>el.disabled=disabled);
  document.getElementById('modalContribuableSaveBtn').style.display = disabled ? 'none' : '';
  document.getElementById('modalContribuableCancelBtn').textContent = disabled ? 'Fermer' : 'Annuler';
}
function openAddContribuable(){
  editContribIndex = null;
  clearContribForm();
  document.getElementById('contrib-detail').style.display = 'none';
  setContribFormDisabled(false);
  document.getElementById('modalContribuableTitle').textContent = 'Ajouter un contribuable';
  document.getElementById('modalContribuableSaveBtn').textContent = 'Enregistrer';
  openModal('modalContribuable');
}
function editContribuable(i){
  editContribIndex = i;
  fillContribForm(contribuables[i]);
  document.getElementById('contrib-detail').style.display = 'none';
  setContribFormDisabled(false);
  document.getElementById('modalContribuableTitle').textContent = 'Modifier le contribuable';
  document.getElementById('modalContribuableSaveBtn').textContent = 'Enregistrer les modifications';
  openModal('modalContribuable');
}
let currentFichePayload = null;
function consultContribuable(i){
  const c = contribuables[i];
  if(!c) return;
  consultContribuableById(c.id);
}
async function consultContribuableById(contribId){
  const cid = Number(contribId);
  if(!cid) return;
  currentFichePayload = null;
  const fallback = findContrib(cid);
  const titleEl = document.getElementById('ficheContribTitle');
  const subEl = document.getElementById('ficheContribSubtitle');
  const bodyEl = document.getElementById('ficheContribBody');
  const pdfBtn = document.getElementById('ficheDownloadPdfBtn');
  if(!titleEl || !bodyEl) return;

  titleEl.textContent = fallback ? `Fiche de ${fallback.nomRaisonSociale || fallback.nom}` : 'Fiche du contribuable';
  subEl.textContent = fallback && fallback.niu ? `NIU : ${fallback.niu}` : 'Chargement des informations…';
  bodyEl.innerHTML = `<div class="fiche-empty">Chargement complet des informations, alertes et obligations…</div>`;
  if(pdfBtn) pdfBtn.href = `/contribuables/${cid}/fiche/download`;
  openModal('modalContribuableFiche');

  try{
    const data = await apiUsers(`/contribuables/${cid}/detail`, 'GET');
    currentFichePayload = data;
    renderContribuableFicheContent(data);
  }catch(error){
    bodyEl.innerHTML = `<div class="fiche-empty" style="color:var(--red);">${escapeHtml(error.message || 'Impossible de charger le détail du contribuable.')}</div>`;
  }
}
function renderContribuableFicheContent(data){
  const c = data.contribuable || {};
  const summary = data.summary || {};
  const obligationsList = Array.isArray(data.obligations) ? data.obligations : [];
  const alertsList = Array.isArray(data.alerts) ? data.alerts : [];
  const docsList = Array.isArray(data.documents) ? data.documents : [];
  const downloadsList = Array.isArray(data.downloads) ? data.downloads : [];
  const account = data.account || null;

  const nom = c.nom_raison_sociale || c.nom || '—';
  const statutActif = (c.statut || 'active') === 'active';
  const verifSafe = c.lien_verification && /^https?:\/\//i.test(c.lien_verification) ? c.lien_verification : '';
  const createdTxt = c.created_at ? fmtFR(new Date(c.created_at)) : '—';

  document.getElementById('ficheContribTitle').textContent = `Fiche — ${nom}`;
  document.getElementById('ficheContribSubtitle').innerHTML = `${escapeHtml(c.niu ? 'NIU : ' + c.niu : 'Sans NIU')} · <span class="badge ${statutActif ? 'b-active' : 'b-inactive'}">${statutActif ? 'Actif' : 'Suspendu'}</span>`;

  const infoField = (label, value, full=false)=>`
    <div class="fiche-info-item${full ? ' full' : ''}">
      <div class="fiche-info-label">${escapeHtml(label)}</div>
      <div class="fiche-info-value">${value}</div>
    </div>`;

  const verifHtml = verifSafe
    ? `<a href="${escapeHtml(verifSafe)}" target="_blank" rel="noopener noreferrer" style="color:var(--blue-600);font-weight:600;text-decoration:none;">${escapeHtml(verifSafe)}</a>`
    : '—';

  const accountHtml = account
    ? `${escapeHtml(account.email)} <span class="badge ${account.status === 'active' ? 'b-active' : 'b-inactive'}" style="margin-left:6px;">${account.status === 'active' ? 'Actif' : 'Suspendu'}</span>`
    : 'Aucun compte portail associé';

  const oblRowsHtml = obligationsList.length ? `
    <div class="fiche-table-wrap">
      <table class="fiche-table">
        <thead>
          <tr>
            <th>Obligation</th><th>Période</th><th>Échéance</th><th>Dépôt</th><th>Montant</th><th>Organisme</th><th>Statut</th><th>Justificatif</th>
          </tr>
        </thead>
        <tbody>
          ${obligationsList.map(o=>{
            const eff = o.statut_effectif || o.statut;
            const badge = eff === 'a_declarer' ? 'non_declare' : eff;
            const dl = o.date_limite ? fmtFR(parseISODate(o.date_limite)) : '—';
            const dp = o.date_depot ? fmtFR(parseISODate(o.date_depot)) : '—';
            const mnt = o.montant != null ? fmtFCFA(Number(o.montant)) : '—';
            return `<tr>
              <td><strong>${escapeHtml(o.type_nom || '—')}</strong></td>
              <td>${escapeHtml(o.periode_label || o.periode || '—')} ${Number(o.annee)||''}</td>
              <td>${escapeHtml(dl)}</td>
              <td>${escapeHtml(dp)}</td>
              <td class="mono">${escapeHtml(mnt)}</td>
              <td>${escapeHtml(o.organisme || '—')}</td>
              <td><span class="badge ${badgeClass(badge)}">${escapeHtml(statutLabel(badge))}</span></td>
              <td>${o.has_justificatif ? '<span class="badge b-done">Joint</span>' : '<span class="badge b-late">Manquant</span>'}</td>
            </tr>`;
          }).join('')}
        </tbody>
      </table>
    </div>` : `<div class="fiche-empty">Aucune obligation enregistrée pour ce contribuable.</div>`;

  const alertsHtml = alertsList.length ? `
    <div class="fiche-list">
      ${alertsList.map(a=>{
        const isLate = a.type === 'retard';
        const toneBadge = isLate ? 'b-late' : (a.type === 'aujourdhui' ? 'b-todo' : 'b-progress');
        const typeLbl = isLate ? 'En retard' : (a.type === 'aujourdhui' ? 'Aujourd\'hui' : 'Échéance proche');
        return `<div class="fiche-alert-item${isLate ? ' is-late' : ''}">
          <div style="min-width:0;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
              <span class="badge ${toneBadge}">${escapeHtml(typeLbl)}</span>
              <strong style="font-size:12.5px;">${escapeHtml(a.title || 'Alerte')}</strong>
              <span style="font-size:11px;color:var(--text-400);">${escapeHtml(a.when || '')}</span>
            </div>
            <div style="font-size:12.5px;color:var(--text-600);line-height:1.45;">${escapeHtml(a.text || '')}</div>
          </div>
          <span class="badge ${a.unread ? 'b-todo' : 'b-inactive'}" style="flex:none;">${a.unread ? 'Non lue' : 'Lue'}</span>
        </div>`;
      }).join('')}
    </div>` : `<div class="fiche-empty">Aucune alerte enregistrée pour ce contribuable.</div>`;

  const docsHtml = docsList.length ? `
    <div class="fiche-table-wrap">
      <table class="fiche-table">
        <thead><tr><th>Document</th><th>Type</th><th>Date d'ajout</th><th>Fichier</th></tr></thead>
        <tbody>
          ${docsList.map(doc=>`<tr>
            <td><strong>${escapeHtml(doc.nom || '—')}</strong></td>
            <td>${escapeHtml(doc.type || '—')}</td>
            <td>${escapeHtml(doc.date || '—')}</td>
            <td>${doc.hasFile && doc.fileUrl ? `<a href="${escapeHtml(doc.fileUrl)}" style="color:var(--blue-600);font-weight:600;text-decoration:none;">Télécharger</a>` : '—'}</td>
          </tr>`).join('')}
        </tbody>
      </table>
    </div>` : `<div class="fiche-empty">Aucun document associé dans la GED.</div>`;

  const downloadsHtml = downloadsList.length ? `
    <div class="fiche-list">
      ${downloadsList.map(dl=>`<div style="font-size:12.5px;color:var(--text-600);">• <strong style="color:var(--text-900);">${escapeHtml(dl.document)}</strong> — téléchargé le ${escapeHtml(dl.downloaded_at)}</div>`).join('')}
    </div>` : `<div class="fiche-empty">Aucun téléchargement enregistré.</div>`;

  document.getElementById('ficheContribBody').innerHTML = `
    <div class="fiche-kpis">
      <div class="fiche-kpi"><div class="fiche-kpi-val num">${Number(summary.obligations_total ?? obligationsList.length)}</div><div class="fiche-kpi-lbl">Obligations</div></div>
      <div class="fiche-kpi"><div class="fiche-kpi-val num" style="color:${Number(summary.obligations_en_retard)>0?'var(--red)':'var(--text-900)'};">${Number(summary.obligations_en_retard || 0)}</div><div class="fiche-kpi-lbl">En retard</div></div>
      <div class="fiche-kpi"><div class="fiche-kpi-val num">${Number(summary.alerts_count ?? alertsList.length)}</div><div class="fiche-kpi-lbl">Alertes</div></div>
      <div class="fiche-kpi"><div class="fiche-kpi-val num">${Number(summary.documents_count ?? docsList.length)}</div><div class="fiche-kpi-lbl">Documents GED</div></div>
    </div>

    <div class="fiche-section">
      <div class="fiche-section-head"><span>Informations complètes du contribuable</span></div>
      <div class="fiche-info-grid">
        ${infoField('Nom / Raison sociale', escapeHtml(nom))}
        ${infoField('Prénom / Sigle', escapeHtml(c.prenom_sigle || '—'))}
        ${infoField('NIU', `<span class="mono">${escapeHtml(c.niu || '—')}</span>`)}
        ${infoField('E-mail', escapeHtml(c.email || '—'))}
        ${infoField('Téléphone', escapeHtml(c.tel || '—'))}
        ${infoField('Activité principale', escapeHtml(c.activite_principale || '—'))}
        ${infoField('Régime / Classe', escapeHtml(c.regime || '—'))}
        ${infoField('Catégorie', escapeHtml(c.cat || '—'))}
        ${infoField('Organisme', escapeHtml(c.organisme || '—'))}
        ${infoField('Centre de rattachement', escapeHtml(c.centre_rattachement || '—'))}
        ${infoField('Ville', escapeHtml(c.ville || '—'))}
        ${infoField('Quartier', escapeHtml(c.quartier || '—'))}
        ${infoField('Lieux-dit / Lieu', escapeHtml(c.lieux_dit || c.lieu || '—'))}
        ${infoField('Date d\'ajout', escapeHtml(createdTxt))}
        ${infoField('Compte portail', accountHtml)}
        ${infoField('Lien de vérification des obligations', verifHtml, true)}
      </div>
    </div>

    <div class="fiche-section">
      <div class="fiche-section-head"><span>Alertes et notifications</span><span>${alertsList.length} alerte(s)</span></div>
      ${alertsHtml}
    </div>

    <div class="fiche-section">
      <div class="fiche-section-head"><span>Obligations fiscales et sociales</span><span>${obligationsList.length} obligation(s)</span></div>
      ${oblRowsHtml}
    </div>

    <div class="fiche-section">
      <div class="fiche-section-head"><span>Documents GED associés</span><span>${docsList.length} document(s)</span></div>
      ${docsHtml}
    </div>

    <div class="fiche-section">
      <div class="fiche-section-head"><span>Téléchargements enregistrés</span><span>${downloadsList.length}</span></div>
      ${downloadsHtml}
    </div>
  `;
}
function exportCurrentContribuableFicheExcel(){
  if(!currentFichePayload){ showAppToast('Fiche en cours de chargement.', 'info'); return; }
  if(typeof XLSX==='undefined'){ alert("La bibliothèque Excel n'a pas pu se charger."); return; }
  const c = currentFichePayload.contribuable || {};
  const obligationsList = currentFichePayload.obligations || [];
  const alertsList = currentFichePayload.alerts || [];
  const docsList = currentFichePayload.documents || [];
  const nom = c.nom_raison_sociale || c.nom || 'Contribuable';

  const wb = XLSX.utils.book_new();
  const wsInfo = XLSX.utils.aoa_to_sheet([
    ['Champ', 'Valeur'],
    ['Nom / Raison sociale', nom],
    ['Prénom / Sigle', c.prenom_sigle || '—'],
    ['NIU', c.niu || '—'],
    ['E-mail', c.email || '—'],
    ['Téléphone', c.tel || '—'],
    ['Statut', (c.statut || 'active') === 'active' ? 'Actif' : 'Suspendu'],
    ['Activité principale', c.activite_principale || '—'],
    ['Régime / Classe', c.regime || '—'],
    ['Catégorie', c.cat || '—'],
    ['Organisme', c.organisme || '—'],
    ['Centre de rattachement', c.centre_rattachement || '—'],
    ['Ville', c.ville || '—'],
    ['Quartier', c.quartier || '—'],
    ['Lieux-dit / Lieu', c.lieux_dit || c.lieu || '—'],
    ['Lien de vérification', c.lien_verification || '—'],
  ]);
  XLSX.utils.book_append_sheet(wb, wsInfo, 'Informations');

  const wsObl = XLSX.utils.aoa_to_sheet([
    ['Obligation', 'Année', 'Période', 'Échéance', 'Dépôt', 'Montant (FCFA)', 'Organisme', 'Statut', 'Justificatif'],
    ...obligationsList.map(o=>[
      o.type_nom || '—', o.annee || '', o.periode_label || o.periode || '—',
      o.date_limite || '—', o.date_depot || '—', o.montant != null ? o.montant : '',
      o.organisme || '—', statutLabel((o.statut_effectif || o.statut) === 'a_declarer' ? 'non_declare' : (o.statut_effectif || o.statut)),
      o.has_justificatif ? 'Joint' : 'Manquant',
    ]),
  ]);
  XLSX.utils.book_append_sheet(wb, wsObl, 'Obligations');

  const wsAlerts = XLSX.utils.aoa_to_sheet([
    ['Type', 'Titre', 'Message', 'Date', 'État'],
    ...alertsList.map(a=>[a.type || '', a.title || '', a.text || '', a.when || '', a.unread ? 'Non lue' : 'Lue']),
  ]);
  XLSX.utils.book_append_sheet(wb, wsAlerts, 'Alertes');

  const wsDocs = XLSX.utils.aoa_to_sheet([
    ['Document', 'Type', 'Date', 'Fichier'],
    ...docsList.map(d=>[d.nom || '', d.type || '', d.date || '', d.fileName || (d.hasFile ? 'Joint' : 'Aucun')]),
  ]);
  XLSX.utils.book_append_sheet(wb, wsDocs, 'Documents');

  const safeSlug = String(nom).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'contribuable';
  XLSX.writeFile(wb, `fiche-${safeSlug}.xlsx`);
}

/* ---- Documents : ajout / modification ---- */
function openAddDocument(){
  editDocIndex = null;
  openModal('modalDocument');
  document.getElementById('f-doc-nom').value='';
  document.getElementById('f-doc-type').selectedIndex=0;
  document.getElementById('f-doc-type-autre').value=''; document.getElementById('f-doc-type-autre').style.display='none';
  onDocTypeChange();
  document.getElementById('f-doc-contrib').selectedIndex=0;
  document.getElementById('f-doc-fournisseur').value='';
  document.getElementById('f-doc-montant').value='';
  const fileInput = document.getElementById('f-doc-file');
  fileInput.value='';
  fileInput.required = true;
  document.getElementById('modalDocumentTitle').textContent = 'Ajouter un document';
  document.getElementById('modalDocumentSaveBtn').textContent = 'Enregistrer';
  document.getElementById('doc-file-hint').style.display = 'none';
}
function editDocument(i){
  editDocIndex = i;
  const doc = documents[i];
  openModal('modalDocument'); // repeuple la liste des contribuables
  document.getElementById('f-doc-nom').value = doc.nom;
  setSelectValueOrAutre('f-doc-type', doc.type);
  onDocTypeChange();
  document.getElementById('f-doc-contrib').value = doc.contribuable_id || '';
  document.getElementById('f-doc-fournisseur').value = doc.fournisseur==='—' ? '' : doc.fournisseur;
  document.getElementById('f-doc-montant').value = doc.montant || '';
  const fileInput = document.getElementById('f-doc-file');
  fileInput.value = '';
  fileInput.required = false;
  document.getElementById('modalDocumentTitle').textContent = 'Modifier le document';
  document.getElementById('modalDocumentSaveBtn').textContent = 'Enregistrer les modifications';
  document.getElementById('doc-file-hint').style.display = 'block';
}

/* ---- Comptes utilisateurs : ajout / modification ---- */
function openAddUser(){
  editUserId = null;
  document.getElementById('f-user-nom').value='';
  document.getElementById('f-user-prenom').value='';
  document.getElementById('f-user-email').value='';
  document.getElementById('f-user-role').value = '';
  document.getElementById('f-user-statut').value = '';
  document.getElementById('f-user-pass').value='';
  document.getElementById('f-user-pass').placeholder='Au moins 8 caractères';
  document.getElementById('f-user-pass').required = true;
  document.getElementById('f-user-contrib').value = '';
  onUserRoleChange();
  document.getElementById('modalUserTitle').textContent = 'Créer un compte utilisateur';
  document.getElementById('modalUserSaveBtn').textContent = 'Créer le compte';
  openModal('modalUser');
}
function editUser(id){
  const u = users.find(x=>Number(x.id)===Number(id));
  if(!u) return;
  editUserId = u.id;
  openModal('modalUser');
  const parts = String(u.nom||'').trim().split(/\s+/).filter(Boolean);
  if(parts.length <= 1){
    document.getElementById('f-user-prenom').value = '';
    document.getElementById('f-user-nom').value = parts[0] || '';
  } else {
    document.getElementById('f-user-prenom').value = parts.shift() || '';
    document.getElementById('f-user-nom').value = parts.join(' ');
  }
  document.getElementById('f-user-email').value = u.email;
  const roleSel = document.getElementById('f-user-role');
  const knownRoles = Array.from(roleSel.options).map(o=>o.value);
  roleSel.value = knownRoles.includes(u.role) ? u.role : '';
  document.getElementById('f-user-contrib').value = u.contribuable_id || '';
  onUserRoleChange();
  document.getElementById('f-user-statut').value = u.statut==='active' ? 'Actif' : 'Suspendu';
  document.getElementById('f-user-pass').value='';
  document.getElementById('f-user-pass').placeholder='Laisser vide pour ne pas changer';
  document.getElementById('f-user-pass').required = false;
  document.getElementById('modalUserTitle').textContent = 'Modifier le compte';
  document.getElementById('modalUserSaveBtn').textContent = 'Enregistrer les modifications';
}
function onUserRoleChange(){
  const isContribuable = document.getElementById('f-user-role').value === 'Contribuable';
  document.getElementById('userContribuableField').style.display = isContribuable ? '' : 'none';
  document.getElementById('userPasswordField').style.display = isContribuable && editUserId !== null ? 'none' : '';
  document.getElementById('f-user-pass').required = editUserId === null;
  if(isContribuable) onUserContribuableChange();
}
function onUserContribuableChange(){
  if(document.getElementById('f-user-role').value !== 'Contribuable') return;
  const select = document.getElementById('f-user-contrib');
  const option = select.options[select.selectedIndex];
  if(!option || !option.value) return;
  document.getElementById('f-user-email').value = option.dataset.email || '';
}

function openModal(id){
  if(id==='modalDocument'){
    const sel = document.getElementById('f-doc-contrib');
    sel.innerHTML = contribuables.length
      ? '<option value="" selected>Sélectionner un contribuable</option>' + contribuables.map(c=>`<option value="${Number(c.id)}">${escapeHtml(c.nom)}</option>`).join('')
      : `<option value="" disabled selected>— Aucun contribuable enregistré —</option>`;
  }
  document.getElementById('ov-'+id).classList.add('open');
}
function closeModal(id){ document.getElementById('ov-'+id).classList.remove('open'); }

function fv(id){ const el=document.getElementById(id); return el ? el.value : ''; }
function fn(id){ return Number(fv(id))||0; }

/* ---- Gestion de l'option "Autres" dans les listes déroulantes des formulaires ---- */
function setupAutresOption(selectId){
  const sel = document.getElementById(selectId);
  const autreInput = document.getElementById(selectId+'-autre');
  if(!sel || !autreInput) return;
  sel.addEventListener('change', ()=>{
    autreInput.style.display = ['Autre','Autres'].includes(sel.value) ? 'block' : 'none';
    if(['Autre','Autres'].includes(sel.value)) autreInput.focus();
  });
}
function getSelectValue(selectId){
  const sel = document.getElementById(selectId);
  if(!sel) return '';
  if(['Autre','Autres'].includes(sel.value)){
    const autreInput = document.getElementById(selectId+'-autre');
    return (autreInput && autreInput.value.trim()) || 'Autre';
  }
  return sel.value;
}
/* Pré-remplit un select + son champ "Autres" à partir d'une valeur enregistrée,
   même si cette valeur ne correspond à aucune option prédéfinie. */
function setSelectValueOrAutre(selectId, value){
  const sel = document.getElementById(selectId);
  const autreInput = document.getElementById(selectId+'-autre');
  if(!sel) return;
  const known = Array.from(sel.options).some(o=>o.value===value);
  if(known){
    sel.value = value;
    if(autreInput) autreInput.style.display='none';
  } else {
    const customOption = Array.from(sel.options).find(option=>['Autre','Autres'].includes(option.value));
    sel.value = customOption ? customOption.value : value;
    if(autreInput){ autreInput.value = value||''; autreInput.style.display='block'; }
  }
}
setupAutresOption('f-contrib-regime');
/* ---- Le libellé du montant s'adapte au type de document choisi ---- */
function onDocTypeChange(){
  const sel = document.getElementById('f-doc-type');
  document.getElementById('f-doc-type-autre').style.display = sel.value==='Autres' ? 'block' : 'none';
  const type = getSelectValue('f-doc-type');
  document.getElementById('f-doc-montant-label').textContent = type ? `Montant — ${type} (FCFA)` : 'Montant (FCFA)';
}

function normalizeContrib(d){
  if(d && d.contribuable) d = d.contribuable;   // ✅ déballe si la réponse est enveloppée
  return {
    id: d.id, nom: d.nom_raison_sociale || d.nom, nomRaisonSociale: d.nom_raison_sociale || d.nom,
    prenomSigle: d.prenom_sigle, niu: d.niu, email: d.email, activitePrincipale: d.activite_principale,
    regime: d.regime, centreRattachement: d.centre_rattachement, ville: d.ville,
    quartier: d.quartier, lieuxDit: d.lieux_dit, cat: d.cat, statut: d.statut || 'active', pass: d.pass,
    montant: d.montant, t1: d.t1, t2: d.t2, t3: d.t3, t4: d.t4, tdl: d.tdl,
    impots: d.impots, loyer: d.loyer, bail: d.bail, precompte: d.precompte, timbre: d.timbre,
    fraisPaiement: d.frais_paiement, fsPaye: d.fs_paye, fsNonPaye: d.fs_non_paye,
    aiIgs: d.ai_igs, aiBail: d.ai_bail, aiPrecompte: d.ai_precompte,
    qIgs: d.q_igs, qBail: d.q_bail, qPrecompte: d.q_precompte,
    acfIgs: d.acf_igs, acfBail: d.acf_bail, acfPrecompte: d.acf_precompte,
    lieu: d.lieu, tel: d.tel,
    obligations_count: d.obligations_count || 0, documents_count: d.documents_count || 0,
    last_download_at: d.last_download_at || null,
    organisme: d.organisme || null,
    lien_verification: d.lien_verification || null,
  };
}
async function submitContribuable(){
  const nom = fv('f-contrib-nom').trim();
  if(!nom){ alert('Le nom du contribuable est obligatoire.'); return; }
  const record = {
    nom_raison_sociale: nom, nom, prenom_sigle: fv('f-contrib-prenom'), niu: fv('f-contrib-niu'),
    email: fv('f-contrib-email').trim(),
    activite_principale: fv('f-contrib-activite'), regime: fv('f-contrib-regime'),
    centre_rattachement: fv('f-contrib-centre'), ville: fv('f-contrib-ville'),
    quartier: fv('f-contrib-quartier'), lieux_dit: fv('f-contrib-lieux-dit'),
    statut: (editContribIndex!==null ? contribuables[editContribIndex].statut : 'active') || 'active',
  };
  const isEdit = editContribIndex !== null;
  try{
    let saved;
    if(isEdit){
  saved = await apiUsers(`/contribuables/${contribuables[editContribIndex].id}`, 'PUT', record);
  contribuables[editContribIndex] = normalizeContrib(saved);   // ✅ au lieu de "= saved"
} else {
  saved = await apiUsers('/contribuables', 'POST', record);
  contribuables.unshift(normalizeContrib(saved));              // ✅ au lieu de "unshift(saved)"
}
    closeModal('modalContribuable');
    resetContribuables();
    renderKPIs();
    if(!isEdit){
      const firstRow = document.querySelector('#contribTbody tr');
      if(firstRow) firstRow.classList.add('row-new');
      document.querySelector('.dossier-scroll').scrollTo({top:0,left:0});
    }
    editContribIndex = null;
    clearContribForm();
    showAppToast(isEdit ? 'Contribuable modifié avec succès.' : 'Contribuable enregistré avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
async function submitDocument(){
  const nomInput = document.getElementById('f-doc-nom').value.trim();
  const fileInput = document.getElementById('f-doc-file');
  const files = Array.from(fileInput.files || []);
  const isEdit = editDocIndex !== null;
  if(!isEdit && !files.length){
    showAppToast('Veuillez sélectionner un fichier pour ce document.', 'error');
    return;
  }
  if((isEdit || files.length === 1) && !nomInput){
    alert('Le nom du document est obligatoire.');
    return;
  }
  const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
  for(const file of files){
    const extension = file.name.split('.').pop().toLowerCase();
    if(!allowedExtensions.includes(extension)){
      alert(`Le fichier « ${file.name} » doit être au format PDF, PNG, JPG ou JPEG.`);
      return;
    }
    if(file.size > 10 * 1024 * 1024){
      alert(`Le fichier « ${file.name} » ne doit pas dépasser 10 Mo.`);
      return;
    }
  }

  const docType = getSelectValue('f-doc-type');
  if(!docType){
    showAppToast('Veuillez sélectionner un type de document.', 'error');
    return;
  }
  const fournisseur = document.getElementById('f-doc-fournisseur').value || '';
  const montant = Number(document.getElementById('f-doc-montant').value) || 0;
  const contribuableId = document.getElementById('f-doc-contrib').value || '';

  const buildFormData = (docNom, file)=>{
    const fd = new FormData();
    fd.append('nom', docNom);
    fd.append('type', docType);
    fd.append('fournisseur', fournisseur);
    fd.append('montant', montant);
    fd.append('contribuable_id', contribuableId);
    if(file) fd.append('fichier', file);
    if(isEdit) fd.append('_method', 'PUT');
    return fd;
  };

  try{
    if(isEdit){
      const url = `/documents/${documents[editDocIndex].id}`;
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: buildFormData(nomInput, files[0] || null),
      });
      const data = await res.json().catch(()=>({}));
      if(!res.ok) throw new Error(apiErrorMessage(res, data));
      documents[editDocIndex] = data.document;
      autoLinkTrackedDoc(data.document);
    } else {
      for(const file of files){
        const baseName = file.name.replace(/\.[^.]+$/, '') || file.name;
        const docNom = files.length === 1 ? nomInput : baseName;
        const res = await fetch('/documents', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: buildFormData(docNom, file),
        });
        const data = await res.json().catch(()=>({}));
        if(!res.ok) throw new Error(apiErrorMessage(res, data));
        documents.unshift(data.document);
        autoLinkTrackedDoc(data.document);
      }
    }

    closeModal('modalDocument');
    resetDocuments();
    renderKPIs();
    renderDeclarations();
    renderTimeline();
    renderCalendar();
    refreshNotifications();
    if(!isEdit){
      const firstRow = document.querySelector('#docTbody tr');
      if(firstRow) firstRow.classList.add('row-new');
    }
    editDocIndex = null;
    document.getElementById('f-doc-nom').value='';
    document.getElementById('f-doc-fournisseur').value='';
    document.getElementById('f-doc-montant').value='';
    fileInput.value='';
    document.getElementById('doc-file-hint').style.display='none';
    showAppToast(isEdit ? 'Document modifié avec succès.' : (files.length > 1 ? `${files.length} documents enregistrés avec succès.` : 'Document enregistré avec succès.'), 'success');
  }catch(e){ alert(e.message); }
}
async function submitUser(){
  const nom = document.getElementById('f-user-nom').value.trim();
  const prenom = document.getElementById('f-user-prenom').value.trim();
  const email = document.getElementById('f-user-email').value.trim();
  const role = document.getElementById('f-user-role').value;
  const status = document.getElementById('f-user-statut').value;
  const password = document.getElementById('f-user-pass').value;
  const isEdit = editUserId !== null;
  if(!role){ alert('Veuillez sélectionner un rôle.'); return; }
  if(!status){ alert('Veuillez sélectionner un statut.'); return; }
  if(!email || (role !== 'Contribuable' && (!nom || !prenom))){ alert('Nom, prénom et email sont obligatoires.'); return; }
  if(editUserId === null && !password){ alert('Le mot de passe est obligatoire pour créer un compte.'); return; }

  const payload = {
    nom, prenom, email,
    role,
    contribuable_id: document.getElementById('f-user-contrib').value || null,
    statut: status==='Actif'?'active':'inactive',
    password: password || null,
  };

  try{
    let data;
    if(editUserId !== null){
      data = await apiUsers(`/users/${editUserId}`, 'PUT', payload);
      const idx = users.findIndex(x=>Number(x.id)===Number(editUserId));
      if(idx >= 0) users[idx] = data.user;
    } else {
      data = await apiUsers('/users', 'POST', payload);
      users.unshift(data.user);
    }
    closeModal('modalUser');
    resetUsers();
    editUserId = null;
    if(role === 'Contribuable' && data.activation_email_sent === false){
      alert('Le compte est enregistré, mais le courriel n’a pas pu être envoyé. Vérifiez la configuration e-mail avant de transmettre les identifiants.');
    }else{
      const message = role === 'Contribuable' && data.activation_email_sent === true
        ? (isEdit ? 'Les nouveaux identifiants ont été envoyés par e-mail.' : 'Compte créé. Les identifiants ont été envoyés par e-mail.')
        : (isEdit ? 'Compte utilisateur modifié avec succès.' : 'Compte utilisateur créé avec succès.');
      showAppToast(message, 'success');
    }
  }catch(e){ alert(e.message); }
}

/* ================= INDICATEUR DE CHARGEMENT EN TEMPS RÉEL ================= */
(function initRealtimeLoadingFeedback(){
  const loadingBar = document.getElementById('appLoadingBar');
  const loadingBadge = document.getElementById('appLoadingBadge');
  const loadingBadgeText = document.getElementById('appLoadingBadgeText');
  const ACTION_SELECTOR = 'button, a.btn, a.nav-item, a.kpi-link, a.org-link, a.sidebar-profile, .export-btn, .verification-action, .mini-btn, .reset-btn, .app-dialog-actions button';
  let activeTasks = 0;
  let lastActionTrigger = { el: null, at: 0 };

  function syncLoadingUi(label){
    const active = activeTasks > 0;
    if(loadingBar) loadingBar.classList.toggle('active', active);
    if(loadingBadge) loadingBadge.classList.toggle('active', active);
    if(active && loadingBadgeText){
      const text = label || 'Chargement en cours…';
      loadingBadgeText.textContent = typeof translateValue === 'function' ? translateValue(text, currentLanguage) : text;
    }
    document.body.setAttribute('aria-busy', active ? 'true' : 'false');
  }

  function startGlobalLoading(label){
    activeTasks++;
    syncLoadingUi(label);
    return function stop(){
      activeTasks = Math.max(0, activeTasks - 1);
      syncLoadingUi();
    };
  }

  function lockElementLoading(el){
    if(!el || el.dataset.skipAutoLoading === '1') return function(){};
    const isButton = el.tagName === 'BUTTON' || el.tagName === 'INPUT';
    const wasDisabled = isButton ? !!el.disabled : false;
    el.classList.add('is-loading');
    el.setAttribute('aria-busy', 'true');
    if(isButton) el.disabled = true;
    return function unlock(){
      el.classList.remove('is-loading');
      el.removeAttribute('aria-busy');
      if(isButton && !wasDisabled) el.disabled = false;
    };
  }

  function shouldIgnoreTrigger(el){
    if(!el) return true;
    const ignoredIds = new Set(['menuToggle', 'darkModeBtn', 'fullscreenBtn', 'notifBtn', 'userBtn', 'globalSearchClear']);
    if(ignoredIds.has(el.id)) return true;
    if(el.classList.contains('app-toast-close')) return true;
    if(el.closest('.modal-head') && el.classList.contains('mini-btn')) return true;
    return false;
  }

  window.showGlobalLoading = function(label){
    activeTasks = Math.max(activeTasks, 1);
    syncLoadingUi(label);
  };
  window.hideGlobalLoading = function(){
    activeTasks = 0;
    syncLoadingUi();
  };
  window.pulseButtonLoading = function(el, durationMs, label){
    const stopLoading = startGlobalLoading(label || 'Préparation de l’export…');
    const unlockBtn = lockElementLoading(el);
    window.setTimeout(function(){
      unlockBtn();
      stopLoading();
    }, durationMs || 650);
  };

  document.addEventListener('click', function(event){
    const trigger = event.target.closest(ACTION_SELECTOR);
    if(!trigger || shouldIgnoreTrigger(trigger)) return;
    if(trigger.disabled || trigger.getAttribute('aria-disabled') === 'true') return;
    lastActionTrigger = { el: trigger, at: Date.now() };

    if(trigger.classList.contains('export-btn') || trigger.id === 'ficheExportExcelBtn'){
      window.pulseButtonLoading(trigger, 650, 'Préparation de l’export…');
      return;
    }

    if(trigger.tagName === 'A'){
      const href = trigger.getAttribute('href') || '';
      if(!href || href === '#' || href.startsWith('javascript:')) return;
      if(event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
      const isDownloadLink = trigger.id === 'ficheDownloadPdfBtn' || trigger.id === 'fiche-doc-download-btn' || trigger.hasAttribute('download');
      const isExternalNewTab = trigger.target === '_blank';
      if(isExternalNewTab) return;
      if(isDownloadLink){
        window.pulseButtonLoading(trigger, 1400, 'Préparation du téléchargement…');
      }else{
        window.setTimeout(function(){
          if(!event.defaultPrevented){
            startGlobalLoading('Chargement de la page…');
            lockElementLoading(trigger);
          }
        }, 0);
      }
    }
  }, true);

  document.addEventListener('submit', function(event){
    const form = event.target;
    if(!form || form.hasAttribute('data-logout-confirm')) return;
    const submitter = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
    startGlobalLoading('Chargement en cours…');
    if(submitter) lockElementLoading(submitter);
  });

  if(typeof window.fetch === 'function'){
    const nativeFetch = window.fetch.bind(window);
    window.fetch = async function(input, init){
      const url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
      const method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
      const recentTrigger = (Date.now() - lastActionTrigger.at) <= 450 ? lastActionTrigger.el : null;
      const isSilentNotifPoll = url.includes('/api/notifications') && method === 'GET' && !recentTrigger;
      if(isSilentNotifPoll){
        return nativeFetch(input, init);
      }
      const stopLoading = startGlobalLoading('Chargement en cours…');
      const unlockBtn = recentTrigger ? lockElementLoading(recentTrigger) : function(){};
      lastActionTrigger = { el: null, at: 0 };
      try{
        return await nativeFetch(input, init);
      }finally{
        unlockBtn();
        stopLoading();
      }
    };
  }

  window.addEventListener('pageshow', function(){
    activeTasks = 0;
    syncLoadingUi();
    document.querySelectorAll('.is-loading').forEach(function(el){
      el.classList.remove('is-loading');
      el.removeAttribute('aria-busy');
      if(el.tagName === 'BUTTON' || el.tagName === 'INPUT') el.disabled = false;
    });
  });
})();

</script>

@stack('scripts')
</body>
</html>