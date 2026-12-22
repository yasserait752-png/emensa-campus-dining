@extends('layouts.layout')
@section('title')
    Anmelden
@endsection
@section('content')
    <section class="form-card">
        <p class="eyebrow">Konto</p><h1>Willkommen zurück.</h1><p>Melde dich bei E-Mensa an.</p>
        @if ($error)<p class="alert" role="alert">{{ $error }}</p>@endif
        <form action="/anmeldung" method="post" class="stack">
            <input type="hidden" name="csrf" value="{{ $csrf }}">
            <label for="email">E-Mail-Adresse</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="254">
            <label for="password">Passwort</label><input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit" class="button">Anmelden</button>
        </form>
        <a class="back-link" href="/">Zurück zum Speiseplan</a>
    </section>
@endsection
