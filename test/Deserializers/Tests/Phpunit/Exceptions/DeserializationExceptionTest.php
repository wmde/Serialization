<?php

namespace Deserializers\Tests\Phpunit\Exceptions;

use Deserializers\Exceptions\DeserializationException;
use Exception;
use PHPUnit\Framework\TestCase;
use TypeError;

/**
 * @covers \Deserializers\Exceptions\DeserializationException
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 * @author Thiemo Kreuz
 */
class DeserializationExceptionTest extends TestCase {

	public function testConstructorWithOnlyRequiredArguments(): void {
		$exception = new DeserializationException();

		$this->assertSame( '', $exception->getMessage() );
		$this->assertNull( $exception->getPrevious() );
	}

	public function testConstructorWithAllArguments(): void {
		$previous = new Exception( 'previous' );
		$exception = new DeserializationException( 'customMessage', $previous );

		$this->assertSame( 'customMessage', $exception->getMessage() );
		$this->assertSame( $previous, $exception->getPrevious() );
	}

	public function testConstructorWithPreviousTypeError(): void {
		$previous = new TypeError( 'previous' );
		$exception = new DeserializationException( 'customMessage', $previous );

		$this->assertSame( 'customMessage', $exception->getMessage() );
		$this->assertSame( $previous, $exception->getPrevious() );
	}

}
