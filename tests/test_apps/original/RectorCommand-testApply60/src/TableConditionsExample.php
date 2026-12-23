<?php
declare(strict_types=1);

use Cake\Database\Expression\QueryExpression;

class TableConditionsExample extends Cake\ORM\Table
{
    public function exists(QueryExpression|Closure|array|string|null $conditions): bool
    {
        return parent::exists($conditions);
    }

    public function deleteAll(QueryExpression|Closure|array|string|null $conditions): int
    {
        return parent::deleteAll($conditions);
    }

    public function updateAll(QueryExpression|Closure|array|string $fields, QueryExpression|Closure|array|string|null $conditions): int
    {
        return parent::updateAll($fields, $conditions);
    }
}
