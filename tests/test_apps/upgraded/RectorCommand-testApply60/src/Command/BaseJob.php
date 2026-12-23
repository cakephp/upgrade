<?php
declare(strict_types=1);

namespace TestApp\Command;

use Cake\Console\Arguments;
use Cake\Console\BaseCommand;
use Cake\Console\ConsoleIo;

class BaseJob extends BaseCommand
{
    public function execute(): ?int
    {
        $this->io->out($this->args->getArgument('name'));
        $this->report($this->io);
        return 0;
    }

    protected function report(ConsoleIo $io): void
    {
        $io->out('Done');
    }

    protected function setOutputLevel(): void
    {
        $args = $this->args;
        $io = $this->io;
        $callback = static function () use ($args, $io) {
            $io->out($args->getArgument('name'));
        };
        $callback();
    }

    public function executeCommand(
        \Cake\Console\CommandInterface|string $command,
        array $args = [],
        ?\Cake\Console\ConsoleIoInterface $io = null,
    ): ?int {
        return parent::executeCommand($command, $args, $io);
    }
}
