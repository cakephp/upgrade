<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\Command;

use Cake\Upgrade\Application;
use Cake\Upgrade\Test\TestCase\TestCase;
use Cake\Utility\Filesystem;

class UpgradeCommandTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->configApplication(Application::class, []);
        (new Filesystem())->deleteDir(TEST_APP);
        mkdir(TEST_APP . 'src', 0777, true);
    }

    public function testInvalidDirectory(): void
    {
        $this->exec('upgrade ' . TEST_APP . 'missing');

        $this->assertExitError();
        $this->assertErrorContains('Invalid application directory');
    }

    public function testNoTargets(): void
    {
        $this->exec('upgrade ' . TEST_APP . 'src');

        $this->assertExitError();
        $this->assertErrorContains('No src');
    }

    public function testDryRunPreservesEarlierChanges(): void
    {
        $code = '<?php new \Cake\I18n\FrozenDate();';
        file_put_contents(TEST_APP . 'src/Example.php', $code);
        $this->exec('upgrade --dry-run ' . TEST_APP);

        $this->assertExitCode(2);
        $this->assertOutputContains('Applying cakephp51');
        $this->assertOutputNotContains('composer require');
        $this->assertSame($code, file_get_contents(TEST_APP . 'src/Example.php'));
    }

    public function testRectorFailureStopsUpgrade(): void
    {
        file_put_contents(TEST_APP . 'src/Broken.php', '<?php class {');
        $this->exec('upgrade ' . TEST_APP);

        $this->assertExitError();
        $this->assertOutputNotContains('Applying cakephp51');
        $this->assertOutputNotContains('composer require');
    }

    public function testSuccess(): void
    {
        file_put_contents(TEST_APP . 'src/Example.php', '<?php class Example {}');
        $this->exec('upgrade ' . TEST_APP);

        $this->assertExitSuccess();
        $this->assertOutputContains('composer require -W');
    }
}
