<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\SelfUpdate;

use Cake\Upgrade\SelfUpdate\Updater;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class UpdaterTest extends TestCase
{
    use SelfUpdateFixtureTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createWorkDir();
    }

    protected function tearDown(): void
    {
        $this->removeWorkDir();
        parent::tearDown();
    }

    public static function versionProvider(): array
    {
        return [
            ['6.1.0', '6.1.0'],
            ['v6.1.0', '6.1.0'],
            ['6.1', '6.1'],
            ['c5e1667', null],
            ['dev', null],
            ['6.1.0-RC1', null],
            ['', null],
        ];
    }

    #[DataProvider('versionProvider')]
    public function testNormalizeVersion(string $input, ?string $expected): void
    {
        $this->assertSame($expected, Updater::normalizeVersion($input));
    }

    public function testIsNewer(): void
    {
        $updater = new Updater('6.0.1', $this->fetcher([]));
        $this->assertTrue($updater->isNewer('6.0.2'));
        $this->assertTrue($updater->isNewer('v6.1.0'));
        $this->assertFalse($updater->isNewer('6.0.1'));
        $this->assertFalse($updater->isNewer('5.9.9'));
        $this->assertFalse($updater->isNewer('not-a-version'));

        // Development builds are always outdated.
        $updater = new Updater('c5e1667', $this->fetcher([]));
        $this->assertTrue($updater->isNewer('5.0.0'));
    }

    public function testFindReleasePicksHighestStableVersion(): void
    {
        // Ordered by publish date, newest first, like the GitHub API.
        $json = $this->releasesJson([
            '5.3.4' => [],
            '7.0.0-beta1' => [],
            '7.0.0' => ['prerelease' => true],
            '6.3.0' => ['draft' => true],
            '6.2.0' => ['phar' => false],
            'v6.1.0' => [],
            'nightly' => [],
            '6.0.0' => [],
        ]);
        $updater = new Updater('6.0.0', $this->fetcher([Updater::RELEASES_URL => $json]));

        $release = $updater->findRelease();
        $this->assertNotNull($release);
        $this->assertSame('6.1.0', $release->version);
        $this->assertSame('v6.1.0', $release->tag);
        $this->assertSame('https://example.test/v6.1.0/cakephp-upgrade.phar', $release->pharUrl);

        $this->assertSame('5.3.4', $updater->findRelease('5.3.4')?->version);
        $this->assertNull($updater->findRelease('6.2.0'));
    }

    public function testFindReleaseInvalidResponse(): void
    {
        $updater = new Updater('6.0.0', $this->fetcher([Updater::RELEASES_URL => 'nope']));

        $this->expectException(RuntimeException::class);
        $updater->findRelease();
    }

    public function testDownloadAndInstall(): void
    {
        $old = $this->buildPhar('old');
        $new = $this->buildPhar('new');
        $pharPath = $this->workDir . '/cakephp-upgrade';
        file_put_contents($pharPath, $old);
        chmod($pharPath, 0750);

        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])]
            + $this->releaseResponses('6.1.0', $new);
        $updater = new Updater('6.0.0', $this->fetcher($responses));

        $release = $updater->findRelease();
        $this->assertNotNull($release);
        $downloaded = $updater->download($release, $pharPath);
        $this->assertStringEqualsFile($downloaded, $new);
        $this->assertSame($this->workDir, dirname($downloaded));

        $updater->install($downloaded, $pharPath);
        $this->assertStringEqualsFile($pharPath, $new);
        $this->assertStringEqualsFile($pharPath . '.old', $old);
        $this->assertFileDoesNotExist($downloaded);
        clearstatcache();
        $this->assertSame(0750, fileperms($pharPath) & 0777);

        $updater->rollback($pharPath);
        $this->assertStringEqualsFile($pharPath, $old);
        $this->assertFileDoesNotExist($pharPath . '.old');
    }

    public function testDownloadRejectsChecksumMismatch(): void
    {
        $pharPath = $this->workDir . '/cakephp-upgrade.phar';
        file_put_contents($pharPath, 'current');
        $new = $this->buildPhar('new');

        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])]
            + $this->releaseResponses('6.1.0', $new, str_repeat('a', 64));
        $updater = new Updater('6.0.0', $this->fetcher($responses));

        try {
            $updater->download($updater->findRelease(), $pharPath);
            $this->fail('Expected checksum mismatch');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('Checksum mismatch', $e->getMessage());
        }
        $this->assertSame(['cakephp-upgrade.phar'], array_values(array_diff(scandir($this->workDir), ['.', '..'])));
    }

    public function testDownloadRejectsInvalidPhar(): void
    {
        $pharPath = $this->workDir . '/cakephp-upgrade.phar';
        file_put_contents($pharPath, 'current');

        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])]
            + $this->releaseResponses('6.1.0', 'this is not a phar');
        $updater = new Updater('6.0.0', $this->fetcher($responses));

        $this->expectExceptionMessage('is not a valid phar');
        $updater->download($updater->findRelease(), $pharPath);
    }

    public function testDownloadRequiresChecksum(): void
    {
        $pharPath = $this->workDir . '/cakephp-upgrade.phar';
        file_put_contents($pharPath, 'current');
        $new = $this->buildPhar('new');

        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => ['checksum' => false]])]
            + $this->releaseResponses('6.1.0', $new);
        $updater = new Updater('6.0.0', $this->fetcher($responses));

        $this->expectExceptionMessage('has no checksum file');
        $updater->download($updater->findRelease(), $pharPath);
    }

    public function testRollbackWithoutBackup(): void
    {
        $pharPath = $this->workDir . '/cakephp-upgrade.phar';
        file_put_contents($pharPath, 'current');

        $this->expectExceptionMessage('no previous version');
        (new Updater('6.0.0', $this->fetcher([])))->rollback($pharPath);
    }

    public function testParseChecksum(): void
    {
        $hash = hash('sha256', 'x');
        $this->assertSame($hash, Updater::parseChecksum(strtoupper($hash) . "  cakephp-upgrade.phar\n"));

        $this->expectException(RuntimeException::class);
        Updater::parseChecksum('garbage');
    }

    public function testPruneCache(): void
    {
        foreach (['6.0.0-aaa', '6.1.0-bbb', 'unrelated'] as $dir) {
            mkdir($this->workDir . "/{$dir}/vendor", 0777, true);
            file_put_contents($this->workDir . "/{$dir}/vendor/file.php", '<?php');
        }
        touch($this->workDir . '/6.0.0-aaa/.extracted');
        touch($this->workDir . '/6.1.0-bbb/.extracted');
        file_put_contents($this->workDir . '/update-check.json', '{}');

        $this->assertSame(1, Updater::pruneCache($this->workDir, '6.1.0-bbb'));
        $this->assertDirectoryDoesNotExist($this->workDir . '/6.0.0-aaa');
        $this->assertDirectoryExists($this->workDir . '/6.1.0-bbb');
        // Directories that aren't unpacked builds are left alone.
        $this->assertDirectoryExists($this->workDir . '/unrelated');
        $this->assertFileExists($this->workDir . '/update-check.json');
    }
}
