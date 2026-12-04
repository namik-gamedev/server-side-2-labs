<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
