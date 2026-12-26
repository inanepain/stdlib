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

namespace Inane\Stdlib\Exception;

/**
 * Exception thrown if an argument is not of the expected type.
 *
 * @implements \Inane\Stdlib\Exception\ExceptionInterface
 * @version $Version$
 */
class InvalidArgumentException extends LogicException {
    // base code for invalid argument exceptions
    protected $code = 355;
}
