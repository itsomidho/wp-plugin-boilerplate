<?php

/**
 * Hookable Interface.
 *
 * Any service that needs to register WordPress hooks should implement this.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Contracts;

/**
 * Hookable contract/interface.
 *
 * @since 1.0.0
 */
interface Hookable {

	/**
	 * Register all hooks for this service.
	 *
	 * Called during plugin initialization to register actions and filters.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function hooks(): void;
}
