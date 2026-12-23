#!/usr/bin/env php
<?php
declare(strict_types=1);

/**
 * Stub for the cakephp-upgrade.phar distribution.
 *
 * Rector ships PHPStan as a nested phar and spawns worker processes from
 * its own bin script, neither of which work from inside another phar. So on
 * first run the archive is unpacked into a cache directory keyed by the build
 * id and the tool runs from there. Later runs reuse the unpacked copy.
 *
 * Set CAKE_UPGRADE_CACHE_DIR to choose where it gets unpacked.
 */
if (!extension_loaded('phar')) {
    fwrite(STDERR, "The phar extension is required to run cakephp-upgrade.phar.\n");
    exit(1);
}

Phar::mapPhar('cakephp-upgrade.phar');

$cakeUpgradeRoot = (function (): string {
    $buildId = '@build_id@';
    $source = 'phar://cakephp-upgrade.phar/';

    $base = getenv('CAKE_UPGRADE_CACHE_DIR') ?: sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cakephp-upgrade';
    $target = rtrim($base, '/\\') . DIRECTORY_SEPARATOR . $buildId;

    if (!is_file($target . DIRECTORY_SEPARATOR . '.extracted')) {
        if (!is_dir($base) && !@mkdir($base, 0777, true) && !is_dir($base)) {
            fwrite(STDERR, "Could not create cache directory `{$base}`. Set CAKE_UPGRADE_CACHE_DIR to a writable path.\n");
            exit(1);
        }

        $removeDir = function (string $dir) use (&$removeDir): void {
            foreach (scandir($dir) ?: [] as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $path = $dir . DIRECTORY_SEPARATOR . $entry;
                is_dir($path) && !is_link($path) ? $removeDir($path) : @unlink($path);
            }
            @rmdir($dir);
        };

        // Unpack into a private directory first and move it into place, so
        // concurrent runs never see a half-written copy.
        $tmp = $target . '.tmp-' . getmypid() . '-' . bin2hex(random_bytes(4));
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST,
        );
        foreach ($files as $file) {
            $relative = ltrim(substr($file->getPathname(), strlen($source)), '/');
            $dest = $tmp . DIRECTORY_SEPARATOR . $relative;
            if ($file->isDir()) {
                @mkdir($dest, 0777, true);
                continue;
            }
            @mkdir(dirname($dest), 0777, true);
            if (!copy($file->getPathname(), $dest)) {
                $removeDir($tmp);
                fwrite(STDERR, "Could not unpack `{$relative}` into `{$tmp}`.\n");
                exit(1);
            }
        }
        touch($tmp . DIRECTORY_SEPARATOR . '.extracted');

        if (!@rename($tmp, $target)) {
            // Another process finished first, use its copy.
            $removeDir($tmp);
            if (!is_file($target . DIRECTORY_SEPARATOR . '.extracted')) {
                fwrite(STDERR, "Could not unpack cakephp-upgrade.phar into `{$target}`.\n");
                exit(1);
            }
        }
    }

    // Tell the application where the phar lives and which release it is,
    // for self-update and the update check.
    define('CAKE_UPGRADE_PHAR', realpath(__FILE__) ?: __FILE__);
    define('CAKE_UPGRADE_VERSION', '@version@');
    define('CAKE_UPGRADE_CACHE_DIR', rtrim($base, '/\\'));

    return $target;
})();

require $cakeUpgradeRoot . '/bin/cake.php';

__HALT_COMPILER();
