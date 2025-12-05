<?php

/**
 * Container Service Provider Interface.
 *
 * Any service that should be managed by the DI container
 * should implement this interface.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Container;

/**
 * Service Provider interface.
 *
 * @since 1.0.0
 */
interface ServiceProvider {

	/**
	 * Build and register hooks/filters for this service.
	 *
	 * This method is called after the service is instantiated
	 * and should be used to register WordPress hooks and actions.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function build(): void;
}
