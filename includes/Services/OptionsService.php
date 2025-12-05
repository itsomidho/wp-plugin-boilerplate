<?php

/**
 * Example Options/Settings Service.
 *
 * This service handles getting/setting WordPress options with namespacing.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Services;

/**
 * OptionsService class.
 *
 * Provides a convenient API for managing plugin options.
 *
 * @since 1.0.0
 */
class OptionsService {

	/**
	 * Get an option value.
	 *
	 * @param string $key     The option key (without prefix).
	 * @param mixed  $default The default value if option doesn't exist.
	 *
	 * @return mixed The option value.
	 * @since 1.0.0
	 */
	public function get( string $key, $default = null ) {

		return get_option( $this->prefix_key( $key ), $default );
	}

	/**
	 * Set an option value.
	 *
	 * @param string $key   The option key (without prefix).
	 * @param mixed  $value The value to set.
	 *
	 * @return bool Whether the option was updated or added successfully.
	 * @since 1.0.0
	 */
	public function set( string $key, $value ): bool {

		return update_option( $this->prefix_key( $key ), $value );
	}

	/**
	 * Delete an option.
	 *
	 * @param string $key The option key (without prefix).
	 *
	 * @return bool Whether the option was deleted successfully.
	 * @since 1.0.0
	 */
	public function delete( string $key ): bool {

		return delete_option( $this->prefix_key( $key ) );
	}

	/**
	 * Check if an option exists.
	 *
	 * @param string $key The option key (without prefix).
	 *
	 * @return bool Whether the option exists.
	 * @since 1.0.0
	 */
	public function exists( string $key ): bool {
        
		return false !== get_option( $this->prefix_key( $key ), false );
	}

	/**
	 * Prefix the key with the plugin prefix.
	 *
	 * @param string $key The key to prefix.
	 *
	 * @return string The prefixed key.
	 * @since 1.0.0
	 */
	private function prefix_key( string $key ): string {

		return PLUGIN_PREFIX . '_' . $key;
	}
}
