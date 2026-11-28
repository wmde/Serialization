<?php

namespace Serializers;

/**
 * @since 3.0
 *
 * @license GPL-2.0-or-later
 * @author Jeroen De Dauw < jeroendedauw@gmail.com >
 */
interface DispatchableSerializer extends Serializer {

	/**
	 * @since 3.0
	 */
	public function isSerializerFor( mixed $object ): bool;

}
