<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\PropertyFetchToMethodCall;

final readonly class PropertyFetchToMethodCall
{
    /**
     * @param list<string> $arguments
     */
    public function __construct(
        public string $class,
        public string $property,
        public string $getter,
        public ?string $setter = null,
        public array $arguments = [],
    ) {
    }
}
