<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class UseQuarterRangeRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate quarter range calls on dates and TimeHelper.', [
            new CodeSample(
                '$date->toQuarter(true);',
                '$date->toQuarterRange();',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$this->isName($node->name, 'toQuarter') || $node->isFirstClassCallable()) {
            return null;
        }

        if ($this->isObjectType($node->var, new ObjectType('Cake\View\Helper\TimeHelper'))) {
            $position = 1;
        } elseif (
            $this->isObjectType($node->var, new ObjectType('Cake\I18n\DateTime'))
            || $this->isObjectType($node->var, new ObjectType('Cake\I18n\Date'))
        ) {
            $position = 0;
        } else {
            return null;
        }

        $args = $node->getArgs();
        if (
            count($args) !== $position + 1 || $args[$position]->unpack
            || ($args[$position]->name && $args[$position]->name->name !== 'range')
        ) {
            return null;
        }

        $range = $args[$position]->value;
        if (!$range instanceof ConstFetch) {
            return null;
        }
        if ($this->isName($range->name, 'true')) {
            $node->name = new Identifier('toQuarterRange');
        } elseif (!$this->isName($range->name, 'false')) {
            return null;
        }

        array_pop($node->args);

        return $node;
    }
}
