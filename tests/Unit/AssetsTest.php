<?php

declare(strict_types=1);

use YoolabPopups\Assets;

it('versions assets by content and survives a missing file', function () {
    $file = tempnam(sys_get_temp_dir(), 'popups');
    file_put_contents($file, 'a');
    $a = Assets::version($file);
    unlink($file);

    expect($a)->toMatch('/^[0-9a-f]{8}$/')
        ->and($a)->toBe(hash('crc32b', 'a'))
        ->and(Assets::version('/nonexistent/popups.js'))->toBe('0');
});
