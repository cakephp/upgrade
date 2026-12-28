<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector;

final class RulesetRegistry
{
    /**
     * Public CLI entry points, excluding configuration shared by the sets.
     *
     * @return array<string, string> Names mapped to absolute paths.
     */
    public function all(): array
    {
        $sets = [];
        foreach (glob(ROOT . '/config/rector/*.php') as $file) {
            $name = basename($file, '.php');
            if ($name !== 'defaults') {
                $sets[$name] = $file;
            }
        }

        return $sets;
    }

    /**
     * Only numbered framework releases participate in automatic upgrades.
     *
     * @return array<string, string> Versions mapped to ruleset names.
     */
    public function cakeVersions(): array
    {
        $versions = [];
        foreach (array_keys($this->all()) as $name) {
            if (preg_match('/^cakephp([0-9])([0-9]+)$/', $name, $matches)) {
                $versions[$matches[1] . '.' . $matches[2]] = $name;
            }
        }
        uksort($versions, 'version_compare');

        return $versions;
    }
}
