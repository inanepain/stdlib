<?php

/**
 * Inane: Stdlib
 *
 * Common classes that cover a wide range of cases that are used throughout the inanepain libraries.
 *
 * $Id$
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
 *
 * _version_ $version
 */

declare(strict_types=1);

namespace Inane\Stdlib;

use Inane\Stdlib\Enum\CoreEnumInterface;
use Inane\Stdlib\Enum\CoreEnumTrait;

use const null;
use const PHP_OS_FAMILY;
use const true;

/**
 * Enum: Operating Systems
 *
 * @version 0.1.0
 */
enum Os: string implements CoreEnumInterface {
	/** BSD family systems. */
	case BSD = 'bsd';
	/** Apple macOS. */
	case Darwin = 'darwin';
	/** Linux distributions. */
	case Linux = 'linux';
	/** Solaris family systems. */
	case Solaris = 'solaris';
	/** Microsoft Windows. */
	case Windows = 'windows';
	/** Unrecognised operating system. */
	case Unknown = 'unknown';

    use CoreEnumTrait;

	/**
	 * Try to identify current Operating System
	 *
	 * @param null|string $phpOsFamily contents of `PHP_OS_FAMILY` constant
	 *
	 * @return static operating system
	 *
	 * @throws \Throwable never thrown in practice; lookup failures fall back to `Unknown`
	 */
	public static function Identify(?string $phpOsFamily = null): self {
		return self::tryFromName($phpOsFamily ?? PHP_OS_FAMILY, true) ?? static::Unknown;
	}
}
