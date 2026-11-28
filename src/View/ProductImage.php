<?php

declare(strict_types=1);

namespace App\View;

final class ProductImage
{
    public const PLACEHOLDER = '/assets/products/placeholder.svg';

    public static function url(array $product, array $details): string
    {
        $assetRoot = '/assets/products/';
        $directory = dirname(__DIR__, 2) . '/public' . $assetRoot;
        $sku = (string) ($product['article_number'] ?? '');
        $id = (int) ($product['id'] ?? 0);
        $stems = [];
        if ($id > 0) {
            $stems[] = (string) $id;
        }
        if (preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]{0,99}\z/', $sku) === 1) {
            $stems[] = 'sku-' . $sku;
        }

        foreach ($stems as $stem) {
            foreach (['webp', 'png', 'jpg', 'jpeg'] as $extension) {
                $file = $stem . '.' . $extension;
                if (is_file($directory . $file)) {
                    return $assetRoot . $file;
                }
            }
        }

        if (filter_var($_ENV['PRODUCT_REMOTE_IMAGES'] ?? false, FILTER_VALIDATE_BOOL)) {
            return self::migrosUrl((string) ($details['image_url'] ?? '')) ?? self::PLACEHOLDER;
        }
        return self::PLACEHOLDER;
    }

    public static function migrosUrl(string $value): ?string
    {
        $value = str_replace('{stack}', 'mo-boxed/v-w-240-h-240', trim($value));

        // The export contains two product-image path formats on the same CDN.
        // These are sent to the browser as img src; PHP never fetches the URL.
        $pattern = '#\Ahttps://image\.migros\.ch/'
            . '(?:d/(?:[A-Za-z0-9._-]+/)+[A-Za-z0-9%._~-]+'
            . '|mo-boxed/v-w-\d+-h-\d+/[a-f0-9]{40})'
            . '\.(?:avif|jpg|jpeg|png|webp)\z#i';

        return preg_match($pattern, $value) === 1 ? $value : null;
    }
}
