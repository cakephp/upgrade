<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\BuilderHelpers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class BehaviorProxyRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Add opt-in behavior method proxy compatibility.', [
            new CodeSample(
                '$table->addBehavior(\'Sluggable\');',
                '$table->addBehavior(\'Sluggable\', [\'implementedMethods\' => true]);',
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
            !$this->isName($node->name, 'addBehavior') || $node->isFirstClassCallable()
            || !$this->isObjectType($node->var, new ObjectType('Cake\ORM\Table'))
        ) {
            return null;
        }

        $args = $node->getArgs();
        foreach ($args as $arg) {
            if ($arg->unpack || $arg->name !== null) {
                return null;
            }
        }

        if (count($args) === 1) {
            $node->args[] = new Arg(BuilderHelpers::normalizeValue(['implementedMethods' => true]));

            return $node;
        }

        if (count($args) !== 2 || !$args[1]->value instanceof Array_) {
            return null;
        }
        $options = $args[1]->value;
        foreach ($options->items as $item) {
            if (!$item->key instanceof String_ || $item->key->value === 'implementedMethods') {
                return null;
            }
        }

        $options->items[] = new ArrayItem(BuilderHelpers::normalizeValue(true), new String_('implementedMethods'));

        return $node;
    }
}
