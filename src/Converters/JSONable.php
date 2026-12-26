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

namespace Inane\Stdlib\Converters;

/**
 * JSON Export Interface
 *
 * @version $Version$
 */
interface JSONable extends \JsonSerializable {
    /**
     * Return JSON representation of data
     *
     * @return string as JSON
     */
    public function toJSON(): string;
}
