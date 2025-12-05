<?php

/**
 * Bootable Interface.
 *
 * Services that need initialization/boot logic should implement this.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Contracts;

/**
 * Bootable contract/interface.
 *
 * @since 1.0.0
 */
interface Bootable {

	/**
	 * Bootstrap the service.
	 *
	 * This is the main initialization method called when the service is ready to run.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function boot(): void;
}
