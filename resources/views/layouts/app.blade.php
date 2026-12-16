<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Productos') · {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark mb-4" style="background:#A90046;">
        <div class="container">
            <a class="navbar-brand" href="{{ route('productos.index') }}">{{ config('app.name') }}</a>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('exito'))
            <div class="alert alert-success">{{ session('exito') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>
