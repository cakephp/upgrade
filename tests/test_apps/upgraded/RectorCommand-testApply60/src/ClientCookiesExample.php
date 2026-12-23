<?php
declare(strict_types=1);

class ClientCookiesExample
{
    public function migrate(Cake\Http\Client\Response $response, stdClass $other): void
    {
        $response->getCookies();
        $other->cookies();
    }
}
