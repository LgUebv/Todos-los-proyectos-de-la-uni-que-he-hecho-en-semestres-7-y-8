<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mi aplicacion - @yield('title')</title>
</head>
<body>
    <header>
        @include('partials.nav')
    </header>
    <main>
        @yield('content')
`    </main>
    <footer>
        <p>Todos los derechos reservados</p>
    </footer>
</body>
</html>
