<?php
declare(strict_types=1);

use PHPStan\Type\BooleanType;
use Rector\Arguments\NodeAnalyzer\ArgumentAddingScope;
use Rector\Arguments\Rector\ClassMethod\ArgumentAdderRector;
use Rector\Arguments\ValueObject\ArgumentAdder;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(ArgumentAdderRector::class, [
        new ArgumentAdder(
            'Cake\Collection\CollectionInterface',
            'groupBy',
            1,
            'preserveKeys',
            false,
            new BooleanType(),
            ArgumentAddingScope::SCOPE_CLASS_METHOD,
        ),
    ]);
};
