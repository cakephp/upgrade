<?php
declare(strict_types=1);

namespace Cake\Upgrade;

use Cake\Upgrade\Rector\RulesetRegistry;
use InvalidArgumentException;

final readonly class UpgradePlan
{
    /**
     * @param list<string> $rulesets
     */
    private function __construct(public string $target, public array $rulesets)
    {
    }

    public static function between(?string $from, ?string $to): self
    {
        if ($from === null && $to === null) {
            return new self('5.1', ['cakephp50', 'cakephp51']);
        }

        $versions = (new RulesetRegistry())->cakeVersions();
        if (!$from || !$to) {
            throw new InvalidArgumentException('Specify both --from and --to.');
        }
        if (!isset($versions[$from], $versions[$to]) || !version_compare($from, $to, '<')) {
            throw new InvalidArgumentException(
                'Choose increasing versions from ' . implode(', ', array_keys($versions)) . '.',
            );
        }
        if ((int)$to - (int)$from > 1) {
            throw new InvalidArgumentException('Upgrade one major version at a time and update dependencies between runs.');
        }

        $rulesets = [];
        foreach ($versions as $version => $name) {
            if (version_compare($version, $from, '>') && version_compare($version, $to, '<=')) {
                $rulesets[] = $name;
            }
        }

        return new self($to, $rulesets);
    }
}
