@props(['title'])

<section class="surface auth-panel" aria-labelledby="auth-title">
    <h1 id="auth-title">{{ $title }}</h1>
    {{ $slot }}
</section>
