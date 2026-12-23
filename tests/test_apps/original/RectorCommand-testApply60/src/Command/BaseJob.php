<?php
declare(strict_types=1);

namespace TestApp\Command;

use Cake\Console\Arguments;
use Cake\Console\BaseCommand;
use Cake\Console\ConsoleIo;

class BaseJob extends BaseCommand
{
    public function execute(Arguments $arguments, ConsoleIo $console): ?int
    {
        $console->out($arguments->getArgument('name'));
        $this->report($console);
        return 0;
    }

    protected function report(ConsoleIo $io): void
    {
        $io->out('Done');
    }

    protected function setOutputLevel(Arguments $args, ConsoleIo $io): void
    {
        $callback = static function () use ($args, $io) {
            $io->out($args->getArgument('name'));
        };
        $callback();
    }

    public function executeCommand(
        \Cake\Console\CommandInterface|string $command,
        array $args = [],
        ?ConsoleIo $io = null,
    ): ?int {
        return parent::executeCommand($command, $args, $io);
    }
}
