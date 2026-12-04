<?php

namespace App\Http\Resources;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Article */
class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'image_url' => $this->imageUrl(),
            'image_preview_url' => $this->imageUrl(preview: true),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'comments' => $this->whenLoaded('approvedComments', fn () => $this->approvedComments->map(
                fn (Comment $comment): array => [
                    'id' => $comment->id,
                    'author' => $comment->user->name,
                    'body' => $comment->body,
                    'created_at' => $comment->created_at->toISOString(),
                ],
            )),
        ];
    }
}
