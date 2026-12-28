<?php
declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    // Move enums to Enum namespace without suffix
    // @see https://github.com/cakephp/cakephp/pull/19330
    // @see https://github.com/cakephp/cakephp/pull/19348
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Cake\Database\DriverFeatureEnum' => 'Cake\Database\Enum\DriverFeature',
        'Cake\Http\Cookie\SameSiteEnum' => 'Cake\Http\Cookie\Enum\SameSite',
        // Console helpers moved namespace in 5.4, the Cake\Command\Helper namespace is gone in 6.0
        'Cake\Command\Helper\BannerHelper' => 'Cake\Console\Helper\BannerHelper',
        'Cake\Command\Helper\ProgressHelper' => 'Cake\Console\Helper\ProgressHelper',
        'Cake\Command\Helper\TableHelper' => 'Cake\Console\Helper\TableHelper',
        'Cake\Command\Helper\TreeHelper' => 'Cake\Console\Helper\TreeHelper',
    ]);

    // Related method rename for SameSite enum
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Http\Cookie\Cookie', 'resolveSameSiteEnum', 'resolveSameSite'),
    ]);
};
