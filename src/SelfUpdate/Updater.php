<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Upgrade\SelfUpdate;

use Closure;
use Phar;
use RuntimeException;
use Throwable;

/**
 * Finds, downloads and installs releases of cakephp-upgrade.phar from GitHub.
 */
class Updater
{
    public const RELEASES_URL = 'https://api.github.com/repos/cakephp/upgrade/releases?per_page=100';

    public const PHAR_ASSET = 'cakephp-upgrade.phar';

    public const CHECKSUM_ASSET = 'cakephp-upgrade.phar.sha256';

    /**
     * Environment variable that points the updater at another release list,
     * e.g. a fork's `https://api.github.com/repos/<owner>/upgrade/releases`.
     */
    public const RELEASES_URL_ENV = 'CAKE_UPGRADE_RELEASES_URL';

    /**
     * @var \Closure(string, float): string
     */
    protected Closure $fetch;

    /**
     * @param string $currentVersion The version of the running phar.
     * @param \Closure(string, float): string|null $fetch Downloads a URL with a timeout in seconds
     *   and returns the body. Defaults to an HTTP client based on PHP streams.
     */
    public function __construct(
        protected string $currentVersion,
        ?Closure $fetch = null,
    ) {
        $this->fetch = $fetch ?? $this->httpFetcher(...);
    }

    /**
     * @return string
     */
    public function getCurrentVersion(): string
    {
        return $this->currentVersion;
    }

    /**
     * Turn a tag such as `v6.1.0` into `6.1.0`. Returns null for anything that
     * isn't a plain numeric version, e.g. a commit hash of a development build.
     *
     * @param string $version The version or tag
     * @return string|null
     */
    public static function normalizeVersion(string $version): ?string
    {
        $version = ltrim(trim($version), 'vV');

        return preg_match('/^\d+(\.\d+){1,3}$/', $version) ? $version : null;
    }

    /**
     * Whether $version is newer than the running phar. Development builds,
     * which don't carry a release version, are always considered outdated.
     *
     * @param string $version The version to compare with
     * @return bool
     */
    public function isNewer(string $version): bool
    {
        $current = static::normalizeVersion($this->currentVersion);
        $version = static::normalizeVersion($version);
        if ($version === null) {
            return false;
        }

        return $current === null || version_compare($version, $current, '>');
    }

    /**
     * Fetch the published releases that ship a phar, newest version first.
     *
     * @param float $timeout Timeout in seconds
     * @return list<\Cake\Upgrade\SelfUpdate\Release>
     */
    public function releases(float $timeout = 30.0): array
    {
        $body = ($this->fetch)(getenv(static::RELEASES_URL_ENV) ?: static::RELEASES_URL, $timeout);
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new RuntimeException('Could not parse the release list returned by GitHub.');
        }

