@extends('admin.layouts.app')
@section('title', $film->exists ? 'Редактирование фильма' : 'Новый фильм')
@section('content')
    <h1>{{ $film->exists ? 'Редактирование фильма' : 'Новый фильм' }}</h1>
    <form class="card" method="POST" action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
        @csrf
        @if ($film->exists) @method('PUT') @endif
        <label for="title">Название</label>
        <input id="title" name="title" maxlength="255" value="{{ old('title', $film->title) }}" required>
        <label for="description">Описание</label>
        <textarea id="description" name="description" rows="6" maxlength="20000">{{ old('description', $film->description) }}</textarea>
        <label for="release_year">Год выпуска</label>
        <input id="release_year" name="release_year" type="number" min="1888" max="2100" value="{{ old('release_year', $film->release_year) }}">
        <label for="country_id">Страна</label>
        <select id="country_id" name="country_id" required>
            <option value="">Выберите страну</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>
                    {{ $country->name }}{{ $country->trashed() ? ' (удалена)' : '' }}
                </option>
            @endforeach
        </select>
        <p>Жанры назначаются на отдельной странице после сохранения фильма.</p>
        <div class="toolbar"><button>Сохранить</button><a href="{{ route('admin.films.index') }}">Отмена</a></div>
    </form>
@endsection
