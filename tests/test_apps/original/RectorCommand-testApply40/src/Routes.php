<?php
declare(strict_types=1);

use Cake\Routing\Router;

Router::pushRequest($request);
Router::setRequestInfo($request);
Router::setRequestContext($request);
OtherRouter::pushRequest($request);
