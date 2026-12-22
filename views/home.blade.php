@extends('layouts.layout')
@section('title')
    Speiseplan
@endsection
@section('content')
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">Frisch auf den Campus</p>
            <h1>Was gibt's heute?</h1>
            <p>Entdecke die Gerichte unserer Mensa, vergleiche Preise und teile deine Ideen für den Speiseplan.</p>
            <a class="button" href="#speisen">Zum Speiseplan</a>
        </div>
        <img src="/img/campus.png" alt="Mensa Academica in Aachen">
    </section>
    <section class="menu-section" id="speisen">
        <div class="section-heading">
            <div><p class="eyebrow">Speiseplan</p><h2>Unsere Gerichte</h2></div>
            <form action="/" method="get" class="filter">
                <label for="category">Kategorie</label>
                <select id="category" name="category">
                    <option value="">Alle Gerichte</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}" @if ((int) $category['id'] === $selectedCategory) selected @endif>{{ $category['name'] }}</option>
                    @endforeach
                </select>
                <button class="button button-small" type="submit">Filtern</button>
            </form>
        </div>
        @if (empty($dishes))
            <p class="empty">Keine Gerichte in dieser Kategorie gefunden.</p>
        @else
            <div class="dish-grid">
                @foreach ($dishes as $dish)
                    <article class="dish-card">
                        <img src="/img/gerichte/{{ $dish['image'] }}" alt="{{ $dish['name'] }}" loading="lazy">
                        <div class="dish-body">
                            <div class="dish-tags"><span>{{ $dish['kategorien'] ?? 'Gericht' }}</span>
                            @if ($dish['vegan']) <span>Vegan</span> @elseif ($dish['vegetarisch']) <span>Vegetarisch</span> @endif</div>
                            <h3>{{ $dish['name'] }}</h3>
                            <p>{{ $dish['beschreibung'] }}</p>
                            <p class="allergens">Allergene: {{ $dish['allergene'] ?: 'Keine angegeben' }}</p>
                            <div class="prices"><div><small>Studierende</small><strong>{{ number_format($dish['preisintern'], 2, ',', '.') }} €</strong></div><div><small>Gäste</small><strong>{{ number_format($dish['preisextern'], 2, ',', '.') }} €</strong></div></div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
    <section class="idea-panel"><div><p class="eyebrow">Deine Mensa</p><h2>Was fehlt auf dem Speiseplan?</h2><p>Schlage dein Lieblingsgericht vor.</p></div><a class="button" href="/wunschgericht">Gericht vorschlagen</a></section>
@endsection
