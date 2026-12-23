<?php
declare(strict_types=1);

class HelperTemplatesExample
{
    public function migrate(Cake\View\Helper\FormHelper $form, Cake\View\Helper\BreadcrumbsHelper $crumbs): void
    {
        $form->setTemplates(['multicheckboxTitle' => '{{text}}']);
        $crumbs->setTemplates(['item' => '<a title="x">{{title}}</a>']);
        $crumbs->setTemplates(['other' => '{{title}}']);
    }
}
