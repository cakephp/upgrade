<?php
declare(strict_types=1);

class InheritedConstantExample extends Cake\ORM\Table
{
    public const BUILD_VALIDATOR_EVENT = 'App.validate';
    public const LOCAL = 'local';
}

abstract class CommandConstants extends Cake\Console\BaseCommand
{
    public const CODE_ERROR = 2;
}
