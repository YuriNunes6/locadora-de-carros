<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Locadora')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar .nav-link {
            color: #fff;
            transition: color 0.2s; 
        }

        .navbar .nav-link:hover {
            color: #ffc107;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Locadora de Veículos</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('clientes.index') }}">Clientes</a>
            <a class="nav-link" href="{{ route('carros.index') }}">Carros</a>
            <a class="nav-link" href="{{ route('alugueis.index') }}">Aluguéis</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
