<?php

// $product, $catalogDetails and $escape are supplied by the calling view.
$productImageUrl = \App\View\ProductImage::url($product, $catalogDetails);
?>
<img
    class="product-thumbnail"
    src="<?= $escape($productImageUrl) ?>"
    alt=""
    width="56"
    height="56"
    loading="lazy"
    decoding="async"
    referrerpolicy="no-referrer"
    data-image-fallback="<?= \App\View\ProductImage::PLACEHOLDER ?>"
>
