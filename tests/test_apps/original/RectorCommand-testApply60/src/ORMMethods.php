<?php
declare(strict_types=1);

class ORMMethods
{
    public function test()
    {
        $table = new Cake\ORM\Table();

        $table->newEntity([], [
            'associated' => [
                'Articles' => [
                    'accessibleFields' => ['title', 'body']
                ]
            ],
        ]);
    }

    public function patch(Cake\Datasource\EntityInterface $entity, Cake\ORM\Table $table): void
    {
        $entity->setAccess('title', true);
        $entity->getAccessible();
        $entity->isAccessible('title');

        $table->patchEntity($entity, ['accessibleFields' => 'data'], [
            'accessibleFields' => ['title' => true],
        ]);
        $table->newEntity(data: [], options: ['accessibleFields' => ['body' => true]]);
        $other = ['accessibleFields' => 'accessibleFields'];
    }

    public function marshal(Cake\ORM\Marshaller $marshaller): void
    {
        $marshaller->many([], ['accessibleFields' => ['title' => true]]);
    }
}
