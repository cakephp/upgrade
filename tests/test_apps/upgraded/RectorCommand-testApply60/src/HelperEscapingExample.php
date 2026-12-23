<?php
declare(strict_types=1);

class HelperEscapingExample
{
    public function migrate(Cake\View\Helper\HtmlHelper $html, Cake\View\Helper\FormHelper $form): void
    {
        $html->link(content: 'Home', url: '/', options: ['escape' => false]);
        $form->postLink(content: 'Save', url: '/save');
        $html->link('Home', '/', ['escape' => false, 'escapeTitle' => true]);
        $html->link('Home', '/', ['escape' => false]);
    }
}
