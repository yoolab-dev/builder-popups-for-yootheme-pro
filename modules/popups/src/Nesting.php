<?php

declare(strict_types=1);

namespace YoolabPopups;

final class Nesting
{
    public const TYPE = 'popups_popup';

    /**
     * True when a builder node sits inside another popup.
     *
     * @param iterable<mixed> $path builder transform `path` param: ancestors, nearest first
     */
    public static function insidePopup(iterable $path): bool
    {
        foreach ($path as $ancestor) {
            if (is_object($ancestor) && ($ancestor->type ?? null) === self::TYPE) {
                return true;
            }
        }

        return false;
    }
}
