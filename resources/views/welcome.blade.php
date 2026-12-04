@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Добро пожаловать на наш сайт!</h1>

    @if ($items)
        <div class="table-scroll" role="region" aria-label="Статьи" tabindex="0">
            <table class="original-articles">
                <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Дата</th>
                        <th scope="col">Название</th>
                        <th scope="col">Описание</th>
                        <th scope="col">Изображение</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['date'] }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['desc'] }}</td>
                            <td>
                                <a href="{{ route('gallery', ['index' => $index]) }}">
                                    <img src="{{ asset('images/'.$item['preview_image']) }}" alt="{{ $item['name'] }}" width="150">
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Данные отсутствуют.</p>
    @endif
@endsection
