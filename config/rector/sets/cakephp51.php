<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake5\RenameTranslationCacheRector;
use Cake\Upgrade\Rector\Cake5\StaticConnectionHelperRector;
use Rector\Config\RectorConfig;

# @see https://book.cakephp.org/5/en/appendices/5-1-migration-guide.html
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(RenameTranslationCacheRector::class);
    $rectorConfig->rule(StaticConnectionHelperRector::class);
};
