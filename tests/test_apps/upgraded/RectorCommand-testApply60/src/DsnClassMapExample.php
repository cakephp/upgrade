<?php
declare(strict_types=1);

class DsnClassMapExample
{
    use Cake\Core\StaticConfigTrait;

    protected static function initDsnClassMap(): array
    {
        return ['custom' => stdClass::class];
    }
}
