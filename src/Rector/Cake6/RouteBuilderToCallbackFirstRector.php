<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Reorders RouteBuilder scope/prefix/plugin/resources arguments
 * to have callback second and params/options third.
 *
 * @see \Cake\Upgrade\Test\TestCase\Rector\MethodCall\RouteBuilderToCallbackFirstRector\RouteBuilderToCallbackFirstRectorTest
 */
final class RouteBuilderToCallbackFirstRector extends AbstractRector
{
    private const METHODS = ['scope', 'prefix', 'plugin', 'resources'];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Reorder RouteBuilder scope/prefix/plugin/resources arguments ' .
            'to have callback second and params/options third',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$routes->scope('/api', ['prefix' => 'Api'], function ($routes) {
    $routes->resources('Articles');
});
$routes->prefix('admin', [], function ($routes) {
    $routes->connect('/', ['controller' => 'Dashboard']);
});
$routes->resources('Articles', ['only' => 'index']);
$routes->resources('Posts', ['only' => 'index'], function ($routes) {
    $routes->resources('Comments');
});
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$routes->scope('/api', function ($routes) {
    $routes->resources('Articles');
}, ['prefix' => 'Api']);
$routes->prefix('admin', function ($routes) {
    $routes->connect('/', ['controller' => 'Dashboard']);
});
$routes->resources('Articles', null, ['only' => 'index']);
$routes->resources('Posts', function ($routes) {
    $routes->resources('Comments');
}, ['only' => 'index']);
CODE_SAMPLE,
                ),
            ],
        );
    }

    /**
     * @return array<class-string<\PhpParser\Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\MethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        // Check if the object is a RouteBuilder
        if (!$this->isObjectType($node->var, new ObjectType('Cake\Routing\RouteBuilder'))) {
            return null;
        }

        // Check if this is one of our target methods
        if (!$this->isNames($node->name, self::METHODS)) {
            return null;
        }

        $methodName = $this->getName($node->name);
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $named = false;
        foreach ($node->getArgs() as $arg) {
            if ($arg->unpack) {
                return null;
            }
            if ($arg->name === null) {
                continue;
            }
            if ($methodName === 'plugin' && $arg->name->name === 'options') {
                $arg->name = new Identifier('params');

                return $node;
            }
            $named = true;
        }

        // Named arguments already bind by name regardless of order.
        $args = $node->getArgs();
        if ($named || !isset($args[1]) || !$this->getType($args[1]->value)->isArray()->yes()) {
            return null;
        }

        if ($methodName === 'resources' && count($args) === 2) {
            array_splice($node->args, 1, 0, [new Arg(new ConstFetch(new Name('null')))]);

            return $node;
        }

        if (count($args) !== 3 || !$this->isObjectType($args[2]->value, new ObjectType('Closure'))) {
            return null;
        }

        $node->args = [$args[0], $args[2]];
        if (!$args[1]->value instanceof Array_ || $args[1]->value->items !== []) {
            $node->args[] = $args[1];
        }

        return $node;
    }
}
