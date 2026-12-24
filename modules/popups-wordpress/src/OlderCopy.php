<?php

declare(strict_types=1);

namespace YoolabPopups\WordPress;

/**
 * Migration from the folder "popups" (GitHub releases up to 0.9.1): WordPress sees that copy as a second
 * plugin. Its uninstall.php moves the page named by the option `popups_site_page` to the trash. Moving
 * the option to its new name first leaves that uninstall nothing to do, so the page stays.
 *
 * Only while this copy is active: WordPress does not load an inactive plugin, so the readme and the
 * notice say to activate this copy before deleting the older one.
 */
final class OlderCopy
{
    public const PLUGIN = 'popups/popups.php';
    public const OPTION = 'popups_site_page';

    /** Active on this site or network-wide, and really this plugin (another one may use the folder). */
    public static function isActive(): bool
    {
        $network = is_multisite() ? (array) get_site_option('active_sitewide_plugins', []) : [];

        return (\in_array(self::PLUGIN, (array) get_option('active_plugins', []), true) || isset($network[self::PLUGIN]))
            && self::isOurs();
    }

    public static function keepDataWhenDeleted(): void
    {
        add_action('pre_uninstall_plugin', [self::class, 'beforeUninstall'], 10, 1);
    }

    /** @param string $plugin */
    public static function beforeUninstall($plugin): void
    {
        if ($plugin !== self::PLUGIN || !self::isOurs()) {
            return;
        }

        if (!is_multisite()) {
            self::moveOption();

            return;
        }

        foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $site) {
            switch_to_blog((int) $site);
            self::moveOption();
            restore_current_blog();
        }
    }

    /** Gives the page id its new option name, once. A page this copy already uses wins. */
    public static function moveOption(): void
    {
        $id = (int) get_option(self::OPTION, 0);
        if ($id <= 0) {
            return;
        }
        if ((int) get_option(SitePage::OPTION, 0) <= 0) {
            update_option(SitePage::OPTION, $id, false);
        }
        delete_option(self::OPTION);
    }

    public static function notice(): void
    {
        if (!current_user_can('activate_plugins')) {
            return;
        }
        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            esc_html__('Yoolab Builder Popups for YOOtheme Pro: an older copy of this plugin (folder "popups") is still active, so this copy waits. Keep this copy active, deactivate the older one, then delete it: your popups and settings are kept.', 'yoolab-builder-popups-for-yootheme-pro'),
        );
    }

    private static function isOurs(): bool
    {
        return is_file(WP_PLUGIN_DIR . '/popups/modules/popups/elements/popups_popup/element.php');
    }
}
