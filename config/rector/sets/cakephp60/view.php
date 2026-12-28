<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\BreadcrumbsHelperTitleToContentRector;
use Cake\Upgrade\Rector\Cake6\RemoveLegacyEscapeTitleRector;
use Cake\Upgrade\Rector\Cake6\RenameHelperTemplatesRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(RemoveLegacyEscapeTitleRector::class);

    // BreadcrumbsHelper 'title' key/parameter renamed to 'content'
    // @see https://github.com/cakephp/cakephp/pull/18334
    $rectorConfig->rule(BreadcrumbsHelperTitleToContentRector::class);

    $rectorConfig->rule(RenameHelperTemplatesRector::class);
};
