<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class ConsoleArgumentRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Convert ConsoleInputArgument option arrays to named arguments.', [
            new CodeSample(
                'new Cake\Console\ConsoleInputArgument([\'name\' => \'id\', \'required\' => true]);',
                'new Cake\Console\ConsoleInputArgument(name: \'id\', required: true);',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [New_::class];
    }

    /**
     * @param \PhpParser\Node\Expr\New_ $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$this->isName($node->class, 'Cake\Console\ConsoleInputArgument') || count($node->args) !== 1) {
            return null;
        }

        $arg = $node->args[0];
        if ($arg->unpack || !$arg->value instanceof Array_) {
            return null;
        }

        $args = [];
        foreach ($arg->value->items as $item) {
            if (!$item->key instanceof String_ || $item->byRef) {
                return null;
            }
            $name = $item->key->value;
            if (isset($args[$name]) || !in_array($name, ['name', 'help', 'required', 'choices', 'default', 'separator'], true)) {
                return null;
            }
            $args[$name] = new Arg($item->value, name: new Identifier($name));
        }
        if (!isset($args['name'])) {
            return null;
        }

        $node->args = array_values($args);

        return $node;
    }
}
