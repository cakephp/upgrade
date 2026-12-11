<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\Command;

use Cake\Console\ConsoleIo;
use Cake\Console\TestSuite\StubConsoleInput;
use Cake\Console\TestSuite\StubConsoleOutput;
use Cake\Upgrade\Command\SelfUpdateCommand;
use Cake\Upgrade\SelfUpdate\Updater;
use Cake\Upgrade\Test\TestCase\SelfUpdate\SelfUpdateFixtureTrait;
use Cake\Upgrade\Test\TestCase\TestCase;

class SelfUpdateCommandTest extends TestCase
{
    use SelfUpdateFixtureTrait;

    protected StubConsoleOutput $stdout;

    protected StubConsoleOutput $stderr;

    protected string $pharPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createWorkDir();
        $this->pharPath = $this->workDir . '/cakephp-upgrade.phar';
    }

    protected function tearDown(): void
    {
        $this->removeWorkDir();
        parent::tearDown();
    }

    protected function runCommand(array $argv, string $current, array $responses): int
    {
        $command = new SelfUpdateCommand(
            null,
            new Updater($current, $this->fetcher($responses)),
            $this->pharPath,
        );
        $this->stdout = new StubConsoleOutput();
        $this->stderr = new StubConsoleOutput();

        return (int)$command->run($argv, new ConsoleIo($this->stdout, $this->stderr, new StubConsoleInput([])));
    }

    public function testNotRunningFromPhar(): void
    {
        $this->configApplication('\Cake\Upgrade\Application', []);
        $this->exec('self-update');

        $this->assertExitError();
        $this->assertErrorContains('only works for cakephp-upgrade.phar');
    }

    public function testCheck(): void
    {
        file_put_contents($this->pharPath, 'current');
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])];

        $this->assertSame(0, $this->runCommand(['--check'], '6.0.0', $responses));
        $this->assertStringContainsString('An update is available', $this->stdout->output());
        $this->assertStringEqualsFile($this->pharPath, 'current');

        $this->assertSame(0, $this->runCommand(['--check'], '6.1.0', $responses));
        $this->assertStringContainsString('You are using the latest version', $this->stdout->output());
    }

    public function testUpdate(): void
    {
        $old = $this->buildPhar('old');
        $new = $this->buildPhar('new');
        file_put_contents($this->pharPath, $old);
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => [], '6.0.0' => []])]
            + $this->releaseResponses('6.1.0', $new);

        $this->assertSame(0, $this->runCommand([], '6.0.0', $responses));
        $this->assertStringContainsString('Updated ' . $this->pharPath . ' to 6.1.0', $this->stdout->output());
        $this->assertStringEqualsFile($this->pharPath, $new);

        // Already up to date: nothing is downloaded.
        $this->requests = [];
        $this->assertSame(0, $this->runCommand([], '6.1.0', $responses));
        $this->assertStringContainsString('already using the latest version', $this->stdout->output());
        $this->assertSame([Updater::RELEASES_URL], $this->requests);

        $this->assertSame(0, $this->runCommand(['--rollback'], '6.1.0', $responses));
        $this->assertStringEqualsFile($this->pharPath, $old);
    }

    public function testInstallSpecificVersion(): void
    {
        $older = $this->buildPhar('older');
        file_put_contents($this->pharPath, 'current');
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => [], '6.0.0' => []])]
            + $this->releaseResponses('6.0.0', $older);

        $this->assertSame(0, $this->runCommand(['6.0.0'], '6.1.0', $responses));
        $this->assertStringEqualsFile($this->pharPath, $older);

        $this->assertSame(1, $this->runCommand(['5.0.0'], '6.1.0', $responses));
        $this->assertStringContainsString('No release 5.0.0', $this->stderr->output());

        $this->assertSame(1, $this->runCommand(['latest'], '6.1.0', $responses));
        $this->assertStringContainsString('not a valid version', $this->stderr->output());
    }

    public function testDownloadErrorIsReported(): void
    {
        file_put_contents($this->pharPath, 'current');
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])]
            + $this->releaseResponses('6.1.0', 'not a phar');

        $this->assertSame(1, $this->runCommand([], '6.0.0', $responses));
        $this->assertStringContainsString('is not a valid phar', $this->stderr->output());
        $this->assertStringEqualsFile($this->pharPath, 'current');
    }
}
