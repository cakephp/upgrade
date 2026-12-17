<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\ObjectType;
use Rector\CodingStyle\Node\NameImporter;
use Rector\PostRector\Guard\AddUseStatementGuard;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Migrate CakePHP validation timing literals and constants to the When enum.
 */
final class ValidationTimingToWhenRector extends AbstractRector
{
    private const VALIDATOR = 'Cake\\Validation\\Validator';
    private const VALIDATION_SET = 'Cake\\Validation\\ValidationSet';
    private const WHEN_ENUM = 'Cake\\Validation\\Enum\\When';

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
        private readonly NameImporter $nameImporter,
        private readonly AddUseStatementGuard $addUseStatementGuard,
    ) {
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace CakePHP validation timing strings and constants with When enum cases',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence('email', mode: 'create');
}
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
use Cake\Validation\Enum\When;
use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence('email', mode: When::Create);
}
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
        return [MethodCall::class, NullsafeMethodCall::class];
    }

    /**
     * @param \PhpParser\Node\Expr\MethodCall|\PhpParser\Node\Expr\NullsafeMethodCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$node->name instanceof Identifier || $node->isFirstClassCallable()) {
            return null;
        }

        $method = strtolower($node->name->toString());
        if ($this->isObjectType($node->var, new ObjectType(self::VALIDATOR))) {
            $timings = $this->getValidatorTimings($node, $method);
        } elseif ($this->isObjectType($node->var, new ObjectType(self::VALIDATION_SET))) {
            $timings = match ($method) {
                'allowempty' => [$node->getArg('allowEmpty', 0)],
                'requirepresence' => [$node->getArg('validatePresent', 0)],
                default => [],
            };
        } else {
            return null;
        }

        $enumName = null;
        foreach ($timings as $timing) {
            if ($timing === null) {
                continue;
            }

            $case = $this->getWhenCase($timing->value);
            if ($case !== null) {
                $enumName ??= $this->importWhenEnum();
                $timing->value = new ClassConstFetch(clone $enumName, $case);
            }
        }

        return $enumName === null ? null : $node;
    }

    private function importWhenEnum(): Name
    {
        $name = new FullyQualified(self::WHEN_ENUM);
        $file = $this->getFile();
        $fileNode = $file->getFileNode();
        if ($fileNode === null || !$this->addUseStatementGuard->shouldTraverse($file->getNewStmts(), $file)) {
            return $name;
        }

        return $this->nameImporter->importName($name, $file, $fileNode->getUsesAndGroupUses()) ?? $name;
    }

    /**
     * @return list<\PhpParser\Node\Arg|\PhpParser\Node\ArrayItem|null>
     */
    private function getValidatorTimings(MethodCall|NullsafeMethodCall $call, string $method): array
    {
        if ($method === 'requirepresence') {
            return [
                $call->getArg('when', 1),
                $call->getArg('mode', 3),
                ...$this->getTimingsFromMap($call->getArg('field', 0)?->value, ['mode', 'when']),
            ];
        }

        if ($method === 'add') {
            $name = $call->getArg('name', 1)?->value;
            if ($name instanceof Array_) {
                return $this->getTimingsFromMap($name, ['on']);
            }

            return $this->getTimingOptions($call->getArg('rule', 2)?->value, ['on']);
        }

        $position = $this->getWhenPosition($method);

        return $position === null ? [] : [$call->getArg('when', $position)];
    }

    private function getWhenPosition(string $method): ?int
    {
        if (!$this->reflectionProvider->hasClass(self::VALIDATOR)) {
            return null;
        }

        $validator = $this->reflectionProvider->getClass(self::VALIDATOR);
        if (!$validator->hasNativeMethod($method)) {
            return null;
        }

        $reflection = $validator->getNativeMethod($method);
        if (!$reflection->isPublic() || $reflection->isStatic()) {
            return null;
        }

        $variants = $reflection->getVariants();
        if (count($variants) !== 1) {
            return null;
        }

        foreach ($variants[0]->getParameters() as $position => $parameter) {
            if ($parameter->getName() === 'when') {
                return $position;
            }
        }

        return null;
    }

    /**
     * @param list<string> $keys
     * @return list<\PhpParser\Node\ArrayItem>
     */
    private function getTimingsFromMap(?Expr $map, array $keys): array
    {
        if (!$map instanceof Array_) {
            return [];
        }

        $timings = [];
        foreach ($map->items as $item) {
            if ($item->unpack) {
                continue;
            }

            foreach ($this->getTimingOptions($item->value, $keys) as $timing) {
                $timings[] = $timing;
            }
        }

        return $timings;
    }

    /**
     * @param list<string> $keys
     * @return list<\PhpParser\Node\ArrayItem>
     */
    private function getTimingOptions(?Expr $options, array $keys): array
    {
        if (!$options instanceof Array_) {
            return [];
        }

        $timings = [];
        foreach ($options->items as $item) {
            if ($item->key instanceof String_ && in_array($item->key->value, $keys, true)) {
                $timings[] = $item;
            }
        }

        return $timings;
    }

    private function getWhenCase(Expr $value): ?string
    {
        if ($value instanceof String_) {
            return match ($value->value) {
                'create' => 'Create',
                'update' => 'Update',
                default => null,
            };
        }

        if (!$value instanceof ClassConstFetch || !$value->class instanceof Name || !$value->name instanceof Identifier) {
            return null;
        }

        $constant = $value->name->toString();
        $case = match ($constant) {
            'WHEN_CREATE' => 'Create',
            'WHEN_UPDATE' => 'Update',
            default => null,
        };
        if ($case === null || $this->isName($value->class, self::VALIDATOR)) {
            return $case;
        }

        $classType = $this->getType($value->class);
        if (
            $classType->hasConstant($constant)->yes()
            && $classType->getConstant($constant)->getDeclaringClass()->getName() === self::VALIDATOR
        ) {
            return $case;
        }

        return null;
    }
}
