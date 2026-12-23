<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class ChangeContainerReturnTypeRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate fluent Container overrides to static returns.', [
            new CodeSample(
                'public function enableAutoWiring(bool $cache = true): void',
                'public function enableAutoWiring(bool $cache = true): static',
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
            !$this->isNames($node, ['defaultToShared', 'enableAutoWiring', 'disableAutoWiring'])
            || !ScopeFetcher::fetch($node)->getClassReflection()?->isSubclassOf('Cake\Container\Container')
            || ($node->returnType && $this->isName($node->returnType, 'static'))
        ) {
            return null;
        }

        if ($node->stmts !== null) {
            foreach ($node->stmts as $statement) {
                if (!$statement instanceof Expression && !$statement instanceof Return_) {
                    return null;
                }
            }

            $last = $node->stmts[array_key_last($node->stmts)] ?? null;
            if ($last instanceof Return_) {
                if (!$last->expr) {
                    $last->expr = new Variable('this');
                }
            } else {
                $node->stmts[] = new Return_(new Variable('this'));
            }
        }

        $node->returnType = new Name('static');

        return $node;
    }
}
