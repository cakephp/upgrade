<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Category extends Entity
{
    protected array $patchable = [];

    public function setPatchable(array|string $field, bool $set): static {
        return $this;
    }

    public function getPatchable(): array {
        return [];
    }

    public function isPatchable(string $field): bool {
        return true;
    }

    public function hasDynamicField(string $field): bool {
        return array_key_exists($field, $this->dynamicFields);
    }

    public function setSource(string $name): static {
        return parent::setSource($name);
    }
}
