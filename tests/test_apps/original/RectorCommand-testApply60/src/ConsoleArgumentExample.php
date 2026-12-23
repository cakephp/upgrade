<?php
declare(strict_types=1);

class ConsoleArgumentExample
{
    public function migrate(array $options): void
    {
        new Cake\Console\ConsoleInputArgument(['name' => 'id', 'required' => true]);
        new Cake\Console\ConsoleInputArgument($options);
        new Cake\Console\ConsoleInputArgument(['name' => 'id', 'unknown' => true]);
    }
}
