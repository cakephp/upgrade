<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake6;

use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Replaces the 'create' / 'update' validation timing strings and the removed
 * Validator::WHEN_CREATE / Validator::WHEN_UPDATE constants with the
 * Cake\Validation\Enum\When enum.
 *
 * It also renames the `mode` named argument and per-field option of
 * Validator::requirePresence() to `when`.
 *
 * @see https://github.com/cakephp/cakephp/pull/19912
 */
final class ValidatorWhenToEnumRector extends AbstractRector
{
    private const VALIDATOR_CLASS = 'Cake\Validation\Validator';

    private const VALIDATION_SET_CLASS = 'Cake\Validation\ValidationSet';

    private const VALIDATION_RULE_CLASS = 'Cake\Validation\ValidationRule';

    private const WHEN_ENUM = 'Cake\Validation\Enum\When';

    private const CASES = [
        'create' => 'Create',
        'update' => 'Update',
    ];

    private const CONSTANTS = [
        'WHEN_CREATE' => 'Create',
        'WHEN_UPDATE' => 'Update',
    ];

    /**
     * Validator methods and the position of their `$when` parameter.
     */
    private const WHEN_POSITIONS = [
        'requirePresence' => 1,
        'allowEmptyFor' => 2,
        'allowEmptyString' => 2,
        'notEmptyString' => 2,
        'allowEmptyArray' => 2,
        'notEmptyArray' => 2,
        'allowEmptyFile' => 2,
        'notEmptyFile' => 2,
        'allowEmptyDate' => 2,
        'notEmptyDate' => 2,
        'allowEmptyTime' => 2,
        'notEmptyTime' => 2,
        'allowEmptyDateTime' => 2,
        'notEmptyDateTime' => 2,
        'alphaNumeric' => 2,
        'array' => 2,
        'ascii' => 2,
        'asciiAlphaNumeric' => 2,
        'boolean' => 2,
        'hexColor' => 2,
        'integer' => 2,
        'ip' => 2,
        'ipv4' => 2,
        'ipv6' => 2,
        'latLong' => 2,
        'latitude' => 2,
        'longitude' => 2,
        'naturalNumber' => 2,
        'nonNegativeInteger' => 2,
        'notAlphaNumeric' => 2,
        'notAsciiAlphaNumeric' => 2,
        'notBlank' => 2,
        'numeric' => 2,
        'scalar' => 2,
        'time' => 2,
        'url' => 2,
        'urlWithProtocol' => 2,
        'utf8' => 2,
        'utf8Extended' => 2,
        'uuid' => 2,
        'addNested' => 3,
        'addNestedMany' => 3,
        'creditCard' => 3,
        'date' => 3,
        'dateTime' => 3,
        'decimal' => 3,
        'email' => 3,
        'enum' => 3,
        'equalToField' => 3,
        'equals' => 3,
        'greaterThan' => 3,
        'greaterThanField' => 3,
        'greaterThanOrEqual' => 3,
        'greaterThanOrEqualToField' => 3,
        'hasAtLeast' => 3,
        'hasAtMost' => 3,
        'inList' => 3,
        'lengthBetween' => 3,
        'lessThan' => 3,
        'lessThanField' => 3,
        'lessThanOrEqual' => 3,
        'lessThanOrEqualToField' => 3,
        'localizedDecimal' => 3,
        'localizedTime' => 3,
        'maxLength' => 3,
        'maxLengthBytes' => 3,
        'minLength' => 3,
        'minLengthBytes' => 3,
        'multipleOptions' => 3,
        'notEqualToField' => 3,
        'notEquals' => 3,
        'notSameAs' => 3,
        'range' => 3,
        'regex' => 3,
        'sameAs' => 3,
        'uploadedFile' => 3,
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace validation timing strings and Validator::WHEN_* constants with the When enum',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$validator->requirePresence('email', 'create');
$validator->allowEmptyString('name', null, Validator::WHEN_UPDATE);
$validator->add('email', 'valid', ['rule' => 'email', 'on' => 'create']);
$validator->requirePresence(['title' => ['mode' => 'update']]);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
$validator->requirePresence('email', \Cake\Validation\Enum\When::Create);
$validator->allowEmptyString('name', null, \Cake\Validation\Enum\When::Update);
$validator->add('email', 'valid', ['rule' => 'email', 'on' => \Cake\Validation\Enum\When::Create]);
$validator->requirePresence(['title' => ['when' => \Cake\Validation\Enum\When::Update]]);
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
        return [ClassConstFetch::class, MethodCall::class, New_::class];
    }

    /**
     * @param \PhpParser\Node\Expr\ClassConstFetch|\PhpParser\Node\Expr\MethodCall|\PhpParser\Node\Expr\New_ $node
     */
    public function refactor(Node $node): ?Node
    {
        if ($node instanceof ClassConstFetch) {
            return $this->refactorConstant($node);
        }

        if ($node instanceof New_) {
            return $this->refactorNewValidationRule($node) ? $node : null;
        }

        if (!$node->name instanceof Identifier) {
            return null;
        }
        $method = $node->name->toString();

        if ($this->isObjectType($node->var, new ObjectType(self::VALIDATOR_CLASS))) {
            return $this->refactorValidatorCall($node, $method) ? $node : null;
        }

        if (
            in_array($method, ['requirePresence', 'allowEmpty'], true)
            && $this->isObjectType($node->var, new ObjectType(self::VALIDATION_SET_CLASS))
        ) {
            return $this->convertArg($node->args, 0, ['validatePresent', 'allowEmpty']) ? $node : null;
        }

        return null;
    }

