<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\NullableType;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\NodeFinder;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\RuleDefinition;

final class ReplaceCommandArgsIoWithPropertiesRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Update command method signatures and use the command argument and IO properties.',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class TestCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io)
    {
        $io->out('Hello');
        $this->someMethod($args, $io);
    }

    protected function someMethod(Arguments $args, ConsoleIo $io): void
    {
        $someArg = $args->getArgument('some');
        $io->warning('Warn');
    }
}
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
class TestCommand extends Command
{
    public function execute()
    {
        $this->io->out('Hello');
        $this->someMethod($this->args, $this->io);
    }

    protected function someMethod(Arguments $args, ConsoleIo $io): void
    {
        $someArg = $args->getArgument('some');
        $io->warning('Warn');
    }
}
CODE_SAMPLE,
                ),
            ],
        );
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
        if (!$this->isNames($node, ['execute', 'displayHelp', 'setOutputLevel', 'run', 'executeCommand'])) {
            return null;
        }

        $class = ScopeFetcher::fetch($node)->getClassReflection();
        if (!$class?->isSubclassOf('Cake\Console\BaseCommand')) {
            return null;
        }

        // These entry points still accept an optional IO instance.
        if ($this->isNames($node, ['run', 'executeCommand'])) {
            $param = $node->params[$this->isName($node, 'run') ? 1 : 2] ?? null;
            $type = $param?->type;
            if ($type instanceof NullableType) {
                $type = $type->type;
            }
            if (!$type instanceof Name || !$this->isName($type, 'Cake\Console\ConsoleIo')) {
                return null;
            }

            $param->type = new NullableType(new FullyQualified('Cake\Console\ConsoleIoInterface'));
            $param->default ??= new ConstFetch(new Name('null'));

            return $node;
        }

        // displayHelp() retains its parser. Map by position as overrides can rename parameters.
        $offset = $this->isName($node, 'displayHelp') ? 1 : 0;
        if (count($node->params) < $offset + 2 || $node->params[$offset]->default !== null) {
            return null;
        }

        $properties = [];
        foreach (['args', 'io'] as $index => $property) {
            $param = $node->params[$offset + $index] ?? null;
            if (!$param->var instanceof Variable || !is_string($param->var->name)) {
                return null;
            }
            $properties[$param->var->name] = $property;
        }

        array_splice($node->params, $offset, 2);
        // A closure can capture a local variable by name or shadow it with its own parameter.
        if ((new NodeFinder())->findFirstInstanceOf($node->stmts ?? [], FunctionLike::class)) {
            $locals = [];
            foreach ($properties as $name => $property) {
                $locals[] = new Expression(new Assign(
                    new Variable($name),
                    new PropertyFetch(new Variable('this'), $property),
                ));
            }
            $node->stmts = array_merge($locals, $node->stmts);

            return $node;
        }

        $this->traverseNodesWithCallable($node->stmts ?? [], function (Node $child) use ($properties) {
            if ($child instanceof Variable && is_string($child->name) && isset($properties[$child->name])) {
                return new PropertyFetch(new Variable('this'), $properties[$child->name]);
            }

            return null;
        });

        return $node;
    }
}
