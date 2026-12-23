<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class BindAssociationSourceRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Move association sourceTable into its required argument.', [
            new CodeSample(
                'new Cake\ORM\Association\HasMany(\'Posts\', [\'sourceTable\' => $table, \'foreignKey\' => \'id\']);',
                'new Cake\ORM\Association\HasMany(\'Posts\', $table, [\'foreignKey\' => \'id\']);',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [New_::class, MethodCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\New_|\PhpParser\Node\Expr\MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node instanceof New_) {
            if (!$this->isObjectType($node, new ObjectType('Cake\ORM\Association'))) {
                return null;
            }
            $position = 1;
        } else {
            if (
                !$this->isName($node->name, 'load') || $node->isFirstClassCallable()
                || !$this->isObjectType($node->var, new ObjectType('Cake\ORM\AssociationCollection'))
            ) {
                return null;
            }
            $position = 2;
        }

        $args = $node->getArgs();
        if (count($args) !== $position + 1 || $args[$position]->name || $args[$position]->unpack) {
            return null;
        }

        $options = $args[$position]->value;
        if (!$options instanceof Array_) {
            return null;
        }

        $source = null;
        foreach ($options->items as $index => $item) {
            if (!$item->key instanceof String_) {
                return null;
            }
            if ($item->key->value === 'sourceTable') {
                if ($index !== 0 || !$item->value instanceof Variable) {
                    return null;
                }
                $source = $item->value;
            }
        }
        if ($source === null) {
            return null;
        }

        array_shift($options->items);
        $node->args[$position] = new Arg($source);
        if ($options->items) {
            $node->args[] = new Arg($options);
        }

        return $node;
    }
}
