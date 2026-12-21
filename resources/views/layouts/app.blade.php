<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FiscalTrack — @yield('title', 'Tableau de bord')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('images/fiscaltrack-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="{{ asset('vendor/xlsx/xlsx-lite.js') }}"></script>
<style>
/* ============ TOKENS ============ */
:root{
  --navy-900:#1595df;
  --navy-800:#0f6fb7;
  --indigo-600:#1595df;
  --blue-600:#1595df;
  --blue-500:#1c8fe6;
  --blue-400:#7fc8f8;
  --ice-200:#dff0ff;
  --ice-100:#edf7ff;
  --bg:#f5f5f5;
  --bg-subtle:#f9fbff;
  --surface:#ffffff;
  --line:#dfeaf5;
  --text-900:#1e2d3d;
  --text-600:#52657a;
  --text-400:#7d8ea2;
  --amber:#d78a2c;
  --amber-bg:#fff3e3;
  --green:#2d8b68;
  --green-bg:#ebf7f2;
  --red:#d65552;
  --red-bg:#fdeceb;
  --table-header-bg:#edf5ff;
  --table-header-border:#cfe5ff;
  --table-header-text:#214b7a;
  --title-navy:#0f6fb7;
  --dossier-orange:#d78a2c;
  --dossier-orange-dark:#b8761e;
  --radius:12px;
  --shadow-sm:0 1px 2px rgba(21,149,223,.04);
  --shadow-md:0 16px 28px rgba(15,111,183,.12);
}
/* ============ MODE SOMBRE ============
   Bascule via .dark sur <body> (voir bouton lune/soleil de l'appbar).
   Comme la plupart des composants utilisent déjà var(--bg), var(--surface),
   var(--line), var(--text-...), les redéfinir ici assombrit toute l'application. */
body.dark{
  --navy-900:#13251e;
  --navy-800:#1d382c;
  --indigo-600:#1E67C7;
  --blue-600:#78B2FA;
  --blue-500:#5599EF;
  --blue-400:#376FAE;
  --ice-200:#425B77;
  --ice-100:#26394F;
  --bg:#171f1a;
  --bg-subtle:#1d2821;
  --surface:#222e26;
  --line:#36443a;
  --text-900:#edf1eb;
  --text-600:#b3beb5;
  --text-400:#87958b;
  --amber:#e0a174;
  --amber-bg:#3b2b22;
  --green:#83c29b;
  --green-bg:#26392d;
  --red:#e17c70;
  --red-bg:#3b2826;
  --table-header-bg:#263748;
  --table-header-border:#3A536D;
  --table-header-text:#C4D9F2;
  --title-navy:#234b3c;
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
   font-family:'Poppins', sans-serif;
  background:var(--bg);
  color:var(--text-900);
  -webkit-font-smoothing:antialiased;
  overflow:hidden;
}
h1,h2,h3,.display{font-family:'Poppins',sans-serif;}
.num{font-family:Consolas,'Courier New',monospace;}
button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit;}
input,select{font-family:inherit;}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;}
::-webkit-scrollbar{width:8px;height:8px;}
::-webkit-scrollbar-thumb{background:#c7d3e6;border-radius:8px;}
::-webkit-scrollbar-track{background:transparent;}

/* ============ SHELL ============ */
.shell{display:grid;grid-template-columns:248px 1fr;grid-template-rows:66px 1fr;height:100vh;}

/* ============ SIDEBAR ============ */
.sidebar{
  grid-row:1 / 3;
  background:var(--navy-900);
  color:#fff;
  display:flex;flex-direction:column;
  padding:16px 12px;
  position:relative;
  z-index:20;
  transition:transform .25s ease;
  overflow:hidden;
}
.sidebar > img{
  display:block;
  width:118px;
  max-width:70%;
  height:auto;
  margin:0 auto 12px;
  object-fit:contain;
  padding:4px 8px;
  background:#fff;
  border-radius:3px;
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
.sidebar-nav-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.25);border-radius:4px;}
/* .brand{display:flex;align-items:center;gap:10px;padding:0 8px 22px 8px;}
.brand-mark{width:34px;height:34px;position:relative;flex:none;}
.brand-mark svg{width:100%;height:100%;display:block;}
.brand-word{font-family:'Poppins',sans-serif;font-weight:700;font-size:17px;line-height:1;}
.brand-word span{font-weight:400;color:var(--ice-200);} */
.role-pill{display:none;}

