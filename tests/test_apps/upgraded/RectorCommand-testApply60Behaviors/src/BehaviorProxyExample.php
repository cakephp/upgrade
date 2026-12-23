<?php
declare(strict_types=1);

class BehaviorProxyExample
{
    public function migrate(Cake\ORM\Table $table, array $options): void
    {
        $table->addBehavior('Sluggable', ['implementedMethods' => true]);
        $table->addBehavior('Audit', ['enabled' => true, 'implementedMethods' => true]);
        $table->addBehavior('Tags', ['implementedMethods' => ['tag']]);
        $table->addBehavior('Custom', $options);
    }
}
