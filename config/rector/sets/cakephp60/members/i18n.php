<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\I18n\MessagesFileLoader' => ['_name', '_plugin', '_locale', '_extension'],
        'Cake\I18n\ChainMessagesLoader' => ['_loaders'],
        'Cake\I18n\Date' => ['_toStringFormat', '_jsonEncodeFormat'],
        'Cake\I18n\DateTime' => ['_toStringFormat', '_jsonEncodeFormat'],
        'Cake\I18n\Time' => ['_toStringFormat', '_jsonEncodeFormat'],
        'Cake\I18n\I18n' => ['_collection', '_defaultLocale'],
        'Cake\I18n\Number' => ['_formatters', '_defaultCurrency', '_defaultCurrencyFormat'],
        'Cake\I18n\PluralRules' => ['_rulesMap'],
        'Cake\I18n\TranslatorRegistry' => ['_loaders', '_defaultFormatter', '_useFallback', '_cacher'],
        'Cake\I18n\PluralsRules' => ['_rulesMap'],
    ],
    'methods' => [
        'Cake\I18n\DateFormatTrait' => ['_formatObject'],
        'Cake\I18n\Number' => ['_setAttributes'],
        'Cake\I18n\RelativeTimeFormatter' => ['_options', '_diffData'],
        'Cake\I18n\TranslatorRegistry' => ['_getTranslator'],
        'Cake\I18n\Parser\MoFileParser' => ['_readLong'],
        'Cake\I18n\Parser\PoFileParser' => ['_addMessage'],
    ],
    'renames' => [
        'Cake\I18n\DateFormatTrait' => [
            '_parseDateTime' => 'processDateTime',
        ],
    ],
];
