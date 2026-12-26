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
 * PHP version 8.5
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
 * Exception thrown when performing an invalid operation on an empty container, such as removing an element.
 *
 * @implements \Inane\Stdlib\Exception\ExceptionInterface
 * @version $Version$
 */
class UnderflowException extends RuntimeException {
}
