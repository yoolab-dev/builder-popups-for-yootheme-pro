<?php

declare(strict_types=1);

namespace YoolabPopups;

final class Json
{
    /**
     * Encodes data for an inline `<script type="application/json">`.
     *
     * HEX flags turn `<`, `>`, `&`, `'` and `"` into \u escapes, so a value such as
     * `</script><script>` can never close the tag.
     *
     * @param array<string, mixed> $data
     */
    public static function forScript(array $data): string
    {
        return json_encode(
            $data,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        );
    }
}
