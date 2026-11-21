<section aria-labelledby="comments-title">
    <h2 id="comments-title">Комментарии</h2>
    @foreach ($errors->get('body') as $error)
        <p role="alert">{{ $error }}</p>
    @endforeach
    @forelse ($article->comments as $comment)
        <article>
            <p style="white-space: pre-wrap">{{ $comment->body }}</p>
            <details>
                <summary>Редактировать комментарий</summary>
                <form method="POST" action="{{ route('comments.update', [$article, $comment]) }}">
                    @csrf
                    @method('PUT')
                    <label>Текст <textarea name="body" maxlength="3000" required>{{ $comment->body }}</textarea></label>
                    <button type="submit">Сохранить</button>
                </form>
            </details>
            <form method="POST" action="{{ route('comments.destroy', [$article, $comment]) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить комментарий</button>
            </form>
        </article>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    <form method="POST" action="{{ route('comments.store', $article) }}">
        @csrf
        <label for="comment-body">Новый комментарий</label><br>
        <textarea id="comment-body" name="body" rows="3" maxlength="3000" required>{{ old('body') }}</textarea>
        <button type="submit">Добавить</button>
    </form>
</section>
