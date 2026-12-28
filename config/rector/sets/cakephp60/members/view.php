<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\View\Cell' => ['_validCellOptions', '_cache'],
        'Cake\View\Helper' => ['_View', '_defaultConfig'],
        'Cake\View\HelperRegistry' => ['_View'],
        'Cake\View\StringTemplate' => ['_compactAttributes', '_configStack', '_compiled', '_defaultConfig'],
        'Cake\View\StringTemplateTrait' => ['_templater'],
        // Can't rename _helpers as it conflicts with View::$helpers (config array)
        'Cake\View\View' => [
            '_ext', '_passedVars', '_paths', '_pathsForPlugin',
            '_parents', '_current', '_currentType', '_stack', '_viewBlockClass',
            '_defaultConfig',
        ],
        'Cake\View\JsonView' => ['_defaultConfig'],
        'Cake\View\SerializedView' => ['_defaultConfig'],
        'Cake\View\XmlView' => ['_defaultConfig'],
        'Cake\View\ViewBlock' => ['_blocks', '_active', '_discardActiveBufferOnEnd'],
        'Cake\View\ViewBuilder' => [
            '_templatePath', '_template', '_plugin', '_theme', '_layout',
            '_autoLayout', '_layoutPath', '_name', '_className', '_options',
            '_configMergeStrategy', '_helpers', '_vars',
        ],
        'Cake\View\ViewVarsTrait' => ['_viewBuilder'],

        'Cake\View\Form\ArrayContext' => ['_context'],
        'Cake\View\Form\EntityContext' => [
            '_context', '_rootName', '_isCollection', '_tables', '_validator',
        ],
        'Cake\View\Form\FormContext' => ['_form', '_validator'],

        'Cake\View\Helper\FormHelper' => [
            '_defaultWidgets', '_locator', '_context', '_contextFactory', '_defaultConfig',
            '_lastAction', '_valueSources', '_groupedInputTypes',
        ],
        'Cake\View\Helper\BreadcrumbsHelper' => ['_defaultConfig'],
        'Cake\View\Helper\HtmlHelper' => ['_includedAssets', '_scriptBlockOptions', '_defaultConfig'],
        'Cake\View\Helper\IdGeneratorTrait' => ['_idPrefix', '_idSuffixes'],
        'Cake\View\Helper\PaginatorHelper' => ['_defaultConfig'],
        'Cake\View\Helper\TextHelper' => ['_placeholders'],
        'Cake\View\Helper\TimeHelper' => ['_defaultConfig'],
        'Cake\View\Helper\UrlHelper' => ['_assetUrlClassName', '_defaultConfig'],

        'Cake\View\Widget\BasicWidget' => ['_templates'],
        'Cake\View\Widget\ButtonWidget' => ['_templates'],
        'Cake\View\Widget\DateTimeWidget' => ['_templates'],
        'Cake\View\Widget\LabelWidget' => ['_templates', '_labelTemplate'],
        'Cake\View\Widget\MultiCheckboxWidget' => ['_label'],
        'Cake\View\Widget\NestingLabelWidget' => ['_labelTemplate'],
        'Cake\View\Widget\RadioWidget' => ['_label'],
        'Cake\View\Widget\WidgetLocator' => ['_widgets', '_templates', '_view'],
        'Cake\View\Widget\YearWidget' => ['_select'],
    ],
    'methods' => [
        'Cake\View\View' => [
            '_evaluate', '_getTemplateFileName', '_inflectTemplateFileName',
            '_checkFilePath', '_getLayoutFileName', '_getElementFileName', '_getSubPaths',
            '_paths', '_elementCache', '_renderElement',
        ],
        'Cake\View\Cell' => ['_cacheConfig'],
        'Cake\View\CellTrait' => ['_createCell'],
        'Cake\View\ViewBuilder' => ['_checkViewVars'],
        'Cake\View\JsonView' => ['_dataToSerialize'],
        'Cake\View\SerializedView' => ['_serialize'],
        'Cake\View\StringTemplate' => ['_compileTemplates', '_formatAttribute'],

        // Helpers
        'Cake\View\Helper' => ['_confirm'],
        'Cake\View\Helper\FormHelper' => [
            '_formUrl', '_lastAction', '_csrfField', '_getFormProtectorSessionId',
            '_groupTemplate', '_inputContainerTemplate', '_getInput', '_parseOptions',
            '_inputType', '_optionsOptions', '_magicOptions', '_getLabel', '_fieldName',
            '_extractOption', '_inputLabel', '_initInputField', '_isDisabled', '_getContext',
        ],
        'Cake\View\Helper\HtmlHelper' => ['_renderCells', '_nestedListItem'],
        'Cake\View\Helper\PaginatorHelper' => [
            '_toggledLink', '_removeAlias', '_getNumbersStartAndEnd', '_formatNumber',
            '_modulusNumbers', '_firstNumber', '_lastNumber',
        ],
        'Cake\View\Helper\TextHelper' => [
            '_insertPlaceHolder', '_linkUrls', '_prepareLinkLabel', '_linkEmails',
        ],
        'Cake\View\Helper\TimeHelper' => ['_getTimezone'],
        'Cake\View\Helper\IdGeneratorTrait' => ['_clearIds', '_id', '_idSuffix', '_domId'],

        // Form Context
        'Cake\View\Form\EntityContext' => [
            '_prepare', '_schemaDefault', '_extractMultiple',
            '_getProp', '_getValidator', '_getTable',
        ],
        'Cake\View\Form\FormContext' => ['_schemaDefault'],

        // Widgets
        'Cake\View\Widget\SelectBoxWidget' => [
            '_renderContent', '_emptyValue', '_renderOptgroup',
            '_renderOptions', '_isSelected', '_isDisabled',
        ],
        'Cake\View\Widget\MultiCheckboxWidget' => ['_renderInputs', '_renderInput', '_isSelected', '_isDisabled'],
        'Cake\View\Widget\RadioWidget' => ['_renderInput', '_renderLabel', '_isDisabled'],
        'Cake\View\Widget\CheckboxWidget' => ['_isChecked'],
        'Cake\View\Widget\WidgetLocator' => ['_resolveWidget'],
    ],
    'renames' => [
        'Cake\View\View' => [
            '_render' => 'renderFile',
        ],
        'Cake\View\Helper\PaginatorHelper' => [
            '_numbers' => 'buildNumbers',
        ],
    ],
];
