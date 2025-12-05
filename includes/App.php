<?php

/**
 * Initializes the whole of the plugin.
 *
 * @package wp-plugin-boilerplate
 */

namespace WPB;

use WPB\Contracts\Bootable;
use WPB\Contracts\Hookable;

/**
 * App class.
 *
 * Main application class that handles plugin initialization and service management.
 *
 * @since 1.0.0
 */
final class App {

	/**
	 * Run the whole plugin application.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function run(): void {

		// Initialize all services that need hooks
		$this->initialize_services();
	}

	/**
	 * Initialize all services.
	 *
	 * Gets all services from container and initializes them (hooks, build, boot).
	 *
	 * @return void
	 * @since 1.0.0
	 */
	private function initialize_services(): void {

		// Get all service names from ServiceRegistry
		$all_services = array_keys( \WPB\Container\ServiceRegistry::get_services() );

		foreach ( $all_services as $service_name ) {
			// Resolve the service (handles DI exceptions internally)
			$service = \WPB\Container\ServiceRegistry::get( $service_name );

			if ( null === $service ) {
				continue;
			}

			// Register hooks if the service implements Hookable
			if ( $service instanceof Hookable ) {
				$service->hooks();
			}

			// Call build method if it exists (for backward compatibility)
			if ( method_exists( $service, 'build' ) ) {
				$service->build();
			}

			// Boot if implements Bootable
			if ( $service instanceof Bootable ) {
				$service->boot();
			}
		}
	}
}
