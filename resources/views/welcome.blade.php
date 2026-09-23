@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Добро пожаловать на наш сайт!</h1>

    @if(count($items) > 0)
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Изображение</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['date'] }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['desc'] }}</td>
                        <td>
                            <a href="{{ route('gallery', ['index' => $index]) }}">
                                <img src="{{ asset('images/' . $item['preview_image']) }}" alt="{{ $item['name'] }}" width="150">
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Данные отсутствуют.</p>
    @endif
@endsection