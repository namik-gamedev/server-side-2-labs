<section class="comments article-comments" aria-labelledby="comments-title">
    <h2 id="comments-title">Комментарии</h2>
    @foreach ($errors->get('body') as $error)
        <p class="comment-error" role="alert">{{ $error }}</p>
    @endforeach
    @forelse ($article->comments as $comment)
        <article class="comment-card">
            <p class="comment-body">{{ $comment->body }}</p>
            <div class="comment-actions">
                <details class="comment-edit">
                    <summary>Редактировать комментарий</summary>
                    <form class="comment-form" method="POST" action="{{ route('comments.update', [$article, $comment]) }}">
                        @csrf
                        @method('PUT')
                        <label for="comment-edit-{{ $comment->id }}">Текст</label>
                        <textarea id="comment-edit-{{ $comment->id }}" name="body" rows="3" maxlength="3000" required>{{ $comment->body }}</textarea>
                        <button class="comment-primary" type="submit">Сохранить</button>
                    </form>
                </details>
                <form method="POST" action="{{ route('comments.destroy', [$article, $comment]) }}">
                    @csrf
                    @method('DELETE')
                    <button class="comment-danger" type="submit">Удалить комментарий</button>
                </form>
            </div>
        </article>
    @empty
        <p class="comments-empty">Комментариев пока нет.</p>
    @endforelse

    <form class="comment-form comment-composer" method="POST" action="{{ route('comments.store', $article) }}">
        @csrf
        <label for="comment-body">Новый комментарий</label>
        <textarea id="comment-body" name="body" rows="3" maxlength="3000" required>{{ old('body') }}</textarea>
        <button class="comment-primary" type="submit">Добавить</button>
    </form>
</section>
