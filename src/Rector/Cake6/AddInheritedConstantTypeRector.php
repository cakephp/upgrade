<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\ClassConst;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class AddInheritedConstantTypeRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Type inherited CakePHP constants in application subclasses.', [
            new CodeSample(
                'public const BUILD_VALIDATOR_EVENT = \'App.validate\';',
                'public const string BUILD_VALIDATOR_EVENT = \'App.validate\';',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [ClassConst::class];
    }

    /**
     * @param \PhpParser\Node\Stmt\ClassConst $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node->type || count($node->consts) !== 1) {
            return null;
        }
        $class = ScopeFetcher::fetch($node)->getClassReflection();
        if (!$class) {
            return null;
        }

        $name = $node->consts[0]->name->name;
        $parents = match ($name) {
            'BUILD_VALIDATOR_EVENT', 'VALIDATOR_PROVIDER_NAME' => ['Cake\ORM\Table', 'Cake\Form\Form'],
            'RULES_CLASS', 'IS_UNIQUE_CLASS' => ['Cake\ORM\Table'],
            'TYPE_TEMPLATE', 'TYPE_ELEMENT', 'TYPE_LAYOUT', 'NAME_TEMPLATE',
            'PLUGIN_TEMPLATE_FOLDER', 'TYPE_MATCH_ALL' => ['Cake\View\View'],
            'CODE_ERROR', 'CODE_SUCCESS' => ['Cake\Console\CommandInterface'],
            default => [],
        };
        foreach ($parents as $parent) {
            if ($class->is($parent)) {
                $node->type = new Identifier($parent === 'Cake\Console\CommandInterface' ? 'int' : 'string');

                return $node;
            }
        }

        return null;
    }
}
