@extends('adminlte::auth.passwords.reset')

@section('title', 'FiscalTrack — Nouveau mot de passe')

@section('auth_footer')
    <a class="password-page-return" href="{{ route('login') }}">← Retour à la connexion</a>
@stop