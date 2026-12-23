<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake5;

use PhpParser\Node;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RenameTranslationCacheRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Rename the CakePHP translation cache configuration.', [
            new CodeSample(
                "Cache::clear('_cake_core_');",
                "Cache::clear('_cake_translations_');",
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [String_::class];
    }

    /**
     * @param \PhpParser\Node\Scalar\String_ $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->value !== '_cake_core_') {
            return null;
        }

        $node->value = '_cake_translations_';

        return $node;
    }
}
