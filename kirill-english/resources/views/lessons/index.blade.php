@extends('layout')
@section('title','Учебные материалы')
@section('content')
<p class="eyebrow">Практика английского</p>
<h1>Учебные материалы</h1>
<p class="portal-lead">Изучайте правила, примеры и упражнения в удобном темпе. @guest Зарегистрируйтесь, чтобы оставить оценку и комментарий. @endguest</p>
<form class="portal-filter" action="{{ route('lessons.index') }}">
<label for="level">Уровень английского</label>
<select id="level" name="level"><option value="">Все уровни</option>@foreach(['A1','A2','B1','B2','C1','C2'] as $item)<option value="{{ $item }}" @selected($item===$level)>{{ $item }}</option>@endforeach</select>
<button class="button" type="submit">Показать</button>
</form>
<div class="portal-grid">
@forelse($lessons as $lesson)
<article class="portal-card"><div class="portal-meta"><span class="portal-level">{{ $lesson->level }}</span><span>{{ $lesson->approved_reviews_count ? number_format($lesson->approved_reviews_avg_rating,1).' / 5 · '.$lesson->approved_reviews_count.' отзыв(ов)' : 'Пока нет оценок' }}</span></div>
<h2><a href="{{ route('lessons.show',$lesson) }}">{{ $lesson->title }}</a></h2><p>{{ $lesson->summary }}</p><a class="text-link" href="{{ route('lessons.show',$lesson) }}">Читать урок →</a></article>
@empty <p>Пока нет уроков для этого уровня.</p>@endforelse
</div>
@if($lessons->hasPages())<div class="portal-pagination">@if($lessons->previousPageUrl())<a href="{{ $lessons->previousPageUrl() }}">← Назад</a>@endif <span>Страница {{ $lessons->currentPage() }} из {{ $lessons->lastPage() }}</span> @if($lessons->nextPageUrl())<a href="{{ $lessons->nextPageUrl() }}">Вперёд →</a>@endif</div>@endif
@endsection
