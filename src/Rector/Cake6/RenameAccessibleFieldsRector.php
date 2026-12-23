<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RenameAccessibleFieldsRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Rename accessibleFields in ORM marshalling options.', [
            new CodeSample(
                '$table->newEntity($data, ["accessibleFields" => []]);',
                '$table->newEntity($data, ["patchableFields" => []]);',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [MethodCall::class, NullsafeMethodCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\MethodCall|\PhpParser\Node\Expr\NullsafeMethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $method = $this->getName($node->name);
        $position = match ($method) {
            'newEntity', 'newEntities', 'one', 'many' => 1,
            'patchEntity', 'patchEntities', 'merge', 'mergeMany' => 2,
            default => null,
        };
        if ($position === null) {
            return null;
        }

        $type = in_array($method, ['one', 'many', 'merge', 'mergeMany'], true)
            ? 'Cake\ORM\Marshaller'
            : 'Cake\Datasource\RepositoryInterface';
        if (!$this->isObjectType($node->var, new ObjectType($type))) {
            return null;
        }

        foreach ($node->getArgs() as $index => $arg) {
            if ($arg->unpack || ($arg->name ? $arg->name->name !== 'options' : $index !== $position)) {
                continue;
            }

            if ($arg->value instanceof Array_ && $this->renameOptions($arg->value)) {
                return $node;
            }
        }

        return null;
    }

    private function renameOptions(Array_ $options): bool
    {
        $changed = false;
        foreach ($options->items as $item) {
            if (!$item->key instanceof String_) {
                continue;
            }

            if ($item->key->value === 'accessibleFields') {
                $item->key->value = 'patchableFields';
                $changed = true;
            } elseif ($item->key->value === 'associated' && $item->value instanceof Array_) {
                foreach ($item->value->items as $association) {
                    if ($association->value instanceof Array_ && $this->renameOptions($association->value)) {
                        $changed = true;
                    }
                }
            }
        }

        return $changed;
    }
}
