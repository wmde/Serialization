<?php

namespace Deserializers;

use Deserializers\Exceptions\DeserializationException;
use InvalidArgumentException;

/**
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
class DispatchingDeserializer implements DispatchableDeserializer {

	/**
	 * @param DispatchableDeserializer[] $deserializers
	 */
	public function __construct(
		private array $deserializers = []
	) {
		$this->assertAreDeserializers( $deserializers );
	}

	private function assertAreDeserializers( array $deserializers ): void {
		foreach ( $deserializers as $deserializer ) {
			if ( !is_object( $deserializer ) || !( $deserializer instanceof DispatchableDeserializer ) ) {
				throw new InvalidArgumentException(
					'All $deserializers need to implement the DispatchableDeserializer interface'
				);
			}
		}
	}

	public function deserialize( mixed $serialization ): mixed {
		foreach ( $this->deserializers as $deserializer ) {
			if ( $deserializer->isDeserializerFor( $serialization ) ) {
				return $deserializer->deserialize( $serialization );
			}
		}

		throw new DeserializationException(
			'None of the deserializers can deserialize the provided serialization'
		);
	}

	public function isDeserializerFor( mixed $serialization ): bool {
		foreach ( $this->deserializers as $deserializer ) {
			if ( $deserializer->isDeserializerFor( $serialization ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @since 3.0
	 */
	public function addDeserializer( DispatchableDeserializer $serializer ): void {
		$this->deserializers[] = $serializer;
	}

}
