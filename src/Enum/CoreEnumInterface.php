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

namespace Inane\Stdlib\Enum;

use const false;

/**
 * Core Enum Interface
 *
 * @version $Version$
 * @since   0.4.4
 *
 */
interface CoreEnumInterface {
    /**
     * Attempts to create an instance of the enum from the given name.
     *
     * @param string $name       The name of the enum case to match.
     * @param bool   $ignoreCase Whether to perform a case-insensitive match. Defaults to false.
     *
     * @return null|static Returns an instance of the enum if a match is found, or null otherwise.
     */
    public static function tryFromName(string $name, bool $ignoreCase = false): ?static;
}
