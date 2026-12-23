<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RemoveLegacyEscapeTitleRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate helper title arguments and escapeTitle options.', [
            new CodeSample(
                '$html->link(title: \'Home\', url: \'/\', options: [\'escapeTitle\' => false]);',
                '$html->link(content: \'Home\', url: \'/\', options: [\'escape\' => false]);',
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
        $method = $this->getName($node->name);
        $helper = match ($method) {
            'link', 'linkFromPath' => 'Cake\View\Helper\HtmlHelper',
            'postLink', 'postButton' => 'Cake\View\Helper\FormHelper',
            default => null,
        };
        if (!$helper || $node->isFirstClassCallable() || !$this->isObjectType($node->var, new ObjectType($helper))) {
            return null;
        }

        $changed = false;
        $position = $method === 'linkFromPath' ? 3 : 2;
        foreach ($node->getArgs() as $index => $arg) {
            if ($arg->name?->name === 'title') {
                $arg->name = new Identifier('content');
                $changed = true;
            }
            if ($arg->unpack || ($arg->name ? $arg->name->name !== 'options' : $index !== $position)) {
                continue;
            }
            if ($arg->value instanceof Array_ && $this->renameEscapeTitle($arg->value)) {
                $changed = true;
            }
        }

        return $changed ? $node : null;
    }

    private function renameEscapeTitle(Array_ $options): bool
    {
        $key = null;
        foreach ($options->items as $item) {
            if (!$item->key instanceof String_ || $item->key->value === 'escape') {
                return false;
            }
            if ($item->key->value === 'escapeTitle') {
                if ($key || !$item->value instanceof ConstFetch || !$this->isNames($item->value->name, ['true', 'false'])) {
                    return false;
                }
                $key = $item->key;
            }
        }
        if (!$key) {
            return false;
        }
        $key->value = 'escape';

        return true;
    }
}
