<?php
declare(strict_types=1);

class AssociationSourceExample
{
    public function migrate(Cake\ORM\Table $table, Cake\ORM\AssociationCollection $associations, array $options): void
    {
        new Cake\ORM\Association\HasMany('Posts', $table, ['foreignKey' => 'id']);
        $associations->load('HasMany', 'Posts', $table);
        new Cake\ORM\Association\HasMany('Posts', $options);
    }
}
