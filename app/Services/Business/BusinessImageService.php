<?php

namespace App\Services\Business;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class BusinessImageService
{
    private const MAX_DIMENSION = 1600;

    /**
     * @var array<string, int>
     */
    private const VARIANTS = [
        'thumb' => 320,
        'medium' => 960,
    ];

    /**
     * @return array{path:string,variants:array<string,string>}
     */
    public function storeImage(UploadedFile $file, string $directory): array
    {
        $image = $this->readImage($file);

        try {
            $main = $this->constrain($image, self::MAX_DIMENSION);
            try {
                $baseName = (string) Str::uuid();
                $path = $this->writeWebp($main, $directory, $baseName);

                $variants = [];
                foreach (self::VARIANTS as $name => $maxDimension) {
                    $variant = $this->constrain($image, $maxDimension);
                    try {
                        $variants[$name] = $this->writeWebp($variant, $directory, "{$baseName}-{$name}");
                    } finally {
                        if ($variant !== $image) {
                            imagedestroy($variant);
                        }
                    }
                }

                return [
                    'path' => $path,
                    'variants' => $variants,
                ];
            } finally {
                if ($main !== $image) {
                    imagedestroy($main);
                }
            }
        } finally {
            imagedestroy($image);
        }
    }

    /**
     * @param  array<string, string>|null  $variants
     */
    public function deleteImage(?string $path, ?array $variants = null): void
    {
        $paths = [];

        if (is_string($path) && $path !== '') {
            $paths[] = $path;
        }

        if (is_array($variants)) {
            foreach ($variants as $variant) {
                if (is_string($variant) && $variant !== '') {
                    $paths[] = $variant;
                }
            }
        }

        $paths = array_values(array_unique($paths));

        if ($paths !== []) {
            Storage::disk('public')->delete($paths);
        }
    }

    /**
     * @return array<string, string>
     */
    public function variantsFor(string $path): array
    {
        if (! str_ends_with($path, '.webp')) {
            return [];
        }

        $base = substr($path, 0, -5);
        $variants = [];

        foreach (array_keys(self::VARIANTS) as $name) {
            $variants[$name] = "{$base}-{$name}.webp";
        }

        return $variants;
    }

    private function readImage(UploadedFile $file): GdImage
    {
        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new InvalidArgumentException('Arquivo de imagem inválido.');
        }

        $contents = file_get_contents($realPath);
        if ($contents === false || $contents === '') {
            throw new InvalidArgumentException('Não foi possível ler o arquivo de imagem.');
        }

        $image = @imagecreatefromstring($contents);
        if (! $image instanceof GdImage) {
            throw new InvalidArgumentException('Formato de imagem não suportado.');
        }

        imagealphablending($image, true);
        imagesavealpha($image, true);

        return $image;
    }

    private function constrain(GdImage $image, int $maxDimension): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $largest = max($width, $height);

        if ($largest <= $maxDimension) {
            $copy = imagecreatetruecolor($width, $height);
            if (! $copy instanceof GdImage) {
                throw new RuntimeException('Não foi possível processar a imagem.');
            }
            $this->prepareCanvas($copy);
            imagecopy($copy, $image, 0, 0, 0, 0, $width, $height);

            return $copy;
        }

        $scale = $maxDimension / $largest;
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        if (! $resized instanceof GdImage) {
            throw new RuntimeException('Não foi possível processar a imagem.');
        }
        $this->prepareCanvas($resized);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    private function prepareCanvas(GdImage $image): void
    {
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
        if ($transparent !== false) {
            imagefilledrectangle($image, 0, 0, imagesx($image), imagesy($image), $transparent);
        }
        imagealphablending($image, true);
    }

    private function writeWebp(GdImage $image, string $directory, string $baseName): string
    {
        $path = trim($directory, '/').'/'.$baseName.'.webp';
        $tmp = tempnam(sys_get_temp_dir(), 'bizimg');

        if ($tmp === false) {
            throw new RuntimeException('Não foi possível criar arquivo temporário para imagem.');
        }

        try {
            if (! imagewebp($image, $tmp, 82)) {
                throw new RuntimeException('Não foi possível gerar imagem WebP.');
            }

            $contents = file_get_contents($tmp);
            if ($contents === false) {
                throw new RuntimeException('Não foi possível ler imagem gerada.');
            }

            Storage::disk('public')->put($path, $contents);
        } finally {
            @unlink($tmp);
        }

        return $path;
    }
}
