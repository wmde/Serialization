<?php

namespace Serializers;

use InvalidArgumentException;
use Serializers\Exceptions\UnsupportedObjectException;

/**
 * @since 1.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
class DispatchingSerializer implements DispatchableSerializer {

	/**
	 * @param DispatchableSerializer[] $serializers
	 */
	public function __construct( private array $serializers = [] ) {
		$this->assertAreSerializers( $serializers );
	}

	private function assertAreSerializers( array $serializers ): void {
		foreach ( $serializers as $serializer ) {
			if ( !( $serializer instanceof DispatchableSerializer ) ) {
				throw new InvalidArgumentException(
					'Got an object that is not an instance of DispatchableSerializer'
				);
			}
		}
	}

	public function serialize( mixed $object ): mixed {
		foreach ( $this->serializers as $serializer ) {
			if ( $serializer->isSerializerFor( $object ) ) {
				return $serializer->serialize( $object );
			}
		}

		throw new UnsupportedObjectException( $object );
	}

	public function isSerializerFor( mixed $object ): bool {
		foreach ( $this->serializers as $serializer ) {
			if ( $serializer->isSerializerFor( $object ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @since 3.0
	 */
	public function addSerializer( DispatchableSerializer $serializer ): void {
		$this->serializers[] = $serializer;
	}

}
