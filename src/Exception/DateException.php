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
 * Parent class of Date/Time exceptions, for issues that come to light due to user input, or free form text arguments that need to be parsed.
 *
 * @implements \Inane\Stdlib\Exception\ExceptionInterface
 * @version $Version$
 */
class DateException extends Exception {
    protected $code = 800;
}
