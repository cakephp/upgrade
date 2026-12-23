<?php
declare(strict_types=1);

namespace TestApp;

class CustomView extends \Cake\View\View
{
    public function start(string $name)
    {
        return parent::start($name);
    }
}
