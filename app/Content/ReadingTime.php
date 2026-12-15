<?php

namespace App\Content;

final class ReadingTime
{
    /**
     * A comfortable silent reading pace for prose with the odd code block.
     */
    public const WORDS_PER_MINUTE = 220;

    /**
     * Whole minutes, rounded up, and never less than one.
     */
    public static function minutes(string $text): int
    {
        $plain = preg_replace('/[#>*_`\[\]()!|-]+/u', ' ', $text) ?? $text;
        $words = preg_split('/\s+/u', trim($plain), -1, PREG_SPLIT_NO_EMPTY);
        $count = is_array($words) ? count($words) : 0;

        if ($count === 0) {
            return 1;
        }

        return (int) ceil($count / self::WORDS_PER_MINUTE);
    }
}
