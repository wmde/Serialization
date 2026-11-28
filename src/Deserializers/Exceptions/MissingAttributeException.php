<?php

namespace Deserializers\Exceptions;

use Throwable;

/**
 * A deserialization exception that is thrown when an expected array key is not present.
 *
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 * @author Thiemo Kreuz
 */
class MissingAttributeException extends DeserializationException {

	public function __construct(
		private string $attributeName,
		string $message = '',
		?Throwable $previous = null
	) {
		if ( $message === '' ) {
			$message = 'Attribute "' . $attributeName . '" is missing';
		}

		parent::__construct( $message, $previous );
	}

	public function getAttributeName(): string {
		return $this->attributeName;
	}
}
