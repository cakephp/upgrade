<?php
declare(strict_types=1);

class QuarterRangeExample
{
    public function migrate(Cake\I18n\DateTime $date, Cake\View\Helper\TimeHelper $time, bool $range): void
    {
        $date->toQuarter(true);
        $date->toQuarter(false);
        $time->toQuarter($date, true);
        $date->toQuarter($range);
    }
}
