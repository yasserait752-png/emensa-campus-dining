@extends('layouts.layout')
@section('title')
    Wunschgericht
@endsection
@section('content')
    <section class="form-card">
        <p class="eyebrow">Deine Mensa</p><h1>Dein Wunschgericht.</h1><p>Welche Speise würdest du gerne auf dem Speiseplan sehen?</p>
        @if ($message)<p class="notice" role="status">{{ $message }}</p>@endif
        @if ($errors)<ul class="alert" role="alert">@foreach($errors as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <form action="/wunschgericht" method="post" class="stack">
            <input type="hidden" name="csrf" value="{{ $csrf }}">
            <label for="name">Name</label><input id="name" name="name" required maxlength="100" value="{{ $values['name'] ?? '' }}">
            <label for="email">E-Mail-Adresse</label><input id="email" name="email" type="email" required maxlength="254" value="{{ $values['email'] ?? '' }}">
            <label for="dish">Gericht</label><input id="dish" name="dish" required maxlength="120" value="{{ $values['dish'] ?? '' }}">
            <label for="description">Beschreibung</label><textarea id="description" name="description" maxlength="1000" rows="4">{{ $values['description'] ?? '' }}</textarea>
            <button type="submit" class="button">Vorschlag senden</button>
        </form>
        <a class="back-link" href="/">Zurück zum Speiseplan</a>
    </section>
@endsection
