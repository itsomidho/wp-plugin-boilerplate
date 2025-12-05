<?php

/**
 * Service Registry & DI Container Builder.
 *
 * Single source of truth for all plugin services.
 * Loads service definitions and builds the DI container.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Container;

use DI\Container;
use DI\ContainerBuilder;
use DI\DependencyException;
use DI\NotFoundException;
use WPB\Core\Notice;

/**
 * Service registry class.
 *
 * @since 1.0.0
 */
class ServiceRegistry {

	/**
	 * Container instance.
	 *
	 * @var Container|null
	 */
	private static ?Container $container = null;

	/**
	 * Get the container instance.
	 *
	 * @return Container
	 * @since 1.0.0
	 */
	public static function container(): Container {

		if ( null === self::$container ) {
			self::$container = self::build();
		}

		return self::$container;
	}

	/**
	 * Resolve a service from the container with safe error handling.
	 *
	 * @param string $service_name The service name.
	 *
	 * @return mixed|null The service instance or null on failure.
	 * @since 1.0.0
	 */
	public static function get( string $service_name ) {

		try {
			return self::container()->get( $service_name );
		} catch ( DependencyException | NotFoundException $e ) {
			Notice::custom_admin_notice( 'error', $e->getCode(), $e->getMessage() );
			return null;
		}
	}

	/**
	 * Build and configure the DI container.
	 *
	 * @return Container
	 * @since 1.0.0
	 */
	private static function build(): Container {

		$builder = new ContainerBuilder();
		$builder->addDefinitions( self::get_services() );

		return $builder->build();
	}

	/**
	 * Get all service definitions.
	 *
	 * Loads service class names from config file and creates DI definitions.
	 *
	 * @return array Service definitions for DI container.
	 * @since 1.0.0
	 */
	public static function get_services(): array {

		// Load service definitions from config file
		$service_classes = require PLUGIN_PATH . 'configs/services.php';

		// Convert class names to DI create definitions
		$services = [];
		foreach ( $service_classes as $name => $class ) {
			$services[ $name ] = \DI\create( $class );
		}

		return apply_filters( PLUGIN_PREFIX . '_services', $services );
	}
}
