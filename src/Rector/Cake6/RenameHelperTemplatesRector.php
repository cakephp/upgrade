<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class RenameHelperTemplatesRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Migrate Form and Breadcrumbs helper templates.', [
            new CodeSample(
                '$form->setTemplates([\'multicheckboxTitle\' => \'{{text}}\']);',
                '$form->setTemplates([\'multicheckboxLabel\' => \'{{text}}\']);',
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
        if (!$this->isName($node->name, 'setTemplates') || $node->isFirstClassCallable()) {
            return null;
        }
        $templates = $node->getArgs()[0]->value ?? null;
        if (!$templates instanceof Array_) {
            return null;
        }

        $form = $this->isObjectType($node->var, new ObjectType('Cake\View\Helper\FormHelper'));
        if (!$form && !$this->isObjectType($node->var, new ObjectType('Cake\View\Helper\BreadcrumbsHelper'))) {
            return null;
        }

        $changed = false;
        foreach ($templates->items as $item) {
            if (!$item->key instanceof String_) {
                continue;
            }
            if ($form && $item->key->value === 'multicheckboxTitle') {
                $item->key->value = 'multicheckboxLabel';
                $changed = true;
            }
            if (
                !$form && in_array($item->key->value, ['item', 'itemWithoutLink'], true)
                && $item->value instanceof String_ && str_contains($item->value->value, '{{title}}')
            ) {
                $item->value->value = str_replace('{{title}}', '{{content}}', $item->value->value);
                $changed = true;
            }
        }

        return $changed ? $node : null;
    }
}
