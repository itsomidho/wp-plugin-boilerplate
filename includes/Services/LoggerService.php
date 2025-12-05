<?php

/**
 * Example Logger Service.
 *
 * Provides logging capabilities for the plugin.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Services;

/**
 * LoggerService class.
 *
 * Handles logging for debugging and error tracking.
 *
 * @since 1.0.0
 */
class LoggerService {

	/**
	 * Log directory path.
	 *
	 * @var string
	 */
	private string $log_dir;

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->log_dir = PLUGIN_PATH . 'logs/';

		if ( ! is_dir( $this->log_dir ) ) {
			wp_mkdir_p( $this->log_dir );
		}
	}

	/**
	 * Log a message.
	 *
	 * @param string $message The message to log.
	 * @param string $level   The log level (info, warning, error, debug).
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function log( string $message, string $level = 'info' ): void {
		$log_file = $this->log_dir . 'plugin-' . gmdate( 'Y-m-d' ) . '.log';
		$timestamp = gmdate( 'Y-m-d H:i:s' );

		$log_message = sprintf(
			"[%s] [%s] %s\n",
			$timestamp,
			strtoupper( $level ),
			$message
		);

		error_log( $log_message, 3, $log_file ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}

	/**
	 * Log an error.
	 *
	 * @param string $message The error message.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function error( string $message ): void {
		$this->log( $message, 'error' );
	}

	/**
	 * Log a warning.
	 *
	 * @param string $message The warning message.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function warning( string $message ): void {
		$this->log( $message, 'warning' );
	}

	/**
	 * Log info.
	 *
	 * @param string $message The info message.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function info( string $message ): void {
		$this->log( $message, 'info' );
	}

	/**
	 * Log debug information.
	 *
	 * @param string $message The debug message.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function debug( string $message ): void {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			$this->log( $message, 'debug' );
		}
	}
}
