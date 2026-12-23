<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Cake5\AddPropertyTypeDeclaration;

use PHPStan\Type\Type;

final readonly class AddPropertyTypeDeclaration
{
    public function __construct(
        public string $class,
        public string $propertyName,
        public Type $type,
    ) {
    }
}
