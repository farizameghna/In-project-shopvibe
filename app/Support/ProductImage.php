<?php

namespace App\Support;

use Illuminate\Support\Str;

class ProductImage
{
    /**
     * Find a bundled image in public/images/products whose file name
     * (e.g. "fresh-apple") is contained in the product's slug.
     * The longest matching file name wins.
     */
    public static function local(string $name): ?string
    {
        $slug = Str::slug($name);
        $best = null;

        foreach (glob(public_path('images/products/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $file) {
            $stem = pathinfo($file, PATHINFO_FILENAME);
            if (str_contains($slug, $stem) && ($best === null || strlen($stem) > strlen($best[0]))) {
                $best = [$stem, basename($file)];
            }
        }

        return $best ? asset('images/products/' . $best[1]) : null;
    }
}
