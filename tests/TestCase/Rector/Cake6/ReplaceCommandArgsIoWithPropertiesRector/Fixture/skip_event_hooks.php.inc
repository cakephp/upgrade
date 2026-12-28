<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake6\ReplaceCommandArgsIoWithPropertiesRector\Fixture;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Event\EventInterface;

class HookCommand extends Command
{
    public function beforeExecute(EventInterface $event, Arguments $args, ConsoleIo $io): void
    {
        $io->out('before');
    }

    public function afterExecute(EventInterface $event, Arguments $args, ConsoleIo $io, ?int $result): void
    {
        $io->out('after');
    }
}
?>
