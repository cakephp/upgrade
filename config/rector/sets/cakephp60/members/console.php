<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Console\Helper\TableHelper' => ['_defaultConfig'],
        'Cake\Console\Helper\TreeHelper' => ['_defaultConfig'],
        'Cake\Console\Helper\ProgressHelper' => ['_progress', '_total', '_width'],
        'Cake\Console\TestSuite\ConsoleIntegrationTestTrait' => ['_exitCode', '_out', '_err', '_in'],
        'Cake\Console\TestSuite\StubConsoleOutput' => ['_out'],
        'Cake\Console\ConsoleInput' => ['_input', '_canReadline'],
        'Cake\Console\ConsoleInputArgument' => [
            '_name', '_help', '_required', '_choices', '_default', '_separator',
        ],
        'Cake\Console\ConsoleInputOption' => [
            '_name', '_short', '_help', '_boolean', '_default', '_multiple', '_choices', '_separator',
        ],
        'Cake\Console\ConsoleIo' => ['_out', '_err', '_in', '_helpers', '_level', '_lastWritten'],
        'Cake\Console\ConsoleOptionParser' => [
            '_description', '_epilog', '_options', '_shortOptions', '_args', '_command', '_tokens',
        ],
        'Cake\Console\ConsoleOutput' => [
            '_output', '_outputAs', '_foregroundColors', '_backgroundColors', '_options', '_styles',
        ],
        'Cake\Console\Helper' => ['_io', '_defaultConfig'],
        'Cake\Console\HelperRegistry' => ['_io'],
        'Cake\Console\HelpFormatter' => ['_maxArgs', '_maxOptions', '_parser', '_alias'],
    ],
    'methods' => [
        'Cake\Console\Helper\TreeHelper' => [
            '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
        ],
        'Cake\Console\Helper\TableHelper' => [
            '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
        ],
        'Cake\Console\HelpFormatter' => ['_generateUsage', '_getMaxLength'],
        'Cake\Console\ConsoleIo' => ['_getInput'],
        'Cake\Console\ConsoleOutput' => ['_replaceTags'],
        'Cake\Console\ConsoleOptionParser' => [
            '_parseLongOption', '_parseShortOption', '_parseOption', '_optionExists', '_parseArg', '_nextToken',
        ],
    ],
    'renames' => [
        'Cake\Console\ConsoleOutput' => [
            '_write' => 'writeStream',
        ],
    ],
];
