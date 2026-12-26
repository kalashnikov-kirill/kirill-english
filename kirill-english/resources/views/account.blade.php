@extends('layout')
@section('title','Мой кабинет')
@section('content')
<p class="eyebrow">Личный кабинет</p><h1>Здравствуйте, {{ auth()->user()->name }}!</h1>
<p class="portal-lead">Здесь можно проверить статус своих отзывов.</p>
<div class="portal-grid">@forelse($reviews as $review)<article class="portal-card">
<h2>@if($review->lesson->published)<a href="{{ route('lessons.show',$review->lesson) }}">{{ $review->lesson->title }}</a>@else {{ $review->lesson->title }} (урок скрыт) @endif</h2>
<p>{{ $review->rating }}/5 · {{ ['pending'=>'На модерации','approved'=>'Опубликован','rejected'=>'Отклонён'][$review->status] ?? $review->status }}</p><p>{{ $review->comment }}</p></article>
@empty <p>Вы пока не оставили отзывов.</p>@endforelse</div>
<p><a class="button" href="/lessons">Перейти к урокам</a></p>
@endsection
