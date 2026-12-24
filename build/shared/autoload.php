<?php

declare(strict_types=1);

// PSR-4 autoloader for the plugin's own classes. The packages have no third-party code, so they ship
// this instead of Composer's vendor/ (the Joomla Extensions Directory wants a GPL notice in every PHP
// file, rule PH1, and Composer's generated files carry none).
spl_autoload_register(static function (string $class): void {
    // Longest prefix first: YoolabPopups\ also matches the other two.
    $folders = [
        'YoolabPopups\\WordPress\\' => __DIR__ . '/modules/popups-wordpress/src/',
        'YoolabPopups\\Joomla\\' => __DIR__ . '/modules/popups-joomla/src/',
        'YoolabPopups\\' => __DIR__ . '/modules/popups/src/',
    ];

    foreach ($folders as $prefix => $folder) {
        if (str_starts_with($class, $prefix)) {
            $file = $folder . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }

            return;
        }
    }
});
