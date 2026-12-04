@props(['title'])

<section class="surface auth-panel" aria-labelledby="auth-title">
    <div class="auth-content">
        <header class="page-heading">
            <h1 id="auth-title">{{ $title }}</h1>
        </header>

        {{ $slot }}
    </div>
    <img class="auth-photo" src="{{ asset('images/wireframe-preview.jpg') }}" alt="">
</section>
