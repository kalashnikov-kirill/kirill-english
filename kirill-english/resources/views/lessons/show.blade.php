@extends('layout')
@section('title',$lesson->title)
@section('content')
<a class="text-link" href="{{ route('lessons.index') }}">← Все уроки</a>
<div class="portal-article">
<p class="portal-level">{{ $lesson->level }}</p><h1>{{ $lesson->title }}</h1><p class="portal-lead">{{ $lesson->summary }}</p>
<div class="portal-material">{{ $lesson->content }}</div>
</div>
<section class="portal-reviews">
<h2>Отзывы об уроке</h2>
<p>{{ $reviews->count() ? 'Средняя оценка: '.number_format($reviews->avg('rating'),1).' из 5' : 'Пока нет опубликованных отзывов.' }}</p>
@auth
<form class="portal-form" method="post" action="{{ route('reviews.store',$lesson) }}">@csrf
<h3>{{ $own ? 'Обновить свой отзыв' : 'Оставить отзыв' }}</h3>
@if($own)<p>Статус: {{ ['pending'=>'на модерации','approved'=>'опубликован','rejected'=>'отклонён'][$own->status] ?? $own->status }}. После изменения отзыв снова проверяется.</p>@endif
<label for="rating">Оценка</label><select name="rating" id="rating" required><option value="">Выберите</option>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected((int)old('rating',$own?->rating)===$i)>{{ $i }} из 5</option>@endfor</select>
@error('rating')<p class="portal-error">{{ $message }}</p>@enderror
<label for="comment">Комментарий</label><textarea name="comment" id="comment" rows="4" maxlength="1000" required>{{ old('comment',$own?->comment) }}</textarea>
@error('comment')<p class="portal-error">{{ $message }}</p>@enderror
<button class="button" type="submit">Отправить отзыв</button>
</form>
@else <p><a href="{{ route('login') }}">Войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>, чтобы оценить урок.</p>@endauth
@foreach($reviews as $review)<article class="portal-review"><strong>{{ $review->user->name }}</strong><span> · {{ $review->rating }}/5 · {{ $review->created_at->format('d.m.Y') }}</span><p>{{ $review->comment }}</p></article>@endforeach
</section>
@endsection
