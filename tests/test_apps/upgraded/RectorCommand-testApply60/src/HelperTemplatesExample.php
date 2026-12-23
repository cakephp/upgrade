<?php
declare(strict_types=1);

class HelperTemplatesExample
{
    public function migrate(Cake\View\Helper\FormHelper $form, Cake\View\Helper\BreadcrumbsHelper $crumbs): void
    {
        $form->setTemplates(['multicheckboxLabel' => '{{text}}']);
        $crumbs->setTemplates(['item' => '<a title="x">{{content}}</a>']);
        $crumbs->setTemplates(['other' => '{{title}}']);
    }
}
