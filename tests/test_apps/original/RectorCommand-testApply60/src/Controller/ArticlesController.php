<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Psr\Http\Message\UriInterface;

class ArticlesController extends Controller
{
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
    }

    public function beforeRender(EventInterface $event)
    {
        parent::beforeRender($event);
    }

    public function afterFilter(EventInterface $event)
    {
    }

    public function beforeRedirect(EventInterface $event, UriInterface|array|string $url, Response $response)
    {
    }
}
