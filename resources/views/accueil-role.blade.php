@php
    $currentUser = auth()->user();
    $roleLabels = [
        'admin' => 'Administrateur',
        'comptable' => 'Comptable',
        'responsable_fiscal' => 'Responsable fiscal',
        'contribuable' => 'Contribuable',
    ];
    $roleLabel = $roleLabels[$currentUser->role] ?? $currentUser->role;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isContribuable ? 'Mon espace' : 'Applications' }} — FiscalTrack</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fiscaltrack-logo.png') }}">
    <style>
        :root {
            --navy: #223967;
            --navy-soft: #344c7e;
            --blue: #526fb0;
            --blue-light: #7088c8;
            --purple: #74639c;
            --rose: #d7a0bd;
            --ink: #24324b;
            --muted: #748097;
            --line: #dfe3ec;
            --canvas: #f5f5fa;
            --surface: #fff;
            --sidebar: #f7f8fa;
            --active: #d8eaf7;
        }
        body.dark {
            --ink: #edf0f8;
            --muted: #b4bfd6;
            --line: #36415a;
            --canvas: #171c2b;
            --surface: #222a3e;
            --sidebar: #20283a;
            --active: #303d59;
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--canvas);
            font-family: "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input { font: inherit; }
        a { color: inherit; }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            display: flex;
            min-height: 54px;
            align-items: center;
            gap: 12px;
            padding: 7px 20px;
            color: #fff;
            background: var(--purple);
            box-shadow: 0 1px 3px rgba(32, 38, 59, .14);
        }

        .topbar-brand, .topbar-tools, .topbar-user { display: flex; align-items: center; }
        .topbar-brand { gap: 10px; min-width: 0; }
        .menu-toggle, .header-icon {
            display: inline-flex;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, .92);
            background: transparent;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }
        .menu-toggle:hover, .header-icon:hover { background: rgba(255, 255, 255, .13); }
        .menu-toggle svg, .header-icon svg { width: 18px; height: 18px; }
        .menu-icon, .menu-icon::before, .menu-icon::after {
            position: relative;
            display: block;
            width: 16px;
            height: 2px;
            background: currentColor;
            border-radius: 2px;
            transition: transform .18s ease, background .18s ease;
        }
        .menu-icon::before, .menu-icon::after { position: absolute; left: 0; content: ""; }
        .menu-icon::before { top: -5px; }
        .menu-icon::after { top: 5px; }
        .menu-toggle[aria-expanded="true"] .menu-icon { background: transparent; }
        .menu-toggle[aria-expanded="true"] .menu-icon::before { top: 0; transform: rotate(45deg); }
        .menu-toggle[aria-expanded="true"] .menu-icon::after { top: 0; transform: rotate(-45deg); }
        .topbar-tools { gap: 8px; margin-left: auto; }

        .brand-logo {
            display: grid;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            place-items: center;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(255, 255, 255, .75);
            border-radius: 8px;
        }

        .brand-logo img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .brand-name { font-size: 13px; font-weight: 700; letter-spacing: .01em; white-space: nowrap; }
        .topbar-separator { height: 22px; border-left: 1px solid rgba(255, 255, 255, .3); }
        .topbar-context { color: rgba(255, 255, 255, .88); font-size: 11.5px; white-space: nowrap; }
        .locale-pill { padding: 7px 9px; color: #fff; border: 1px solid rgba(255,255,255,.35); border-radius: 4px; font-size: 11px; font-weight: 650; }
        .topbar-user { gap: 9px; min-width: 0; }
        .user-summary { display: flex; min-width: 0; flex-direction: column; gap: 2px; }
        .user-summary strong { max-width: 240px; overflow: hidden; font-size: 12px; text-overflow: ellipsis; white-space: nowrap; }
        .user-summary span { color: rgba(255, 255, 255, .75); font-size: 10.5px; }
        .topbar-avatar, .sidebar-avatar { display: grid; flex: 0 0 32px; width: 32px; height: 32px; place-items: center; color: #fff; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.32); border-radius: 5px; font-size: 11px; font-weight: 700; }
        .sidebar-avatar { color: #fff; background: var(--blue); border: 0; }
        :focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

        .toolbar {
            position: sticky;
            top: 54px;
            z-index: 25;
            display: grid;
            grid-template-columns: minmax(180px, 1fr) minmax(250px, 440px) minmax(180px, 1fr);
            align-items: center;
            gap: 18px;
            min-height: 58px;
            padding: 9px 22px;
            background: var(--surface);
            border-bottom: 1px solid var(--line);
        }

        .toolbar h1 { margin: 0; color: var(--navy); font-size: 16px; font-weight: 700; }
        .toolbar-title small { display: block; margin-top: 2px; color: var(--muted); font-size: 10.5px; }
        .application-search {
            display: flex;
            height: 38px;
            align-items: center;
            gap: 9px;
            padding: 0 12px;
            background: var(--surface);
            border: 1px solid #d6d3e2;
            border-radius: 22px;
            box-shadow: 0 1px 3px rgba(27,35,56,.06);
        }
        .application-search svg { width: 16px; height: 16px; flex: none; color: var(--purple); }
        .application-search input {
            width: 100%;
            min-width: 0;
            height: 100%;
            color: var(--ink);
            background: transparent;
            border: 0;
            outline: 0;
            font-size: 13px;
        }
        .application-search input::placeholder { color: #99a2b3; }
        .application-count { justify-self: end; color: var(--muted); font-size: 12px; text-align: right; }

        .workspace {
            display: grid;
            min-height: calc(100vh - 112px);
            grid-template-columns: 248px minmax(0, 1fr);
            transition: grid-template-columns .22s ease;
        }

        .category-sidebar {
            position: sticky;
            top: 112px;
            display: flex;
            height: calc(100vh - 112px);
            min-height: 0;
            flex-direction: column;
            background: var(--sidebar);
            border-right: 1px solid var(--line);
            z-index: 12;
        }
        .sidebar-scroll { flex: 1; min-height: 0; overflow-y: auto; padding: 16px 12px; }
        .category-heading, .sidebar-label {
            margin: 15px 9px 7px;
            color: #5d6880;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .045em;
            text-transform: uppercase;
        }
        .category-heading:first-child, .sidebar-label:first-child { margin-top: 0; }
        .module-nav { display: grid; gap: 2px; }
        .module-link {
            display: flex;
            min-height: 37px;
            align-items: center;
            gap: 10px;
            padding: 7px 10px;
            color: #34425b;
            border-radius: 4px;
            font-size: 12.5px;
            text-decoration: none;
        }
        .module-link svg { width: 16px; height: 16px; flex: none; color: #65728a; }
        .module-link:hover { background: #edf0f5; }
        .module-link[aria-current="page"] { color: var(--navy); background: var(--active); font-weight: 650; }
        .module-link[aria-current="page"] svg { color: var(--navy); }
        body.dark .module-link { color: var(--ink); }
        body.dark .module-link svg { color: var(--muted); }
        body.dark .module-link:hover, body.dark .category-button:hover { background: #2a3449; }
        body.dark .module-link[aria-current="page"] { color: var(--ink); }
        body.dark .module-link[aria-current="page"] svg { color: var(--ink); }
        .sidebar-categories { margin-top: 14px; padding-top: 11px; border-top: 1px solid var(--line); }
        .category-list { display: grid; gap: 2px; }
        .category-button {
            display: flex;
            width: 100%;
            min-height: 36px;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 10px;
            color: #34425b;
            background: transparent;
            border: 0;
            border-radius: 4px;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
        }
        .category-button:hover { background: #edf0f5; }
        .category-button[aria-pressed="true"] { color: var(--navy); background: var(--active); font-weight: 650; }
        .category-count { color: #6e7c91; font-size: 11px; }
        .sidebar-foot { flex: none; padding: 11px 12px 12px; background: var(--sidebar); border-top: 1px solid var(--line); }
        .sidebar-account { display: flex; min-width: 0; align-items: center; gap: 9px; margin-bottom: 9px; text-decoration: none; }
        .sidebar-account:hover .sidebar-user-copy strong { color: var(--blue); }
        .sidebar-user-copy { display: flex; min-width: 0; flex-direction: column; gap: 2px; }
        .sidebar-user-copy strong, .sidebar-user-copy span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .sidebar-user-copy strong { color: var(--ink); font-size: 11.5px; }
        .sidebar-user-copy span { color: var(--muted); font-size: 10px; }
        .sidebar-logout { display: flex; width: 100%; min-height: 34px; align-items: center; gap: 8px; padding: 5px 8px; color: #68758a; background: transparent; border: 0; border-radius: 4px; font-size: 11.5px; text-align: left; cursor: pointer; }
        .sidebar-logout:hover { color: var(--navy); background: #edf0f5; }
        .sidebar-logout svg { width: 15px; height: 15px; flex: none; }
        .sidebar-backdrop { display: none; }
        @media (min-width:721px) {
            .workspace.is-collapsed { grid-template-columns: 0 minmax(0,1fr); }
            .workspace.is-collapsed .category-sidebar { visibility: hidden; padding: 0; border: 0; pointer-events: none; }
        }

        .catalog-main { min-width: 0; padding: 24px clamp(18px, 3vw, 36px) 36px; }
        .catalog-heading { margin: 0 0 16px; color: #596780; font-size: 12px; font-weight: 600; }
        .application-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 16px;
        }
        .application-card {
            display: grid;
            min-height: 104px;
            grid-template-columns: 48px minmax(0, 1fr) auto;
            align-items: start;
            gap: 14px;
            padding: 14px;
            background: var(--surface);
            border: 1px solid #d9dee7;
            transition: border-color .16s ease, box-shadow .16s ease;
        }
        .application-card:hover { border-color: #b6bfd1; box-shadow: 0 3px 10px rgba(34, 57, 103, .07); }
        .application-card[hidden] { display: none; }
        .application-icon {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            color: var(--purple);
            background: #f0eef6;
            border-radius: 7px;
        }
        .application-icon svg { width: 23px; height: 23px; }
        .application-copy { min-width: 0; }
        .application-copy h2 { margin: 0 0 3px; color: #202b3e; font-size: 15px; font-weight: 700; }
        .application-copy p { margin: 0; color: #7a8497; font-size: 12px; line-height: 1.45; }
        .application-actions { display: flex; align-items: flex-start; gap: 7px; padding-top: 1px; }
        .open-link {
            display: inline-flex;
            min-height: 32px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0 11px;
            color: #fff;
            background: var(--purple);
            border: 1px solid var(--purple);
            border-radius: 3px;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            white-space: nowrap;
        }
        .open-link:hover { background: #625286; border-color: #625286; }
        .open-link svg { width: 13px; height: 13px; }
        .empty-state {
            margin-top: 14px;
            padding: 28px 20px;
            color: var(--muted);
            background: #fff;
            border: 1px dashed #cbd2df;
            font-size: 13px;
            text-align: center;
        }
        .empty-state[hidden] { display: none; }
        .guide-link { display: inline-block; margin-top: 19px; color: var(--blue); font-size: 13px; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
        :focus-visible { outline: 2px solid var(--blue-light); outline-offset: 2px; }
        body.dark .toolbar { background: var(--surface); }
        body.dark .category-sidebar, body.dark .sidebar-foot { background: var(--sidebar); }
        body.dark .toolbar h1, body.dark .application-copy h2, body.dark .category-button,
        body.dark .category-button[aria-pressed="true"], body.dark .module-link[aria-current="page"] { color: var(--ink); }
        body.dark .category-button { color: var(--ink); }
        body.dark .category-count, body.dark .category-heading, body.dark .sidebar-label,
        body.dark .catalog-heading, body.dark .application-copy p { color: var(--muted); }
        body.dark .application-card, body.dark .empty-state { background: var(--surface); border-color: var(--line); }
        body.dark .application-icon { background: #303b54; }
        body.dark .sidebar-logout { color: var(--muted); }

        @media (max-width: 1000px) {
            .toolbar { grid-template-columns: minmax(150px, 1fr) minmax(220px, 420px); }
            .application-count { display: none; }
            .application-card { grid-template-columns: 44px minmax(0, 1fr); }
            .application-actions { grid-column: 2; }
            .workspace { grid-template-columns: 230px minmax(0, 1fr); }
        }
        @media (max-width: 720px) {
            .topbar { padding: 7px 14px; }
            .toolbar { grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 8px; min-height: 56px; padding: 8px 14px; }
            .toolbar-title h1 { font-size: 14px; }
            .toolbar-title small { display: none; }
            .application-search { max-width: none; }
            .workspace { grid-template-columns: minmax(0,1fr); min-height: calc(100vh - 110px); }
            .category-sidebar {
                position: fixed;
                top: 110px;
                bottom: 0;
                left: 0;
                z-index: 28;
                width: min(280px, 86vw);
                height: auto;
                transform: translateX(-105%);
                visibility: hidden;
                box-shadow: 0 12px 28px rgba(27,35,56,.18);
                transition: transform .22s ease, visibility .22s ease;
            }
            .category-sidebar.open { transform: translateX(0); visibility: visible; }
            .sidebar-backdrop { position: fixed; inset: 110px 0 0; z-index: 27; background: rgba(18,27,44,.34); }
            .sidebar-backdrop:not([hidden]) { display: block; }
            .workspace.is-collapsed { grid-template-columns: minmax(0,1fr); }
            .catalog-main { padding: 18px 14px 28px; }
        }
        @media (max-width: 520px) {
            .topbar { gap: 7px; padding: 7px 9px; }
            .topbar-context, .topbar-separator { display: none; }
            .topbar-tools { gap: 3px; }
            .locale-pill, #fullscreenToggle, .user-summary { display: none; }
            .topbar-avatar { width: 30px; height: 30px; flex-basis: 30px; }
            .toolbar { grid-template-columns: minmax(0,.8fr) minmax(0,1.2fr); gap: 6px; padding-right: 9px; padding-left: 9px; }
            .toolbar h1 { font-size: 13px; }
            .application-search { gap: 5px; padding: 0 8px; }
            .application-search input { font-size: 11.5px; }
            .application-grid { grid-template-columns: 1fr; gap: 10px; }
            .application-card { grid-template-columns: 42px minmax(0, 1fr); gap: 11px; padding: 12px; }
            .application-icon { width: 40px; height: 40px; }
            .application-actions { grid-column: 2; }
            .open-link { min-height: 36px; }
            .catalog-main { padding: 15px 10px 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
        .app-loading-bar { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 500; pointer-events: none; opacity: 0; overflow: hidden; background: rgba(116,99,156,.2); transition: opacity .15s ease; }
        .app-loading-bar.active { opacity: 1; }
        .app-loading-bar > span { display: block; height: 100%; width: 42%; background: linear-gradient(90deg,#7088c8,#d7a0bd,#526fb0); animation: appLoadingSlide 1.05s ease-in-out infinite; }
        .app-loading-badge { position: fixed; bottom: 20px; left: 50%; transform: translate(-50%, 12px); z-index: 500; display: inline-flex; align-items: center; gap: 9px; padding: 9px 15px; border-radius: 999px; background: var(--navy); color: #fff; font-size: 12.5px; font-weight: 600; box-shadow: 0 12px 26px rgba(34,57,103,.25); opacity: 0; pointer-events: none; transition: opacity .15s ease, transform .15s ease; }
        .app-loading-badge.active { opacity: 1; transform: translate(-50%, 0); }
        .app-loading-spinner { width: 14px; height: 14px; border: 2px solid rgba(255,255,255,.32); border-top-color: #fff; border-radius: 50%; animation: appSpin .65s linear infinite; flex: none; }
        .is-loading { opacity: .82; cursor: wait !important; }
        .open-link.is-loading::before { content: ''; display: inline-block; width: 12px; height: 12px; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: appSpin .65s linear infinite; margin-right: 6px; vertical-align: -2px; }
        @keyframes appSpin { to { transform: rotate(360deg); } }
        @keyframes appLoadingSlide { 0% { transform: translateX(-110%); } 100% { transform: translateX(260%); } }
    </style>
</head>
<body>
    <div class="app-loading-bar" id="appLoadingBar" aria-hidden="true"><span></span></div>
    <div class="app-loading-badge" id="appLoadingBadge" role="status" aria-live="polite" aria-atomic="true">
        <span class="app-loading-spinner" aria-hidden="true"></span>
        <span id="appLoadingBadgeText">Chargement en cours…</span>
    </div>
    <header class="topbar">
        <div class="topbar-brand">
            <button class="menu-toggle" id="appMenuToggle" type="button" aria-controls="appSidebar" aria-expanded="true" aria-label="Fermer le menu" title="Fermer le menu">
                <span class="menu-icon" aria-hidden="true"></span>
            </button>
            <a class="brand-logo" href="{{ route('accueil') }}" aria-label="Accueil FiscalTrack">
                <img src="{{ asset('images/fiscaltrack-logo.png') }}" alt="">
            </a>
            <span class="brand-name">FiscalTrack</span>
            <span class="topbar-separator" aria-hidden="true"></span>
            <span class="topbar-context">{{ $isContribuable ? 'Espace contribuable' : 'Applications' }}</span>
        </div>
        <div class="topbar-tools">
            <button class="header-icon" id="themeToggle" type="button" aria-label="Activer le mode sombre" title="Activer le mode sombre">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
            </button>
            <span class="locale-pill" aria-label="Langue : français">FR</span>
            <button class="header-icon" id="fullscreenToggle" type="button" aria-label="Activer le plein écran" title="Activer le plein écran">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
            </button>
            @unless($isContribuable)
                <a class="header-icon" href="{{ route('notifications.index') }}" aria-label="Notifications" title="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10 21h4"/></svg>
                </a>
            @endunless
            <div class="topbar-user">
                <span class="topbar-avatar" aria-hidden="true">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</span>
            <span class="user-summary">
                <strong>{{ $currentUser->name }}</strong>
                <span>{{ $roleLabel }}</span>
            </span>
            </div>
        </div>
    </header>

    <section class="toolbar" aria-labelledby="page-title">
        <div class="toolbar-title">
            <h1 id="page-title">{{ $isContribuable ? 'Mon espace' : 'Applications' }}</h1>
            <small>FiscalTrack / {{ $isContribuable ? 'Espace contribuable' : 'Accueil' }}</small>
        </div>
        <label class="application-search" role="search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <span class="sr-only">Rechercher une application</span>
            <input id="applicationSearch" type="search" placeholder="Rechercher une application…" autocomplete="off">
        </label>
        <div class="application-count" id="applicationCount" role="status" aria-live="polite"></div>
    </section>

    <div class="workspace" id="appWorkspace">
        <aside class="category-sidebar" id="appSidebar" aria-label="Menu principal">
            <div class="sidebar-scroll">
            @if($isContribuable)
                <nav class="module-nav" aria-label="Navigation contribuable">
                    <p class="sidebar-label">Mon espace</p>
                    <a class="module-link" href="{{ route('contribuable.portal') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Mon espace contribuable</span>
                    </a>
                    <a class="module-link" href="{{ route('contribuable.portal') }}#guide-messagerie">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.1 1.9c-1.1.9-1.7 1.3-1.7 2.6M12 17h.01"/></svg>
                        <span>Aide et accès</span>
                    </a>
                </nav>
                <div class="sidebar-categories">
                    <p class="category-heading">Services</p>
                    <div class="category-list" role="group" aria-label="Filtrer les applications">
                        <button class="category-button" type="button" data-filter="all" aria-pressed="true">
                            <span>Tous les services</span><span class="category-count" data-filter-count="all"></span>
                        </button>
                        <button class="category-button" type="button" data-filter="suivi" aria-pressed="false">
                            <span>Suivi et assistance</span><span class="category-count" data-filter-count="suivi"></span>
                        </button>
                    </div>
                </div>
            @else
                <nav class="module-nav" aria-label="Navigation des applications">
                    <p class="sidebar-label">Général</p>
                    <a class="module-link" href="{{ route('accueil') }}" aria-current="page">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Applications</span>
                    </a>
                    <a class="module-link" href="{{ route('dashboard') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/></svg>
                        <span>Tableau de bord</span>
                    </a>
                    <p class="sidebar-label">Gestion</p>
                    @if(in_array($currentUser->role, ['admin', 'comptable'], true))
                        <a class="module-link" href="{{ route('contribuables.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                            <span>Contribuables</span>
                        </a>
                        <a class="module-link" href="{{ route('documents.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            <span>Documents (GED)</span>
                        </a>
                        <a class="module-link" href="{{ route('archives.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/></svg>
                            <span>Archives</span>
                        </a>
                    @endif
                    <a class="module-link" href="{{ route('declarations.index') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>
                        <span>Déclarations</span>
                    </a>
                    <a class="module-link" href="{{ route('declarations.types') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        <span>Types d’obligations</span>
                    </a>
                    <p class="sidebar-label">Suivi</p>
                    <a class="module-link" href="{{ route('notifications.index') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10 21h4"/></svg>
                        <span>Notifications</span>
                    </a>
                    @if($currentUser->role === 'admin')
                        <a class="module-link" href="{{ route('comptes.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
                            <span>Comptes utilisateurs</span>
                        </a>
                    @endif
                </nav>
                <div class="sidebar-categories">
                    <p class="category-heading">Catégories</p>
                    <div class="category-list" role="group" aria-label="Catégories d’applications">
                        <button class="category-button" type="button" data-filter="all" aria-pressed="true">
                            <span>Toutes les applications</span><span class="category-count" data-filter-count="all"></span>
                        </button>
                        <button class="category-button" type="button" data-filter="pilotage" aria-pressed="false">
                            <span>Pilotage</span><span class="category-count" data-filter-count="pilotage"></span>
                        </button>
                        <button class="category-button" type="button" data-filter="dossiers" aria-pressed="false">
                            <span>Dossiers</span><span class="category-count" data-filter-count="dossiers"></span>
                        </button>
                        <button class="category-button" type="button" data-filter="administration" aria-pressed="false">
                            <span>Administration</span><span class="category-count" data-filter-count="administration"></span>
                        </button>
                    </div>
                </div>
            @endif
            </div>
            <div class="sidebar-foot">
                @if(!$isContribuable)
                    <a class="sidebar-account" href="{{ route('profile.index') }}" aria-label="Ouvrir mon profil">
                @else
                    <div class="sidebar-account">
                @endif
                    <span class="sidebar-avatar" aria-hidden="true">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</span>
                    <span class="sidebar-user-copy"><strong>{{ $currentUser->name }}</strong><span>{{ $roleLabel }}</span></span>
                @if(!$isContribuable)
                    </a>
                @else
                    </div>
                @endif
                <form method="POST" action="{{ route('logout') }}" data-logout-confirm>
                    @csrf
                    <button class="sidebar-logout" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>
        <main class="catalog-main">
            <p class="catalog-heading">{{ $isContribuable ? 'Retrouvez rapidement votre espace et les ressources utiles.' : 'Accédez directement aux outils de votre espace de travail.' }}</p>
            <div class="application-grid" id="applicationGrid">
                @if($isContribuable)
                    <article class="application-card" data-app-card data-category="suivi" data-search="alertes échéances documents justificatifs contribuable">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10 21h4"/></svg>
                        </div>
                        <div class="application-copy">
                            <h2>Alertes et documents</h2>
                            <p>Consultez vos échéances et téléchargez les justificatifs déposés.</p>
                        </div>
                        <div class="application-actions">
                            <a class="open-link" href="{{ $destination }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                        </div>
                    </article>
                    <article class="application-card" data-app-card data-category="suivi" data-search="aide assistance courriel email mot de passe">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.1 1.9c-1.1.9-1.7 1.3-1.7 2.6M12 17h.01"/></svg>
                        </div>
                        <div class="application-copy">
                            <h2>Aide et accès</h2>
                            <p>Retrouvez les conseils pour lire vos e-mails et accéder à votre espace.</p>
                        </div>
                        <div class="application-actions">
                            <a class="open-link" href="{{ route('contribuable.portal') }}#guide-messagerie">Consulter</a>
                        </div>
                    </article>
                @else
                    <article class="application-card" data-app-card data-category="pilotage" data-search="tableau de bord pilotage échéances retards indicateurs">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/></svg>
                        </div>
                        <div class="application-copy"><h2>Tableau de bord</h2><p>Vue d’ensemble des échéances, retards et indicateurs clés.</p></div>
                        <div class="application-actions"><a class="open-link" href="{{ route('dashboard') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                    </article>

                    <article class="application-card" data-app-card data-category="pilotage" data-search="déclarations obligations fiscales sociales conformité">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                        </div>
                        <div class="application-copy"><h2>Déclarations</h2><p>Suivez les obligations fiscales et sociales de vos dossiers.</p></div>
                        <div class="application-actions"><a class="open-link" href="{{ route('declarations.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                    </article>

                    @if(in_array($currentUser->role, ['admin', 'comptable'], true))
                        <article class="application-card" data-app-card data-category="dossiers" data-search="contribuables clients entreprises niu">
                            <div class="application-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                            </div>
                            <div class="application-copy"><h2>Contribuables</h2><p>Gérez les fiches et les informations de vos clients.</p></div>
                            <div class="application-actions"><a class="open-link" href="{{ route('contribuables.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                        </article>

                        <article class="application-card" data-app-card data-category="dossiers" data-search="documents ged fichiers justificatifs">
                            <div class="application-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            </div>
                            <div class="application-copy"><h2>Documents (GED)</h2><p>Centralisez et retrouvez les pièces de vos dossiers.</p></div>
                            <div class="application-actions"><a class="open-link" href="{{ route('documents.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                        </article>
                    @endif

                    @if(in_array($currentUser->role, ['admin', 'comptable', 'responsable_fiscal'], true))
                        <article class="application-card" data-app-card data-category="dossiers" data-search="archives corbeille documents contribuables obligations comptes restaurer supprimer">
                            <div class="application-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/></svg>
                            </div>
                            <div class="application-copy"><h2>Archives (Corbeille)</h2><p>Consultez, restaurez ou supprimez définitivement les éléments archivés.</p></div>
                            <div class="application-actions"><a class="open-link" href="{{ route('archives.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                        </article>
                    @endif

                    <article class="application-card" data-app-card data-category="pilotage" data-search="notifications alertes rappels échéances">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10 21h4"/></svg>
                        </div>
                        <div class="application-copy"><h2>Notifications</h2><p>Retrouvez les alertes et les échéances à surveiller.</p></div>
                        <div class="application-actions"><a class="open-link" href="{{ route('notifications.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                    </article>

                    @if($currentUser->role === 'admin')
                        <article class="application-card" data-app-card data-category="administration" data-search="comptes utilisateurs rôles accès">
                            <div class="application-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
                            </div>
                            <div class="application-copy"><h2>Comptes utilisateurs</h2><p>Gérez les comptes et leurs niveaux d’accès.</p></div>
                            <div class="application-actions"><a class="open-link" href="{{ route('comptes.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                        </article>
                    @endif

                    <article class="application-card" data-app-card data-category="administration" data-search="profil compte personnel mot de passe">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
                        </div>
                        <div class="application-copy"><h2>Mon profil</h2><p>Mettez à jour vos informations et votre mot de passe.</p></div>
                        <div class="application-actions"><a class="open-link" href="{{ route('profile.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                    </article>

                    <article class="application-card" data-app-card data-category="administration" data-search="paramètres préférences affichage langue">
                        <div class="application-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5v.2h-4v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1-2.8-2.8.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3v-4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1 2.8-2.8.1.1a1.7 1.7 0 0 0 1.8.3 1.7 1.7 0 0 0 1-1.5V3h4v.2a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1 2.8 2.8-.1.1a1.7 1.7 0 0 0-.3 1.8 1.7 1.7 0 0 0 1.5 1h.2v4h-.2a1.7 1.7 0 0 0-1.5 1z"/></svg>
                        </div>
                        <div class="application-copy"><h2>Paramètres</h2><p>Personnalisez l’affichage et vos préférences.</p></div>
                        <div class="application-actions"><a class="open-link" href="{{ route('settings.index') }}">Ouvrir <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
                    </article>
                @endif
            </div>
            <p class="empty-state" id="emptyState" hidden>Aucune application ne correspond à votre recherche. Modifiez le texte ou choisissez une autre catégorie.</p>
            @if($isContribuable)
                <a class="guide-link" href="{{ route('contribuable.portal') }}#guide-messagerie">Besoin d’aide pour retrouver vos e-mails ?</a>
            @endif
        </main>
    </div>

    <script>
        (function () {
            const search = document.getElementById('applicationSearch');
            const cards = Array.from(document.querySelectorAll('[data-app-card]'));
            const filters = Array.from(document.querySelectorAll('[data-filter]'));
            const count = document.getElementById('applicationCount');
            const emptyState = document.getElementById('emptyState');
            const workspace = document.getElementById('appWorkspace');
            const sidebar = document.getElementById('appSidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const menuToggle = document.getElementById('appMenuToggle');
            const compactNavigation = window.matchMedia('(max-width: 720px)');
            let activeFilter = 'all';

            function setMenuOpen(open) {
                if (!workspace || !sidebar || !menuToggle) return;
                if (compactNavigation.matches) {
                    workspace.classList.remove('is-collapsed');
                    sidebar.classList.toggle('open', open);
                    if (sidebarBackdrop) sidebarBackdrop.hidden = !open;
                } else {
                    sidebar.classList.remove('open');
                    if (sidebarBackdrop) sidebarBackdrop.hidden = true;
                    workspace.classList.toggle('is-collapsed', !open);
                }
                const label = open ? 'Fermer le menu' : 'Ouvrir le menu';
                menuToggle.setAttribute('aria-expanded', String(open));
                menuToggle.setAttribute('aria-label', label);
                menuToggle.title = label;
            }

            if (menuToggle && workspace && sidebar) {
                setMenuOpen(!compactNavigation.matches);
                menuToggle.addEventListener('click', function () {
                    setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
                });
                if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', function () { setMenuOpen(false); });
                const syncMenuForViewport = function () { setMenuOpen(!compactNavigation.matches); };
                if (typeof compactNavigation.addEventListener === 'function') {
                    compactNavigation.addEventListener('change', syncMenuForViewport);
                } else {
                    compactNavigation.addListener(syncMenuForViewport);
                }
            }

            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    const dark = document.body.classList.toggle('dark');
                    const label = dark ? 'Activer le mode clair' : 'Activer le mode sombre';
                    themeToggle.setAttribute('aria-label', label);
                    themeToggle.title = label;
                });
            }

            const fullscreenToggle = document.getElementById('fullscreenToggle');
            if (fullscreenToggle) {
                const canUseFullscreen = document.fullscreenEnabled
                    && typeof document.documentElement.requestFullscreen === 'function';
                fullscreenToggle.disabled = !canUseFullscreen;
                if (canUseFullscreen) {
                    const updateFullscreenLabel = function () {
                        const label = document.fullscreenElement ? 'Quitter le plein écran' : 'Activer le plein écran';
                        fullscreenToggle.setAttribute('aria-label', label);
                        fullscreenToggle.title = label;
                    };
                    fullscreenToggle.addEventListener('click', function () {
                        const action = document.fullscreenElement
                            ? document.exitFullscreen()
                            : document.documentElement.requestFullscreen();
                        action.catch(function (error) {
                            console.error('Impossible de modifier le mode plein écran.', error);
                        });
                    });
                    document.addEventListener('fullscreenchange', updateFullscreenLabel);
                }
            }

            function normalize(value) {
                return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
            }

            function updateCatalog() {
                const query = normalize(search.value);
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const categoryMatches = activeFilter === 'all' || card.dataset.category === activeFilter;
                    const searchMatches = !query || normalize(card.dataset.search + ' ' + card.textContent).includes(query);
                    card.hidden = !(categoryMatches && searchMatches);
                    if (!card.hidden) visibleCount++;
                });

                count.textContent = visibleCount + (visibleCount > 1 ? ' applications disponibles' : ' application disponible');
                emptyState.hidden = visibleCount > 0;
            }

            filters.forEach(function (button) {
                const filter = button.dataset.filter;
                const filterCount = cards.filter(function (card) {
                    return filter === 'all' || card.dataset.category === filter;
                }).length;
                const countLabel = button.querySelector('[data-filter-count]');
                if (countLabel) countLabel.textContent = filterCount;

                button.addEventListener('click', function () {
                    activeFilter = filter;
                    filters.forEach(function (item) {
                        item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
                    });
                    updateCatalog();
                    if (compactNavigation.matches) setMenuOpen(false);
                });
            });

            search.addEventListener('input', updateCatalog);
            updateCatalog();

            const loadingBar = document.getElementById('appLoadingBar');
            const loadingBadge = document.getElementById('appLoadingBadge');
            const loadingBadgeText = document.getElementById('appLoadingBadgeText');
            window.showGlobalLoading = function (label) {
                if (loadingBar) loadingBar.classList.add('active');
                if (loadingBadge) loadingBadge.classList.add('active');
                if (loadingBadgeText && label) loadingBadgeText.textContent = label;
            };
            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('a.open-link, a.module-link, a.header-icon');
                if (!trigger || trigger.target === '_blank') return;
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
                trigger.classList.add('is-loading');
                window.showGlobalLoading('Chargement de la page…');
            });
            window.addEventListener('pageshow', function () {
                if (loadingBar) loadingBar.classList.remove('active');
                if (loadingBadge) loadingBadge.classList.remove('active');
                document.querySelectorAll('.is-loading').forEach(function (el) { el.classList.remove('is-loading'); });
            });
        })();
    </script>
    @include('partials.app-dialog')
</body>
</html>
