<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'FiscalTrack') }} — Connexion</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fiscaltrack-logo.png') }}">
    <style>
        :root {
            color-scheme: light;
            --navy: #223967;
            --navy-soft: #40588b;
            --blue: #526fb0;
            --blue-light: #7088c8;
            --rose: #d7a0bd;
            --ink: #24324b;
            --muted: #748097;
            --line: #dce2ed;
            --surface: #fff;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 32px;
            display: grid;
            place-items: center;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 9% 12%, rgba(226, 190, 215, .28), transparent 34%),
                radial-gradient(ellipse at 92% 88%, rgba(122, 143, 205, .18), transparent 36%),
                #f5f5fa;
            font-family: "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .auth-card {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            width: min(1060px, 100%);
            min-height: min(620px, calc(100vh - 64px));
            overflow: hidden;
            background: var(--surface);
            border: 1px solid rgba(34, 57, 103, .08);
            border-radius: 20px;
            box-shadow: 0 24px 70px rgba(34, 49, 84, .14);
        }

        .auth-left {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(36px, 5vw, 68px);
            color: #fff;
            background: linear-gradient(145deg, var(--navy) 0%, #344c7e 56%, #4b6094 100%);
        }

        .auth-left::before,
        .auth-left::after {
            position: absolute;
            z-index: -1;
            content: "";
            border-radius: 50%;
            background: rgba(255, 255, 255, .055);
        }

        .auth-left::before { width: 280px; height: 280px; top: -150px; right: -100px; }
        .auth-left::after { width: 190px; height: 190px; bottom: -120px; left: -95px; }

        .brand-lockup {
            display: grid;
            width: 68px;
            height: 68px;
            margin-bottom: 38px;
            place-items: center;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 17px;
            box-shadow: 0 8px 24px rgba(13, 27, 55, .16);
        }

        .auth-left > .brand-lockup { align-self: center; }

        .brand-lockup img { display: block; width: 100%; height: 100%; object-fit: contain; }

        .eyebrow {
            margin: 0 0 14px;
            color: #d8e0f3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .auth-left h1 {
            max-width: 440px;
            margin: 0;
            font-size: clamp(32px, 3.5vw, 46px);
            font-weight: 700;
            letter-spacing: -.035em;
            line-height: 1.14;
        }

        .auth-left h1 span { color: #e8c5d9; }

        .auth-description {
            max-width: 430px;
            margin: 20px 0 26px;
            color: rgba(255, 255, 255, .82);
            font-size: 15px;
            line-height: 1.75;
        }

        .auth-features {
            display: grid;
            gap: 13px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .auth-features li {
            display: flex;
            align-items: center;
            gap: 11px;
            color: rgba(255, 255, 255, .92);
            font-size: 13px;
        }

        .feature-check {
            display: grid;
            width: 21px;
            height: 21px;
            flex: 0 0 21px;
            place-items: center;
            color: #fff;
            background: rgba(255, 255, 255, .17);
            border-radius: 50%;
            font-size: 12px;
            font-weight: 700;
        }

        .auth-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px clamp(28px, 5vw, 64px);
        }

        .auth-content { width: 100%; max-width: 390px; }

        .auth-heading { margin-bottom: 34px; text-align: center; }

        .auth-heading .brand-lockup {
            width: 62px;
            height: 62px;
            margin: 0 auto 17px;
            border-color: #edf0f6;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(34, 49, 84, .12);
        }

        .auth-heading h2 {
            margin: 0;
            color: var(--navy);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .auth-heading p { margin: 7px 0 0; color: var(--muted); font-size: 13px; }

        .status-text {
            margin: 0 0 18px;
            padding: 11px 13px;
            color: #246646;
            background: #edf7f1;
            border: 1px solid #d5ecde;
            border-radius: 9px;
            font-size: 13px;
        }

        .field { margin-bottom: 19px; }

        .field label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 13px;
            font-weight: 650;
        }

        .field label svg { color: var(--blue); }

        .field input {
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            color: var(--ink);
            background: #fcfcfe;
            border: 1px solid var(--line);
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            transition: border-color .16s ease, box-shadow .16s ease, background .16s ease;
        }

        .field input::placeholder { color: #9aa4b6; }
        .field input:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue-light);
            box-shadow: 0 0 0 3px rgba(112, 136, 200, .15);
        }

        .password-wrap { position: relative; }
        .password-wrap input { display: block; width: 100%; padding-right: 54px; }

        .toggle-eye {
            position: absolute;
            top: 50%;
            right: 7px;
            z-index: 1;
            display: grid;
            width: 36px;
            height: 36px;
            padding: 0;
            place-items: center;
            color: var(--navy-soft);
            background: transparent;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .toggle-eye svg { display: block; width: 18px; height: 18px; }
        #password-eye-slash { opacity: 0; }
        .toggle-eye.is-visible #password-eye-slash { opacity: 1; }
        .toggle-eye:hover { color: var(--blue); background: #f0f2f8; }
        .toggle-eye:focus-visible { outline: 2px solid var(--blue-light); outline-offset: 2px; }

        .field-hint { margin: 6px 0 0; color: var(--muted); font-size: 11.5px; line-height: 1.45; }
        .error-text { margin: 6px 0 0; color: #bf4248; font-size: 12px; line-height: 1.45; }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 50px;
            margin-top: 5px;
            color: #fff;
            background: linear-gradient(110deg, #7a6da4 0%, #5d77b8 62%, #526fb0 100%);
            border: 0;
            border-radius: 10px;
            box-shadow: 0 9px 20px rgba(82, 111, 176, .2);
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: filter .16s ease, transform .16s ease, box-shadow .16s ease;
        }
        .btn-submit.is-loading { opacity: .88; cursor: wait; }
        .btn-submit.is-loading::before {
            content: '';
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, .38);
            border-top-color: #fff;
            border-radius: 50%;
            animation: authSpin .65s linear infinite;
            flex: none;
        }
        @keyframes authSpin { to { transform: rotate(360deg); } }

        .btn-submit:hover {
            filter: brightness(1.05);
            box-shadow: 0 11px 24px rgba(82, 111, 176, .26);
            transform: translateY(-1px);
        }

        .btn-submit:focus-visible { outline: 3px solid rgba(112, 136, 200, .35); outline-offset: 3px; }

        .forgot-link {
            display: block;
            width: fit-content;
            margin: 20px auto 0;
            color: var(--navy-soft);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-link:hover { color: var(--blue); text-decoration: underline; }

        @media (max-width: 860px) {
            body { padding: 18px; }
            .auth-card { grid-template-columns: 1fr; max-width: 520px; min-height: 0; }
            .auth-left { padding: 30px clamp(26px, 7vw, 42px); }
            .auth-left .brand-lockup { width: 54px; height: 54px; margin-bottom: 22px; border-radius: 14px; }
            .auth-left h1 { max-width: 420px; font-size: clamp(28px, 7vw, 36px); }
            .auth-description { margin: 12px 0 0; font-size: 14px; line-height: 1.6; }
            .auth-features { display: none; }
            .auth-right { padding: 36px clamp(26px, 7vw, 48px) 40px; }
            .auth-heading { margin-bottom: 27px; }
        }

        @media (max-width: 480px) {
            body { padding: 12px; }
            .auth-card { border-radius: 16px; }
            .auth-left { padding: 24px 20px; }
            .auth-left .brand-lockup { width: 48px; height: 48px; margin-bottom: 16px; border-radius: 12px; }
            .auth-left h1 { font-size: 26px; }
            .auth-description { font-size: 13.5px; }
            .auth-right { padding: 26px 20px 30px; }
            .auth-heading { margin-bottom: 22px; }
            .auth-heading .brand-lockup { width: 52px; height: 52px; margin-bottom: 12px; }
            .field input { font-size: 16px; padding: 12px 13px; }
            .btn-submit { min-height: 46px; }
        }

        @media (max-height: 680px) and (min-width: 861px) {
            body { padding: 20px; }
            .auth-card { min-height: 0; }
            .auth-left { padding-top: 34px; padding-bottom: 34px; }
            .brand-lockup { margin-bottom: 23px; }
            .auth-description { margin: 14px 0 18px; }
            .auth-features { gap: 9px; }
            .auth-right { padding-top: 32px; padding-bottom: 32px; }
            .auth-heading { margin-bottom: 24px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <main class="auth-card">
        <section class="auth-left" aria-labelledby="welcome-title">
            <div class="brand-lockup">
                <img src="{{ asset('images/fiscaltrack-logo.png') }}" alt="Logo FiscalTrack">
            </div>
            <p class="eyebrow">Votre gestion fiscale, simplifiée</p>
            <h1 id="welcome-title">Pilotez vos obligations <span>en toute sérénité.</span></h1>
            <p class="auth-description">Accédez à votre espace FiscalTrack pour suivre vos échéances, centraliser vos documents et garder une vue claire sur votre conformité.</p>
            <ul class="auth-features" aria-label="Fonctionnalités FiscalTrack">
                <li><span class="feature-check" aria-hidden="true">✓</span>Suivi des échéances fiscales et sociales</li>
                <li><span class="feature-check" aria-hidden="true">✓</span>Gestion des contribuables et déclarations</li>
                <li><span class="feature-check" aria-hidden="true">✓</span>Documents réunis dans un espace sécurisé</li>
            </ul>
        </section>

        <section class="auth-right" aria-labelledby="login-title">
            <div class="auth-content">
                <header class="auth-heading">
                    <div class="brand-lockup">
                        <img src="{{ asset('images/fiscaltrack-logo.png') }}" alt="Logo FiscalTrack">
                    </div>
                    <h2 id="login-title">{{ config('app.name', 'FiscalTrack') }}</h2>
                    <p>Connectez-vous à votre espace sécurisé</p>
                </header>

                @if (session('status'))
                    <p class="status-text" role="status">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 6 10-6"/></svg>
                            Adresse e-mail
                        </label>
                        <input type="email" id="email" name="email" placeholder="Entrez votre adresse e-mail" value="{{ old('email') }}" autocomplete="username" aria-describedby="email-hint{{ $errors->has('email') ? ' email-error' : '' }}" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required autofocus>
                        <p class="field-hint" id="email-hint">Identifiant attendu : votre adresse e-mail complète, par exemple nom@entreprise.com.</p>
                        @error('email')
                            <p class="error-text" id="email-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            Mot de passe
                        </label>
                        <div class="password-wrap">
                            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" autocomplete="current-password" aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>
                            <button type="button" class="toggle-eye" id="togglePasswordVisibility" onclick="toggleVisibility('password')" aria-label="Afficher le mot de passe" aria-controls="password" aria-pressed="false" title="Afficher le mot de passe">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path id="password-eye-slash" d="m3 3 18 18"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="error-text" id="password-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">Se connecter</button>
                    <a class="forgot-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                </form>
            </div>
        </section>
    </main>

    <script>
        function toggleVisibility(inputId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById('togglePasswordVisibility');
            const isVisible = input.type === 'password';

            input.type = isVisible ? 'text' : 'password';
            button.classList.toggle('is-visible', isVisible);
            button.setAttribute('aria-pressed', String(isVisible));
            button.setAttribute('aria-label', isVisible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            button.setAttribute('title', isVisible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        }

        const loginForm = document.querySelector('.auth-right form');
        const loginSubmitBtn = loginForm ? loginForm.querySelector('.btn-submit') : null;
        if (loginForm && loginSubmitBtn) {
            const defaultLabel = loginSubmitBtn.textContent;
            loginForm.addEventListener('submit', function () {
                loginSubmitBtn.classList.add('is-loading');
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.setAttribute('aria-busy', 'true');
                loginSubmitBtn.textContent = 'Connexion en cours…';
            });
            window.addEventListener('pageshow', function () {
                loginSubmitBtn.classList.remove('is-loading');
                loginSubmitBtn.disabled = false;
                loginSubmitBtn.removeAttribute('aria-busy');
                loginSubmitBtn.textContent = defaultLabel;
            });
        }
    </script>
</body>
</html>
