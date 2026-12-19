<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Espace contribuable — FiscalTrack</title>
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
            --green: #2d805f;
            --green-bg: #edf7f1;
            --red: #b94a50;
            --red-bg: #fbefef;
            --shadow: 0 14px 36px rgba(34, 57, 103, .09);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; scroll-padding-top: 88px; }

        body {
            min-width: 320px;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 9% 12%, rgba(226, 190, 215, .18), transparent 34%),
                var(--canvas);
            font: 15px "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: var(--blue); }
        button, input { font: inherit; }
        button:focus-visible, a:focus-visible, input:focus-visible {
            outline: 3px solid rgba(112, 136, 200, .42);
            outline-offset: 3px;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            min-height: 68px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 9px max(24px, calc((100% - 1160px) / 2));
            color: #fff;
            background: rgba(34, 57, 103, .97);
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 2px 12px rgba(20, 34, 64, .12);
            backdrop-filter: blur(12px);
        }

        .brand {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .brand-logo {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(255, 255, 255, .72);
            border-radius: 11px;
        }

        .brand-logo img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .site-nav { display: flex; align-items: center; gap: 22px; }
        .site-nav a { color: rgba(255, 255, 255, .84); font-size: 12px; text-decoration: none; }
        .site-nav a:hover { color: #fff; text-decoration: underline; text-underline-offset: 4px; }

        .logout-form { margin: 0; }
        .logout-button {
            min-height: 38px;
            padding: 0 13px;
            color: #fff;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .32);
            border-radius: 5px;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
        }
        .logout-button:hover { background: rgba(255, 255, 255, .19); }

        .hero {
            position: relative;
            isolation: isolate;
            display: grid;
            min-height: 360px;
            grid-template-columns: minmax(0, 1.15fr) minmax(310px, .85fr);
            align-items: center;
            gap: clamp(32px, 6vw, 78px);
            overflow: hidden;
            padding: 54px max(24px, calc((100% - 1160px) / 2));
            color: #fff;
            background: linear-gradient(145deg, var(--navy) 0%, var(--navy-soft) 58%, #4b6094 100%);
        }

        .hero::before, .hero::after {
            position: absolute;
            z-index: -1;
            content: "";
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            pointer-events: none;
        }
        .hero::before { width: 390px; height: 390px; top: -245px; right: 2%; }
        .hero::after { width: 250px; height: 250px; bottom: -180px; left: 36%; }

        .hero-copy { max-width: 660px; }
        .eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 14px;
            color: #dce3f2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .eyebrow::before { width: 22px; height: 2px; content: ""; background: var(--rose); }
        .hero h1 {
            max-width: 650px;
            margin: 0;
            font-size: clamp(34px, 4.7vw, 54px);
            font-weight: 700;
            letter-spacing: -.035em;
            line-height: 1.12;
        }
        .hero h1 span { color: #e8c5d9; }
        .hero-description {
            max-width: 580px;
            margin: 18px 0 25px;
            color: rgba(255, 255, 255, .82);
            font-size: 15px;
            line-height: 1.7;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .action-link {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 15px;
            color: #fff;
            background: var(--purple);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 5px;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: background .16s ease, transform .16s ease;
        }
        .action-link:hover { color: #fff; background: #625286; transform: translateY(-1px); }
        .action-link.secondary { background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .38); }
        .action-link.secondary:hover { background: rgba(255, 255, 255, .16); }
        .action-link svg { width: 15px; height: 15px; }

        .hero-summary {
            padding: 23px;
            color: var(--ink);
            background: rgba(255, 255, 255, .97);
            border: 1px solid rgba(255, 255, 255, .55);
            border-radius: 12px;
            box-shadow: 0 18px 44px rgba(13, 28, 57, .2);
        }
        .summary-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
        .summary-logo {
            display: grid;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            place-items: center;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
        }
        .summary-logo img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .summary-brand strong { display: block; color: var(--navy); font-size: 14px; }
        .summary-brand span { display: block; margin-top: 3px; color: var(--muted); font-size: 11px; }
        .summary-title { margin: 0 0 11px; color: #4a5872; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .summary-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .summary-stat { min-width: 0; padding: 12px 10px; background: #f7f7fb; border: 1px solid #e8e9f0; border-radius: 7px; }
        .summary-stat strong { display: block; color: var(--navy); font-size: 21px; line-height: 1.1; }
        .summary-stat span { display: block; margin-top: 5px; color: var(--muted); font-size: 10px; line-height: 1.3; }
        .summary-note { display: flex; align-items: center; gap: 7px; margin: 14px 0 0; color: #63718a; font-size: 11px; }
        .summary-note svg { width: 15px; height: 15px; flex: none; color: var(--blue); }

        .page-content { width: min(1160px, 100%); margin: 0 auto; padding: 0 24px 54px; }
        .quick-access {
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin: -1px 0 42px;
            padding-top: 20px;
        }
        .quick-card {
            display: flex;
            min-height: 92px;
            align-items: center;
            gap: 13px;
            padding: 16px;
            color: inherit;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 7px 22px rgba(34, 57, 103, .055);
            text-decoration: none;
            transition: border-color .16s ease, transform .16s ease, box-shadow .16s ease;
        }
        .quick-card:hover { border-color: #b9c3d6; box-shadow: var(--shadow); transform: translateY(-2px); }
        .quick-icon {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            color: var(--purple);
            background: #f0eef6;
            border-radius: 8px;
        }
        .quick-icon svg { width: 21px; height: 21px; }
        .quick-copy { min-width: 0; flex: 1; }
        .quick-copy strong { display: block; color: var(--navy); font-size: 13px; }
        .quick-copy span { display: block; margin-top: 4px; color: var(--muted); font-size: 11px; }
        .quick-arrow { width: 16px; height: 16px; flex: none; color: #8993a5; }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin: 36px 0 14px;
        }
        .section-heading h2 { margin: 0; color: var(--navy); font-size: 22px; letter-spacing: -.02em; }
        .section-heading p { margin: 5px 0 0; color: var(--muted); font-size: 13px; line-height: 1.5; }
        .section-kicker { color: var(--purple); font-size: 10px; font-weight: 750; letter-spacing: .11em; text-transform: uppercase; }
        .section-card {
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 9px;
            box-shadow: 0 5px 20px rgba(34, 57, 103, .035);
            scroll-margin-top: 86px;
        }
        .section-card + .section-card { margin-top: 16px; }
        .section-card-header { display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 15px; }
        .section-card-header h2 { margin: 0; color: var(--navy); font-size: 17px; }
        .section-card-header p { margin: 4px 0 0; color: var(--muted); font-size: 12px; }
        .section-count { flex: 0 0 auto; padding: 5px 9px; color: #514477; background: #f1eef7; border-radius: 20px; font-size: 11px; font-weight: 700; }

        .record-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 10px; }
        .record-item { min-width: 0; padding: 15px; background: #fcfcfe; border: 1px solid #e6e8ef; border-radius: 7px; }
        .record-title { display: block; margin-bottom: 8px; color: #29364d; font-size: 13px; line-height: 1.45; }
        .record-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 7px 12px; color: #64718a; font-size: 11px; line-height: 1.45; }
        .status-pill { display: inline-flex; min-height: 23px; align-items: center; padding: 3px 8px; color: #465b8a; background: #eef1f8; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .empty-state { margin: 0; padding: 16px; color: var(--muted); background: #fafafd; border: 1px dashed #d9deea; border-radius: 6px; font-size: 13px; line-height: 1.55; }
        .download-link { margin-top: 12px; }
        .inline-button { min-height: 38px; }
        .notification-list { display: grid; gap: 9px; margin-top: 12px; }
        .notification-item { display: grid; grid-template-columns: 10px minmax(0, 1fr) auto; align-items: start; gap: 11px; padding: 13px; background: #fcfcfe; border: 1px solid #e6e8ef; border-radius: 7px; }
        .notification-item.unread { background: #f7f5fa; border-color: #d9d3e7; }
        .notification-dot { width: 8px; height: 8px; margin-top: 5px; background: #a4adbd; border-radius: 50%; }
        .notification-item.unread .notification-dot { background: var(--purple); box-shadow: 0 0 0 3px rgba(116, 99, 156, .12); }
        .notification-copy strong { display: block; color: #29364d; font-size: 12px; }
        .notification-copy p { margin: 4px 0 0; color: #64718a; font-size: 12px; line-height: 1.5; }
        .notification-status { color: var(--muted); font-size: 10px; white-space: nowrap; }

        .support-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 16px; margin-top: 16px; }
        .support-card { padding: 21px; background: #fff; border: 1px solid var(--line); border-radius: 9px; }
        .support-card h2 { margin: 0 0 8px; color: var(--navy); font-size: 16px; }
        .support-card p, .support-card li { color: #596780; font-size: 12px; line-height: 1.6; }
        .support-card ol { display: grid; gap: 6px; padding-left: 20px; }
        .support-card .button { margin-top: 6px; }
        .password-form { display: grid; gap: 2px; margin-top: 12px; }
        .password-form input { width: 100%; min-height: 42px; padding: 9px 11px; color: var(--ink); background: #fff; border: 1px solid #d9deea; border-radius: 6px; font: inherit; }
        .password-form input:focus { outline: 2px solid rgba(112, 136, 200, .25); outline-offset: 1px; border-color: var(--blue-light); }
        .form-note { min-height: 20px; margin: 5px 0 0; font-size: 12px; }
        .footer-note { padding: 28px 0 0; color: #8a93a5; font-size: 11px; text-align: center; }

        @media (max-width: 900px) {
            .site-header { padding-right: 20px; padding-left: 20px; }
            .hero { grid-template-columns: minmax(0, 1fr) minmax(280px, .85fr); gap: 28px; padding-right: 28px; padding-left: 28px; }
            .page-content { padding-right: 20px; padding-left: 20px; }
            .site-nav { gap: 13px; }
        }
        @media (max-width: 720px) {
            html { scroll-padding-top: 76px; }
            .site-header { min-height: 60px; padding: 8px 14px; }
            .brand { font-size: 12px; }
            .brand-logo { width: 36px; height: 36px; }
            .site-nav { display: none; }
            .hero { grid-template-columns: 1fr; gap: 25px; padding: 38px 20px; }
            .hero h1 { font-size: clamp(32px, 8vw, 44px); }
            .hero-summary { max-width: 520px; }
            .page-content { padding: 0 14px 38px; }
            .quick-access { grid-template-columns: 1fr; gap: 9px; margin-bottom: 30px; padding-top: 13px; }
            .quick-card { min-height: 74px; }
            .section-heading { align-items: flex-start; flex-direction: column; gap: 5px; }
            .support-grid { grid-template-columns: 1fr; }
            .section-card, .support-card { padding: 17px; }
        }
        @media (max-width: 440px) {
            .brand span:last-child { max-width: 165px; line-height: 1.25; }
            .logout-button { min-height: 36px; padding: 0 9px; font-size: 11px; }
            .summary-grid { gap: 5px; }
            .summary-stat { padding: 10px 7px; }
            .summary-stat strong { font-size: 18px; }
            .summary-stat span { font-size: 9px; }
            .hero-actions { align-items: stretch; flex-direction: column; }
            .action-link { width: 100%; }
            .section-card-header { align-items: flex-start; }
            .notification-item { grid-template-columns: 10px minmax(0, 1fr); }
            .notification-status { grid-column: 2; }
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
        .is-loading { opacity: .84; cursor: wait !important; }
        .button.is-loading::before, .action-link.is-loading::before { content: ''; display: inline-block; width: 13px; height: 13px; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: appSpin .65s linear infinite; margin-right: 7px; vertical-align: -2px; }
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
<header class="site-header">
    <a class="brand" href="{{ route('accueil') }}">
        <span class="brand-logo"><img src="{{ asset('images/fiscaltrack-logo.png') }}" alt=""></span>
        <span>FiscalTrack · Espace contribuable</span>
    </a>
    <nav class="site-nav" aria-label="Navigation de l’espace contribuable">
        <a href="#mes-obligations">Obligations</a>
        <a href="#mes-justificatifs">Justificatifs</a>
        <a href="#mes-alertes">Alertes</a>
        <a href="#aide">Aide</a>
    </nav>
    <form class="logout-form" method="POST" action="{{ route('logout') }}" data-logout-confirm>
        @csrf
        <button class="logout-button" type="submit">Déconnexion</button>
    </form>
</header>

<section class="hero" aria-labelledby="welcome-title">
    <div class="hero-copy">
        <p class="eyebrow">Votre espace sécurisé</p>
        <h1 id="welcome-title">Bonjour, <span>{{ $contribuable->nom_raison_sociale ?: $contribuable->nom }}</span></h1>
        <p class="hero-description">Retrouvez au même endroit vos obligations, vos justificatifs et les alertes importantes de votre activité. Votre suivi reste clair, organisé et accessible.</p>
        <div class="hero-actions">
            <a class="action-link" href="#mes-obligations">Consulter mes obligations <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            <a class="action-link secondary" href="#mes-justificatifs">Voir mes justificatifs</a>
        </div>
    </div>

    <aside class="hero-summary" aria-label="Résumé de votre espace">
        <div class="summary-brand">
            <span class="summary-logo"><img src="{{ asset('images/fiscaltrack-logo.png') }}" alt=""></span>
            <span><strong>Votre activité, en un coup d’œil</strong><span>Informations de votre espace</span></span>
        </div>
        <p class="summary-title">Votre suivi actuel</p>
        <div class="summary-grid">
            <div class="summary-stat"><strong>{{ $obligations->count() }}</strong><span>Obligations</span></div>
            <div class="summary-stat"><strong>{{ $documents->count() }}</strong><span>Justificatifs</span></div>
            <div class="summary-stat"><strong>{{ $notifications->whereNull('read_at')->count() }}</strong><span>Alertes non lues</span></div>
        </div>
        <p class="summary-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>Accès personnel et informations protégées</p>
    </aside>
</section>

<main class="page-content">
    <nav class="quick-access" aria-label="Accès rapide">
        <a class="quick-card" href="#mes-obligations">
            <span class="quick-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></span>
            <span class="quick-copy"><strong>Échéances et obligations</strong><span>Consultez les dates et statuts à jour.</span></span>
            <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <a class="quick-card" href="#mes-justificatifs">
            <span class="quick-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span>
            <span class="quick-copy"><strong>Mes justificatifs</strong><span>Téléchargez les pièces disponibles.</span></span>
            <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <a class="quick-card" href="#mes-alertes">
            <span class="quick-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M10 21h4"/></svg></span>
            <span class="quick-copy"><strong>Mes alertes</strong><span>Consultez les informations récentes.</span></span>
            <svg class="quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </a>
    </nav>

    <section class="section-card" id="mes-obligations" aria-labelledby="obligations-title">
        <div class="section-card-header">
            <div><span class="section-kicker">Suivi fiscal et social</span><h2 id="obligations-title">Mes obligations</h2><p>Les échéances et statuts associés à votre activité.</p></div>
            <span class="section-count">{{ $obligations->count() }} obligation(s)</span>
        </div>
        @forelse($obligations as $obligation)
            <article class="record-item">
                <strong class="record-title">{{ $obligation['type_nom'] }} — {{ $obligation['periode_label'] }} {{ $obligation['annee'] }}</strong>
                <div class="record-meta">
                    <span>Échéance : {{ $obligation['date_limite'] ?: 'Non définie' }}</span>
                    <span class="status-pill">{{ $obligation['statut_effectif'] }}</span>
                </div>
            </article>
        @empty
            <p class="empty-state">Aucune obligation n’est encore associée à votre compte. Votre responsable fiscal pourra vous informer dès qu’un suivi sera disponible.</p>
        @endforelse
    </section>

    <section class="section-card" id="mes-justificatifs" aria-labelledby="documents-title">
        <div class="section-card-header">
            <div><span class="section-kicker">Documents disponibles</span><h2 id="documents-title">Mes justificatifs</h2><p>Les documents déposés pour votre consultation.</p></div>
            <span class="section-count">{{ $documents->count() }} document(s)</span>
        </div>
        @forelse($documents as $document)
            <article class="record-item">
                <strong class="record-title">{{ $document['nom'] }}</strong>
                <div class="record-meta"><span>{{ $document['type'] }}</span><span>Ajouté le {{ $document['date'] }}</span></div>
                @if($document['fileUrl'])
                    <a class="button download-link" href="{{ $document['fileUrl'] }}">Télécharger le justificatif</a>
                @endif
            </article>
        @empty
            <p class="empty-state">Aucun justificatif n’est actuellement disponible. Les pièces déposées par votre équipe apparaîtront ici.</p>
        @endforelse
    </section>

    <section class="section-card" id="mes-alertes" aria-labelledby="alerts-title">
        <div class="section-card-header">
            <div><span class="section-kicker">Informations récentes</span><h2 id="alerts-title">Mes alertes</h2><p>Les dernières informations liées à votre espace FiscalTrack.</p></div>
            @if($notifications->isNotEmpty())
                <button class="button inline-button" type="button" id="mark-portal-notifications">Tout marquer comme lu</button>
            @endif
        </div>
        @forelse($notifications as $notification)
            <article class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
                <span class="notification-dot" aria-hidden="true"></span>
                <div class="notification-copy"><strong>{{ $notification->title }}</strong><p>{{ $notification->message }}</p></div>
                <span class="notification-status">{{ $notification->read_at ? 'Lue' : 'Non lue' }}</span>
            </article>
        @empty
            <p class="empty-state">Aucune alerte pour le moment. Les nouvelles informations apparaîtront dans cette section.</p>
        @endforelse
    </section>

    <div class="support-grid" id="aide">
        <section class="support-card" id="guide-messagerie" aria-labelledby="guide-title">
            <span class="section-kicker">Besoin d’aide ?</span>
            <h2 id="guide-title">Retrouver une alerte dans votre messagerie</h2>
            <ol>
                <li>Ouvrez Gmail ou l’application de messagerie que vous utilisez.</li>
                <li>Vérifiez que vous consultez l’adresse e-mail associée à votre compte FiscalTrack.</li>
                <li>Recherchez un message envoyé par FiscalTrack dans la boîte de réception.</li>
                <li>Si le message manque, vérifiez les dossiers Spam, Courrier indésirable ou Promotions.</li>
            </ol>
            <a href="https://mail.google.com/mail/u/0/#inbox" target="_blank" rel="noopener noreferrer" class="button">Ouvrir ma messagerie</a>
            <p>Pour modifier votre adresse e-mail, contactez votre responsable fiscal ou un administrateur.</p>
        </section>

        <section class="support-card" aria-labelledby="password-help-title">
            <span class="section-kicker">Sécurité du compte</span>
            <h2 id="password-help-title">Mot de passe oublié ?</h2>
            <p>Déconnectez-vous puis, sur l’écran de connexion, choisissez « Mot de passe oublié ? ». Un lien de réinitialisation sera envoyé à l’adresse associée au compte.</p>
            <form method="POST" action="{{ route('logout') }}" data-logout-confirm>
                @csrf
                <button class="button" type="submit">Se déconnecter et accéder à la connexion</button>
            </form>
        </section>
    </div>

    <section class="section-card" id="changer-mot-de-passe" aria-labelledby="password-title" style="margin-top:16px;">
        <div class="section-card-header">
            <div><span class="section-kicker">Sécurité du compte</span><h2 id="password-title">Changer mon mot de passe</h2><p>Le changement est facultatif. Choisissez un mot de passe d’au moins huit caractères.</p></div>
        </div>
        <form class="password-form" id="taxpayer-password-form">
            <label for="current-password">Mot de passe actuel</label>
            <input id="current-password" name="current_password" type="password" required autocomplete="current-password">
            <label for="new-password">Nouveau mot de passe</label>
            <input id="new-password" name="password" type="password" minlength="8" required autocomplete="new-password">
            <label for="new-password-confirmation">Confirmer le nouveau mot de passe</label>
            <input id="new-password-confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password">
            <p><button class="button inline-button" type="submit">Mettre à jour mon mot de passe</button></p>
            <p id="password-update-status" class="form-note" role="status" aria-live="polite"></p>
        </form>
    </section>

    <p class="footer-note">FiscalTrack · Suivi clair, informations centralisées et accès sécurisé.</p>
</main>
<script>
const markNotificationsButton = document.getElementById('mark-portal-notifications');
if (markNotificationsButton) {
    markNotificationsButton.addEventListener('click', async function () {
        markNotificationsButton.disabled = true;
        markNotificationsButton.textContent = 'Mise à jour…';

        let response;
        try {
            response = await fetch(@json(route('notifications.readAll')), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
        } catch (error) {
            markNotificationsButton.disabled = false;
            markNotificationsButton.textContent = 'Tout marquer comme lu';
            window.alert('Connexion impossible. Vérifiez votre accès Internet puis réessayez.');
            return;
        }

        if (!response.ok) {
            markNotificationsButton.disabled = false;
            markNotificationsButton.textContent = 'Tout marquer comme lu';
            window.alert('Impossible de mettre à jour les alertes. Réessayez.');
            return;
        }

        window.location.reload();
    });
}

document.getElementById('taxpayer-password-form').addEventListener('submit', async function (event) {
    event.preventDefault();
    const form = event.currentTarget;
    const status = document.getElementById('password-update-status');
    const submitButton = form.querySelector('button[type="submit"]');
    const payload = Object.fromEntries(new FormData(form).entries());

    submitButton.disabled = true;
    submitButton.textContent = 'Mise à jour…';
    status.textContent = '';

    let response;
    try {
        response = await fetch(@json(route('contribuable.password.update')), {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });
    } catch (error) {
        status.textContent = 'Connexion impossible. Vérifiez votre accès Internet puis réessayez.';
        status.style.color = 'var(--red)';
        submitButton.disabled = false;
        submitButton.textContent = 'Mettre à jour mon mot de passe';
        return;
    }

    let result;
    try {
        result = await response.json();
    } catch (error) {
        status.textContent = 'La réponse du serveur est illisible. Réessayez dans quelques instants.';
        status.style.color = 'var(--red)';
        submitButton.disabled = false;
        submitButton.textContent = 'Mettre à jour mon mot de passe';
        return;
    }

    status.textContent = response.ok
        ? result.message
        : (result.message || 'Impossible de modifier le mot de passe. Vérifiez les informations saisies.');
    status.style.color = response.ok ? 'var(--green)' : 'var(--red)';
    submitButton.disabled = false;
    submitButton.textContent = 'Mettre à jour mon mot de passe';
    if (response.ok) form.reset();
});

(function () {
    const bar = document.getElementById('appLoadingBar');
    const badge = document.getElementById('appLoadingBadge');
    const badgeText = document.getElementById('appLoadingBadgeText');
    let count = 0;
    function sync(label) {
        const active = count > 0;
        if (bar) bar.classList.toggle('active', active);
        if (badge) badge.classList.toggle('active', active);
        if (active && badgeText && label) badgeText.textContent = label;
    }
    window.showGlobalLoading = function (label) { count = Math.max(count, 1); sync(label || 'Chargement en cours…'); };
    if (typeof window.fetch === 'function') {
        const nativeFetch = window.fetch.bind(window);
        window.fetch = async function (input, init) {
            count++;
            sync('Mise à jour en cours…');
            try { return await nativeFetch(input, init); }
            finally { count = Math.max(0, count - 1); sync(); }
        };
    }
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a.action-link, a.quick-card, a.brand');
        if (!link || link.target === '_blank') return;
        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#')) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
        link.classList.add('is-loading');
        window.showGlobalLoading(link.hasAttribute('download') ? 'Préparation du téléchargement…' : 'Chargement en cours…');
        if (link.hasAttribute('download')) {
            window.setTimeout(function () { count = 0; sync(); link.classList.remove('is-loading'); }, 1400);
        }
    });
    window.addEventListener('pageshow', function () {
        count = 0;
        sync();
        document.querySelectorAll('.is-loading').forEach(function (el) { el.classList.remove('is-loading'); });
    });
})();
</script>
@include('partials.app-dialog')
</body>
</html>