.nav-group{margin-bottom:4px;}
.nav-label{font-size:10.5px;text-transform:uppercase;letter-spacing:.09em;color:rgba(255,255,255,.4);padding:14px 12px 6px;}
.nav-item{
  display:flex;align-items:center;gap:11px;
  padding:10px 12px;margin:2px 0;border-radius:4px;
  font-size:13.5px;font-weight:500;color:rgba(255,255,255,.8);
  position:relative;transition:background .15s;
  text-decoration:none;cursor:pointer;
}
.nav-item svg{width:18px;height:18px;flex:none;opacity:.85;}
.nav-item .badge{
  margin-left:auto;background:var(--blue-500);color:#fff;font-size:10.5px;font-weight:700;
  min-width:18px;height:18px;border-radius:20px;display:flex;align-items:center;justify-content:center;padding:0 5px;
}
.nav-item:hover{background:rgba(255,255,255,.07);color:#fff;}
.nav-item.active{background:rgba(255,255,255,.1);color:#fff;}
.nav-item.active::before{
  content:'';position:absolute;left:-14px;top:8px;bottom:8px;width:3px;border-radius:3px;
  background:var(--blue-500);
}
.nav-item.hidden{display:none;}
.nav-sub.hidden{display:none;}
.nav-item.nav-parent{cursor:pointer;opacity:.95;font-weight:600;}
.nav-item.nav-parent:hover{background:rgba(255,255,255,.07);color:#fff;}
.nav-item.nav-parent.active::before{display:none;}
.nav-parent .nav-parent-chevron{margin-left:auto;width:14px;height:14px;transition:transform .2s ease;}
.nav-parent.open .nav-parent-chevron{transform:rotate(180deg);}
.nav-sub{display:none;flex-direction:column;gap:1px;margin:0 0 6px 8px;padding-left:10px;border-left:1px solid rgba(255,255,255,.12);}
.nav-sub.open{display:flex;}
.nav-item.nav-sub-item{padding:8px 10px;font-size:12.5px;color:rgba(255,255,255,.72);}
.nav-item.nav-sub-item svg{width:15px;height:15px;}

.sidebar-foot{margin-top:auto;padding-top:14px;border-top:1px solid rgba(255,255,255,.1);}
.sidebar-profile{display:flex;flex-direction:column;gap:9px;padding:10px 8px 2px;}
.sidebar-profile-top{display:flex;align-items:center;gap:10px;min-width:0;}
.sidebar-profile-photo{position:relative;width:44px;height:44px;flex:none;border:1px solid rgba(255,255,255,.35);border-radius:50%;background:rgba(255,255,255,.16);color:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;font-size:13px;font-weight:700;}
.sidebar-profile-photo img{width:100%;height:100%;object-fit:cover;}
.sidebar-profile-copy{display:flex;flex-direction:column;min-width:0;line-height:1.3;}
.sidebar-profile-copy a{color:#fff;text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12.5px;font-weight:600;}
.sidebar-profile-copy span{color:rgba(255,255,255,.65);font-size:11px;}
.sidebar-profile-change{align-self:flex-start;padding:3px 0;color:rgba(255,255,255,.72);font-size:11px;text-decoration:underline;text-underline-offset:2px;}
.sidebar-profile-change:hover{color:#fff;}
.sidebar-logout{width:100%;display:flex;align-items:center;justify-content:center;gap:8px;min-height:36px;padding:7px 10px;border:1px solid rgba(255,255,255,.22);border-radius:4px;color:#fff;font-size:12px;font-weight:600;}
.sidebar-logout:hover{background:rgba(255,255,255,.1);}
.sidebar-logout svg{width:15px;height:15px;}
.profile-photo-input{display:none;}

/* ============ APPBAR ============ */
.appbar{
  grid-column:2;grid-row:1;
  background:var(--surface);border-bottom:1px solid var(--line);
  display:flex;align-items:center;gap:16px;
  padding:0 24px;position:relative;z-index:15;
   font-family:'Poppins', sans-serif;
}
.menu-toggle{display:none;width:34px;height:34px;border-radius:4px;align-items:center;justify-content:center;color:var(--text-600);}
.menu-toggle:hover{background:var(--bg);}
.mobile-nav-backdrop{display:none;}
.appbar-title{display:flex;flex-direction:column;gap:1px;}
.appbar-title h1{font-size:16.5px;font-weight:700;}
.appbar-title .crumb{font-size:11.5px;color:var(--text-400);}
.icon-btn{
  width:38px;height:38px;border-radius:4px;display:flex;align-items:center;justify-content:center;
  color:var(--text-600);position:relative;flex:none;
}
.icon-btn:hover{background:var(--bg);}
.icon-btn svg{width:19px;height:19px;}
.language-select{
  height:34px;padding:0 9px;border:1px solid var(--line);border-radius:4px;
  background:var(--surface);color:var(--text-600);font-size:11.5px;font-weight:600;
  cursor:pointer;outline:none;
}
.language-select:hover,.language-select:focus{border-color:var(--blue-400);color:var(--text-900);}
.dot{display:none;position:absolute;top:7px;right:7px;width:8px;height:8px;border-radius:50%;background:var(--red);border:2px solid #fff;}
.user-chip{display:flex;align-items:center;gap:9px;padding:6px 10px 6px 6px;border-radius:11px;}
.user-chip:hover{background:var(--bg);}
.avatar{
  width:32px;height:32px;border-radius:4px;flex:none;
  background:var(--navy-800);
  color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12.5px;
}
.avatar img{width:100%;height:100%;object-fit:cover;border-radius:inherit;}
.user-chip .avatar{border-radius:50%;overflow:hidden;}
.user-chip .who{text-align:left;line-height:1.25;}
.user-chip .who .name{font-size:12.5px;font-weight:600;}
.user-chip .who .role{font-size:10.5px;color:var(--text-400);}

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
.main{grid-column:2;grid-row:2;overflow-y:auto;overflow-x:auto;padding:24px;}
.section{display:block;animation:fade .25s ease;min-width:920px;}
@keyframes fade{from{opacity:0;transform:translateY(4px);}to{opacity:1;transform:translateY(0);}}
@keyframes kpiEnter{from{opacity:0;}to{opacity:1;}}
@keyframes panelEnter{from{opacity:0;transform:translateY(7px);}to{opacity:1;transform:translateY(0);}}

.section-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:18px;gap:12px;flex-wrap:wrap;}
.section-head h2{font-size:21px;font-weight:700;}
.section-head p{font-size:12.5px;color:var(--text-600);margin-top:3px;}
.btn{
  display:inline-flex;align-items:center;gap:7px;padding:10px 15px;border-radius:4px;
  font-size:13px;font-weight:600;white-space:nowrap;
}
.btn svg{width:15px;height:15px;}
.btn-primary{background:var(--blue-500);color:#fff;border:1px solid var(--blue-500);}
.btn-primary:hover{filter:brightness(1.06);}
.btn-ghost{background:var(--surface);border:1px solid var(--line);color:var(--text-900);}
.btn-ghost:hover{background:var(--bg);}

/* KPI cards */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.kpi{background:var(--surface);border:1px solid var(--line);border-top:2px solid var(--navy-800);border-radius:var(--radius);padding:17px 18px;box-shadow:none;animation:kpiEnter .42s cubic-bezier(.2,.7,.25,1) both;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;}
.kpi:nth-child(2){animation-delay:45ms;}
.kpi:nth-child(3){animation-delay:90ms;}
.kpi:nth-child(4){animation-delay:135ms;}
.kpi:nth-child(5){animation-delay:180ms;}
.kpi:nth-child(6){animation-delay:225ms;}
.kpi:nth-child(7){animation-delay:270ms;}
.kpi:nth-child(8){animation-delay:315ms;}
.kpi:hover{transform:translateY(-3px);box-shadow:0 10px 22px rgba(15,111,183,.12);border-color:var(--blue-400);}
.kpi .top{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.kpi .ic{width:34px;height:34px;border-radius:4px;display:flex;align-items:center;justify-content:center;transition:transform .2s ease,box-shadow .2s ease;}
.kpi:hover .ic{transform:scale(1.06);box-shadow:0 3px 9px rgba(15,111,183,.12);}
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
.panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:none;overflow:hidden;animation:panelEnter .36s ease-out both;}
.panel:nth-of-type(2){animation-delay:55ms;}
.panel:nth-of-type(3){animation-delay:110ms;}
.panel:nth-of-type(4){animation-delay:165ms;}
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
  color:#fff;padding:20px 24px;font-family:'Poppins',sans-serif;font-weight:700;
  font-size:19px;letter-spacing:.01em;text-align:center;
}
.panel-toolbar{
  display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;
  padding:12px 18px;border-bottom:1px solid var(--line);background:var(--bg-subtle);
}
.dossier-scroll{overflow-x:auto;overflow-y:auto;max-height:62vh;}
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
.overlay{position:fixed;inset:0;background:rgba(17,29,22,.58);display:none;align-items:center;justify-content:center;z-index:100;}
.overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--line);border-radius:5px;width:460px;max-width:92vw;box-shadow:var(--shadow-md);overflow:hidden;}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--line);}
.modal-head h3{font-size:15px;font-weight:700;}
.modal-body{padding:18px 20px;display:flex;flex-direction:column;gap:13px;max-height:60vh;overflow-y:auto;}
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
.org-links{display:flex;gap:10px;margin:14px 0 16px;}
.org-link{
  display:flex;align-items:center;gap:9px;background:var(--surface);border:1px solid var(--line);
  border-radius:12px;padding:12px 16px;font-size:12.5px;font-weight:600;color:var(--text-900);
  box-shadow:var(--shadow-sm);transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease;
}
.org-link:hover{transform:translateY(-2px);border-color:var(--blue-500);box-shadow:var(--shadow-md);}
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
  font-family:'Poppins',sans-serif;font-size:18px;font-weight:700;color:var(--text-900);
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
.modal-foot{display:flex;justify-content:flex-end;gap:9px;padding:16px 20px;border-top:1px solid var(--line);}
.app-dialog-backdrop{position:fixed;inset:0;z-index:300;background:rgba(15,35,52,.46);display:flex;align-items:center;justify-content:center;padding:20px;}
.app-dialog-backdrop[hidden]{display:none;}
.app-dialog{width:420px;max-width:100%;background:var(--surface);border:1px solid var(--line);border-radius:8px;box-shadow:var(--shadow-md);overflow:hidden;animation:dialogIn .16s ease-out;}
@keyframes dialogIn{from{opacity:0;transform:translateY(8px) scale(.985);}to{opacity:1;transform:translateY(0) scale(1);}}
.app-dialog-head{padding:17px 20px 10px;font-size:15px;font-weight:700;color:var(--text-900);}
.app-dialog-message{padding:0 20px 18px;font-size:13px;line-height:1.55;color:var(--text-600);white-space:pre-line;}
.app-dialog-input{display:block;width:calc(100% - 40px);margin:0 20px 18px;padding:10px 12px;border:1px solid var(--line);border-radius:5px;background:var(--surface);color:var(--text-900);font:inherit;}
.app-dialog-input:focus{outline:2px solid rgba(21,149,223,.2);border-color:var(--blue-500);}
.app-dialog-actions{display:flex;justify-content:flex-end;gap:8px;padding:12px 20px;border-top:1px solid var(--line);}
.app-dialog-actions button{min-width:88px;padding:9px 13px;border:1px solid var(--line);border-radius:4px;background:var(--surface);font-size:12.5px;font-weight:600;}
.app-dialog-actions .app-dialog-primary{background:var(--blue-500);border-color:var(--blue-500);color:#fff;}
.app-toast{position:fixed;right:24px;top:82px;z-index:320;display:flex;align-items:flex-start;gap:10px;width:min(380px,calc(100vw - 32px));padding:14px 16px;background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--blue-500);border-radius:6px;box-shadow:var(--shadow-md);color:var(--text-900);font-size:13px;line-height:1.45;opacity:0;transform:translateY(-8px);pointer-events:none;transition:opacity .18s ease,transform .18s ease;}
.app-toast.open{opacity:1;transform:translateY(0);pointer-events:auto;}
.app-toast.success{border-left-color:var(--green);}
.app-toast.error{border-left-color:var(--red);}
.app-toast-close{margin-left:auto;flex:none;font-size:17px;line-height:1;color:var(--text-400);}

/* logout overlay */
.lock-overlay{position:fixed;inset:0;background:var(--navy-900);display:none;align-items:center;justify-content:center;z-index:200;color:#fff;text-align:center;}
.lock-overlay.open{display:flex;}
.lock-card{max-width:340px;}
.lock-card .brand-mark{width:56px;height:56px;margin:0 auto 18px;}
.lock-card h2{font-size:19px;margin-bottom:8px;}
.lock-card p{font-size:13px;color:rgba(255,255,255,.7);margin-bottom:22px;line-height:1.6;}

@media (max-width:980px){
  .kpi-grid{grid-template-columns:repeat(2,1fr);}
  .grid-2{grid-template-columns:1fr;}
}
@media (max-width:760px){
  .shell{grid-template-columns:minmax(0,1fr);grid-template-rows:58px minmax(0,1fr);height:100vh;height:100dvh;}
  .sidebar{position:fixed;top:0;bottom:0;left:0;width:min(288px,84vw);transform:translateX(-100%);z-index:25;}
  .sidebar.open{transform:translateX(0);}
  .mobile-nav-backdrop{display:block;position:fixed;inset:58px 0 0;z-index:23;background:rgba(15,35,52,.42);opacity:0;pointer-events:none;transition:opacity .2s ease;}
  body.mobile-nav-open .mobile-nav-backdrop{opacity:1;pointer-events:auto;}
  .menu-toggle{display:flex;flex:none;width:36px;height:36px;}
  .appbar{grid-column:1;grid-row:1;gap:8px;padding:0 12px;z-index:24;min-width:0;}
  .appbar-title{flex:1;min-width:0;overflow:hidden;}
  .appbar-title h1{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:14px;}
  .appbar-title .crumb{display:none;}
  .appbar .icon-btn{width:34px;height:34px;}
  .main{grid-column:1;grid-row:2;min-width:0;overflow-x:hidden;padding:16px 12px;}
  .main .section{width:100%;min-width:0;}
  .section-head{align-items:flex-start;}
  .section-head > div{min-width:0;}
  .section-head h2{font-size:19px;}
  .section-head p{line-height:1.45;}
  .section-head > .btn{white-space:normal;}
  .field-row{grid-template-columns:minmax(0,1fr);gap:10px;}
  .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:14px;}
  .kpi{min-width:0;padding:13px 12px;}
  .kpi .label{font-size:11.5px;line-height:1.35;}
  .grid-2{grid-template-columns:minmax(0,1fr);gap:12px;}
  .panel{min-width:0;max-width:100%;}
  .panel-head{padding:13px 14px;}
  .table-toolbar{align-items:stretch;padding:10px;}
  .table-toolbar > .toolbar{width:100%;}
  .table-toolbar .search-box{flex:1 1 100%;min-width:0;}
  .table-toolbar .filter-select{flex:1 1 120px;min-width:0;}
  .dossier-scroll{max-width:100%;}
  .dossier-scroll{overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;}
  .main table{max-width:100%;}
  #sec-archives .archives-panel-head{align-items:stretch;flex-direction:column;}
  #sec-archives .archives-toolbar{width:100%;}
  #sec-archives .archives-toolbar .search-box{flex:1 1 100%;width:100%;min-width:0;}
  #sec-archives .archives-toolbar .reset-btn{flex:1 1 100%;min-height:38px;}
  #sec-archives .archives-table-scroll{width:100%;max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;}
  #sec-archives .archives-table{width:max-content;min-width:700px;max-width:none;}
  #sec-archives .archives-table th,#sec-archives .archives-table td{padding:10px 12px;}
  #sec-declarations .obligations-toolbar{width:100%;gap:7px;}
  #sec-declarations .obligations-toolbar .search-box{flex:1 1 100%;width:100%;min-width:0;}
  #sec-declarations .obligations-toolbar .filter-select{flex:1 1 calc(50% - 7px);width:auto;min-width:0;padding-left:8px;padding-right:22px;}
  #sec-declarations .obligations-toolbar .reset-btn{flex:1 1 100%;min-height:38px;}
  #sec-obligation-types .tracked-types-table-scroll{width:100%;max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;}
  #sec-obligation-types .tracked-types-table{width:max-content;min-width:560px;max-width:none;}
  #sec-obligation-types .tracked-types-table th,#sec-obligation-types .tracked-types-table td{padding:10px 12px;}
  #sec-comptes .users-panel-head{align-items:stretch;flex-direction:column;}
  #sec-comptes .users-toolbar{width:100%;}
  #sec-comptes .users-toolbar .search-box{flex:1 1 100%;width:100%;min-width:0;}
  #sec-comptes .users-toolbar .reset-btn{flex:1 1 auto;min-height:38px;}
  #sec-comptes .users-table-scroll{width:100%;max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;}
  #sec-comptes .users-table{width:100%;min-width:700px;}
  #sec-comptes .users-table th,#sec-comptes .users-table td{padding:10px 12px;}
  #sec-comptes .users-table .mini-btn{width:36px;height:36px;}
  #sec-documents .docs-panel-head{align-items:stretch;flex-direction:column;}
  #sec-documents .docs-toolbar{width:100%;}
  #sec-documents .docs-toolbar .search-box{flex:1 1 100%;width:100%;min-width:0;}
  #sec-documents .docs-toolbar .filter-select{flex:1 1 100%;width:100%;min-width:0;}
  #sec-documents .docs-toolbar .reset-btn{flex:1 1 100%;min-height:38px;}
  #sec-documents .docs-table-scroll{width:100%;max-width:100%;overflow-x:auto;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch;}
  #sec-documents .docs-table{width:max-content;min-width:780px;max-width:none;}
  #sec-documents .docs-table th,#sec-documents .docs-table td{padding:10px 12px;}
  #ov-modalDocument .field-row{grid-template-columns:minmax(0,1fr);gap:10px;}
  #ov-modalDocument .field input[type="file"]{width:100%;min-width:0;}
  #ov-modalDocument .modal-foot{padding:12px;}
  #ov-modalDocument .modal-foot .btn{flex:1;justify-content:center;white-space:normal;}
  .user-chip{flex:none;padding:2px;}
  .user-chip .who,.user-chip > svg{display:none;}
  #fullscreenBtn{display:none;}
}
@media (max-width:480px){
  .appbar{gap:5px;padding:0 8px;}
  .menu-toggle{width:32px;height:32px;}
  .appbar-title h1{font-size:13px;}
  #languageSelect{display:none;}
  .appbar .icon-btn{width:32px;height:32px;}
  .main{padding:14px 10px;}
  .section-head{gap:10px;margin-bottom:14px;}
  .section-head > .btn{width:100%;justify-content:center;}
  .kpi-grid{gap:8px;}
  .kpi{padding:11px 10px;}
  .kpi .value{font-size:22px;}
  .panel-head{align-items:flex-start;}
  .modal{width:100%;max-width:100%;max-height:92dvh;}
  .modal-body{max-height:calc(92dvh - 130px);}
  .app-dialog-backdrop{padding:12px;}
  .dropdown{position:fixed;top:62px;left:10px;right:10px;width:auto;max-width:none;}
  .user-dropdown{left:auto;right:8px;width:200px;}
  .app-toast{right:10px;top:66px;width:calc(100vw - 20px);}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{scroll-behavior:auto !important;animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;}
}
</style>
</head>
<body>

<div class="app-toast" id="appToast" role="status" aria-live="polite">
  <span id="appToastMessage"></span>
  <button type="button" class="app-toast-close" aria-label="Fermer" onclick="hideAppToast()">&times;</button>
</div>
<div class="app-dialog-backdrop" id="appDialogBackdrop" hidden>
  <section class="app-dialog" role="dialog" aria-modal="true" aria-labelledby="appDialogTitle" aria-describedby="appDialogMessage">
    <h2 class="app-dialog-head" id="appDialogTitle"></h2>
    <p class="app-dialog-message" id="appDialogMessage"></p>
    <input class="app-dialog-input" id="appDialogInput" type="text" hidden>
    <div class="app-dialog-actions">
      <button type="button" id="appDialogCancel"></button>
      <button type="button" class="app-dialog-primary" id="appDialogConfirm"></button>
    </div>
  </section>
</div>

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

<body>
<div class="mobile-nav-backdrop" id="mobileNavBackdrop" aria-hidden="true"></div>

<div class="shell">

  <!-- ============ SIDEBAR ============ -->
  <aside class="sidebar" id="sidebar">
    <img src="{{ asset('images/fiscaltrack-logo.png') }}" alt="FiscalTrack">
    <div class="sidebar-nav-scroll">
    <nav>
      <div class="nav-group">
        <div class="nav-label">Général</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-roles="admin,comptable,fiscal">
          <svg><use href="#i-grid"/></svg><span>Tableau de bord</span>
        </a>
      </div>
      <div class="nav-group">
        <div class="nav-label">Gestion</div>
        <a href="{{ route('contribuables.index') }}" class="nav-item {{ request()->routeIs('contribuables.*') ? 'active' : '' }}" data-roles="admin,comptable">
          <svg><use href="#i-users"/></svg><span>Contribuables</span>
        </a>
        <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}" data-roles="admin,comptable">
          <svg><use href="#i-folder"/></svg><span>Documents (GED)</span>
        </a>
        <a href="{{ route('archives.index') }}" class="nav-item {{ request()->routeIs('archives.*') ? 'active' : '' }}" data-roles="admin,comptable">
          <svg><use href="#i-archive"/></svg><span>Archives</span>
        </a>
        <div class="nav-item nav-parent {{ request()->routeIs('declarations.*') ? 'active open' : '' }}" id="declarationMenu" role="button" tabindex="0" aria-expanded="{{ request()->routeIs('declarations.*') ? 'true' : 'false' }}" data-roles="admin,fiscal">
          <svg><use href="#i-file"/></svg><span>Déclaration</span><svg class="nav-parent-chevron"><use href="#i-chevron"/></svg>
        </div>
        <div class="nav-sub {{ request()->routeIs('declarations.*') ? 'open' : '' }}" id="declarationSubmenu" data-roles="admin,fiscal">
          <a href="{{ route('declarations.index') }}" class="nav-item nav-sub-item {{ request()->routeIs('declarations.index') ? 'active' : '' }}" data-roles="admin,fiscal">
            <svg><use href="#i-file"/></svg><span>Obligations</span>
          </a>
          <a href="{{ route('declarations.types') }}" class="nav-item nav-sub-item {{ request()->routeIs('declarations.types') ? 'active' : '' }}" data-roles="admin,fiscal">
            <svg><use href="#i-folder"/></svg><span>Types d'obligations</span>
          </a>
        </div>
      </div>
      <div class="nav-group">
        <div class="nav-label">Suivi</div>
        <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}" data-roles="admin,comptable,fiscal">
          <svg><use href="#i-bell"/></svg><span>Notifications</span>
        </a>
        <a href="{{ route('comptes.index') }}" class="nav-item {{ request()->routeIs('comptes.*') ? 'active' : '' }}" data-roles="admin">
          <svg><use href="#i-settings"/></svg><span>Comptes utilisateurs</span>
        </a>
      </div>
    </nav>
    </div>

    <div class="sidebar-foot">
      <div class="sidebar-profile">
        <div class="sidebar-profile-top">
          <button type="button" class="sidebar-profile-photo" id="sidebarPhotoButton" title="Modifier la photo de profil" aria-label="Modifier la photo de profil" onclick="document.getElementById('profilePhotoInput').click()">
            <img id="sidebarProfilePhoto" src="{{ $authUser['photo_url'] ?? '' }}" alt="" style="{{ empty($authUser['photo_url']) ? 'display:none;' : '' }}">
            <span id="sidebarPhotoInitials" style="{{ empty($authUser['photo_url']) ? '' : 'display:none;' }}">{{ strtoupper(\Illuminate\Support\Str::substr($authUser['name'], 0, 2)) }}</span>
          </button>
          <div class="sidebar-profile-copy">
            <a href="{{ route('profile.index') }}" id="sidebarUserName">{{ $authUser['name'] }}</a>
            <span id="sidebarUserRole">{{ $authUser['role_label'] }}</span>
          </div>
        </div>
        <input class="profile-photo-input" id="profilePhotoInput" type="file" accept="image/jpeg,image/png,image/webp" onchange="uploadProfilePhoto(this)">
        <!-- <button type="button" class="sidebar-profile-change" onclick="document.getElementById('profilePhotoInput').click()">Changer la photo</button> -->
        <button type="submit" class="sidebar-logout" form="logout-form"><svg><use href="#i-logout"/></svg>Se déconnecter</button>
      </div>
    </div>
  </aside>

  <!-- ============ APPBAR ============ -->
  <header class="appbar">
    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Ouvrir le menu de navigation" aria-controls="sidebar" aria-expanded="false"><svg><use href="#i-menu"/></svg></button>
    <div class="appbar-title">
      <h1 id="pageTitle">@yield('title', 'Tableau de bord')</h1>
      <div class="crumb" id="pageCrumb">@yield('crumb', 'FiscalTrack / Accueil')</div>
    </div>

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
      <span class="dot" id="notifDot"></span>
    </button>

    <button class="user-chip" id="userBtn">
      <div class="avatar" id="userAvatar" aria-label="Photo de profil de {{ $authUser['name'] }}">
        <img id="appbarProfilePhoto" src="{{ $authUser['photo_url'] ?? '' }}" alt="" style="{{ empty($authUser['photo_url']) ? 'display:none;' : '' }}">
        <span id="appbarPhotoInitials" style="{{ empty($authUser['photo_url']) ? '' : 'display:none;' }}">{{ strtoupper(\Illuminate\Support\Str::substr($authUser['name'], 0, 2)) }}</span>
      </div>
      <div class="who">
        <div class="name" id="userNameLabel">{{ $authUser['name'] }}</div>
        <div class="role" id="userRoleLabel">{{ $authUser['role_label'] }}</div>
      </div>
      <svg style="width:14px;height:14px;color:var(--text-400)"><use href="#i-chevron"/></svg>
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
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </header>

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

