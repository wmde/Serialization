<?php

namespace Deserializers;

/**
 * @since 3.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
interface DispatchableDeserializer extends Deserializer {

	/**
	 * @since 1.0
	 */
	public function isDeserializerFor( mixed $serialization ): bool;
}
