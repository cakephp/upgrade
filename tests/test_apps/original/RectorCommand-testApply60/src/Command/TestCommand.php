<?php
declare(strict_types=1);

namespace TestApp\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Event\EventInterface;

class TestCommand extends Command
{
    public function run(array $argv, ConsoleIo $io): ?int
    {
        return parent::run($argv, $io);
    }

    public function execute(Arguments $args, ConsoleIo $io)
    {
        $io->out('Hello World');
        $this->someMethod($args, $io);
        return static::CODE_SUCCESS;
    }

    public function beforeExecute(EventInterface $event, Arguments $args, ConsoleIo $io): void
    {
    }

    public function afterExecute(EventInterface $event, Arguments $args, ConsoleIo $io, ?int $result): void
    {
    }

    protected function someMethod(Arguments $args, ConsoleIo $io): void
    {
        $someArg = $args->getArgument('some');
        $io->warning('Warning');
    }
}
