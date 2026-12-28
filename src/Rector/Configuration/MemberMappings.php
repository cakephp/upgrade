<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector\Configuration;

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Renaming\ValueObject\RenameProperty;
use Rector\StaticTypeMapper\ValueObject\Type\SimpleStaticType;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

final readonly class MemberMappings
{
    public function __construct(private RectorConfig $config)
    {
    }

    /**
     * @param array<string, list<string>> $definitions
     */
    public function removePropertyUnderscores(array $definitions): void
    {
        foreach ($definitions as $className => $properties) {
            foreach ($properties as $property) {
                $this->config->ruleWithConfiguration(RenamePropertyRector::class, [
                    new RenameProperty($className, $property, substr($property, 1)),
                ]);
            }
        }
    }

    /**
     * @param array<string, list<string>> $definitions
     */
    public function addStaticReturnTypes(array $definitions): void
    {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $method) {
                $this->config->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
                    new AddReturnTypeDeclaration($className, $method, new SimpleStaticType($className)),
                ]);
            }
        }
    }

    /**
     * @param array<string, list<string>> $definitions
     */
    public function removeMethodUnderscores(array $definitions): void
    {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $method) {
                $this->config->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $method, substr($method, 1)),
                ]);
            }
        }
    }

    /**
     * @param array<string, array<string, string>> $definitions
     */
    public function renameMethods(array $definitions): void
    {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $oldMethod => $newMethod) {
                $this->config->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $oldMethod, $newMethod),
                ]);
            }
        }
    }
}
