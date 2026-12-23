<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class ViewTableCellsRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Move legacy tableCells flags to named arguments.', [
            new CodeSample(
                '$html->tableCells($rows, true, false);',
                '$html->tableCells($rows, [], [], useCount: true, continueOddEven: false);',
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
        if (
            !$this->isName($node->name, 'tableCells') || count($node->args) < 2 || count($node->args) > 3
            || !$this->isObjectType($node->var, new ObjectType('Cake\View\Helper\HtmlHelper'))
        ) {
            return null;
        }

        foreach ($node->getArgs() as $arg) {
            if ($arg->name !== null || $arg->unpack) {
                return null;
            }
        }

        $changed = false;
        foreach ([1 => 'useCount', 2 => 'continueOddEven'] as $index => $flag) {
            $value = $node->args[$index]->value ?? null;
            if (!$value instanceof ConstFetch || isset($node->args[$index]->name)) {
                continue;
            }
            if ($this->isName($value->name, $index === 1 ? 'true' : 'false')) {
                $node->args[] = new Arg($value, name: new Identifier($flag));
            } elseif (!$this->isName($value->name, 'null')) {
                continue;
            }
            $node->args[$index]->value = new Array_();
            $changed = true;
        }

        return $changed ? $node : null;
    }
}
