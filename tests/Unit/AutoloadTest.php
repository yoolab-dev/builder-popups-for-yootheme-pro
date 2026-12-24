<?php

declare(strict_types=1);

it('maps every plugin class to its file', function () {
    $root = dirname(__DIR__, 2);
    // As in the packages: autoload.php sits next to modules/.
    $dir = sys_get_temp_dir() . '/popups-autoload-' . bin2hex(random_bytes(4));
    mkdir($dir);
    copy("{$root}/build/shared/autoload.php", "{$dir}/autoload.php");
    symlink("{$root}/modules", "{$dir}/modules");

    // A separate process: here Composer's autoloader would find the classes first.
    $code = <<<'PHP'
        require $argv[1] . '/autoload.php';
        $missing = [];
        foreach (glob($argv[1] . '/modules/*/src/*.php') as $file) {
            preg_match('/^namespace ([^;]+);/m', (string) file_get_contents($file), $m);
            $class = $m[1] . '\\' . basename($file, '.php');
            try {
                class_exists($class) || interface_exists($class);
            } catch (\Error) {
                // A class of the CMS is missing here: the file was found all the same.
            }
            if (!in_array(realpath($file), get_included_files(), true)) {
                $missing[] = basename($file);
            }
        }
        echo json_encode($missing);
        PHP;
    $process = proc_open([PHP_BINARY, '-r', $code, '--', $dir], [1 => ['pipe', 'w']], $pipes);
    $output = stream_get_contents($pipes[1]);
    proc_close($process);
    unlink("{$dir}/modules");
    unlink("{$dir}/autoload.php");
    rmdir($dir);

    expect($output)->toBe('[]');
});
