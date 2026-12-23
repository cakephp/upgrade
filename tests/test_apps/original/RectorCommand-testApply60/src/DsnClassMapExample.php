<?php
declare(strict_types=1);

class DsnClassMapExample
{
    use Cake\Core\StaticConfigTrait;

    protected static array $_dsnClassMap = ['custom' => stdClass::class];
}
