<?php

/**
 * Registrable Interface.
 *
 * Services that can be registered/activated should implement this.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Contracts;

/**
 * Registrable contract/interface.
 *
 * @since 1.0.0
 */
interface Registrable {

	/**
	 * Register the service.
	 *
	 * Called during plugin activation to set up necessary data, tables, etc.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function register(): void;

	/**
	 * Unregister the service.
	 *
	 * Called during plugin deactivation to clean up data, tables, etc.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function unregister(): void;
}
