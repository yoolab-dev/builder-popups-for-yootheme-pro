<?php
/**
 * Plugin Name: Yoolab Builder Popups for YOOtheme Pro
 * Plugin URI: https://github.com/yoolab-dev/yoolab-builder-popups-for-yootheme-pro
 * Description: Popups whose content is a YOOtheme Pro builder layout, shown in a native dialog with triggers and frequency caps.
 * Version: {{VERSION}}
 * Author: Lucas C.S.
 * Author URI: https://github.com/lucascouts
 * License: MIT
 * License URI: https://opensource.org/license/mit
 * Text Domain: yoolab-builder-popups-for-yootheme-pro
 * Requires at least: 6.4
 * Requires PHP: 8.3
 */

defined('ABSPATH') || exit;

use YOOtheme\Application;
use YoolabPopups\WordPress\MissingTheme;
use YoolabPopups\WordPress\OlderCopy;

// The plugin's own classes. Registered before YOOtheme Pro is looked for: the two notices below
// must work without it.
require_once __DIR__ . '/autoload.php';

OlderCopy::keepDataWhenDeleted();

// Up to 0.9.1 the plugin lived in the folder "popups", so WordPress lists both. Both must never run at
// once (same element, same script): this copy waits until the older one is deactivated, and says so.
if (OlderCopy::isActive()) {
    add_action('admin_notices', [OlderCopy::class, 'notice']);

    return;
}

// One welcome notice after activation (AdminPage::activationNotice). Not autoloaded: read on admin
// pages only.
register_activation_hook(__FILE__, function () {
    update_option('yoolab_popups_activation_notice', 1, false);
});

// Based on the YOOtheme Starter Plugin entry file (MIT, see NOTICE).
add_action('after_setup_theme', function () {
    // YOOtheme Pro is not the active theme: stay inert, and say why in the admin.
    if (!class_exists(Application::class, false)) {
        add_action('admin_notices', [MissingTheme::class, 'notice']);

        return;
    }

    Application::getInstance()->load(__DIR__ . '/modules/*/bootstrap.php');
}, 20);
