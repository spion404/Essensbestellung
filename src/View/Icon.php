<?php

declare(strict_types=1);

namespace App\View;

final class Icon
{
    public static function render(string $name): string
    {
        $path = match ($name) {
            'login' => 'M4 12h12m-5-5 5 5-5 5M14 4h6v16h-6',
            'users' => 'M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m6 0v-2a4 4 0 0 0-4-4M12 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm4-3a3 3 0 0 1 0 6',
            'admin' => 'M12 3 4 6v5c0 4 3 7 8 10 5-3 8-6 8-10V6l-8-3Zm-4 9 3 3 5-5',
            'check' => 'm4 12 5 5L20 6',
            'edit' => 'm4 16-1 5 5-1L20 8l-4-4L4 16Zm9-9 4 4',
            'save' => 'M4 4h13l3 3v13H4V4Zm4 0v6h8V4M7 20v-6h10v6',
            'download' => 'M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4',
            'upload' => 'M12 15V3m-5 5 5-5 5 5M4 16v4h16v-4',
            'plus' => 'M12 5v14M5 12h14',
            'print' => 'M7 8V3h10v5M6 17H3V8h18v9h-3M7 14h10v7H7v-7Zm10-3h1',
            default => '',
        };

        if ($path === '') {
            return '';
        }

        return '<svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"'
            . ' focusable="false" fill="none" stroke="currentColor"'
            . ' stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'
            . '<path d="' . $path . '"/></svg>';
    }
}
