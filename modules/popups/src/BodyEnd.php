<?php

declare(strict_types=1);

namespace YoolabPopups;

/**
 * Inserts markup right before the last `</body>` of a rendered page (Joomla has no footer hook
 * like WordPress's wp_footer, so the site-wide popups are added to the finished response body).
 */
final class BodyEnd
{
    public static function insert(string $page, string $markup): string
    {
        if ($markup === '') {
            return $page;
        }

        $at = strripos($page, '</body>');

        // Not a full HTML page (fragment, feed, error output): leave it untouched.
        if ($at === false) {
            return $page;
        }

        return substr($page, 0, $at) . $markup . "\n" . substr($page, $at);
    }
}
