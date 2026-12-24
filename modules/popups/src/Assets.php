<?php

declare(strict_types=1);

namespace YoolabPopups;

use YOOtheme\Metadata;

final class Assets
{
    /** @var array<string, string> file path => version, computed once per request */
    private static array $versions = [];

    /**
     * Adds the runtime script and stylesheet to the page. Called from the element's render
     * transform, so pages without a popup load nothing. Metadata de-duplicates by name.
     */
    public static function register(Metadata $metadata, string $dir): void
    {
        $css = $dir . '/popups.css';
        $js = $dir . '/popups.js';

        $metadata->set('style:popups', ['href' => $css, 'version' => self::version($css)]);
        $metadata->set('script:popups', ['src' => $js, 'type' => 'module', 'version' => self::version($js)]);
    }

    /**
     * Cache-busting version from the file content: changes exactly when the file changes, on any
     * CMS, without relying on the plugin version string. Falls back to "0" if unreadable.
     */
    public static function version(string $file): string
    {
        return self::$versions[$file] ??= (is_readable($file) ? (string) hash_file('crc32b', $file) : '0');
    }
}
