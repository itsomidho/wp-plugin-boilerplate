<?php

/**
 * Actives the plugin.
 *
 * @package wp-plugin-boilerplate
 */

namespace WPB\Core;

/**
 * Activate class.
 *
 * @since 1.0.0
 */
final class Activate {

	/**
	 * Runs in the activation time.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public static function activate(): void {

		/*
		 |-----------------------------------------------------------
		 | Removes rewrite rules and then recreate rewrite rules.
		 |-----------------------------------------------------------
		 */
		flush_rewrite_rules();
	}
}
