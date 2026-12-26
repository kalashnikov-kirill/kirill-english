<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Учебные материалы') • Kirill English</title>
<link rel="icon" href="/assets/favicon.png"><link rel="stylesheet" href="/assets/styles.css"><link rel="stylesheet" href="/assets/portal.css">
</head>
<body>
<header class="site-header"><div class="wrap header-inner">
<a class="brand" href="/"><span>kk.</span> Kirill English</a>
<nav aria-label="Основное меню"><a href="/">Главная</a><a href="/lessons">Уроки</a><a href="/#booking">Запись</a>
@auth <a href="/account">Мой кабинет</a> @else <a href="/login">Вход</a> @endauth
</nav>
@auth <form method="post" action="{{ route('logout') }}">@csrf<button class="button button-outline" type="submit">Выйти</button></form>
@else <a class="button button-outline" href="/register">Регистрация</a> @endauth
</div></header>
<main class="wrap portal-main" id="main">
@if(session('success'))<p class="portal-notice" role="status">{{ session('success') }}</p>@endif
@yield('content')
</main>
<footer><div class="wrap footer-inner"><a class="brand" href="/"><span>kk.</span> Kirill English</a><p>Учебный проект • <a href="/admin">Администрирование</a></p></div></footer>
</body></html>
