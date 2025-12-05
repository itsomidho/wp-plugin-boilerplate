<?php

namespace {

    /**
     * Example Usage of Dependency Injection.
     *
     * This file demonstrates various ways to use the DI container
     * and services in your WordPress plugin.
     *
     * @package wp-plugin-boilerplate
     * @since   1.0.0
     */

	/**
	 * EXAMPLE 1: Using Helper Methods
	 * ===================================
	 * The simplest way to access services throughout your plugin.
	 */
    function example_using_helpers() {
        // Access common services
        $notifications = \WPB\Utilities\Helper::notifications();
        $options       = \WPB\Utilities\Helper::options();
        $logger        = \WPB\Utilities\Helper::logger();

        // Log an event
		$logger?->info( 'Plugin initialized' );

        // Get a stored option
		$feature_enabled = $options?->get( 'feature_enabled', false );

        // Show a notification if needed
		if ( $feature_enabled ) {
			$notifications?->add_notice( 'Feature is enabled!', 'success' );
        }
    }

    /**
     * EXAMPLE 2: Accessing Services via Container
     * ===========================================
     * Direct access to the DI container for more control.
     */
    function example_using_container() {
        // Get the container
        $container = \WPB\Container\ServiceRegistry::container();

        // Check if a service exists
        if ( $container->has( 'my_service' ) ) {
            $service = $container->get( 'my_service' );
            $service->do_something();
        }

        // Get multiple services
		$services = [
			'logger'  => $container->get( 'logger' ),
			'options' => $container->get( 'options' ),
		];
    }

}

namespace WPB\Services {
    
    /**
     * EXAMPLE 3: Creating a Service with Dependencies
     * ===============================================
     * Services can depend on other services.
     */
    use WPB\Contracts\Hookable;

    class UserNotificationService implements Hookable {

        /**
         * Constructor with dependency injection.
         *
         * The container will automatically provide these services.
         */
        public function __construct(
            private LoggerService $logger,
            private OptionsService $options,
            private NotificationService $notifications
        ) {}

        public function hooks(): void {
            add_action( 'user_register', [ $this, 'on_user_registered' ] );
        }

        public function on_user_registered( int $user_id ): void {
            $user = get_user_by( 'id', $user_id );

            // Log the event
            $this->logger->info( "User registered: {$user->user_email}" );

            // Get notification setting from options
            $send_notification = $this->options->get( 'notify_on_user_register', true );

            if ( $send_notification ) {
                $this->notifications->add_notice(
                    "New user registered: {$user->user_login}",
                    'info'
                );
            }
        }
    }

}

namespace {

    /**
     * EXAMPLE 4: Using Services in WordPress Hooks
     * ============================================
     * Access services inside your WordPress hooks.
     */
    add_action(
        'admin_init',
        function () {
            $logger  = \WPB\Utilities\Helper::logger();
            $options = \WPB\Utilities\Helper::options();

            $logger?->debug( 'Admin initialized' );

            // Get user preferences
            $theme = $options?->get( 'user_theme', 'light' );
            $logger?->info( "Using theme: {$theme}" );
        }
    );

    /**
     * EXAMPLE 5: Registering Custom Services
     * ======================================
     * How to add your own services to the container.
     */

    // Step 1: Create your service (in includes/Services/MyService.php)
    class MyService {
        public function do_something() {
            return 'Done!';
        }
    }

    // Step 2: Register it in the filter (typically in configs or functions)
    add_filter(
        PLUGIN_PREFIX . '_services',
        function ( $definitions ) {
            $definitions['my_service'] = \DI\create( MyService::class );
            return $definitions;
        }
    );

    // Step 3: Use it throughout your plugin
    $my_service = \WPB\Utilities\Helper::service( 'my_service' );
    echo $my_service->do_something(); // Outputs: Done!

    /**
     * EXAMPLE 6: Handling Service Errors
     * ==================================
     * Properly handle cases where services aren't available.
     */
    function example_error_handling() {
        // Safe resolution returns null on failure (errors already surfaced as admin notices)
        $service = \WPB\Container\ServiceRegistry::get( 'non_existent_service' );

        if ( null !== $service ) {
            $service->do_something();
        } else {
            error_log( 'Service not found: non_existent_service' );
        }
    }

}

namespace WPB\Services {
    
    /**
     * EXAMPLE 7: Creating Services with Configuration
     * ===============================================
     * Services that need configuration/setup.
     */
    class ApiService {

        private string $api_key;
        private string $api_url;

        public function __construct(
            private LoggerService $logger,
            private OptionsService $options
        ) {
            // Load configuration from options
            $this->api_key = $this->options->get( 'api_key', '' );
            $this->api_url = $this->options->get( 'api_url', 'https://api.example.com' );

            $this->logger->debug( "API Service initialized with URL: {$this->api_url}" );
        }

        public function make_request( string $endpoint, array $data = [] ) {
            // Your API request logic here
            $this->logger->info( "Making request to: {$endpoint}" );
        }
    }

}

namespace WPB\Services {

    /**
     * EXAMPLE 8: Extending Existing Services
     * ======================================
     * How to extend or customize existing services.
     */

    // Extend the OptionsService to add custom functionality
    class ExtendedOptionsService extends OptionsService {

        /**
         * Get all plugin options.
         */
        public function get_all(): array {
            global $wpdb;

            $prefix = PLUGIN_PREFIX . '_%';
            $results = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT option_name, option_value FROM $wpdb->options WHERE option_name LIKE %s",
                    $prefix
                ),
                ARRAY_A
            );

            $options = [];
            foreach ( $results as $row ) {
                $key = str_replace( PLUGIN_PREFIX . '_', '', $row['option_name'] );
                $options[ $key ] = maybe_unserialize( $row['option_value'] );
            }

            return $options;
        }
    }

}

namespace WPB\Services {
    /**
     * Example cache services used in factory registration.
     */
    class RedisCacheService {}
    
    class TransientCacheService {}

    // Register in DI
    add_filter(
        PLUGIN_PREFIX . '_services',
        function ( $definitions ) {
            // Override the default OptionsService
            $definitions['options'] = \DI\create( \WPB\Services\ExtendedOptionsService::class );
            return $definitions;
        }
    );

    /**
     * EXAMPLE 9: Service Factories
     * ============================
     * Creating services dynamically based on configuration.
     */
    add_filter(
        PLUGIN_PREFIX . '_services',
        function ( $definitions ) {
            // Using a factory to create a service dynamically
            $definitions['cache_service'] = \DI\factory( function () {
                // Determine which cache service to use
                $cache_driver = \get_option( PLUGIN_PREFIX . '_cache_driver', 'transient' );

                if ( 'redis' === $cache_driver ) {
                    return new \WPB\Services\RedisCacheService();
                }

                return new \WPB\Services\TransientCacheService();
            } );

            return $definitions;
        }
    );

}

/**
 * EXAMPLE 10: Using Services in Templates/Views
 * ==============================================
 * Accessing services from your template files.
 */
namespace {

    function example_template_view() {
        $options    = \WPB\Utilities\Helper::options();
        $user_theme = $options?->get( 'user_theme', 'light' );
        $logger     = \WPB\Utilities\Helper::logger();
        $logger?->info( "Rendering template with theme: {$user_theme}" );

        ?>
        <!-- In your template files (e.g., templates/admin-page.html.php) -->
        <div class="plugin-container theme-<?php echo esc_attr( $user_theme ); ?>">
            <!-- Your template HTML -->
        </div>
        <?php
    }

}
