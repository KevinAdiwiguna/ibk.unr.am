<?php

namespace App\Support;

class Text
{
    /**
     * Escape a heading and turn **emphasis** into <em> without allowing raw HTML.
     */
    public static function heading(?string $value): string
    {
        $escaped = e((string) $value);

        return preg_replace('/\*\*(.+?)\*\*/s', '<em>$1</em>', $escaped) ?? $escaped;
    }

    /**
     * @return array<int, string>
     */
    public static function paragraphs(?string $value): array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $value) ?: [])));
    }

    /**
     * @return array<int, string>
     */
    public static function lines(?string $value): array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: [])));
    }

    /**
     * @return array<int, string>
     */
    public static function headingLines(?string $value): array
    {
        $value = str_replace('|', "\n", (string) $value);

        return array_map(fn (string $line): string => static::heading($line), static::lines($value));
    }
}
