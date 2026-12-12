<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Upgrade\SelfUpdate;

/**
 * A published release of the upgrade tool that ships a phar.
 */
final class Release
{
    /**
     * @param string $version Normalized version, e.g. `6.1.0`.
     * @param string $tag The git tag of the release.
     * @param string $pharUrl Download URL of the phar.
     * @param string|null $checksumUrl Download URL of the SHA-256 checksum file.
     */
    public function __construct(
        public readonly string $version,
        public readonly string $tag,
        public readonly string $pharUrl,
        public readonly ?string $checksumUrl,
    ) {
    }
}
