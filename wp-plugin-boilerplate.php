<?php

/**
 * The plugin bootstrap file.
 *
 * @package    wp-plugin-boilerplate
 * @copyright  Copyright (c) 2023, omidhosseini (as itsomidho).
 * @license    https://opensource.org/licenses/MIT MIT License
 *
 * @wordpress-plugin
 * Plugin Name: WP Plugin Boilerplate
 * Plugin URI: https://github.com/web-dev-prjs/wp-plugin-boilerplate
 * Description: A boilerplate with the developmental purpose of any other WordPress plugin in less time.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 8.0.27
 * Author: Omid Hosseini
 * Author URI: https://omidhosseini.info
 * License: MIT License
 * License URI: https://opensource.org/licenses/MIT
 * Update URI: https://github.com/web-dev-prjs/wp-plugin-boilerplate
 * Text Domain: wp-plugin-boilerplate
 * Domain Path: /i18n/languages/
 */

// Security Note: Blocks direct access to the PHP files.
defined( 'ABSPATH' ) || exit;

const PLUGIN_FILE = __FILE__;

define( 'PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once PLUGIN_PATH . 'configs/constants.php'; // Load the plugin data configuration.

// Check if it does not exist the autoload file.
if ( ! file_exists( PLUGIN_PATH . 'vendor/autoload.php' ) ) {
	require_once PLUGIN_PATH . 'includes/Core/Notice.php';

	add_action(
		'admin_notices',
		PLUGIN_NAMESPACE . 'Core\Notice::autoload_error',
		100,
		0
	);

    deactivate_plugins( PLUGIN_BASENAME );
} else {
	require_once PLUGIN_PATH . 'vendor/autoload.php'; // Insert all require files.

	// Load helper functions
	require_once PLUGIN_PATH . 'includes/Helpers.php';

	// Activate the plugin.
	register_activation_hook(
		PLUGIN_FILE,
		[ PLUGIN_NAMESPACE . 'Core\Activate', 'activate' ]
	);

	// Deactivate the plugin.
	register_deactivation_hook(
		PLUGIN_FILE,
		[ PLUGIN_NAMESPACE . 'Core\Deactivate', 'deactivate' ]
	);

	// Load the plugin text-domain
	load_plugin_textdomain(
		PLUGIN_NAME,
		false,
		dirname( PLUGIN_BASENAME ) . '/language'
	);

	if ( ! class_exists( PLUGIN_NAMESPACE . 'App' ) ) {
		add_action(
			'admin_notices',
			PLUGIN_NAMESPACE . 'Core\Notice::initializer_error',
			100,
			0
		);

        deactivate_plugins( PLUGIN_BASENAME );
	} else {
		// Builds the plugin modules.
		(new ( PLUGIN_NAMESPACE . 'App' ))->run();
	}
}
