<section class="comments article-comments" aria-labelledby="comments-title">
    <h2 id="comments-title">Комментарии</h2>
    @forelse ($article->approvedComments as $comment)
        <article class="comment-card">
            <p class="comment-meta"><strong>{{ $comment->user->name }}</strong></p>
            <p class="comment-body">{{ $comment->body }}</p>
            <div class="comment-actions">
                @can('update', $comment)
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
                @endcan
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', [$article, $comment]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="comment-danger" type="submit">Удалить комментарий</button>
                    </form>
                @endcan
            </div>
        </article>
    @empty
        <p class="comments-empty">Комментариев пока нет.</p>
    @endforelse

    @can('create', App\Models\Comment::class)
        <form class="comment-form comment-composer" method="POST" action="{{ route('comments.store', $article) }}">
            @csrf
            <label for="comment-body">Новый комментарий</label>
            <textarea id="comment-body" name="body" rows="3" maxlength="3000" required>{{ old('body') }}</textarea>
            @error('body')
                <p class="comment-error" role="alert">{{ $message }}</p>
            @enderror
            <button class="comment-primary" type="submit">Добавить</button>
        </form>
    @endcan
</section>
