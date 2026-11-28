<?php

namespace Deserializers\Exceptions;

use Throwable;

/**
 * Indicates the objectType specified in the serialization is not supported by a deserializer.
 *
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 * @author Thiemo Kreuz
 */
class UnsupportedTypeException extends DeserializationException {

	public function __construct(
		private mixed $type,
		string $message = '',
		?Throwable $previous = null
	) {
		if ( $message === '' && is_scalar( $type ) ) {
			$message = 'Type "' . $type . '" is unsupported';
		}

		parent::__construct( $message, $previous );
	}

	public function getUnsupportedType(): mixed {
		return $this->type;
	}
}
