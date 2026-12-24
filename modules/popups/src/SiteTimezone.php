<?php

declare(strict_types=1);

namespace YoolabPopups;

/**
 * The site's timezone, used to read the builder's Start/End dates as the editor meant them.
 * WordPress keeps PHP at UTC and stores the site zone in its settings; Joomla keeps it in the
 * global configuration ("offset").
 */
final class SiteTimezone
{
    public static function get(): \DateTimeZone
    {
        if (function_exists('wp_timezone')) {
            return wp_timezone();
        }

        $app = class_exists(\Joomla\CMS\Factory::class) ? \Joomla\CMS\Factory::getApplication() : null;

        if ($app instanceof \Joomla\CMS\Application\CMSApplication) {
            $offset = $app->get('offset', 'UTC');

            try {
                return new \DateTimeZone(is_string($offset) && $offset !== '' ? $offset : 'UTC');
            } catch (\Exception) {
                return new \DateTimeZone('UTC');
            }
        }

        return new \DateTimeZone(date_default_timezone_get());
    }
}
