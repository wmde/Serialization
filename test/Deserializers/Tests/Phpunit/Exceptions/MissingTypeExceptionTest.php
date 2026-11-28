<?php

namespace Deserializers\Tests\Phpunit\Exceptions;

use Deserializers\Exceptions\MissingTypeException;
use Exception;
use PHPUnit\Framework\TestCase;
use TypeError;

/**
 * @covers \Deserializers\Exceptions\MissingTypeException
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 * @author Thiemo Kreuz
 */
class MissingTypeExceptionTest extends TestCase {

	public function testConstructorWithOnlyRequiredArguments(): void {
		$exception = new MissingTypeException();

		$this->assertSame( 'Type is missing', $exception->getMessage() );
		$this->assertNull( $exception->getPrevious() );
	}

	public function testConstructorWithAllArguments(): void {
		$previous = new Exception( 'previous' );
		$exception = new MissingTypeException( 'customMessage', $previous );

		$this->assertSame( 'customMessage', $exception->getMessage() );
		$this->assertSame( $previous, $exception->getPrevious() );
	}

	public function testConstructorWithPreviousPreviousTypeError(): void {
		$previous = new TypeError( 'previous' );
		$exception = new MissingTypeException( 'customMessage', $previous );

		$this->assertSame( 'customMessage', $exception->getMessage() );
		$this->assertSame( $previous, $exception->getPrevious() );
	}

}
