<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\SelfUpdate;

use Cake\Upgrade\SelfUpdate\Updater;
use Closure;
use RuntimeException;
use Throwable;

/**
 * Builds throwaway phars and fake GitHub responses for self-update tests.
 */
trait SelfUpdateFixtureTrait
{
    protected string $workDir;

    /**
     * Requested URLs, in order.
     *
     * @var list<string>
     */
    protected array $requests = [];

    protected function createWorkDir(): void
    {
        $this->workDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cakephp-upgrade-test-' . bin2hex(random_bytes(4));
        mkdir($this->workDir, 0777, true);
    }

    protected function removeWorkDir(): void
    {
        $remove = function (string $dir) use (&$remove): void {
            foreach (scandir($dir) ?: [] as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $path = $dir . DIRECTORY_SEPARATOR . $entry;
                is_dir($path) && !is_link($path) ? $remove($path) : unlink($path);
            }
            rmdir($dir);
        };
        if (isset($this->workDir) && is_dir($this->workDir)) {
            $remove($this->workDir);
        }
    }

    /**
     * Build a minimal phar that prints $label, and return its contents.
     *
     * Phars can only be written with phar.readonly off, which the test
     * process can't change at runtime, so a child process builds it.
     */
    protected function buildPhar(string $label): string
    {
        $path = $this->workDir . DIRECTORY_SEPARATOR . 'build-' . bin2hex(random_bytes(4)) . '.phar';
        $code = sprintf(
            '$p = new Phar(%s); $p->addFromString("index.php", %s); ' .
            '$p->setStub($p->createDefaultStub("index.php")); $p->setSignatureAlgorithm(Phar::SHA256);',
            var_export($path, true),
            var_export('<?php echo ' . var_export($label, true) . ';', true),
        );
        exec(escapeshellarg(PHP_BINARY) . ' -d phar.readonly=0 -r ' . escapeshellarg($code) . ' 2>&1', $output, $status);
        if ($status !== 0 || !is_file($path)) {
            throw new RuntimeException('Could not build test phar: ' . implode("\n", $output));
        }
        $contents = (string)file_get_contents($path);
        unlink($path);

        return $contents;
    }

    /**
     * A GitHub releases API response.
     *
     * @param array<string, array{draft?: bool, prerelease?: bool, phar?: bool, checksum?: bool}> $tags
     */
    protected function releasesJson(array $tags): string
    {
        $releases = [];
        foreach ($tags as $tag => $options) {
            $assets = [];
            if ($options['phar'] ?? true) {
                $assets[] = [
                    'name' => Updater::PHAR_ASSET,
                    'browser_download_url' => "https://example.test/{$tag}/" . Updater::PHAR_ASSET,
                ];
            }
            if ($options['checksum'] ?? true) {
                $assets[] = [
                    'name' => Updater::CHECKSUM_ASSET,
                    'browser_download_url' => "https://example.test/{$tag}/" . Updater::CHECKSUM_ASSET,
                ];
            }
            $releases[] = [
                'tag_name' => $tag,
                'draft' => $options['draft'] ?? false,
                'prerelease' => $options['prerelease'] ?? false,
                'assets' => $assets,
            ];
        }

        return (string)json_encode($releases);
    }

    /**
     * A fetcher that serves fixed responses and records requests.
     *
     * @param array<string, string|\Throwable> $responses Responses by URL
     */
    protected function fetcher(array $responses): Closure
    {
        return function (string $url, float $timeout) use ($responses): string {
            $this->requests[] = $url;
            if (!array_key_exists($url, $responses)) {
                throw new RuntimeException("Unexpected request to {$url}");
            }
            if ($responses[$url] instanceof Throwable) {
                throw $responses[$url];
            }

            return $responses[$url];
        };
    }

    /**
     * Responses for a release whose phar contains $phar.
     *
     * @return array<string, string>
     */
    protected function releaseResponses(string $tag, string $phar, ?string $checksum = null): array
    {
        return [
            "https://example.test/{$tag}/" . Updater::PHAR_ASSET => $phar,
            "https://example.test/{$tag}/" . Updater::CHECKSUM_ASSET =>
                ($checksum ?? hash('sha256', $phar)) . '  ' . Updater::PHAR_ASSET . "\n",
        ];
    }
}
