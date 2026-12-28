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
 * @since         4.0.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Upgrade\Test\TestCase\Command;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\Upgrade\Test\TestCase\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * RectorCommand test.
 */
class RectorCommandTest extends TestCase
{
    use ConsoleIntegrationTestTrait;

    /**
     * @var string
     */
    protected $appDir;

    /**
     * setup method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->configApplication('\Cake\Upgrade\Application', []);
    }

    public static function rulesetProvider(): iterable
    {
        foreach (glob(ROOT . '/config/rector/*.php') as $file) {
            $name = basename($file, '.php');
            if ($name !== 'defaults') {
                yield $name => [$name];
            }
        }
    }

    #[DataProvider('rulesetProvider')]
    public function testRulesetLoads(string $name): void
    {
        $this->setupTestApp('testApplyAppDir');
        file_put_contents(TEST_APP . 'Command/HelloCommand.php', '<?php class Probe {}');
        $this->exec("upgrade rector --rules {$name} --dry-run " . TEST_APP);

        $this->assertExitSuccess();
    }

    /**
     * @return void
     */
    public function testInvalidAppDir()
    {
        $this->exec('upgrade rector --dry-run ./something/invalid');

        $this->assertExitError();
        $this->assertErrorContains('`./something/invalid` does not exist.');
    }

    /**
     * @return void
     */
    public function testApplyAppDir()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp40 --dry-run ' . TEST_APP);

        $this->assertExitCode(2);
        $this->assertOutputContains('HelloCommand.php');
        $this->assertOutputContains('begin diff');
        $this->assertOutputContains('Rector found changes');
    }

    public function testApplyNoDiffs()
    {
        $this->setupTestApp('testApplyAppDir');
        $this->exec('upgrade rector --rules cakephp40 --dry-run --no-diffs ' . TEST_APP);

        $this->assertExitCode(2);
        $this->assertOutputNotContains('begin diff');
        $this->assertOutputContains('Rector found changes');
    }

    public function testPerFileFiltersBackupsAndPreservesFailure(): void
    {
        $this->setupTestApp('testApplyAppDir');
        file_put_contents(TEST_APP . 'Broken file.php', '<?php class {');
        file_put_contents(TEST_APP . 'Ignored.php.bak', '<?php class {');
        $this->exec('upgrade rector --rules cakephp40 --dry-run --per-file ' . TEST_APP);

        $this->assertExitError();
        $this->assertOutputContains('Broken file.php');
        $this->assertOutputNotContains('Ignored.php.bak');
        $this->assertOutputContains('1/2 files changed.');
    }

    public function testPerFileDryRun(): void
    {
        $this->setupTestApp('testApplyAppDir');
        $this->exec('upgrade rector --rules cakephp40 --dry-run --per-file ' . TEST_APP);

        $this->assertExitCode(2);
        $this->assertOutputContains('Rector found changes');
    }

    public function testUnknownRuleset(): void
    {
        $this->setupTestApp('testApplyAppDir');
        $this->exec('upgrade rector --rules missing-ruleset --dry-run ' . TEST_APP);

        $this->assertExitError();
        $this->assertOutputNotContains('Rector applied successfully');
        $this->assertErrorContains('Unknown ruleset');
        $this->assertErrorContains('--list');
    }

    public function testListWithoutPath(): void
    {
        $this->exec('upgrade rector --list');

        $this->assertExitSuccess();
        $this->assertOutputContains('cakephp60');
        $this->assertOutputContains('migrations50');
        $this->assertOutputNotContains('defaults');
    }

    public function testPathRequiredForProcessing(): void
    {
        $this->exec('upgrade rector');

        $this->assertExitError();
        $this->assertErrorContains('Provide an application path');
    }

    public function testCleanDryRun(): void
    {
        $this->setupTestApp('testApplyAppDir');
        file_put_contents(TEST_APP . 'Command/HelloCommand.php', '<?php');
        $this->exec('upgrade rector --rules cakephp40 --dry-run ' . TEST_APP);

        $this->assertExitSuccess();
        $this->assertOutputContains('No changes required');
    }

    public static function upgradedApps(): iterable
    {
        foreach (['3', '40', '45', '50', '51', '52', '53', '54', '60'] as $version) {
            yield 'cakephp' . $version => ['cakephp' . $version, 'testApply' . $version];
        }
        yield 'chronos3' => ['chronos3', 'testApplyChronos3DateTime'];
        yield 'migrations45' => ['migrations45', 'testApplyMigrations45'];
    }

    #[DataProvider('upgradedApps')]
    public function testSecondPassIsClean(string $rules, string $app): void
    {
        $path = UPGRADED_APPS . 'RectorCommand-' . $app;
        $this->exec("upgrade rector --rules {$rules} --dry-run " . $path);

        $this->assertExitSuccess();
        $this->assertOutputContains('No changes required');
    }

    public function testApply3(): void
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp3 ' . TEST_APP);

        $this->assertExitSuccess();
        $this->assertTestAppUpgraded();
    }

    public function testApply40(): void
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp40 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    /**
     * @return void
     */
    public function testApply45()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp45 ' . TEST_APP);
        $this->assertExitSuccess();
        $this->assertOutputContains('Rector applied successfully');
        $this->assertTestAppUpgraded();
    }

    public function testApplyChronos3DateTime()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules chronos3 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply50()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp50 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply51()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp51 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply52()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp52 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply53()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp53 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply60()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp60 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApply54()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules cakephp54 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }

    public function testApplyMigrations45()
    {
        $this->setupTestApp(__FUNCTION__);
        $this->exec('upgrade rector --rules migrations45 ' . TEST_APP);
        $this->assertTestAppUpgraded();
    }
}
