<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Collection\Iterator\BufferedIterator' => [
            '_buffer', '_index', '_current', '_key', '_started', '_finished',
        ],
        'Cake\Collection\Iterator\ExtractIterator' => ['_extractor'],
        'Cake\Collection\Iterator\FilterIterator' => ['_callback'],
        'Cake\Collection\Iterator\InsertIterator' => ['_values', '_validValues', '_path', '_target'],
        'Cake\Collection\Iterator\MapReduce' => [
            '_intermediate', '_result', '_executed', '_data', '_mapper', '_reducer', '_counter',
        ],
        'Cake\Collection\Iterator\NestIterator' => ['_nestKey'],
        'Cake\Collection\Iterator\ReplaceIterator' => ['_callback', '_innerIterator'],
        'Cake\Collection\Iterator\StoppableIterator' => ['_condition', '_innerIterator'],
        'Cake\Collection\Iterator\TreeIterator' => ['_mode'],
        'Cake\Collection\Iterator\TreePrinter' => ['_key', '_value', '_current', '_spacer'],
        'Cake\Collection\Iterator\UnfoldIterator' => ['_unfolder', '_innerIterator'],
        'Cake\Collection\Iterator\ZipIterator' => ['_callback', '_iterators'],
    ],
    'methods' => [
        'Cake\Collection\ExtractTrait' => [
            '_propertyExtractor', '_simpleExtract', '_createMatcherFilter',
        ],
        'Cake\Collection\Iterator\MapReduce' => ['_execute'],
        'Cake\Collection\Iterator\TreePrinter' => ['_fetchCurrent'],
    ],
    'renames' => [
        'Cake\Collection\ExtractTrait' => [
            '_extract' => 'extractColumn',
        ],
    ],
];
