<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Campus dining menu and meal suggestions">
    <title>@yield('title') · E-Mensa</title>
    <link rel="stylesheet" href="/css/emensa.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/">E<span>·</span>Mensa <small>Campus Dining</small></a>
        <nav aria-label="Hauptnavigation">
            <a href="/#speisen">Speiseplan</a>
            <a href="/wunschgericht">Wunschgericht</a>
            @if ($userName)
                <span class="account">{{ $userName }}</span>
                <form action="/abmeldung" method="post"><input type="hidden" name="csrf" value="{{ $csrf }}"><button class="nav-button" type="submit">Abmelden</button></form>
            @else
                <a class="nav-button" href="/anmeldung">Anmelden</a>
            @endif
        </nav>
    </header>
    <main class="page">@yield('content')</main>
    <footer class="site-footer"><span>E-Mensa · Campus Dining</span><span>Entwickelt von Yasser Ait Jillali &amp; Yasser Katayfji</span></footer>
</body>
</html>
