<?php
declare(strict_types=1);

namespace TestApp\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Event\EventInterface;

class TestCommand extends Command
{
    public function execute()
    {
        $this->io->out('Hello World');
        $this->someMethod();
        return static::CODE_SUCCESS;
    }

    public function beforeExecute(EventInterface $event, Arguments $args, \Cake\Console\ConsoleIoInterface $io): void
    {
    }

    public function afterExecute(EventInterface $event, Arguments $args, \Cake\Console\ConsoleIoInterface $io, ?int $result): void
    {
    }

    protected function someMethod(): void
    {
        $someArg = $this->args->getArgument('some');
        $this->io->warning('Warning');
    }
}
