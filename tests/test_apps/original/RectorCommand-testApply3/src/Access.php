<?php
function access(Cake\View\View $view, Cake\Controller\Controller $controller, stdClass $other): void
{
    $view->layout = $controller->name;
    echo $view->layout;
    $other->layout = 'default';
    isset($view->layout);
    unset($view->layout);
}
