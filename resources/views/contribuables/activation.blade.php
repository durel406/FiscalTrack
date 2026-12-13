<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activation — FiscalTrack</title>
    <style>
        :root{--navy:#223967;--blue:#526fb0;--blue-light:#7088c8;--purple:#74639c;--ink:#24324b;--muted:#748097;--line:#dfe3ec}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;background:radial-gradient(ellipse at 9% 12%,rgba(226,190,215,.22),transparent 34%),radial-gradient(ellipse at 92% 88%,rgba(122,143,205,.16),transparent 36%),#f5f5fa;color:var(--ink);font:15px "Segoe UI",Arial,sans-serif}
        main{width:min(440px,100%);background:#fff;border:1px solid var(--line);border-radius:14px;padding:28px;box-shadow:0 18px 48px rgba(34,49,84,.12)}
        .brand{display:flex;align-items:center;gap:10px;margin-bottom:24px;color:var(--navy);font-size:13px;font-weight:700}
        .brand-logo{display:grid;width:44px;height:44px;place-items:center;overflow:hidden;background:#fff;border:1px solid #e1e4ed;border-radius:11px}
        .brand-logo img{display:block;width:100%;height:100%;object-fit:contain}
        h1{font-size:22px;color:var(--navy);margin:0 0 10px}
        p{color:#596780;line-height:1.55}
        label{display:block;color:var(--navy);font-weight:600;margin:14px 0 6px}
        input{width:100%;min-height:44px;padding:11px;border:1px solid #d9deea;border-radius:6px;color:var(--ink);font:inherit}
        input:focus{outline:2px solid rgba(112,136,200,.25);outline-offset:1px;border-color:var(--blue-light)}
        button{min-height:42px;margin-top:18px;padding:0 16px;border:1px solid var(--purple);border-radius:5px;background:var(--purple);color:white;font-weight:600;cursor:pointer}
        button:hover{background:#625286;border-color:#625286}
        button:focus-visible,a:focus-visible{outline:2px solid var(--blue-light);outline-offset:3px}
        .back-link{display:block;margin-top:16px;color:#40588b;font-size:13px;font-weight:600;text-decoration:none}
        .back-link:hover{color:var(--purple);text-decoration:underline}
        .error{color:#b42318;font-size:13px;margin-top:5px}
    </style>
</head>
<body>
<main>
    <div class="brand"><span class="brand-logo"><img src="{{ asset('images/fiscaltrack-logo.png') }}" alt=""></span><span>FiscalTrack</span></div>
    <h1>Activez votre espace contribuable</h1>
    <p>Pour vérifier le rattachement de votre compte, saisissez le NIU communiqué à FiscalTrack, puis choisissez votre mot de passe personnel.</p>
    <form method="POST" action="{{ route('contribuable.activation.update') }}">
        @csrf
        <label for="niu">NIU</label>
        <input id="niu" name="niu" value="{{ old('niu') }}" required autocomplete="off">
        @error('niu')<div class="error">{{ $message }}</div>@enderror
        <label for="password">Nouveau mot de passe</label>
        <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password">
        @error('password')<div class="error">{{ $message }}</div>@enderror
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password">
        <button type="submit">Activer mon espace</button>
    </form>
    <a class="back-link" href="{{ route('login') }}">← Retour à la connexion</a>
</main>
</body>
</html>
