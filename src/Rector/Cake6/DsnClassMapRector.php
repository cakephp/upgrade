<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Return_;
use PhpParser\NodeFinder;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class DsnClassMapRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Move static DSN maps into initDsnClassMap.', [
            new CodeSample(
                'protected static array $_dsnClassMap = [\'custom\' => stdClass::class];',
                'protected static function initDsnClassMap(): array { return [\'custom\' => stdClass::class]; }',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    /**
     * @param \PhpParser\Node\Stmt\Class_ $node
     */
    public function refactor(Node $node): ?Node
    {
        $property = $node->getProperty('_dsnClassMap') ?? $node->getProperty('dsnClassMap');
        if (
            !$property || !$property->isStatic() || !$property->isProtected() || count($property->props) !== 1
            || !$property->props[0]->default instanceof Array_ || $node->getMethod('initDsnClassMap')
        ) {
            return null;
        }

        $usesTrait = false;
        foreach ($node->getTraitUses() as $use) {
            foreach ($use->traits as $trait) {
                if ($this->isName($trait, 'Cake\Core\StaticConfigTrait')) {
                    $usesTrait = true;
                }
            }
        }
        if (!$usesTrait) {
            return null;
        }

        $references = (new NodeFinder())->findInstanceOf($node->stmts, StaticPropertyFetch::class);
        foreach ($references as $reference) {
            if ($this->isNames($reference->name, ['_dsnClassMap', 'dsnClassMap'])) {
                return null;
            }
        }

        $method = new ClassMethod('initDsnClassMap', [
            'flags' => Modifiers::PROTECTED | Modifiers::STATIC,
            'returnType' => new Identifier('array'),
            'stmts' => [new Return_($property->props[0]->default)],
        ]);
        $node->stmts[array_search($property, $node->stmts, true)] = $method;

        return $node;
    }
}
