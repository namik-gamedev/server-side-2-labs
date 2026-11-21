<section aria-labelledby="comments-title">
    <h2 id="comments-title">Комментарии</h2>
    @forelse ($article->approvedComments as $comment)
        <article>
            <strong>{{ $comment->user->name }}</strong>
            <p style="white-space: pre-wrap">{{ $comment->body }}</p>
            @can('update', $comment)
                <details>
                    <summary>Редактировать комментарий</summary>
                    <form method="POST" action="{{ route('comments.update', [$article, $comment]) }}">
                        @csrf
                        @method('PUT')
                        <label>Текст <textarea name="body" maxlength="3000" required>{{ $comment->body }}</textarea></label>
                        <button type="submit">Сохранить</button>
                    </form>
                </details>
            @endcan
            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', [$article, $comment]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить комментарий</button>
                </form>
            @endcan
        </article>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    @can('create', App\Models\Comment::class)
        <form method="POST" action="{{ route('comments.store', $article) }}">
            @csrf
            <label for="comment-body">Новый комментарий</label><br>
            <textarea id="comment-body" name="body" rows="3" maxlength="3000" required>{{ old('body') }}</textarea>
            @error('body')
                <p role="alert">{{ $message }}</p>
            @enderror
            <button type="submit">Добавить</button>
        </form>
    @endcan
</section>
