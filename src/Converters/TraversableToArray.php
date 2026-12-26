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
 * @author   Philip Michael Raab<philip@cathedral.co.za>
 * @package  inanepain\stdlib
 * @category stdlib
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Inane\Stdlib\Converters;

use Iterator;
use Traversable;

use function is_object;
use function method_exists;

use const true;

/**
 * Traversable To Array Trait
 *
 * @version $Version$
 */
trait TraversableToArray {
    /**
     * Recursively converts a Traversable object to an array.
     *
     * Iterates through the given Traversable, converting all nested Traversable instances
     * to arrays as well. Optionally preserves keys if $use_keys is true.
     *
     * @param Traversable $iterator The traversable object to convert.
     * @param bool        $use_keys Whether to preserve keys in the resulting array.
     *
     * @return array The resulting array representation of the traversable.
     */
    protected static function iteratorToArrayDeep(Traversable $iterator, bool $use_keys = true): array {
        $array = [];
        foreach($iterator as $key => $value) {
            if (is_object($value) && method_exists($value, 'toArray')) $value = $value->toArray();
            if ($value instanceof Iterator) $value = static::iteratorToArrayDeep($value, $use_keys);

            if ($use_keys) $array[$key] = $value;
            else $array[] = $value;
        }

        return $array;
    }
}
