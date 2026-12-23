<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RenameAccessibleFieldsRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Rename the accessibleFields option to patchableFields.', [
            new CodeSample(
                "['accessibleFields' => []]",
                "['patchableFields' => []]",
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
        if ($node->value !== 'accessibleFields') {
            return null;
        }

        $node->value = 'patchableFields';

        return $node;
    }
}
