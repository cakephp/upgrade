<?php
declare(strict_types=1);

use PHPStan\Type\VoidType;
use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

return static function (RectorConfig $rectorConfig): void {
    // Controller callbacks now declare a void return type
    // @see https://github.com/cakephp/cakephp/pull/18660
    $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeFilter', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeRender', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'afterFilter', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeRedirect', new VoidType()),
    ]);
};
