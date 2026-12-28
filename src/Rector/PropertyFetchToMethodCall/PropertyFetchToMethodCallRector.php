<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\PropertyFetchToMethodCall;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\NodeNestingScope\ContextAnalyzer;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\ConfiguredCodeSample;
use Rector\RuleDoc\RuleDefinition;

final class PropertyFetchToMethodCallRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var array<string, list<\Cake\Upgrade\Rector\PropertyFetchToMethodCall\PropertyFetchToMethodCall>>
     */
    private array $rules = [];

    public function __construct(private ContextAnalyzer $contextAnalyzer)
    {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Convert legacy property reads and writes to accessor calls.', [
            new ConfiguredCodeSample('$view->layout;', '$view->getLayout();', [
                new PropertyFetchToMethodCall('Cake\View\View', 'layout', 'getLayout'),
            ]),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [Expression::class, PropertyFetch::class];
    }

    /**
     * @param \PhpParser\Node\Stmt\Expression|\PhpParser\Node\Expr\PropertyFetch $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node instanceof Expression) {
            // Only standalone assignments can safely discard the assigned value.
            if (!$node->expr instanceof Assign || !$node->expr->var instanceof PropertyFetch) {
                return null;
            }
            $fetch = $node->expr->var;
        } else {
            if (
                $this->contextAnalyzer->isLeftPartOfAssign($node)
                || $this->contextAnalyzer->isChangeableContext($node)
                || $node->getAttribute(AttributeKey::IS_ISSET_VAR)
            ) {
                return null;
            }
            $fetch = $node;
        }

        foreach ($this->rules[$this->getName($fetch->name)] ?? [] as $rule) {
            if (!$this->isObjectType($fetch->var, new ObjectType($rule->class))) {
                continue;
            }

            if ($node instanceof PropertyFetch) {
                $args = array_map(fn(string $arg) => new Arg(new String_($arg)), $rule->arguments);

                return new MethodCall($fetch->var, $rule->getter, $args);
            }

            if ($rule->setter !== null) {
                $node->expr = new MethodCall($fetch->var, $rule->setter, [new Arg($node->expr->expr)]);

                return $node;
            }
        }

        return null;
    }

    /**
     * @param array<\Cake\Upgrade\Rector\PropertyFetchToMethodCall\PropertyFetchToMethodCall> $configuration
     */
    public function configure(array $configuration): void
    {
        foreach ($configuration as $rule) {
            $this->rules[$rule->property][] = $rule;
        }
    }
}
