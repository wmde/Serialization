<?php

namespace Deserializers\Exceptions;

use Throwable;

/**
 * A deserialization exception that is thrown when an expected array key is present, but it's value
 * is not in the expected format.
 *
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 * @author Thiemo Kreuz
 */
class InvalidAttributeException extends DeserializationException {

	public function __construct(
		private string $attributeName,
		private mixed $attributeValue,
		string $message = '',
		?Throwable $previous = null
	) {
		if ( $message === '' ) {
			$message = 'Attribute "' . $attributeName . '"';

			if ( is_scalar( $attributeValue ) ) {
				$message .= ' with value "' . $attributeValue . '"';
			}

			$message .= ' is invalid';
		}

		parent::__construct( $message, $previous );
	}

	public function getAttributeName(): string {
		return $this->attributeName;
	}

	public function getAttributeValue(): string {
		return (string)$this->attributeValue;
	}
}
