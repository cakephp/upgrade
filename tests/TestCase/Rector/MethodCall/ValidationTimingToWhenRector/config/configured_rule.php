<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\ValidationTimingToWhenRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ValidationTimingToWhenRector::class);
};
