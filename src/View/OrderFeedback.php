<?php

declare(strict_types=1);

namespace App\View;

use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class OrderFeedback
{
    public static function message(Throwable $error): string
    {
        // Only the exact application validation classes, not e.g. PDOException.
        if (in_array($error::class, [InvalidArgumentException::class, RuntimeException::class], true)) {
            return $error->getMessage();
        }

        error_log(sprintf('Order failed: %s in %s:%d', $error::class, $error->getFile(), $error->getLine()));
        return 'Die Bestellung konnte nicht verarbeitet werden. Bitte kontaktiere die Administration.';
    }

    public static function reportFailure(RuntimeException $error): never
    {
        http_response_code($error::class === RuntimeException::class ? 404 : 500);
        header('Content-Type: text/plain; charset=UTF-8');
        exit(self::message($error));
    }
}