/* notifications : chargées depuis app_notifications (serveur) puis resynchronisées */
let notifications = (@json($initialNotifications ?? [])).slice();
let notificationsApiLoaded = false;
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
      if(Array.isArray(data.notifications)){
        notifications = data.notifications;
        notificationsApiLoaded = true;
      }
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
function goTo(section){
  if(sectionRoutes[section]) window.location.href = sectionRoutes[section];
}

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
document.getElementById('appbarPhotoInitials').textContent = initials(authUser.name);
async function uploadProfilePhoto(input){
  const file = input && input.files ? input.files[0] : null;
  if(!file) return;
  const allowedTypes = ['image/jpeg','image/png','image/webp'];
  if(!allowedTypes.includes(file.type)){
    showAppToast('Choisissez une image JPG, PNG ou WebP.', 'error');
    input.value = '';
    return;
  }
  if(file.size > 2 * 1024 * 1024){
    showAppToast('La photo ne doit pas dépasser 2 Mo.', 'error');
    input.value = '';
    return;
  }

  const formData = new FormData();
  formData.append('photo', file);
  try{
    const response = await fetch('/profile/photo', {
      method:'POST',
      headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},
      body:formData,
    });
    const data = await response.json().catch(()=>({}));
    if(!response.ok) throw new Error(apiErrorMessage(response, data));

    authUser.photo_url = data.profile.photo_url;
    const sidebarPhoto = document.getElementById('sidebarProfilePhoto');
    const sidebarInitials = document.getElementById('sidebarPhotoInitials');
    if(sidebarPhoto){ sidebarPhoto.src = data.profile.photo_url; sidebarPhoto.style.display = 'block'; }
    if(sidebarInitials) sidebarInitials.style.display = 'none';

    const appbarPhoto = document.getElementById('appbarProfilePhoto');
    const appbarInitials = document.getElementById('appbarPhotoInitials');
    if(appbarPhoto){ appbarPhoto.src = data.profile.photo_url; appbarPhoto.style.display = 'block'; }
    if(appbarInitials) appbarInitials.style.display = 'none';

    const profilePhoto = document.getElementById('profileAvatarPhoto');
    const profileInitials = document.getElementById('profileAvatarInitials');
    if(profilePhoto){ profilePhoto.src = data.profile.photo_url; profilePhoto.style.display = 'block'; }
    if(profileInitials) profileInitials.style.display = 'none';
    if(typeof profileData !== 'undefined') profileData.photo_url = data.profile.photo_url;
    showAppToast(data.message || 'Photo de profil mise à jour.', 'success');
  }catch(error){
    showAppToast(error.message || 'Impossible de modifier la photo.', 'error');
  }finally{
    input.value = '';
  }
}

