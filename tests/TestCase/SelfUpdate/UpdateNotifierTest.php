<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\SelfUpdate;

use Cake\Console\ConsoleIo;
use Cake\Console\TestSuite\StubConsoleInput;
use Cake\Console\TestSuite\StubConsoleOutput;
use Cake\Upgrade\SelfUpdate\UpdateNotifier;
use Cake\Upgrade\SelfUpdate\Updater;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class UpdateNotifierTest extends TestCase
{
    use SelfUpdateFixtureTrait;

    protected int $now = 1_000_000;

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

    protected function notifier(string $current, array $responses): UpdateNotifier
    {
        return new UpdateNotifier(
            new Updater($current, $this->fetcher($responses)),
            $this->workDir . '/cache/update-check.json',
            3600,
            2.0,
            fn(): int => $this->now,
        );
    }

    public function testChecksAtMostOncePerInterval(): void
    {
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => [], '6.0.0' => []])];

        $this->assertSame('6.1.0', $this->notifier('6.0.0', $responses)->newerVersion());
        $this->assertCount(1, $this->requests);

        $this->now += 3599;
        $this->assertSame('6.1.0', $this->notifier('6.0.0', $responses)->newerVersion());
        $this->assertCount(1, $this->requests, 'The cached result is used within the interval');

        // After updating, the cached release is no longer newer.
        $this->assertNull($this->notifier('6.1.0', $responses)->newerVersion());
        $this->assertCount(1, $this->requests);

        $this->now += 1;
        $this->notifier('6.0.0', $responses)->newerVersion();
        $this->assertCount(2, $this->requests);
    }

    public function testFailedLookupIsCachedAndSilent(): void
    {
        $responses = [Updater::RELEASES_URL => new RuntimeException('offline')];

        $this->assertNull($this->notifier('6.0.0', $responses)->newerVersion());
        $this->assertNull($this->notifier('6.0.0', $responses)->newerVersion());
        $this->assertCount(1, $this->requests);
    }

    public function testNotify(): void
    {
        $responses = [Updater::RELEASES_URL => $this->releasesJson(['6.1.0' => []])];
        $out = new StubConsoleOutput();
        $err = new StubConsoleOutput();

        $this->notifier('6.0.0', $responses)->notify(new ConsoleIo($out, $err, new StubConsoleInput([])));
        $this->assertStringContainsString('cakephp-upgrade 6.1.0 is available (you have 6.0.0)', $err->output());
        $this->assertSame('', $out->output());

        $err = new StubConsoleOutput();
        $this->notifier('6.1.0', $responses)->notify(new ConsoleIo($out, $err, new StubConsoleInput([])));
        $this->assertSame('', $err->output());
    }

    public function testIsEnabled(): void
    {
        $this->assertTrue(UpdateNotifier::isEnabled(['cake', 'upgrade', 'rector'], []));
        $this->assertFalse(UpdateNotifier::isEnabled(['cake'], []));
        $this->assertFalse(UpdateNotifier::isEnabled(['cake', '--help'], []));
        $this->assertFalse(UpdateNotifier::isEnabled(['cake', 'self-update'], []));
        $this->assertFalse(UpdateNotifier::isEnabled(['cake', 'upgrade'], ['CI' => 'true']));
        $this->assertFalse(UpdateNotifier::isEnabled(['cake', 'upgrade'], [UpdateNotifier::DISABLE_ENV => '1']));
    }
}
