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
                    'patchableFields' => ['title', 'body']
                ]
            ],
        ]);
    }

    public function patch(Cake\Datasource\EntityInterface $entity, Cake\ORM\Table $table): void
    {
        $entity->setPatchable('title', true);
        $entity->getPatchable();
        $entity->isPatchable('title');

        $table->patchEntity($entity, ['accessibleFields' => 'data'], [
            'patchableFields' => ['title' => true],
        ]);
        $table->newEntity(data: [], options: ['patchableFields' => ['body' => true]]);
        $other = ['accessibleFields' => 'accessibleFields'];
    }

    public function marshal(Cake\ORM\Marshaller $marshaller): void
    {
        $marshaller->many([], ['patchableFields' => ['title' => true]]);
    }
}
