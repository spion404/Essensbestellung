<?php

declare(strict_types=1);

namespace App\View;

final class CatalogDetails
{
    public static function fromProduct(array $product): array
    {
        $details = json_decode((string) ($product['catalog_details'] ?? ''), true);
        return is_array($details) ? $details : [];
    }
}
