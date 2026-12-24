<?php

/**
 * Runs when the plugin is deleted from Plugins. Moves the "Site-wide popups" page to the trash
 * (recoverable: it holds popups someone designed) and removes the option that points to it.
 * Popup elements placed on other pages stay in their layouts.
 */

defined('WP_UNINSTALL_PLUGIN') || exit();

// The older copy (folder "popups", up to 0.9.1) is still installed: hand the page back to it, so
// deleting this copy breaks nothing.
$yoolabPopupsOlder = is_file(WP_PLUGIN_DIR . '/popups/modules/popups/elements/popups_popup/element.php');

$yoolabPopupsUninstall = static function () use ($yoolabPopupsOlder): void {
    $id = (int) get_option('yoolab_popups_site_page', 0);

    if ($id > 0 && $yoolabPopupsOlder) {
        update_option('popups_site_page', $id, false);
    } elseif ($id > 0 && get_post_type($id) === 'page') {
        wp_trash_post($id);
    }

    delete_option('yoolab_popups_site_page');
    delete_option('yoolab_popups_activation_notice');

    if (!$yoolabPopupsOlder) {
        delete_option('popups_activation_notice');
    }
};

if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $yoolabPopupsSiteId) {
        switch_to_blog((int) $yoolabPopupsSiteId);
        $yoolabPopupsUninstall();
        restore_current_blog();
    }
} else {
    $yoolabPopupsUninstall();
}
