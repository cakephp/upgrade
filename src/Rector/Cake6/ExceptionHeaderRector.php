<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class ExceptionHeaderRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Preserve empty HTTP exception header values.', [
            new CodeSample(
                '$error->setHeader(\'X-Test\');',
                '$error->setHeader(\'X-Test\', \'\');',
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
            !$this->isName($node->name, 'setHeader') || $node->isFirstClassCallable()
            || !$this->isObjectType($node->var, new ObjectType('Cake\Http\Exception\HttpException'))
        ) {
            return null;
        }

        $args = $node->getArgs();
        if (!isset($args[0]) || $args[0]->unpack || $args[0]->name !== null) {
            return null;
        }

        if (count($args) === 1) {
            $node->args[] = new Arg(new String_(''));
        } elseif (count($args) === 2 && $args[1]->value instanceof ConstFetch && $this->isName($args[1]->value->name, 'null')) {
            $args[1]->value = new String_('');
        } else {
            return null;
        }

        return $node;
    }
}
