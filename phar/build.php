<?php
declare(strict_types=1);

/**
 * Builds cakephp-upgrade.phar from a checkout whose dependencies were
 * installed with `composer install --no-dev`.
 *
 * Usage: php -d phar.readonly=0 phar/build.php [source-dir] [output-file] [version]
 *
 * Prefer `make phar`, which prepares a clean source directory first.
 */
if (ini_get('phar.readonly')) {
    fwrite(STDERR, "phar.readonly is enabled. Run with `php -d phar.readonly=0`.\n");
    exit(1);
}

$source = realpath($argv[1] ?? dirname(__DIR__));
$output = $argv[2] ?? dirname(__DIR__) . '/dist/cakephp-upgrade.phar';
$version = $argv[3] ?? 'dev';

if ($source === false || !is_file($source . '/vendor/autoload.php')) {
    fwrite(STDERR, "No vendor/autoload.php in the source directory. Run `composer install --no-dev` first.\n");
    exit(1);
}
if (is_dir($source . '/vendor/phpunit')) {
    fwrite(STDERR, "The source directory has dev dependencies installed. Run `composer install --no-dev` first.\n");
    exit(1);
}

// Top level paths shipped in the phar. Everything else (tests, CI config,
// local setup) stays out.
$include = ['bin', 'config', 'src', 'vendor', 'composer.json', 'LICENSE.md'];

@mkdir(dirname($output), 0777, true);
@unlink($output);
@unlink($output . '.gz');

$files = [];
foreach ($include as $entry) {
    $path = $source . DIRECTORY_SEPARATOR . $entry;
    if (is_file($path)) {
        $files[$entry] = $path;
        continue;
    }
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
    );
    /** @var \SplFileInfo $file */
    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }
        $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($source) + 1));
        $files[$relative] = $file->getPathname();
    }
}
ksort($files);

// The build id names the directory the phar unpacks into, so it must change
// whenever the content does.
$hash = hash_init('sha256');
foreach ($files as $relative => $path) {
    hash_update($hash, $relative . "\0");
    hash_update_file($hash, $path);
}
$version = (string)preg_replace('/[^A-Za-z0-9._-]/', '_', $version);
$buildId = $version . '-' . substr(hash_final($hash), 0, 12);

$phar = new Phar($output, 0, 'cakephp-upgrade.phar');
$phar->startBuffering();
$phar->buildFromIterator(new ArrayIterator($files));
$phar->setStub(str_replace(
    ['@build_id@', '@version@'],
    [$buildId, $version],
    (string)file_get_contents(__DIR__ . '/stub.php'),
));
if (Phar::canCompress(Phar::GZ)) {
    $phar->compressFiles(Phar::GZ);
}
$phar->setSignatureAlgorithm(Phar::SHA256);
$phar->stopBuffering();
unset($phar);

chmod($output, 0755);

printf("Built %s (%d files, %.1f MB, build id %s)\n", $output, count($files), filesize($output) / 1048576, $buildId);
