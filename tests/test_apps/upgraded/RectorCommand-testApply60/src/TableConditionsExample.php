<?php
declare(strict_types=1);

use Cake\Database\Expression\QueryExpression;

class TableConditionsExample extends Cake\ORM\Table
{
    public function exists(\Cake\Database\ExpressionInterface|Closure|array|string|null $conditions): bool
    {
        return parent::exists($conditions);
    }

    public function deleteAll(\Cake\Database\ExpressionInterface|Closure|array|string|null $conditions): int
    {
        return parent::deleteAll($conditions);
    }

    public function updateAll(QueryExpression|Closure|array|string $fields, \Cake\Database\ExpressionInterface|Closure|array|string|null $conditions): int
    {
        return parent::updateAll($fields, $conditions);
    }
}
