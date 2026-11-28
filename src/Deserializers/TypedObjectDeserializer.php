<?php

namespace Deserializers;

use Deserializers\Exceptions\InvalidAttributeException;
use Deserializers\Exceptions\MissingAttributeException;
use Deserializers\Exceptions\MissingTypeException;
use Deserializers\Exceptions\UnsupportedTypeException;

/**
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
abstract class TypedObjectDeserializer implements DispatchableDeserializer {

	public function __construct(
		private string $objectType,
		private string $typeKey = 'objectType'
	) {
	}

	protected function assertCanDeserialize( mixed $serialization ): void {
		if ( !$this->hasObjectType( $serialization ) ) {
			throw new MissingTypeException();
		}

		if ( !$this->hasCorrectObjectType( $serialization ) ) {
			throw new UnsupportedTypeException( $serialization[$this->typeKey] );
		}
	}

	public function isDeserializerFor( mixed $serialization ): bool {
		return $this->hasObjectType( $serialization ) && $this->hasCorrectObjectType( $serialization );
	}

	private function hasCorrectObjectType( array $serialization ): bool {
		return $serialization[$this->typeKey] === $this->objectType;
	}

	private function hasObjectType( mixed $serialization ): bool {
		return is_array( $serialization )
			&& array_key_exists( $this->typeKey, $serialization );
	}

	/**
	 * @deprecated since 4.0, just do your own "if ( array_key_exists( … ) )" or
	 *  "if ( isset( … ) )" instead
	 */
	protected function requireAttribute( array $array, string $attributeName ): void {
		if ( !array_key_exists( $attributeName, $array ) ) {
			throw new MissingAttributeException(
				$attributeName
			);
		}
	}

	/**
	 * @deprecated since 4.0, just do your own "if ( is_array( … ) )" instead
	 */
	protected function assertAttributeIsArray( array $array, string $attributeName ): void {
		$this->assertAttributeInternalType( $array, $attributeName, 'array' );
	}

	/**
	 * @deprecated since 4.0, just do your own "if ( is_string( … ) )" and such instead
	 */
	protected function assertAttributeInternalType(
		array $array,
		string $attributeName,
		string $internalType
	): void {
		if ( gettype( $array[$attributeName] ) !== $internalType ) {
			throw new InvalidAttributeException(
				$attributeName,
				$array[$attributeName],
				"The internal type of attribute '$attributeName'  needs to be '$internalType'"
			);
		}
	}

}
