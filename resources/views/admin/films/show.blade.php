@extends('admin.layouts.app')
@section('title', $film->title)
@section('content')
    <h1>{{ $film->title }}</h1>
    <section class="card">
        <p>Год: {{ $film->release_year ?? '—' }}</p>
        <p>Страна: {{ $film->country?->name ?? '—' }}</p>
        <p>Жанры: {{ $film->categories->pluck('name')->join(', ') ?: 'Не назначены' }}</p>
        <p>Средняя оценка: {{ $film->ratings_avg_score === null ? 'Нет оценок' : number_format($film->ratings_avg_score, 1).' / 10' }}</p>
        <div class="description">{{ $film->description ?: 'Описание отсутствует.' }}</div>
    </section>
    <div class="toolbar">
        <a href="{{ route('admin.films.edit', $film) }}">Изменить</a>
        <a href="{{ route('admin.films.categories.index', $film) }}">Управлять жанрами</a>
        <a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}">Отзывы фильма</a>
        <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}">Оценки фильма</a>
        <a href="{{ route('admin.films.index') }}">К списку</a>
    </div>
@endsection
