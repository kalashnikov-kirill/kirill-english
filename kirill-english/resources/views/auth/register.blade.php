@extends('layout')
@section('title','Регистрация')
@section('content')
<h1>Регистрация ученика</h1><p class="portal-lead">Создайте аккаунт, чтобы оставлять отзывы об уроках.</p>
<form class="portal-form" method="POST" action="{{ route('register') }}">@csrf
<label for="name">Имя</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" autofocus>
@error('name')<p class="portal-error">{{ $message }}</p>@enderror
<label for="email">Электронная почта</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
@error('email')<p class="portal-error">{{ $message }}</p>@enderror
<label for="password">Пароль (не менее 8 символов)</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
@error('password')<p class="portal-error">{{ $message }}</p>@enderror
<label for="password-confirm">Повторите пароль</label><input id="password-confirm" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
<button class="button" type="submit">Зарегистрироваться</button>
<p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
</form>
@endsection
