<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ArticleImageStorage
{
    private const PREVIEW_EDGE = 960;

    /** @return array{image_path: string, image_preview_path: string} */
    public function store(UploadedFile $file): array
    {
        $extension = $file->extension();
        $name = 'articles/'.Str::uuid();
        $paths = [
            'image_path' => "{$name}.{$extension}",
            'image_preview_path' => "{$name}-preview.webp",
        ];
        $preview = $this->makePreview($file);
        $disk = Storage::disk('public');

        try {
            if (! $disk->putFileAs('', $file, $paths['image_path'])
                || ! $disk->put($paths['image_preview_path'], $preview)) {
                throw new RuntimeException('Could not write the article image and preview.');
            }
        } catch (Throwable $exception) {
            $this->delete($paths);
            report($exception);

            throw ValidationException::withMessages(['image' => 'Не удалось сохранить изображение. Попробуйте ещё раз.']);
        }

        return $paths;
    }

    /** @param array<string, string|null> $paths */
    public function delete(array $paths): void
    {
        try {
            if (! Storage::disk('public')->delete(array_filter($paths))) {
                throw new RuntimeException('Could not remove article image files.');
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function makePreview(UploadedFile $file): string
    {
        $original = @imagecreatefromstring($file->get());

        if ($original === false) {
            throw ValidationException::withMessages(['image' => 'Не удалось прочитать изображение. Выберите другой файл.']);
        }

        $scale = min(1, self::PREVIEW_EDGE / max(imagesx($original), imagesy($original)));
        $preview = imagescale(
            $original,
            max(1, (int) round(imagesx($original) * $scale)),
            max(1, (int) round(imagesy($original) * $scale)),
        );
        unset($original);

        $orientation = $file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')
            ? (@exif_read_data($file->getPathname())['Orientation'] ?? 1)
            : 1;

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($preview, IMG_FLIP_HORIZONTAL);
        }

        $rotation = match ($orientation) {
            3, 4 => 180,
            5, 8 => 90,
            6, 7 => -90,
            default => 0,
        };

        if ($rotation !== 0) {
            $preview = imagerotate($preview, $rotation, 0);
        }

        imagesavealpha($preview, true);
        ob_start();

        try {
            $encoded = imagewebp($preview, null, 82);
        } finally {
            $contents = ob_get_clean();
        }

        if (! $encoded || ! $contents) {
            throw ValidationException::withMessages(['image' => 'Не удалось создать превью. Выберите другой файл.']);
        }

        return $contents;
    }
}
