<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="5;url={{ route('login') }}">
    <title>FiscalTrack — Entrée</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fiscaltrack-logo.png') }}">
    <style>
        :root{color-scheme:dark;--night:#223967;--blue:#526fb0;--purple:#74639c;--rose:#d7a0bd;--ice:#f4f6fb;--muted:#c4cde0}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;min-height:100dvh;overflow-x:hidden;overflow-y:auto;padding:28px 0;background:linear-gradient(145deg,#223967 0%,#344c7e 56%,#4b6094 100%);color:var(--ice);font-family:'Segoe UI',Arial,sans-serif;display:grid;place-items:center}
        body::before{content:"";position:absolute;inset:0;background:radial-gradient(ellipse at 86% 16%,rgba(215,160,189,.12),transparent 30%),linear-gradient(90deg,transparent 49.9%,rgba(220,230,248,.045) 50%,transparent 50.1%),linear-gradient(0deg,transparent 49.9%,rgba(220,230,248,.04) 50%,transparent 50.1%);background-size:auto,88px 88px,88px 88px;mask-image:linear-gradient(135deg,#000,transparent 75%)}
        .frame{position:absolute;inset:22px;border:1px solid rgba(151,184,231,.1);pointer-events:none}
        .frame::before,.frame::after{content:"";position:absolute;width:52px;height:52px;border-color:rgba(215,160,189,.58);border-style:solid}
        .frame::before{top:-1px;left:-1px;border-width:1px 0 0 1px}.frame::after{right:-1px;bottom:-1px;border-width:0 1px 1px 0}
        .entry{position:relative;width:min(100% - 36px,620px);text-align:center;animation:arrive .9s cubic-bezier(.2,.8,.2,1) both}
        .stage{height:250px;display:grid;place-items:center;perspective:900px;position:relative}
        .orbit{position:absolute;width:230px;height:230px;border:1px solid rgba(160,176,218,.42);border-radius:50%;transform:rotateX(68deg) rotateZ(-26deg);animation:orbit 7s linear infinite}
        .orbit::before,.orbit::after{content:"";position:absolute;inset:20px;border:1px solid rgba(215,160,189,.22);border-radius:50%}
        .orbit::after{inset:42px;border-color:rgba(215,160,189,.16)}
        .orbit-dot{position:absolute;width:10px;height:10px;left:25px;top:44px;border-radius:50%;background:#d7a0bd;box-shadow:0 0 20px rgba(215,160,189,.56)}
        .logo-wrap{position:relative;z-index:1;width:126px;height:126px;padding:8px;display:grid;place-items:center;background:#fff;border:1px solid rgba(255,255,255,.7);border-radius:26px;box-shadow:0 14px 36px rgba(12,27,56,.2);animation:float 3s ease-in-out infinite}
        .logo-wrap img{display:block;width:100%;height:100%;object-fit:contain}
        h1{font-size:clamp(34px,7vw,52px);line-height:1.04;margin:12px 0 14px;font-weight:700}
        .tagline{max-width:430px;margin:0 auto;color:#c5d3e8;font-size:17px;line-height:1.55}
        .progress{height:2px;max-width:310px;margin:30px auto 13px;background:rgba(155,183,224,.22);overflow:hidden}
        .progress span{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--rose),var(--purple),#7088c8);animation:load 4.3s linear forwards}
        .caption{color:var(--muted);font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase}
        .continue{position:absolute;right:0;bottom:-72px;color:#e1dcef;font-size:13px;text-decoration:none}
        .continue:hover{color:white}
        @keyframes arrive{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
        @keyframes orbit{to{transform:rotateX(68deg) rotateZ(334deg)}}
        @keyframes float{50%{transform:translateY(-8px) rotateY(4deg)}}
        @keyframes load{to{width:100%}}
        @media(max-width:540px){.frame{inset:12px}.stage{height:190px}.logo-wrap{width:104px;height:104px;border-radius:22px}.orbit{width:184px;height:184px}.tagline{font-size:15px}.continue{position:static;display:inline-block;margin-top:26px;right:auto;bottom:auto;transform:none;white-space:nowrap}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <div class="frame" aria-hidden="true"></div>
    <main class="entry" aria-label="Bienvenue sur FiscalTrack">
        <div class="stage" aria-hidden="true">
            <div class="orbit"><span class="orbit-dot"></span></div>
            <div class="logo-wrap"><img src="{{ asset('images/fiscaltrack-logo.png') }}" alt="Logo FiscalTrack"></div>
        </div>
        <h1>FiscalTrack</h1>
        <p class="tagline">Le suivi fiscal et documentaire, clair et centralisé pour votre activité.</p>
        <div class="progress" aria-hidden="true"><span></span></div>
        <p class="caption">Votre espace de gestion sécurisé</p>
        <a class="continue" href="{{ route('login') }}">Continuer vers la connexion</a>
    </main>
    <script>
        window.setTimeout(function(){ window.location.replace(@json(route('login'))); }, 4300);
    </script>
</body>
</html>