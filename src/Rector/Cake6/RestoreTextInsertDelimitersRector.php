<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\BuilderHelpers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\StaticCall;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RestoreTextInsertDelimitersRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Preserve legacy Text insert delimiters.', [
            new CodeSample(
                'Cake\Utility\Text::insert($template, $data);',
                'Cake\Utility\Text::insert($template, $data, [\'before\' => \':\', \'after\' => \'\']);',
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (
            !$this->isName($node->class, 'Cake\Utility\Text') || !$this->isName($node->name, 'insert')
            || count($node->args) !== 2
        ) {
            return null;
        }

        foreach ($node->getArgs() as $arg) {
            if ($arg->name !== null || $arg->unpack) {
                return null;
            }
        }

        $node->args[] = new Arg(BuilderHelpers::normalizeValue(['before' => ':', 'after' => '']));

        return $node;
    }
}
