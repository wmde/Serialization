<?php

namespace Serializers\Tests\Phpunit\Exceptions;

use Exception;
use PHPUnit\Framework\TestCase;
use Serializers\Exceptions\UnsupportedObjectException;
use TypeError;

/**
 * @covers \Serializers\Exceptions\UnsupportedObjectException
 *
 * @group Serialization
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
class UnsupportedObjectExceptionTest extends TestCase {

	public function testConstructorWithOnlyRequiredArguments(): void {
		$object = [ 'the' => 'game' ];

		$exception = new UnsupportedObjectException( $object );

		$this->assertRequiredFieldsAreSet( $exception, $object );
	}

	public function testConstructorWithAllArguments(): void {
		$object = [ 'the' => 'game' ];
		$message = 'NyanData all the way across the sky!';
		$previous = new Exception( 'Onoez!' );

		$exception = new UnsupportedObjectException( $object, $message, $previous );

		$this->assertRequiredFieldsAreSet( $exception, $object );
		$this->assertEquals( $message, $exception->getMessage() );
		$this->assertEquals( $previous, $exception->getPrevious() );
	}

	public function testConstructorWithPreviousTypeError(): void {
		$object = [ 'the' => 'game' ];
		$message = 'NyanData all the way across the sky!';
		$previous = new TypeError( 'Onoez!' );

		$exception = new UnsupportedObjectException( $object, $message, $previous );

		$this->assertRequiredFieldsAreSet( $exception, $object );
		$this->assertEquals( $message, $exception->getMessage() );
		$this->assertEquals( $previous, $exception->getPrevious() );
	}

	private function assertRequiredFieldsAreSet( UnsupportedObjectException $exception, $object ): void {
		$this->assertEquals( $object, $exception->getUnsupportedObject() );
	}

}
