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
 * Exception thrown to indicate range errors during program execution. Normally this means there was an arithmetic error other than under/overflow. This is the runtime version of DomainException.
 *
 * @implements \Inane\Stdlib\Exception\ExceptionInterface
 * @version $Version$
 */
class RangeException extends RuntimeException {
}
