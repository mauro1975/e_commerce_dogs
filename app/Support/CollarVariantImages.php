<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class CollarVariantImages
{
    public static function isCollarCategorySlug(?string $slug): bool
    {
        return in_array($slug, ['collari', 'collars'], true);
    }

    public static function isHarnessCategorySlug(?string $slug): bool
    {
        return in_array($slug, ['pettorine', 'harnesses'], true);
    }

  /** Collari e pettorine: galleria per colore × taglia. */
    public static function categoryUsesPerSizeImages(?string $slug): bool
    {
        return self::isCollarCategorySlug($slug) || self::isHarnessCategorySlug($slug);
    }

    /**
     * Anteprima unica in griglia categoria: prima foto della prima taglia con immagine, non tutta la galleria.
     *
     * @param  array<string, mixed>  $colorEntry
     * @param  list<string>  $sizeOrder
     */
    public static function listingThumbnailForColor(array $colorEntry, array $sizeOrder = []): ?string
    {
        $bySize = $colorEntry['images_by_size'] ?? [];
        if (is_array($bySize) && $bySize !== []) {
            $keys = $sizeOrder !== [] ? $sizeOrder : array_keys($bySize);
            foreach ($keys as $size) {
                $list = $bySize[$size] ?? null;
                if (! is_array($list)) {
                    continue;
                }
                foreach ($list as $path) {
                    if (is_string($path) && $path !== '') {
                        return $path;
                    }
                }
            }
        }

        if (! empty($colorEntry['image']) && is_string($colorEntry['image'])) {
            return $colorEntry['image'];
        }

        foreach ($colorEntry['images'] ?? [] as $path) {
            if (is_string($path) && $path !== '') {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $colorEntry
     * @return list<string>
     */
    /**
     * @param  list<string>  $sizeOrder
     * @return list<string>
     */
    public static function pathsForColorAndSize(array $colorEntry, ?string $size, array $sizeOrder = []): array
    {
        $bySize = $colorEntry['images_by_size'] ?? [];
        if (! is_array($bySize)) {
            $bySize = [];
        }

        $usesPerSize = $bySize !== [];

        if ($size !== null && $size !== '') {
            if (! empty($bySize[$size]) && is_array($bySize[$size])) {
                return array_values(array_filter($bySize[$size], fn ($p) => is_string($p) && $p !== ''));
            }

            if ($usesPerSize) {
                return [];
            }
        }

        if ($usesPerSize) {
            $keys = $sizeOrder !== [] ? $sizeOrder : array_keys($bySize);
            foreach ($keys as $sizeKey) {
                if (empty($bySize[$sizeKey]) || ! is_array($bySize[$sizeKey])) {
                    continue;
                }
                $paths = array_values(array_filter($bySize[$sizeKey], fn ($p) => is_string($p) && $p !== ''));
                if ($paths !== []) {
                    return $paths;
                }
            }

            return [];
        }

        if (! empty($colorEntry['images']) && is_array($colorEntry['images'])) {
            return array_values(array_filter($colorEntry['images'], fn ($p) => is_string($p) && $p !== ''));
        }

        if (! empty($colorEntry['image']) && is_string($colorEntry['image'])) {
            return [$colorEntry['image']];
        }

        return [];
    }

    /**
     * @param  list<array<string, mixed>>  $colors
     * @param  list<string>  $sizes
     * @return array<string, array<string, list<string>>>
     */
    public static function pdpAssetMap(array $colors, array $sizes, callable $assetUrl): array
    {
        $map = [];
        foreach ($colors as $col) {
            if (! is_array($col)) {
                continue;
            }
            $name = (string) ($col['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $map[$name] = [];
            foreach ($sizes as $size) {
                $size = (string) $size;
                $paths = self::pathsForColorAndSize($col, $size, $sizes);
                if ($paths !== []) {
                    $map[$name][$size] = array_map($assetUrl, $paths);
                }
            }
        }

        return $map;
    }

    /**
     * @param  array<string, list<string>>  $imagesBySize
     * @param  list<string>  $sizeOrder
     * @return list<string>
     */
    public static function flattenGalleryPaths(array $imagesBySize, array $sizeOrder): array
    {
        $out = [];
        foreach ($sizeOrder as $size) {
            foreach ($imagesBySize[$size] ?? [] as $path) {
                if (is_string($path) && $path !== '' && ! in_array($path, $out, true)) {
                    $out[] = $path;
                }
            }
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $entry
     * @param  list<string>  $selectedSizes
     */
    public static function applySizeImagesToEntry(
        array $entry,
        string $colorName,
        array $selectedSizes,
        array $existingBySize,
        Request $request,
        string $uploadDir
    ): array {
        $imagesBySize = [];
        foreach ($selectedSizes as $size) {
            $size = (string) $size;
            $current = is_array($existingBySize[$size] ?? null) ? $existingBySize[$size] : [];

            $toDelete = $request->input("delete_color_size_images.{$colorName}.{$size}", []);
            if (! is_array($toDelete)) {
                $toDelete = [];
            }
            foreach ($toDelete as $delPath) {
                if (! is_string($delPath) || $delPath === '') {
                    continue;
                }
                $abs = public_path($delPath);
                if (file_exists($abs)) {
                    @unlink($abs);
                }
                $current = array_values(array_filter($current, fn ($p) => $p !== $delPath));
            }

            $files = $request->file("color_size_images.{$colorName}.{$size}") ?? [];
            if (! is_array($files)) {
                $files = [$files];
            }
            /** @var UploadedFile|null $file */
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                    $file->move($uploadDir, $filename);
                    $current[] = 'images/products/'.$filename;
                }
            }

            if ($current !== []) {
                $imagesBySize[$size] = array_values($current);
            }
        }

        $entry['images_by_size'] = $imagesBySize;
        $flat = self::flattenGalleryPaths($imagesBySize, $selectedSizes);
        if ($flat !== []) {
            $entry['images'] = $flat;
            $entry['image'] = $flat[0];
        } else {
            unset($entry['images'], $entry['image']);
        }

        return $entry;
    }

    /**
     * @param  array<string, mixed>  $col
     * @return list<string>
     */
    public static function allPathsFromColorEntry(array $col): array
    {
        $paths = [];
        $bySize = $col['images_by_size'] ?? [];
        if (is_array($bySize)) {
            foreach ($bySize as $list) {
                if (! is_array($list)) {
                    continue;
                }
                foreach ($list as $p) {
                    if (is_string($p) && $p !== '' && ! in_array($p, $paths, true)) {
                        $paths[] = $p;
                    }
                }
            }
        }
        foreach ($col['images'] ?? [] as $p) {
            if (is_string($p) && $p !== '' && ! in_array($p, $paths, true)) {
                $paths[] = $p;
            }
        }
        if (! empty($col['image']) && is_string($col['image']) && ! in_array($col['image'], $paths, true)) {
            $paths[] = $col['image'];
        }

        return $paths;
    }

    /**
     * Rimuove i path eliminati dalla galleria anche da images_by_size.
     *
     * @param  list<string>  $deletedPaths
     */
    public static function stripDeletedPathsFromEntry(array $entry, array $deletedPaths): array
    {
        if ($deletedPaths === []) {
            return $entry;
        }
        if (! empty($entry['images_by_size']) && is_array($entry['images_by_size'])) {
            foreach ($entry['images_by_size'] as $size => $list) {
                if (! is_array($list)) {
                    continue;
                }
                $entry['images_by_size'][$size] = array_values(array_filter(
                    $list,
                    fn ($p) => ! in_array($p, $deletedPaths, true)
                ));
                if ($entry['images_by_size'][$size] === []) {
                    unset($entry['images_by_size'][$size]);
                }
            }
        }

        if (! empty($entry['images_by_size']) && is_array($entry['images_by_size'])) {
            $flat = self::flattenGalleryPaths($entry['images_by_size'], array_keys($entry['images_by_size']));
            if ($flat !== []) {
                $entry['images'] = $flat;
                $entry['image'] = $flat[0];
            } else {
                unset($entry['images'], $entry['image'], $entry['images_by_size']);
            }
        }

        return $entry;
    }
}