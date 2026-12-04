<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Портал «Конференции.РФ»</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Конференции.РФ</a>
        <div class="d-flex align-items-center gap-2">
            @if(session('is_admin'))
                <span class="navbar-text text-white me-2">Администратор (Admin26)</span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Выйти</button>
                </form>
            @elseif(auth()->check())
                <a href="{{ route('cabinet') }}" class="btn btn-outline-light btn-sm">Личный кабинет</a>
                <a href="{{ route('apply') }}" class="btn btn-light btn-sm">Забронировать помещение</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Вход</a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm">Регистрация</a>
            @endif
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
