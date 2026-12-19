@extends('adminlte::auth.passwords.reset')

@section('title', 'FiscalTrack — Nouveau mot de passe')

@push('css')
    <style>
        .login-logo{display:none!important;}
        @media (max-width:480px){.login-box{width:calc(100% - 24px)!important;margin:16px auto!important;}}
    </style>
@endpush

@section('auth_footer')
    <a class="password-page-return" href="{{ route('login') }}">← Retour à la connexion</a>
@stop

@push('js')
    <script>
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn) return;
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
                btn.textContent = 'Réinitialisation en cours…';
            });
        });
    </script>
@endpush