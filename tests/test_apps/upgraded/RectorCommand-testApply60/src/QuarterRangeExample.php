<?php
declare(strict_types=1);

class QuarterRangeExample
{
    public function migrate(Cake\I18n\DateTime $date, Cake\View\Helper\TimeHelper $time, bool $range): void
    {
        $date->toQuarterRange();
        $date->toQuarter();
        $time->toQuarterRange($date);
        $date->toQuarter($range);
    }
}