    /**
     * Validator::WHEN_CREATE / static::WHEN_UPDATE etc. no longer exist.
     */
    private function refactorConstant(ClassConstFetch $node): ?Node
    {
        if (!$node->name instanceof Identifier) {
            return null;
        }
        $case = self::CONSTANTS[$node->name->toString()] ?? null;
        if ($case === null) {
            return null;
        }

        if (!$this->isObjectType($node->class, new ObjectType(self::VALIDATOR_CLASS))) {
            return null;
        }

        return $this->createCase($case);
    }

    private function refactorValidatorCall(MethodCall $node, string $method): bool
    {
        $hasChanged = false;

        if ($method === 'add') {
            // add($field, $name, $rule) with $rule being an array or add($field, ['name' => $rule, ...])
            $second = $this->getArgValue($node->args, 1, 'name');
            if ($second instanceof Array_) {
                foreach ($second->items as $item) {
                    if ($item?->value instanceof Array_) {
                        $hasChanged = $this->convertArrayKey($item->value, 'on') || $hasChanged;
                    }
                }
            }
            $third = $this->getArgValue($node->args, 2, 'rule');
            if ($third instanceof Array_) {
                $hasChanged = $this->convertArrayKey($third, 'on') || $hasChanged;
            }

            return $hasChanged;
        }

        $position = self::WHEN_POSITIONS[$method] ?? null;
        if ($position === null) {
            return false;
        }

        if ($method === 'requirePresence') {
            $hasChanged = $this->renameModeToWhen($node);
            // A `mode:` argument left next to `when:` still has to be a valid value
            $hasChanged = $this->convertArg($node->args, -1, ['mode']) || $hasChanged;

            // requirePresence(['field' => ['mode' => 'create', 'message' => '...']])
            $fields = $this->getArgValue($node->args, 0, 'field');
            if ($fields instanceof Array_) {
                foreach ($fields->items as $item) {
                    if ($item?->value instanceof Array_) {
                        $hasChanged = $this->renameArrayKey($item->value, 'mode', 'when') || $hasChanged;
                        $hasChanged = $this->convertArrayKey($item->value, 'when') || $hasChanged;
                        $hasChanged = $this->convertArrayKey($item->value, 'mode') || $hasChanged;
                    }
                }
            }
        }

        return $this->convertArg($node->args, $position, ['when']) || $hasChanged;
    }

    /**
     * new ValidationRule(['rule' => ..., 'on' => 'create']) or new ValidationRule(..., on: 'create')
     */
    private function refactorNewValidationRule(New_ $node): bool
    {
        if (!$this->isObjectType($node->class, new ObjectType(self::VALIDATION_RULE_CLASS))) {
            return false;
        }

        $first = $this->getArgValue($node->args, 0, 'validator');
        if ($first instanceof Array_) {
            return $this->convertArrayKey($first, 'on');
        }

        return $this->convertArg($node->args, 3, ['on']);
    }

    /**
     * Rename the `mode:` named argument of requirePresence() to `when:`
     */
    private function renameModeToWhen(MethodCall $node): bool
    {
        $modeArg = null;
        foreach ($node->args as $arg) {
            if (!$arg instanceof Arg || !$arg->name instanceof Identifier) {
                continue;
            }
            if ($arg->name->toString() === 'when') {
                // Both are given, `when` takes precedence. Leave it alone.
                return false;
            }
            if ($arg->name->toString() === 'mode') {
                $modeArg = $arg;
            }
        }
        if ($modeArg === null) {
            return false;
        }

        $modeArg->name = new Identifier('when');

        return true;
    }

    /**
     * @param array<\PhpParser\Node\Arg|\PhpParser\Node\VariadicPlaceholder> $args
     * @param array<string> $names Possible names of the parameter for named arguments
     */
    private function convertArg(array $args, int $position, array $names): bool
    {
        foreach ($args as $index => $arg) {
            if (!$arg instanceof Arg) {
                return false;
            }
            $isMatch = $arg->name instanceof Identifier
                ? in_array($arg->name->toString(), $names, true)
                : $index === $position;
            if (!$isMatch) {
                continue;
            }

            $case = $this->resolveCase($arg->value);
            if ($case === null) {
                return false;
            }
            $arg->value = $this->createCase($case);

            return true;
        }

        return false;
    }

    /**
     * @param array<\PhpParser\Node\Arg|\PhpParser\Node\VariadicPlaceholder> $args
     */
    private function getArgValue(array $args, int $position, string $name): ?Expr
    {
        foreach ($args as $index => $arg) {
            if (!$arg instanceof Arg) {
                return null;
            }
            if ($arg->name instanceof Identifier ? $arg->name->toString() === $name : $index === $position) {
                return $arg->value;
            }
        }

        return null;
    }

    private function convertArrayKey(Array_ $array, string $key): bool
    {
        foreach ($array->items as $item) {
            if ($item === null || !$item->key instanceof String_ || $item->key->value !== $key) {
                continue;
            }
            $case = $this->resolveCase($item->value);
            if ($case === null) {
                return false;
            }
            $item->value = $this->createCase($case);

            return true;
        }

        return false;
    }

    private function renameArrayKey(Array_ $array, string $from, string $to): bool
    {
        $fromItem = null;
        foreach ($array->items as $item) {
            if ($item === null || !$item->key instanceof String_) {
                continue;
            }
            if ($item->key->value === $to) {
                return false;
            }
            if ($item->key->value === $from) {
                $fromItem = $item;
            }
        }
        if ($fromItem === null) {
            return false;
        }

        $fromItem->key = new String_($to);

        return true;
    }

    private function resolveCase(Expr $expr): ?string
    {
        if ($expr instanceof String_) {
            return self::CASES[$expr->value] ?? null;
        }

        return null;
    }

    private function createCase(string $case): ClassConstFetch
    {
        return new ClassConstFetch(new FullyQualified(self::WHEN_ENUM), $case);
    }
}
