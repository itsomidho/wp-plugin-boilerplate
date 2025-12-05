<?php

/**
 * Service Definitions Configuration.
 *
 * Define all plugin services here.
 * This is the single source of truth for service definitions.
 *
 * @package wp-plugin-boilerplate
 * @since   1.0.0
 */

return [
	// Core Services
	'enqueue'       => \WPB\Core\Enqueue::class,
	'action_link'   => \WPB\Core\ActionLink::class,

	// Application Services
	'logger'        => \WPB\Services\LoggerService::class,
	'options'       => \WPB\Services\OptionsService::class,
	'notifications' => \WPB\Services\NotificationService::class,
];
