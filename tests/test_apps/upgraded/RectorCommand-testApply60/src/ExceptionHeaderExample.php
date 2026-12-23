<?php
declare(strict_types=1);

class ExceptionHeaderExample
{
    public function migrate(Cake\Http\Exception\HttpException $error): void
    {
        $error->setHeader('X-Test', '');
        $error->setHeader('X-Test', '');
        $error->setHeader('X-Test', 'yes');
    }
}
