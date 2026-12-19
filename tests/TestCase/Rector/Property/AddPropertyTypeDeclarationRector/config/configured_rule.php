<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Rector\Property\AddPropertyTypeDeclarationRector;
use Cake\Upgrade\Rector\ValueObject\AddPropertyTypeDeclaration;
use PHPStan\Type\ArrayType;
use PHPStan\Type\MixedType;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(AddPropertyTypeDeclarationRector::class, [
        new AddPropertyTypeDeclaration('Cake\Controller\Component', '_defaultConfig', new ArrayType(
            new MixedType(),
            new MixedType(),
        )),
    ]);
};
