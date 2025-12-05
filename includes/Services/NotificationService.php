<?php

/**
 * Example Admin Notification Service.
 *
 * This is an example service that can be injected into other classes.
 * It demonstrates how to structure services using DI contracts.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

namespace WPB\Services;

use WPB\Contracts\Hookable;

/**
 * NotificationService class.
 *
 * Handles displaying admin notifications/notices.
 *
 * @since 1.0.0
 */
class NotificationService implements Hookable {

	/**
	 * Store for admin notices.
	 *
	 * @var array
	 */
	private array $notices = [];

	/**
	 * Add a notice to be displayed.
	 *
	 * @param string $message The notice message.
	 * @param string $type    The notice type (success, error, warning, info).
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function add_notice( string $message, string $type = 'info' ): void {
        
		$this->notices[] = [
			'message' => $message,
			'type'    => $type,
		];
	}

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function hooks(): void {

		add_action( 'admin_notices', [ $this, 'display_notices' ] );
	}

	/**
	 * Display all stored notices.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function display_notices(): void {

		foreach ( $this->notices as $notice ) {
			?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><?php echo wp_kses_post( $notice['message'] ); ?></p>
			</div>
			<?php
		}
	}
}
