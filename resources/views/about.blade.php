@extends('layouts.app')

@section('title', 'О нас')

@section('content')
    <section class="info-layout">
        <div class="info-copy">
            <header class="page-heading">
                <h1>О нас</h1>
            </header>
            <p>«Веб-практика» — учебный проект по серверной веб-разработке в Московском Политехе.</p>
            <p>На примере новостного сайта мы изучаем Laravel, работу с базой данных и публикацию материалов с обложками.</p>
            <a class="button button-primary" href="{{ route('home') }}">К новостям <span aria-hidden="true">→</span></a>
        </div>
        <img class="info-photo" src="{{ asset('images/workspace-preview.jpg') }}"
            alt="Открытый ноутбук и блокнот на столе в мастерской">
    </section>
@endsection
