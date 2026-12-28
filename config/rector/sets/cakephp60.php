<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\AddInheritedConstantTypeRector;
use Cake\Upgrade\Rector\Cake6\BinaryColumnToVarbinaryRector;
use Cake\Upgrade\Rector\Cake6\EventManagerOnRector;
use Cake\Upgrade\Rector\Cake6\RenameAccessibleFieldsRector;
use Cake\Upgrade\Rector\Cake6\ReplaceCommandArgsIoWithPropertiesRector;
use Cake\Upgrade\Rector\Cake6\RestoreTextInsertDelimitersRector;
use Cake\Upgrade\Rector\Cake6\RouteBuilderToCallbackFirstRector;
use Cake\Upgrade\Rector\Cake6\RouteTargetRector;
use Cake\Upgrade\Rector\Cake6\TranslationToGetOrCreateTranslationRector;
use Cake\Upgrade\Rector\Cake6\UseQuarterRangeRector;
use Cake\Upgrade\Rector\Cake6\ValidationTimingToWhenRector;
use Cake\Upgrade\Rector\Cake6\ViewTableCellsRector;
use PHPStan\Type\ObjectType;
use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

# @see https://book.cakephp.org/6/en/appendices/6-0-migration-guide.html
return static function (RectorConfig $rectorConfig): void {
    // Registration order matters for rules that transform the same nodes.
    $rectorConfig->import(__DIR__ . '/cakephp60/database.php');

    // EventManager::on() signature change
    $rectorConfig->rule(EventManagerOnRector::class);

    $rectorConfig->rule(ReplaceCommandArgsIoWithPropertiesRector::class);

    $rectorConfig->rule(RouteTargetRector::class);

    // RouteBuilder argument reordering
    $rectorConfig->rule(RouteBuilderToCallbackFirstRector::class);

    // TranslateTrait::translation() became a pure getter, use getOrCreateTranslation() for create-on-access
    // @see https://github.com/cakephp/cakephp/pull/19251
    $rectorConfig->rule(TranslationToGetOrCreateTranslationRector::class);

    // @see https://github.com/cakephp/cakephp/pull/19912
    $rectorConfig->rule(ValidationTimingToWhenRector::class);

    $rectorConfig->import(__DIR__ . '/cakephp60/orm.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/container.php');

    $rectorConfig->rule(AddInheritedConstantTypeRector::class);

    $rectorConfig->import(__DIR__ . '/cakephp60/controller.php');

    $rectorConfig->rule(RenameAccessibleFieldsRector::class);

    $rectorConfig->rule(UseQuarterRangeRector::class);

    $rectorConfig->import(__DIR__ . '/cakephp60/class-renames.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/http.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/collection.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/members.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/console.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/void-methods.php');
    $rectorConfig->import(__DIR__ . '/cakephp60/view.php');

    // Binary column type changes for TYPE_VARBINARY support
    // 'binary' with 'fixed' => true becomes 'binary' (remove fixed)
    // 'binary' without 'fixed' becomes 'varbinary'
    // @see https://github.com/cakephp/cakephp/pull/19258
    $rectorConfig->rule(BinaryColumnToVarbinaryRector::class);

    $rectorConfig->rule(RestoreTextInsertDelimitersRector::class);

    $rectorConfig->import(__DIR__ . '/cakephp60/signatures.php');

    $rectorConfig->rule(ViewTableCellsRector::class);

    // ResultSetFactory::getDtoHydrator() return type
    $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
        new AddReturnTypeDeclaration(
            'Cake\ORM\ResultSetFactory',
            'getDtoHydrator',
            new ObjectType('Closure'),
        ),
    ]);
};
