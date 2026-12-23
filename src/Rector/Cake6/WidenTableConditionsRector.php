<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\UnionType;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class WidenTableConditionsRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Widen ORM Table condition types for CakePHP 6.', [
            new CodeSample(
                'public function exists(QueryExpression|Closure|array|string|null $conditions): bool',
                'public function exists(\Cake\Database\ExpressionInterface|Closure|array|string|null $conditions): bool',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [ClassMethod::class];
    }

    /**
     * @param \PhpParser\Node\Stmt\ClassMethod $node
     */
    public function refactor(Node $node): ?Node
    {
        if (
            !$this->isNames($node, ['updateAll', 'deleteAll', 'exists'])
            || !ScopeFetcher::fetch($node)->getClassReflection()?->isSubclassOf('Cake\ORM\Table')
        ) {
            return null;
        }

        $position = $this->isName($node, 'updateAll') ? 1 : 0;
        $type = $node->params[$position]->type ?? null;
        if (!$type instanceof UnionType) {
            return null;
        }

        foreach ($type->types as $index => $member) {
            if ($this->isName($member, 'Cake\Database\Expression\QueryExpression')) {
                $type->types[$index] = new FullyQualified('Cake\Database\ExpressionInterface');

                return $node;
            }
        }

        return null;
    }
}
