<?php

/**
 * Inane: Stdlib
 *
 * Common classes that cover a wide range of cases that are used throughout the inanepain libraries.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
 *
 * @author Philip Michael Raab<philip@cathedral.co.za>
 * @package inanepain\stdlib
 * @category stdlib
 *
 * @license UNLICENSE
 * @license https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Inane\Stdlib\Parser;

use function array_slice;
use function explode;
use function implode;
use function strtolower;

use const true;

/**
 * Class Id Trait
 *
 * @version $Version$
 */
trait ClassIdTrait {
    /**
     * Build a class id based on the class name.
     *
     * Some customisation is available.
     *
     * @param int $size number of parts used, from the right. 0 means all parts.
     * @param string $separator used when combining parts.
     * @param bool $lower convert to lowercase.
     * @param null|string $className fully qualified class name, uses current class if null.
     *
     * @return string class id
     */
    public static function classId(int $size = 0, string $separator = '/', bool $lower = true, ?string $className = null): string {
        $ids = explode('\\', $className ?? static::class);
        $cIds =  array_slice($ids, $size * -1);
        $id = implode($separator, $cIds);

        return $lower ? strtolower($id) : $id;
    }
}
