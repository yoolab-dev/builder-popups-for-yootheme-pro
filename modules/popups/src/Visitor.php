<?php

declare(strict_types=1);

namespace YoolabPopups;

/**
 * Is the current visitor logged in? Used by the Audience rule on the server. Cache-safe because
 * page caches and static exports only ever serve cached pages to visitors who are not logged in.
 */
final class Visitor
{
    public static function isLoggedIn(): bool
    {
        if (function_exists('is_user_logged_in')) {
            return is_user_logged_in();
        }

        $app = class_exists(\Joomla\CMS\Factory::class) ? \Joomla\CMS\Factory::getApplication() : null;

        if ($app instanceof \Joomla\CMS\Application\CMSApplication) {
            $user = $app->getIdentity();

            return $user !== null && !$user->guest;
        }

        return false;
    }

    /**
     * The logged-in visitor's roles: WordPress role slugs (administrator, editor, customer…), or
     * Joomla group ids and titles (2, Registered…). Empty for visitors who are not logged in.
     *
     * @return list<string>
     */
    public static function roles(): array
    {
        if (function_exists('wp_get_current_user')) {
            return is_user_logged_in() ? array_values(array_map('strval', wp_get_current_user()->roles)) : [];
        }

        $app = class_exists(\Joomla\CMS\Factory::class) ? \Joomla\CMS\Factory::getApplication() : null;
        $user = $app instanceof \Joomla\CMS\Application\CMSApplication ? $app->getIdentity() : null;

        if ($user === null || $user->guest) {
            return [];
        }

        $ids = array_values(array_map('intval', $user->getAuthorisedGroups()));
        $roles = array_map('strval', $ids);

        if ($ids !== []) {
            $db = \Joomla\CMS\Factory::getContainer()->get(\Joomla\Database\DatabaseInterface::class);
            $query = $db->createQuery()
                ->select($db->quoteName('title'))
                ->from($db->quoteName('#__usergroups'))
                ->whereIn($db->quoteName('id'), $ids);

            foreach ($db->setQuery($query)->loadColumn() as $title) {
                $roles[] = (string) $title;
            }
        }

        return $roles;
    }

    /**
     * Active Joomla menu item id (0 when none); null on CMSs without menu items (WordPress).
     * Derived from the URL by Joomla's router, so it is as cache-safe as the URL rules.
     */
    public static function menuItem(): ?int
    {
        $app = class_exists(\Joomla\CMS\Factory::class) ? \Joomla\CMS\Factory::getApplication() : null;

        if (!$app instanceof \Joomla\CMS\Application\SiteApplication) {
            return null;
        }

        return (int) ($app->getMenu()->getActive()->id ?? 0);
    }
}