const menuToggleBtn = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
const mobileNavBackdrop = document.getElementById('mobileNavBackdrop');
function setMobileNavOpen(open){
  if(!sidebar || !menuToggleBtn) return;
  sidebar.classList.toggle('open', open);
  document.body.classList.toggle('mobile-nav-open', open);
  menuToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  menuToggleBtn.setAttribute('aria-label', open ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation');
}
if(menuToggleBtn) menuToggleBtn.addEventListener('click', ()=>setMobileNavOpen(!sidebar.classList.contains('open')));
if(mobileNavBackdrop) mobileNavBackdrop.addEventListener('click', ()=>setMobileNavOpen(false));
if(sidebar) sidebar.querySelectorAll('a').forEach(link=>link.addEventListener('click', ()=>setMobileNavOpen(false)));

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
    'Le dépôt d\'une pièce clôture automatiquement l\'obligation.':'Uploading a document automatically closes the obligation.'
  }
};
const originalTextNodes = new WeakMap();
const originalAttributes = new WeakMap();
let currentLanguage = 'fr';
function translateValue(value, language){
  const table = translations[language] || {};
  if(table[value]) return table[value];
  return Object.keys(table).sort((a,b)=>b.length-a.length).reduce((result, key)=>{
    return result.split(key).join(table[key]);
  }, value);
}
function translatePage(language){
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
  return (data.errors && Object.values(data.errors).flat().join('\n'))
    || data.message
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
function appDialog(kind, message, initialValue){
  const backdrop = document.getElementById('appDialogBackdrop');
  const title = document.getElementById('appDialogTitle');
  const body = document.getElementById('appDialogMessage');
  const input = document.getElementById('appDialogInput');
  const cancel = document.getElementById('appDialogCancel');
  const confirm = document.getElementById('appDialogConfirm');
  const isPrompt = kind === 'prompt';
  title.textContent = translateValue(isPrompt ? 'Saisie requise' : 'Confirmation', currentLanguage);
  body.textContent = translateValue(String(message), currentLanguage);
  input.hidden = !isPrompt;
  input.value = initialValue == null ? '' : initialValue;
  cancel.textContent = translateValue('Annuler', currentLanguage);
  confirm.textContent = translateValue(isPrompt ? 'Valider' : 'Confirmer', currentLanguage);
  backdrop.hidden = false;
  document.body.style.overflow = 'hidden';

  return new Promise(resolve=>{
    let settled = false;
    const finish = accepted=>{
      if(settled) return;
      settled = true;
      backdrop.hidden = true;
      document.body.style.overflow = '';
      cancel.removeEventListener('click', onCancel);
      confirm.removeEventListener('click', onConfirm);
      backdrop.removeEventListener('click', onBackdrop);
      document.removeEventListener('keydown', onKeydown);
      resolve(kind === 'confirm' ? accepted : (accepted ? input.value : null));
    };
    const onCancel = ()=>finish(false);
    const onConfirm = ()=>finish(true);
    const onBackdrop = event=>{if(event.target === backdrop) finish(false);};
    const onKeydown = event=>{
      if(event.key === 'Escape') finish(false);
      if(event.key === 'Enter' && isPrompt) finish(true);
    };
    cancel.addEventListener('click', onCancel);
    confirm.addEventListener('click', onConfirm);
    backdrop.addEventListener('click', onBackdrop);
    document.addEventListener('keydown', onKeydown);
    (isPrompt ? input : confirm).focus();
  });
}
window.alert = message=>showAppToast(message, 'error');
window.appConfirm = message=>appDialog('confirm', message);
window.appPrompt = (message, value)=>appDialog('prompt', message, value);
const logoutForm = document.getElementById('logout-form');
if(logoutForm) logoutForm.addEventListener('submit', async event=>{
  event.preventDefault();
  if(await window.appConfirm('Voulez-vous vraiment vous déconnecter ?')) logoutForm.submit();
});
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
  if(!notificationsApiLoaded && !notifications.length && obligations.length){
    notifications = buildNotificationsFromObligations();
  }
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
    <div class="notif-item ${n.tone} ${n.unread?'unread':''}" ${n.obligation_id?`onclick="goTo('declarations')" style="cursor:pointer"`:''}>
      <div class="ic"><svg><use href="#${notifIcons[n.tone]||'i-alert'}"/></svg></div>
      <div class="txt"><b>${n.title}</b><br>${n.text}<div class="when">${n.when||''}</div></div>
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
    if(res.ok){
      const data = await res.json();
      if(Array.isArray(data.notifications)){
        notifications = data.notifications;
        notificationsApiLoaded = true;
      }
    } else {
      notifications.forEach(n=>{ n.unread=false; });
    }
  }catch(e){
    notifications.forEach(n=>{ n.unread=false; });
  }
  renderNotifications();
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
        <div class="tl-info"><b>${o.contribuable_nom}</b><span>${o.type_nom} · ${o.periode_label || o.periode} ${o.annee} · ${piece}</span></div>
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
      <div><p><b>${a.title}</b> — ${a.text}</p><time>${a.when||''}</time></div>
    </div>`).join('') : `<div class="empty" style="padding:24px;text-align:center;color:var(--text-400);font-size:12.5px;">Aucune alerte prioritaire.</div>`;
}
function renderKPIs(){
  if(!document.getElementById('kpiContribuables')) return;
  const k = suiviKpis || {};
  const open = obligations.filter(o=>o.statut!=='declare' && o.statut!=='justificatif_depose');
  const retards = open.filter(o=>o.echeance_bucket==='retard' || o.statut_effectif==='penalite').length;
  const proches = open.filter(o=>o.echeance_bucket==='proche' || o.echeance_bucket==='aujourdhui').length;
  const sansPiece = open.filter(o=>!o.has_justificatif).length;
  const cloturees = obligations.filter(o=>o.statut==='declare' || o.statut==='justificatif_depose').length;
  const total = obligations.length;
  const conf = total ? Math.round((cloturees/total)*100) : null;

  setText('kpiContribuables', k.contribuables_actifs != null ? k.contribuables_actifs : contribuables.filter(c=>c.statut==='active').length);
  setText('kpiDeclarationsEnAttente', k.obligations_en_attente != null ? k.obligations_en_attente : open.length);
  setText('kpiRetards', k.obligations_en_retard != null ? k.obligations_en_retard : retards);
  setText('kpiProches', k.obligations_proches != null ? (k.obligations_proches + (k.obligations_aujourdhui||0)) : proches);
  setText('kpiSansPiece', k.sans_justificatif != null ? k.sans_justificatif : sansPiece);
  setText('kpiDocuments', k.documents_ged != null ? k.documents_ged : documents.length);
  setText('kpiConformite', (k.taux_conformite != null ? k.taux_conformite : conf) != null ? ((k.taux_conformite != null ? k.taux_conformite : conf)+'%') : '—');
  setText('kpiCloturees', k.obligations_cloturees != null ? k.obligations_cloturees : cloturees);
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
    return `<article class="cal-card sev-${sev}">
      <div class="cal-card-top">
        <div class="title">${o.type_nom}</div>
        <span class="badge ${badgeClass(badge === 'justificatif_depose' ? 'declare' : badge)}">${statutLabel(badge)}</span>
      </div>
      <div class="cal-card-meta">
        <span><b>${o.contribuable_nom}</b></span>
        <span>${o.periode_label||o.periode} ${o.annee}</span>
        <span>${o.organisme||'—'}</span>
        <span>${joursTxt}</span>
        <span>${piece}</span>
      </div>
      <div class="cal-card-foot">
        <span class="mono">${montant}</span>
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
    [c.nomRaisonSociale,c.prenomSigle,c.niu,c.activitePrincipale,c.regime,c.centreRattachement,c.ville,c.quartier,c.lieuxDit]
      .some(value=>String(value||'').toLowerCase().includes(q)) &&
    String(c.niu||'').toLowerCase().includes(niu) &&
    (!regime || (regime === 'Autre' ? !standardRegimes.includes(c.regime) : c.regime===regime))
  );
  document.getElementById('contribCount').textContent = rows.length+' résultat(s) sur '+contribuables.length;
  document.getElementById('contribTbody').innerHTML = rows.length ? rows.map(c=>{
    const idx = contribuables.indexOf(c);
    return `
    <tr>
      <td class="name-cell">${d(c.nomRaisonSociale)}</td>
      <td>${d(c.prenomSigle)}</td>
      <td class="mono">${d(c.niu)}</td>
      <td>${d(c.activitePrincipale)}</td>
      <td>${d(c.regime)}</td>
      <td>${d(c.centreRattachement)}</td>
      <td>${d(c.ville)}</td>
      <td>${d(c.quartier)}</td>
      <td>${d(c.lieuxDit)}</td>
      <td class="print-hide">
        <div class="row-actions">
          <button class="mini-btn" title="Consulter" onclick="consultContribuable(${idx})"><svg><use href="#i-eye"/></svg></button>
          <button class="mini-btn" title="Modifier" onclick="editContribuable(${idx})"><svg><use href="#i-edit"/></svg></button>
          <button class="mini-btn" title="Supprimer" onclick="deleteContribuable(${idx})"><svg><use href="#i-trash"/></svg></button>
        </div>
      </td>
    </tr>`;
  }).join('') : `<tr><td colspan="10" class="empty">Aucun contribuable ne correspond à votre recherche. Cliquez sur « Ajouter un contribuable » pour commencer.</td></tr>`;
}
async function deleteContribuable(i){
  if(!await appConfirm('Supprimer ce contribuable du dossier ?')) return;
  try{
    await apiUsers(`/contribuables/${contribuables[i].id}`, 'DELETE');
    contribuables.splice(i,1);
    renderContribuables();
    renderKPIs();
    showAppToast('Contribuable supprimé avec succès.', 'success');
  }catch(e){ alert(e.message); }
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
  return ['Nom/Raison sociale','Prénom/Sigle','NIU','Activité principale','Régime',
    'Centre de rattachement','Ville','Quartier','Lieux-dit'];
}
function contribExportRows(){
  return contribuables.map(c=>[
    c.nomRaisonSociale||c.nom||'—', c.prenomSigle||'—', c.niu||'—', c.activitePrincipale||'—',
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
      <td><div class="cell-strong">${d.nom}</div><div class="cell-sub">${d.type}</div></td>
      <td>${d.contrib}</td>
      <td>${d.fournisseur}</td>
      <td class="mono">${d.montant?fmtFCFA(d.montant):'—'}</td>
      <td>${d.date}</td>
      <td>${d.dateModif || d.date}</td>
      <td><div class="row-actions">
        <button class="mini-btn" title="Aperçu" onclick="viewDocument(${idx})"><svg><use href="#i-eye"/></svg></button>
        <button class="mini-btn" title="Modifier" onclick="editDocument(${idx})"><svg><use href="#i-edit"/></svg></button>
        <button class="mini-btn" title="Archiver" onclick="archiveDocument(${idx})"><svg><use href="#i-archive"/></svg></button>
      </div></td>
    </tr>`;
  }).join('') : `<tr><td colspan="7" class="empty">Aucun document ne correspond à votre recherche.</td></tr>`;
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
  if(d.fileUrl && (d.fileMime||'').startsWith('image')){
    previewWrap.style.display=''; noFile.style.display='none';
    preview.innerHTML = `<img src="${d.fileUrl}" style="max-width:100%;border-radius:8px;border:1px solid var(--line);">`;
  } else if(d.fileUrl){
    previewWrap.style.display=''; noFile.style.display='none';
    preview.innerHTML = `<embed src="${d.fileUrl}" type="${d.fileMime||'application/pdf'}" style="width:100%;height:420px;border-radius:8px;border:1px solid var(--line);">`;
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

/* ================= RENDER: ARCHIVES ================= */
function renderArchives(){
  if(!document.getElementById('archiveTbody')) return;
  const q = (document.getElementById('archiveSearch').value||'').toLowerCase();
  const rows = archivedDocuments.filter(d=> d.nom.toLowerCase().includes(q)||d.contrib.toLowerCase().includes(q));
  document.getElementById('archiveCount').textContent = rows.length+' résultat(s) sur '+archivedDocuments.length;
  document.getElementById('archiveTbody').innerHTML = rows.length ? rows.map(d=>{
    const idx = archivedDocuments.indexOf(d);
    return `
    <tr>
      <td><div class="cell-strong">${d.nom}</div><div class="cell-sub">${d.type}</div></td>
      <td>${d.contrib}</td>
      <td>${d.fournisseur}</td>
      <td class="mono">${d.montant?fmtFCFA(d.montant):'—'}</td>
      <td>${d.archivedDate||'—'}</td>
      <td><div class="row-actions">
        <button class="mini-btn" title="Restaurer" onclick="restoreDocument(${idx})"><svg><use href="#i-restore"/></svg></button>
        <button class="mini-btn" title="Supprimer définitivement" onclick="deleteArchivedDocument(${idx})"><svg><use href="#i-trash"/></svg></button>
      </div></td>
    </tr>`;
  }).join('') : `<tr><td colspan="6" class="empty">Aucun document archivé.</td></tr>`;
}
async function restoreDocument(i){
  if(!await appConfirm('Restaurer ce document dans la liste des documents ?')) return;
  try{
    const data = await apiUsers(`/documents/${archivedDocuments[i].id}/restore`, 'PATCH');
    archivedDocuments.splice(i,1);
    documents.unshift(data.document);
    renderArchives();
    renderDocuments();
    renderKPIs();
    showAppToast('Document restauré avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
 
async function deleteArchivedDocument(i){
  if(!await appConfirm('Supprimer définitivement ce document ? Cette action est irréversible.')) return;
  try{
    await apiUsers(`/documents/${archivedDocuments[i].id}`, 'DELETE');
    archivedDocuments.splice(i,1);
    renderArchives();
    showAppToast('Document supprimé définitivement avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
const archiveSearchInput = document.getElementById('archiveSearch');
if(archiveSearchInput) archiveSearchInput.addEventListener('input', renderArchives);
function resetArchives(){
  const archiveSearch = document.getElementById('archiveSearch');
  if(archiveSearch) archiveSearch.value='';
  renderArchives();
}

/* ================= RENDER: OBLIGATIONS + MATRICE ================= */
function openObligationModal(){
  const selC = document.getElementById('f-obl-contrib');
  const selT = document.getElementById('f-obl-type');
  if(!selC || !selT){ alert('Formulaire obligation indisponible.'); return; }
  selC.innerHTML = contribuables.map(c=>`<option value="${c.id}">${c.nom}</option>`).join('') || '<option value="">—</option>';
  selT.innerHTML = trackedDocTypes.map(t=>`<option value="${t.id}">${t.nom}</option>`).join('') || '<option value="">—</option>';
  document.getElementById('f-obl-annee').value = new Date().getFullYear();
  document.getElementById('f-obl-periode').value = 'T1';
  document.getElementById('f-obl-deadline').value = '';
  document.getElementById('f-obl-org').value = '';
  document.getElementById('f-obl-montant').value = '';
  document.getElementById('f-obl-fichier').value = '';
  document.getElementById('f-obl-doc-nom').value = '';
  openModal('modalObligation');
}
async function submitObligation(){
  const contribId = document.getElementById('f-obl-contrib').value;
  const typeId = document.getElementById('f-obl-type').value;
  if(!contribId || !typeId){ alert('Contribuable et type obligatoires.'); return; }
  const fd = new FormData();
  fd.append('contribuable_id', contribId);
  fd.append('tracked_doc_type_id', typeId);
  fd.append('annee', document.getElementById('f-obl-annee').value);
  fd.append('periode', document.getElementById('f-obl-periode').value);
  const deadline = document.getElementById('f-obl-deadline').value;
  if(deadline) fd.append('date_limite', deadline);
  const org = document.getElementById('f-obl-org').value;
  if(org) fd.append('organisme', org);
  const montant = document.getElementById('f-obl-montant').value;
  if(montant !== '') fd.append('montant', montant);
  const docNom = document.getElementById('f-obl-doc-nom').value;
  if(docNom) fd.append('document_nom', docNom);
  const fileInput = document.getElementById('f-obl-fichier');
  if(fileInput && fileInput.files && fileInput.files[0]){
    fd.append('fichier', fileInput.files[0]);
  }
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
    tbody.innerHTML = `<tr><td colspan="9" class="empty">Aucune obligation. Cliquez sur « Nouvelle obligation » pour démarrer le suivi.</td></tr>`;
    renderObligationKpis(); renderComplianceList(); return;
  }
  if(!rows.length){
    tbody.innerHTML = `<tr><td colspan="9" class="empty">Aucun résultat pour ces filtres.</td></tr>`;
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
    return `<tr>
      <td class="sticky-col">
        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:3px;">
          <button type="button" class="btn btn-ghost" style="padding:5px 8px;font-size:11px;" onclick="verifyContribLink(${o.contribuable_id})"><svg><use href="#i-link"/></svg>Vérifier</button>
          <button type="button" class="mini-btn" title="Modifier le lien de vérification" aria-label="Modifier le lien de vérification de ${o.contribuable_nom}" onclick="editVerifLink(${o.contribuable_id})"><svg><use href="#i-edit"/></svg></button>
          <span class="cell-strong">${o.contribuable_nom}</span>
        </div>
        <div style="font-size:11px;color:var(--text-400);">${o.contribuable_niu||''}</div>
      </td>
      <td>${o.type_nom}</td>
      <td>${o.periode_label||o.periode} ${o.annee}</td>
      <td>${deadline}<div style="font-size:11px;color:var(--text-400);">${joursTxt}</div></td>
      <td class="mono">${montantTxt}</td>
      <td>${o.organisme||'—'}</td>
      <td><span class="badge ${badgeClass(badge)}">${statutLabel(badge)}</span></td>
      <td>${piece}</td>
      <td>
        <div class="row-actions">
          <button class="mini-btn" title="Joindre justificatif" onclick="openJustificatifModal(${o.id})"><svg><use href="#i-folder"/></svg></button>
          <button class="mini-btn" title="Renouveler la déclaration" onclick="renewObligation(${o.id})"><svg><use href="#i-refresh"/></svg></button>
          <button class="mini-btn" title="Supprimer" onclick="deleteObligation(${o.id})"><svg><use href="#i-x"/></svg></button>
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
  if(!await appConfirm('Supprimer cette obligation de suivi ?')) return;
  try{
    const data = await apiUsers(`/obligations/${id}`, 'DELETE');
    obligations = obligations.filter(o=>Number(o.id)!==Number(id));
    applySuiviKpis(data.kpis);
    syncMatrixFromObligations();
    refreshSuiviUI();
    showAppToast('Obligation supprimée avec succès.', 'success');
  }catch(e){ alert(e.message); }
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
    ${trackedDocTypes.map(t=>`<th>${t.nom}</th>`).join('')}
  </tr>`;

  if(!rows.length){
    document.getElementById('declTbody').innerHTML = `<tr><td colspan="${3+trackedDocTypes.length}" class="empty">Aucun contribuable.</td></tr>`;
    renderComplianceList();
    return;
  }

  document.getElementById('declTbody').innerHTML = rows.map(c=>{
    const orgVal = c.organisme || '';
    const orgSelect = `<select class="inline-select" onchange="updateContribOrganisme(${c.id}, this.value)">
      <option value="" ${!orgVal?'selected':''}>—</option>
      ${orgOptions.map(o=>`<option value="${o}" ${orgVal===o?'selected':(orgVal && !orgOptions.includes(orgVal) && o==='Autres'?'selected':'')}>${o}</option>`).join('')}
    </select>`;
    const cellsHtml = trackedDocTypes.map(t=>{
      const statut = computeCellStatut(c.id, t.id);
      const ui = statut==='justificatif_depose' ? 'declare' : statut;
      return `<td>
        <select class="inline-select statut-select statut-${ui}" onchange="updateCellStatut(${c.id}, ${t.id}, this.value)">
          <option value="aucun" ${statut==='aucun'?'selected':''}>Aucun</option>
          <option value="non_declare" ${statut==='non_declare'||statut==='penalite'?'selected':''}>À déclarer</option>
          <option value="declare" ${statut==='declare'||statut==='justificatif_depose'?'selected':''}>Déclaré</option>
        </select>
      </td>`;
    }).join('');
    const linked = hasTrackedDocLinked(c.id);
    const verifUrl = c.lien_verification || '';
    const verifCell = linked ? `
      <div class="row-actions" style="justify-content:flex-start;">
        <button class="mini-btn ${verifUrl?'mini-btn-active':''}" title="Ouvrir vérification" onclick="openVerifLink(${c.id})"><svg><use href="#i-link"/></svg></button>
        <button class="mini-btn" title="Éditer le lien" onclick="editVerifLink(${c.id})"><svg><use href="#i-edit"/></svg></button>
      </div>` : `<span style="font-size:11.5px;color:var(--text-400);">—</span>`;
    return `<tr>
      <td class="cell-strong sticky-col">${c.nom}</td>
      <td>${orgSelect}</td>
      <td>${verifCell}</td>
      ${cellsHtml}
    </tr>`;
  }).join('');

  renderComplianceList();
}

function hasTrackedDocLinked(contribId){
  return obligations.some(o=>Number(o.contribuable_id)===Number(contribId))
    || trackedDocTypes.some(t=>computeCellStatut(contribId, t.id)!=='aucun');
}
function suggestedVerifUrl(contribId){
  const c = findContrib(contribId) || {};
  if(c.organisme==='DGI') return 'https://www.impots.cm';
  if(c.organisme==='CNPS') return 'https://www.cnps.cm';
  return 'https://';
}
async function editVerifLink(contribId){
  if(!hasTrackedDocLinked(contribId)){
    alert("Créez d'abord une obligation pour ce contribuable.");
    return;
  }
  const c = findContrib(contribId);
  const current = c.lien_verification || suggestedVerifUrl(contribId);
  const url = await appPrompt(`Lien de vérification pour ${c.nom} (site DGI ou CNPS) :`, current);
  if(url === null) return;
  if(url.trim() && !isHttpVerificationUrl(url.trim())){
    alert('Saisissez une adresse commençant par http:// ou https://.');
    return;
  }
  try{
    const data = await apiUsers(`/contribuables/${contribId}/lien-verification`, 'PATCH',
      { lien_verification: url.trim() || null });
    c.lien_verification = data.contribuable.lien_verification;
    renderDeclarations();
    showAppToast('Lien de vérification enregistré avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
async function verifyContribLink(contribId){
  const c = findContrib(contribId);
  if(!c) return;
  if(!c.lien_verification){
    await editVerifLink(contribId);
    return;
  }
  openVerifLink(contribId);
}
function openVerifLink(contribId){
  const c = findContrib(contribId);
  const url = c && c.lien_verification;
  if(!url){ alert("Aucun lien de vérification enregistré."); return; }
  if(!isHttpVerificationUrl(url)){ alert('Le lien enregistré doit commencer par http:// ou https://.'); return; }
  window.open(url, '_blank', 'noopener');
}
function isHttpVerificationUrl(value){
  try{
    const parsed = new URL(value);
    return parsed.protocol === 'http:' || parsed.protocol === 'https:';
  }catch(e){ return false; }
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
  document.getElementById('f-tracked-periodicite').value = t ? (t.periodicite || 'libre') : 'trimestrielle';
  document.getElementById('f-tracked-organisme').value = t ? (t.organisme_defaut || '') : 'DGI';
  openModal('modalTrackedType');
}
async function submitTrackedType(){
  const nom = (document.getElementById('f-tracked-nom').value || '').trim();
  if(!nom){ alert('Le libellé est obligatoire.'); return; }
  const payload = {
    nom,
    periodicite: document.getElementById('f-tracked-periodicite').value || 'libre',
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
  if(!await appConfirm(`Retirer « ${type.nom} » des types d'obligations ?`)) return;
  try{
    await apiUsers(`/tracked-doc-types/${id}`, 'DELETE');
    trackedDocTypes = trackedDocTypes.filter(t=>Number(t.id)!==Number(id));
    obligations = obligations.filter(o=>Number(o.tracked_doc_type_id)!==Number(id));
    syncMatrixFromObligations();
    refreshSuiviUI();
    renderTrackedDocList();
    showAppToast('Type d\'obligation supprimé avec succès.', 'success');
  }catch(e){ alert(e.message); }
}
function renderTrackedDocList(){
  const el = document.getElementById('trackedDocList');
  if(!el) return;
  if(el.tagName === 'TBODY'){
    el.innerHTML = trackedDocTypes.length ? trackedDocTypes.map(t => `
      <tr>
        <td class="cell-strong">${t.nom}</td>
        <td>${periodiciteLabels[t.periodicite] || t.periodicite || 'Libre'}</td>
        <td>${t.organisme_defaut || '—'}</td>
        <td>
          <div class="row-actions">
            <button class="mini-btn" title="Modifier" onclick="openTrackedTypeModal(${t.id})"><svg><use href="#i-edit"/></svg></button>
            <button class="mini-btn" title="Supprimer" onclick="removeTrackedDocType(${t.id})"><svg><use href="#i-x"/></svg></button>
          </div>
        </td>
      </tr>`).join('') : `<tr><td colspan="4" class="empty">Aucun type. Lancez le seeder Cameroun ou ajoutez un type.</td></tr>`;
    return;
  }
  el.innerHTML = trackedDocTypes.length ? trackedDocTypes.map(t => `
    <span class="tag" style="padding:7px 10px;">
      ${t.nom}
      <button class="mini-btn" style="width:18px;height:18px;margin-left:2px;" title="Modifier" onclick="openTrackedTypeModal(${t.id})"><svg style="width:11px;height:11px"><use href="#i-edit"/></svg></button>
      <button class="mini-btn" style="width:18px;height:18px;margin-left:2px;" title="Retirer" onclick="removeTrackedDocType(${t.id})"><svg style="width:11px;height:11px"><use href="#i-x"/></svg></button>
    </span>
  `).join('') : `<span style="font-size:12px;color:var(--text-400);">Aucun type d'obligation configuré.</span>`;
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
      <span class="cell-strong" style="color:var(--red);">${p.contrib}</span>
      <span style="font-size:12px;color:var(--text-600);">n'est pas en règle :</span>
      <div style="display:flex;gap:6px;flex-wrap:wrap;">
        ${p.pending.map(e=>`<span class="badge ${badgeClass(e.statut)}">${e.nom} · ${statutLabel(e.statut)}</span>`).join('')}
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
    opts.headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify(body);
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
  document.getElementById('userTbody').innerHTML = rows.length ? rows.map(u=>`
    <tr>
      <td><div style="display:flex;align-items:center;gap:10px;">
        <div class="avatar" style="width:30px;height:30px;font-size:11px;">${initials(u.nom||'?')}</div>
        <span class="cell-strong">${u.nom||'—'}</span>
      </div></td>
      <td>${u.email||'—'}</td>
      <td>${u.role||'—'}</td>
      <td><span class="badge ${u.statut==='active'?'b-active':'b-inactive'}">${u.statut==='active'?'Actif':'Suspendu'}</span></td>
      <td><div class="row-actions">
        <button class="mini-btn" title="Modifier" onclick="editUser(${u.id})"><svg><use href="#i-edit"/></svg></button>
        <button class="mini-btn" title="${u.statut==='active'?'Suspendre':'Réactiver'}" onclick="toggleUserStatut(${u.id})"><svg><use href="#i-alert"/></svg></button>
        <button class="mini-btn" title="Supprimer" onclick="deleteUser(${u.id})"><svg><use href="#i-trash"/></svg></button>
      </div></td>
    </tr>`).join('') : `<tr><td colspan="5" class="empty">Aucun compte utilisateur.</td></tr>`;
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
  if(!await appConfirm(`Supprimer définitivement le compte de ${u.nom} ?`)) return;
  try{
    await apiUsers(`/users/${id}`, 'DELETE');
    users = users.filter(x=>Number(x.id)!==Number(id));
    renderUsers();
    showAppToast('Compte utilisateur supprimé avec succès.', 'success');
  }catch(e){ alert(e.message); }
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
  setContribFormDisabled(false);
  document.getElementById('modalContribuableTitle').textContent = 'Ajouter un contribuable';
  document.getElementById('modalContribuableSaveBtn').textContent = 'Enregistrer';
  openModal('modalContribuable');
}
function editContribuable(i){
  editContribIndex = i;
  fillContribForm(contribuables[i]);
  setContribFormDisabled(false);
  document.getElementById('modalContribuableTitle').textContent = 'Modifier le contribuable';
  document.getElementById('modalContribuableSaveBtn').textContent = 'Enregistrer les modifications';
  openModal('modalContribuable');
}
function consultContribuable(i){
  editContribIndex = null;
  fillContribForm(contribuables[i]);
  setContribFormDisabled(true);
  document.getElementById('modalContribuableTitle').textContent = 'Fiche du contribuable';
  openModal('modalContribuable');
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
  fileInput.multiple = true;
  fileInput.required = true;
  document.getElementById('modalDocumentTitle').textContent = 'Ajouter un document';
  document.getElementById('modalDocumentSaveBtn').textContent = 'Enregistrer';
  document.getElementById('doc-multi-hint').style.display = 'block';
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
  fileInput.multiple = false;
  fileInput.required = false;
  document.getElementById('modalDocumentTitle').textContent = 'Modifier le document';
  document.getElementById('modalDocumentSaveBtn').textContent = 'Enregistrer les modifications';
  document.getElementById('doc-multi-hint').style.display = 'none';
  document.getElementById('doc-file-hint').style.display = 'block';
}

/* ---- Comptes utilisateurs : ajout / modification ---- */
function openAddUser(){
  editUserId = null;
  document.getElementById('f-user-nom').value='';
  document.getElementById('f-user-prenom').value='';
  document.getElementById('f-user-email').value='';
  document.getElementById('f-user-role').value = 'Comptable';
  document.getElementById('f-user-statut').value = 'Actif';
  document.getElementById('f-user-pass').value='';
  document.getElementById('f-user-pass').placeholder='••••••••';
  document.getElementById('f-user-pass').required = true;
  document.getElementById('modalUserTitle').textContent = 'Créer un compte utilisateur';
  document.getElementById('modalUserSaveBtn').textContent = 'Créer le compte';
  openModal('modalUser');
}
function editUser(id){
  const u = users.find(x=>Number(x.id)===Number(id));
  if(!u) return;
  editUserId = u.id;
  openModal('modalUser');
  const parts = String(u.nom||'').trim().split(/\s+/);
  document.getElementById('f-user-prenom').value = parts.shift() || '';
  document.getElementById('f-user-nom').value = parts.join(' ');
  document.getElementById('f-user-email').value = u.email;
  const roleSel = document.getElementById('f-user-role');
  const knownRoles = Array.from(roleSel.options).map(o=>o.value);
  roleSel.value = knownRoles.includes(u.role) ? u.role : 'Comptable';
  document.getElementById('f-user-statut').value = u.statut==='active' ? 'Actif' : 'Suspendu';
  document.getElementById('f-user-pass').value='';
  document.getElementById('f-user-pass').placeholder='Laisser vide pour ne pas changer';
  document.getElementById('f-user-pass').required = false;
  document.getElementById('modalUserTitle').textContent = 'Modifier le compte';
  document.getElementById('modalUserSaveBtn').textContent = 'Enregistrer les modifications';
}

function openModal(id){
  if(id==='modalDocument'){
    const sel = document.getElementById('f-doc-contrib');
    sel.innerHTML = contribuables.length
      ? contribuables.map(c=>`<option value="${c.id}">${c.nom}</option>`).join('')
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
    prenomSigle: d.prenom_sigle, niu: d.niu, activitePrincipale: d.activite_principale,
    regime: d.regime, centreRattachement: d.centre_rattachement, ville: d.ville,
    quartier: d.quartier, lieuxDit: d.lieux_dit, cat: d.cat, statut: d.statut || 'active', pass: d.pass,
    montant: d.montant, t1: d.t1, t2: d.t2, t3: d.t3, t4: d.t4, tdl: d.tdl,
    impots: d.impots, loyer: d.loyer, bail: d.bail, precompte: d.precompte, timbre: d.timbre,
    fraisPaiement: d.frais_paiement, fsPaye: d.fs_paye, fsNonPaye: d.fs_non_paye,
    aiIgs: d.ai_igs, aiBail: d.ai_bail, aiPrecompte: d.ai_precompte,
    qIgs: d.q_igs, qBail: d.q_bail, qPrecompte: d.q_precompte,
    acfIgs: d.acf_igs, acfBail: d.acf_bail, acfPrecompte: d.acf_precompte,
    lieu: d.lieu, tel: d.tel,
    organisme: d.organisme || null,
    lien_verification: d.lien_verification || null,
  };
}
async function submitContribuable(){
  const nom = fv('f-contrib-nom').trim();
  if(!nom){ alert('Le nom du contribuable est obligatoire.'); return; }
  const record = {
    nom_raison_sociale: nom, nom, prenom_sigle: fv('f-contrib-prenom'), niu: fv('f-contrib-niu'),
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
  const nom = document.getElementById('f-doc-nom').value.trim();
  const fileInput = document.getElementById('f-doc-file');
  const files = Array.from(fileInput.files || []);
  const isEdit = editDocIndex !== null;
  if(isEdit && !nom){ alert('Le nom du document est obligatoire.'); return; }
  if(!isEdit && !files.length){
    showAppToast('Veuillez sélectionner un fichier pour ce document.', 'error');
    return;
  }
  if(!isEdit && files.length === 1 && !nom){
    alert('Le nom du document est obligatoire.');
    return;
  }
  const filesToUpload = isEdit ? files.slice(0, 1) : files;
  const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
  for(const file of filesToUpload){
    const extension = file.name.split('.').pop().toLowerCase();
    if(!allowedExtensions.includes(extension)){
      alert(`« ${file.name} » n’est pas un PDF, PNG, JPG ou JPEG.`);
      return;
    }
    if(file.size > 10 * 1024 * 1024){
      alert(`« ${file.name} » dépasse la limite de 10 Mo.`);
      return;
    }
  }

  const saveButton = document.getElementById('modalDocumentSaveBtn');
  const originalButtonText = saveButton.textContent;
  saveButton.disabled = true;
  let savedDocuments = 0;
  try{
    for(let index = 0; index < filesToUpload.length; index++){
      const file = filesToUpload[index];
      const fileName = file.name.replace(/\.[^.]+$/, '').trim() || file.name;
      const documentName = isEdit || filesToUpload.length === 1 ? nom : fileName;
      const fd = new FormData();
      fd.append('nom', documentName);
      fd.append('type', getSelectValue('f-doc-type'));
      fd.append('fournisseur', document.getElementById('f-doc-fournisseur').value || '');
      fd.append('montant', Number(document.getElementById('f-doc-montant').value) || 0);
      fd.append('contribuable_id', document.getElementById('f-doc-contrib').value || '');
      fd.append('fichier', file);
      if(isEdit) fd.append('_method', 'PUT');

      saveButton.textContent = filesToUpload.length > 1
        ? `Import ${index + 1}/${filesToUpload.length}…`
        : originalButtonText;
      const url = isEdit ? `/documents/${documents[editDocIndex].id}` : '/documents';
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: fd,
      });
      const data = await res.json().catch(()=>({}));
      if(!res.ok){
        throw new Error(apiErrorMessage(res, data));
      }

      if(isEdit){ documents[editDocIndex] = data.document; }
      else { documents.unshift(data.document); }
      autoLinkTrackedDoc(data.document);
      savedDocuments++;
    }

    closeModal('modalDocument');
    resetDocuments();
    renderKPIs();
    renderDeclarations();
    renderTimeline();
    renderCalendar();
    refreshNotifications();
    if(!isEdit && savedDocuments){
      const firstRow = document.querySelector('#docTbody tr');
      if(firstRow) firstRow.classList.add('row-new');
    }
    editDocIndex = null;
    document.getElementById('f-doc-nom').value='';
    document.getElementById('f-doc-fournisseur').value='';
    document.getElementById('f-doc-montant').value='';
    fileInput.value='';
    fileInput.multiple = true;
    document.getElementById('doc-file-hint').style.display='none';
    document.getElementById('doc-multi-hint').style.display='block';
    showAppToast(isEdit ? 'Document modifié avec succès.' : `${savedDocuments} fichier(s) importé(s) avec succès.`, 'success');
  }catch(e){
    if(savedDocuments){
      closeModal('modalDocument');
      resetDocuments();
      renderKPIs();
      renderDeclarations();
      renderTimeline();
      renderCalendar();
      refreshNotifications();
      showAppToast(`${savedDocuments} fichier(s) importé(s). Arrêt sur erreur : ${e.message}`, 'error');
    }else{
      alert(e.message);
    }
  }finally{
    saveButton.disabled = false;
    saveButton.textContent = originalButtonText;
  }
}
async function submitUser(){
  const nom = document.getElementById('f-user-nom').value.trim();
  const prenom = document.getElementById('f-user-prenom').value.trim();
  const email = document.getElementById('f-user-email').value.trim();
  const password = document.getElementById('f-user-pass').value;
  const isEdit = editUserId !== null;
  if(!nom || !prenom || !email){ alert('Nom, prénom et email sont obligatoires.'); return; }
  if(editUserId === null && !password){ alert('Le mot de passe est obligatoire pour créer un compte.'); return; }

  const payload = {
    nom, prenom, email,
    role: document.getElementById('f-user-role').value,
    statut: document.getElementById('f-user-statut').value==='Actif'?'active':'inactive',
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
    showAppToast(isEdit ? 'Compte utilisateur modifié avec succès.' : 'Compte utilisateur créé avec succès.', 'success');
  }catch(e){ alert(e.message); }
}



</script>

@stack('scripts')
</body>
</html>