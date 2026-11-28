<?php

// Reuse the configured local camp logo; installations without one keep the browser default.
if (is_file(dirname(__DIR__, 2) . '/public/assets/brand/camp-logo.png')) {
    echo '<link rel="icon" type="image/png" href="/assets/brand/camp-logo.png">';
}
