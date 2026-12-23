<?php
declare(strict_types=1);

class BehaviorProxyExample
{
    public function migrate(Cake\ORM\Table $table, array $options): void
    {
        $table->addBehavior('Sluggable');
        $table->addBehavior('Audit', ['enabled' => true]);
        $table->addBehavior('Tags', ['implementedMethods' => ['tag']]);
        $table->addBehavior('Custom', $options);
    }
}
