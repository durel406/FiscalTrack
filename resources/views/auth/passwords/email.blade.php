@extends('adminlte::auth.passwords.email')

@section('title', 'FiscalTrack — Mot de passe oublié')

@push('css')
    <style>
        .login-logo{display:none!important;}
    </style>
@endpush

@section('auth_footer')
    <a class="password-page-return" href="{{ route('login') }}">← Retour à la connexion</a>
@stop