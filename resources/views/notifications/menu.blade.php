@php
    $notices = auth()->user()->unreadNotifications()
        ->where('type', App\Notifications\NewArticleNotification::class)->get();
@endphp
<details class="notification-menu">
    <summary class="button button-outline">Уведомления ({{ $notices->count() }})</summary>
    <ul>
        @forelse ($notices as $notice)
            <li>
                <form method="POST" action="{{ route('notifications.open', $notice->id) }}">
                    @csrf
                    <button class="button button-plain" type="submit">{{ $notice->data['title'] }}</button>
                </form>
            </li>
        @empty
            <li>Непрочитанных нет</li>
        @endforelse
    </ul>
</details>
