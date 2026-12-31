<?php

declare(strict_types=1);

namespace ByTIC\FacebookPixel\Renderer\Events;

/**
 * Writes PHP values as JavaScript literals that are safe inside a <script> tag.
 *
 * @internal
 */
class JavaScript
{
    private const FLAGS = JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR;

    /**
     * @param mixed $value anything that can be cast to string
     */
    public static function string($value): string
    {
        $json = (string) json_encode((string) $value, self::FLAGS | JSON_HEX_APOS | JSON_HEX_QUOT);

        return "'" . substr($json, 1, -1) . "'";
    }

    /**
     * Keys that are valid identifiers are written without quotes.
     */
    public static function object(array $values): string
    {
        $json = (string) json_encode($values, self::FLAGS);

        // Each JSON string is matched as a whole, so text inside a value is never taken for a key.
        return (string) preg_replace_callback(
            '/"((?:[^"\\\\]|\\\\.)*+)"(:)?/',
            static function (array $match): string {
                $isKey = isset($match[2]);

                return $isKey && preg_match('/^[A-Za-z_$][\w$]*$/D', $match[1]) ? $match[1] . ':' : $match[0];
            },
            $json
        );
    }
}
