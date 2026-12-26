@extends('layout')
@section('title','Вход')
@section('content')
<h1>Вход в кабинет</h1><p class="portal-lead">Войдите, чтобы оценивать уроки и оставлять отзывы.</p>
<form class="portal-form" method="POST" action="{{ route('login') }}">@csrf
<label for="email">Электронная почта</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
@error('email')<p class="portal-error">{{ $message }}</p>@enderror
<label for="password">Пароль</label><input id="password" type="password" name="password" required autocomplete="current-password">
@error('password')<p class="portal-error">{{ $message }}</p>@enderror
<button class="button" type="submit">Войти</button>
<p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</form>
@endsection
