<?php
declare(strict_types=1);

class TextInsertExample
{
    public function migrate(string $template, array $data): void
    {
        Cake\Utility\Text::insert($template, $data);
        Cake\Utility\Text::insert($template, $data, ['before' => '%']);
    }
}
