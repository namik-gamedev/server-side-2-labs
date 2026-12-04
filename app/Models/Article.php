<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    protected $fillable = ['title', 'body', 'image_path', 'image_preview_path'];

    private const DEFAULT_COVERS = ['workspace', 'wireframe', 'keyboard'];

    public function imageUrl(bool $preview = false): string
    {
        $path = $preview ? $this->image_preview_path : $this->image_path;

        if ($path !== null) {
            return asset('storage/'.$path);
        }

        $cover = self::DEFAULT_COVERS[$this->getKey() % count(self::DEFAULT_COVERS)];
        $suffix = $preview ? '-preview' : '';

        return asset("images/{$cover}{$suffix}.jpg");
    }

    /** @return HasMany<Comment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** @return HasMany<Comment, $this> */
    public function approvedComments(): HasMany
    {
        return $this->comments()->whereNotNull('approved_at')->oldest('id');
    }

    /** @return HasMany<ArticleView, $this> */
    public function views(): HasMany
    {
        return $this->hasMany(ArticleView::class);
    }
}
