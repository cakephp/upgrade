<?php
declare(strict_types=1);

return [
    'properties' => [
        // Pre 5.4 location, kept for apps upgrading straight from 5.3 or older
        'Cake\Command\Helper\ProgressHelper' => ['_progress', '_total', '_width'],
        'Cake\Command\I18nExtractCommand' => [
            '_paths', '_files', '_merge', '_file', '_storage', '_tokens', '_translations',
            '_output', '_exclude', '_extractCore', '_markerError', '_countMarkerError',
        ],
        'Cake\Command\ServerCommand' => ['_host', '_port', '_documentRoot', '_iniPath'],
    ],
    'methods' => [
        // Pre 5.4 location, kept for apps upgrading straight from 5.3 or older
        'Cake\Command\Helper\TreeHelper' => [
            '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
        ],
        'Cake\Command\Helper\TableHelper' => [
            '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
        ],
        'Cake\Command\RoutesGenerateCommand' => ['_splitArgs'],
        'Cake\Command\I18nExtractCommand' => [
            '_getPaths', '_addTranslation', '_extract', '_extractTokens', '_parse',
            '_buildFiles', '_store', '_writeFiles', '_writeHeader', '_getStrings',
            '_formatString', '_markerError', '_searchFiles', '_isExtractingApp', '_isPathUsable',
        ],
        'Cake\Command\PluginAssetsTrait' => [
            '_list', '_process', '_remove', '_createDirectory',
            '_createSymlink', '_makeRelativePath', '_copyDirectory',
            '_isSymlinkValid',
        ],
    ],
];
