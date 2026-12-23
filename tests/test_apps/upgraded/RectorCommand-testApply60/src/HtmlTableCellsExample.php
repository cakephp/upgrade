<?php
declare(strict_types=1);

class HtmlTableCellsExample
{
    public function migrate(Cake\View\Helper\HtmlHelper $html, array $rows): void
    {
        $html->tableCells($rows, [], [], useCount: true, continueOddEven: false);
        $html->tableCells($rows, [], ['class' => 'even']);
        $html->tableCells($rows, [], [], true);
    }
}
