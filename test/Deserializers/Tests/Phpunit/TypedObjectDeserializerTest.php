<?php

namespace Deserializers\Tests\Phpunit\Deserializers;

use Deserializers\TypedObjectDeserializer;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Deserializers\TypedObjectDeserializer
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
class TypedObjectDeserializerTest extends TestCase {

	private const string DEFAULT_TYPE_KEY = 'objectType';
	private const string DUMMY_TYPE_VALUE = 'someType';

	public function testGivenDefaultObjectKey_isDeserializerForReturnsTrue(): void {
		$serialization = $this->newStubSerializationWithTypeKey( self::DEFAULT_TYPE_KEY );
		$this->assertTrue( $this->newMockDeserializer()->isDeserializerFor( $serialization ) );
	}

	private function newMockDeserializer( string $typeKey = self::DEFAULT_TYPE_KEY ): TypedObjectDeserializer {
		return $this->getMockForAbstractClass(
			TypedObjectDeserializer::class,
			[
				self::DUMMY_TYPE_VALUE,
				$typeKey
			]
		);
	}

	private function newStubSerializationWithTypeKey( string $typeKey ): array {
		return [ $typeKey => self::DUMMY_TYPE_VALUE ];
	}

	public function testGivenUnknownObjectKey_isDeserializerForReturnsFalse(): void {
		$serialization = $this->newStubSerializationWithTypeKey( 'someNonsenseTypeKey' );
		$this->assertFalse( $this->newMockDeserializer()->isDeserializerFor( $serialization ) );
	}

	public function testGivenSpecifiedObjectKey_isDeserializerForReturnsTrue(): void {
		$specifiedTypeKey = 'myAwesomeTypeKey';

		$serialization = $this->newStubSerializationWithTypeKey( $specifiedTypeKey );
		$deserializer = $this->newMockDeserializer( $specifiedTypeKey );
		$this->assertTrue( $deserializer->isDeserializerFor( $serialization ) );
	}

}
