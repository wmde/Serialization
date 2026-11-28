<?php

namespace Serializers\Exceptions;

use Throwable;

/**
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
class UnsupportedObjectException extends SerializationException {

	public function __construct(
		private mixed $unsupportedObject,
		string $message = '',
		?Throwable $previous = null
	) {
		parent::__construct( $message, $previous );
	}

	public function getUnsupportedObject(): mixed {
		return $this->unsupportedObject;
	}

}