        return static::parseReleases($data);
    }

    /**
     * Turn the GitHub API response into releases. Drafts, pre-releases, tags
     * that aren't plain versions and releases without a phar are skipped.
     *
     * Releases are sorted by version rather than date, so a later patch
     * release for an older major never shadows a newer major.
     *
     * @param array<mixed> $data Decoded GitHub releases response
     * @return list<\Cake\Upgrade\SelfUpdate\Release>
     */
    public static function parseReleases(array $data): array
    {
        $releases = [];
        foreach ($data as $item) {
            if (!is_array($item) || !empty($item['draft']) || !empty($item['prerelease'])) {
                continue;
            }
            $version = static::normalizeVersion((string)($item['tag_name'] ?? ''));
            if ($version === null) {
                continue;
            }

            $assets = [];
            foreach ((array)($item['assets'] ?? []) as $asset) {
                if (is_array($asset) && isset($asset['name'], $asset['browser_download_url'])) {
                    $assets[(string)$asset['name']] = (string)$asset['browser_download_url'];
                }
            }
            if (!isset($assets[static::PHAR_ASSET])) {
                continue;
            }

            $releases[] = new Release(
                $version,
                (string)$item['tag_name'],
                $assets[static::PHAR_ASSET],
                $assets[static::CHECKSUM_ASSET] ?? null,
            );
        }

        usort($releases, fn(Release $a, Release $b): int => version_compare($b->version, $a->version));

        return $releases;
    }

    /**
     * Find the newest release, or the release of a specific version.
     *
     * @param string|null $version A version to look for instead of the newest
     * @param float $timeout Timeout in seconds
     * @return \Cake\Upgrade\SelfUpdate\Release|null
     */
    public function findRelease(?string $version = null, float $timeout = 30.0): ?Release
    {
        $releases = $this->releases($timeout);
        if ($version === null) {
            return $releases[0] ?? null;
        }

        $version = static::normalizeVersion($version);
        foreach ($releases as $release) {
            if ($release->version === $version) {
                return $release;
            }
        }

        return null;
    }

    /**
     * Download a release next to $pharPath and verify it.
     *
     * The download is checked against the release's SHA-256 checksum and must
     * open as a phar with a valid signature. Returns the path of the verified
     * temporary file, which `install()` moves into place.
     *
     * @param \Cake\Upgrade\SelfUpdate\Release $release The release to download
     * @param string $pharPath The phar that is going to be replaced
     * @return string
     */
    public function download(Release $release, string $pharPath): string
    {
        $this->assertWritable($pharPath);

        // The temporary file needs the .phar extension to be opened as a phar,
        // and must live in the same directory so the final rename is atomic.
        $tmp = dirname($pharPath) . DIRECTORY_SEPARATOR . '.cakephp-upgrade-' . bin2hex(random_bytes(4)) . '.phar';
        try {
            $body = ($this->fetch)($release->pharUrl, 300.0);
            if (file_put_contents($tmp, $body) !== strlen($body)) {
                throw new RuntimeException("Could not write `{$tmp}`.");
            }

            if ($release->checksumUrl === null) {
                throw new RuntimeException("Release {$release->tag} has no checksum file, refusing to install it.");
            }
            $expected = static::parseChecksum(($this->fetch)($release->checksumUrl, 30.0));
            $actual = hash_file('sha256', $tmp);
            if (!hash_equals($expected, (string)$actual)) {
                throw new RuntimeException(
                    "Checksum mismatch for {$release->tag}: expected {$expected}, got {$actual}.",
                );
            }

            try {
                $phar = new Phar($tmp);
                unset($phar);
            } catch (Throwable $e) {
                throw new RuntimeException(
                    "The download of {$release->tag} is not a valid phar: " . $e->getMessage(),
                    0,
                    $e,
                );
            }
        } catch (Throwable $e) {
            @unlink($tmp);

            throw $e;
        }

        return $tmp;
    }

    /**
     * Replace $pharPath with a verified download, keeping the previous phar
     * as a backup for `rollback()`.
     *
     * @param string $downloaded Path returned by `download()`
     * @param string $pharPath The phar to replace
     * @return void
     */
    public function install(string $downloaded, string $pharPath): void
    {
        $this->assertWritable($pharPath);

        @chmod($downloaded, fileperms($pharPath) & 0777);
        if (!copy($pharPath, static::backupPath($pharPath))) {
            @unlink($downloaded);

            throw new RuntimeException('Could not back up the current phar to `' . static::backupPath($pharPath) . '`.');
        }
        if (!rename($downloaded, $pharPath)) {
            @unlink($downloaded);

            throw new RuntimeException("Could not replace `{$pharPath}`.");
        }
    }

    /**
     * Restore the phar that was replaced by the last update.
     *
     * @param string $pharPath The phar to restore
     * @return void
     */
    public function rollback(string $pharPath): void
    {
        $backup = static::backupPath($pharPath);
        if (!is_file($backup)) {
            throw new RuntimeException("There is no previous version to roll back to (`{$backup}` is missing).");
        }
        $this->assertWritable($pharPath);
        if (!rename($backup, $pharPath)) {
            throw new RuntimeException("Could not restore `{$backup}`.");
        }
    }

    /**
     * Remove unpacked copies of other phar builds from the cache directory.
     *
     * @param string $cacheDir The directory the phar unpacks into
     * @param string $keep Name of the build directory that is in use
     * @return int Number of removed build directories
     */
    public static function pruneCache(string $cacheDir, string $keep): int
    {
        $removed = 0;
        foreach (glob($cacheDir . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [] as $dir) {
            $name = basename($dir);
            if ($name === $keep || !is_file($dir . DIRECTORY_SEPARATOR . '.extracted')) {
                continue;
            }
            static::removeDirectory($dir);
            $removed++;
        }

        return $removed;
    }

    /**
     * @param string $pharPath The phar
     * @return string
     */
    public static function backupPath(string $pharPath): string
    {
        return $pharPath . '.old';
    }

    /**
     * Extract the hash from a `sha256sum` style checksum file.
     *
     * @param string $contents The checksum file contents
     * @return string
     */
    public static function parseChecksum(string $contents): string
    {
        if (!preg_match('/^\s*([a-f0-9]{64})\b/i', $contents, $matches)) {
            throw new RuntimeException('The checksum file of the release is malformed.');
        }

        return strtolower($matches[1]);
    }

    /**
     * @param string $pharPath The phar
     * @return void
     */
    protected function assertWritable(string $pharPath): void
    {
        $dir = dirname($pharPath);
        if (!is_writable($dir) || (file_exists($pharPath) && !is_writable($pharPath))) {
            throw new RuntimeException(
                "`{$pharPath}` is not writable by the current user. " .
                'Run the command again with a user that can write to it, e.g. with sudo.',
            );
        }
    }

    /**
     * @param string $dir Directory to delete
     * @return void
     */
    protected static function removeDirectory(string $dir): void
    {
        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $entry;
            if (is_dir($path) && !is_link($path)) {
                static::removeDirectory($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }

    /**
     * Download a URL with PHP streams, so neither the curl extension nor any
     * extra dependency is needed.
     *
     * @param string $url The URL
     * @param float $timeout Timeout in seconds
     * @return string
     */
    protected function httpFetcher(string $url, float $timeout): string
    {
        if (!filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
            throw new RuntimeException('Downloading updates needs `allow_url_fopen` to be enabled in php.ini.');
        }
        if (!extension_loaded('openssl')) {
            throw new RuntimeException('Downloading updates needs the openssl extension.');
        }

        $headers = [
            'User-Agent: cakephp-upgrade/' . $this->currentVersion,
            'Accept: ' . (str_starts_with($url, 'https://api.github.com/') ? 'application/vnd.github+json' : '*/*'),
        ];
        $token = getenv('GITHUB_TOKEN') ?: getenv('GH_TOKEN');
        if ($token && str_starts_with($url, 'https://api.github.com/')) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $headers),
                'timeout' => $timeout,
                'follow_location' => 1,
                'max_redirects' => 5,
                'ignore_errors' => true,
            ],
        ]);

        $error = null;
        set_error_handler(function (int $code, string $message) use (&$error): bool {
            $error = $message;

            return true;
        });
        try {
            $body = file_get_contents($url, false, $context);
        } finally {
            restore_error_handler();
        }

        $status = 0;
        // http_get_last_response_headers() replaces $http_response_header in PHP 8.4+.
        $responseHeaders = function_exists('http_get_last_response_headers')
            ? http_get_last_response_headers()
            : ($http_response_header ?? null);
        foreach ((array)$responseHeaders as $line) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', (string)$line, $matches)) {
                // Keep the status of the last response after redirects.
                $status = (int)$matches[1];
            }
        }

        if ($body === false || $status >= 400) {
            $reason = $status >= 400 ? "HTTP {$status}" : ($error ?? 'unknown error');
            if ($status === 403 && str_starts_with($url, 'https://api.github.com/')) {
                $reason .= ' (GitHub rate limit? Set GITHUB_TOKEN to raise it)';
            }

            throw new RuntimeException("Could not download {$url}: {$reason}");
        }

        return $body;
    }
}
