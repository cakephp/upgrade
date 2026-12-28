<?php
function access(Cake\View\View $view, Cake\Controller\Controller $controller, stdClass $other): void
{
    $view->setLayout($controller->getName());
    echo $view->getLayout();
    $other->layout = 'default';
    isset($view->layout);
    unset($view->layout);
}
