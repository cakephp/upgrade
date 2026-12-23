<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RouteTargetRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate RouteBuilder route objects and named templates.', [
            new CodeSample(
                '$routes->connect($route);',
                '$routes->add($route);',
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
            !$this->isNames($node->name, ['connect', 'redirect']) || $node->isFirstClassCallable()
            || !$this->isObjectType($node->var, new ObjectType('Cake\Routing\RouteBuilder'))
        ) {
            return null;
        }

        foreach ($node->getArgs() as $index => $arg) {
            if ($arg->unpack || ($arg->name ? $arg->name->name !== 'route' : $index !== 0)) {
                continue;
            }

            if (
                $this->isName($node->name, 'connect') && count($node->args) === 1
                && $this->isObjectType($arg->value, new ObjectType('Cake\Routing\Route\Route'))
            ) {
                $node->name = new Identifier('add');

                return $node;
            }

            if ($arg->name && $this->getType($arg->value)->isString()->yes()) {
                $arg->name = new Identifier('template');

                return $node;
            }
        }

        return null;
    }
}
