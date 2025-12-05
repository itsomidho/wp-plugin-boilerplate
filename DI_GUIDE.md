# WordPress Plugin Boilerplate with Dependency Injection

A comprehensive WordPress plugin boilerplate featuring **Dependency Injection (DI)** using [PHP-DI](https://php-di.org/) for professional, scalable plugin development.

## Features

- **Dependency Injection Container**: Built with PHP-DI for automatic dependency resolution
- **Service-Oriented Architecture**: Organize code into reusable, testable services
- **Contracts/Interfaces**: Define clear service contracts for better extensibility
- **Helper Functions**: Global functions for easy access to services
- **Modern PHP**: Built on PHP 8.0+
- **PSR-4 Autoloading**: Organized namespace structure
- **Plugin Activation Hooks**: Integrated activation/deactivation support

## Installation

1. Install composer dependencies:
```bash
composer install
```

2. The plugin is ready to be used in your WordPress installation.

## Directory Structure

```
wp-plugin-boilerplate/
├── includes/
│   ├── App.php                 # Main application class
│   ├── Helpers.php             # Global helper functions
│   ├── Container/              # DI Container configuration
│   │   ├── Config.php          # Container setup and service definitions
│   │   └── ServiceProvider.php # Service provider interface
│   ├── Contracts/              # Service contracts/interfaces
│   │   ├── Hookable.php        # For services that register hooks
│   │   ├── Registrable.php     # For services with register/unregister
│   │   └── Bootable.php        # For services with boot logic
│   ├── Services/               # Application services
│   │   ├── NotificationService.php
│   │   ├── OptionsService.php
│   │   └── LoggerService.php
│   ├── Core/                   # Core plugin functionality
│   │   ├── Enqueue.php
│   │   ├── ActionLink.php
│   │   └── ...
│   └── Utilities/              # Helper utilities
├── configs/
│   └── constants.php           # Plugin constants
├── assets/                     # Styles and scripts
├── vendor/                     # Composer dependencies
├── composer.json               # Composer configuration
└── wp-plugin-boilerplate.php   # Plugin bootstrap file
```

## Usage Guide

### 1. Accessing the DI Container

```php
<?php
use WPB\App;

// Get the container directly
$container = App::get_container();

// Get a specific service
$logger = App::get_service('logger');
```

### 2. Using Helper Functions

The plugin provides global helper functions for easier access:

```php
<?php
// Get the container
$container = WPB\container();

// Get a specific service
$service = WPB\service('service_name');

// Quick access to common services
$notifications = WPB\notifications();
$options = WPB\options();
$logger = WPB\logger();
```

### 3. Creating Your Own Service

Create a new service file in the `includes/Services/` directory:

```php
<?php

namespace WPB\Services;

use WPB\Contracts\Hookable;

class MyCustomService implements Hookable {

    public function hooks(): void {
        add_action('init', [$this, 'initialize']);
    }

    public function initialize(): void {
        // Your initialization code
    }
}
```

### 4. Registering Services in the Container

Update `includes/Container/Config.php`:

```php
private static function get_definitions(): array {
    return apply_filters( PLUGIN_PREFIX . '_di_definitions', [
        // Your new service
        'my_service' => \DI\create( \WPB\Services\MyCustomService::class ),
    ] );
}
```

### 5. Using Services with Dependency Injection

Services can request dependencies through their constructors:

```php
<?php

namespace WPB\Services;

class PaymentService {
    
    public function __construct(
        private LoggerService $logger,
        private OptionsService $options
    ) {}
    
    public function process_payment() {
        $api_key = $this->options->get('stripe_key');
        $this->logger->info('Processing payment with key: ' . $api_key);
    }
}
```

## Available Contracts

### Hookable Interface
Services that need to register WordPress hooks should implement this:

```php
<?php
use WPB\Contracts\Hookable;

class MyService implements Hookable {
    public function hooks(): void {
        // Register your actions/filters here
        add_action('init', [$this, 'method']);
    }
}
```

### Registrable Interface
Services that need registration/unregistration logic:

```php
<?php
use WPB\Contracts\Registrable;

class MyService implements Registrable {
    public function register(): void {
        // Called on plugin activation
    }
    
    public function unregister(): void {
        // Called on plugin deactivation
    }
}
```

### Bootable Interface
Services that need boot-time initialization:

```php
<?php
use WPB\Contracts\Bootable;

class MyService implements Bootable {
    public function boot(): void {
        // Called during application boot
    }
}
```

## Built-in Services

### NotificationService
Display admin notifications:

```php
<?php
$notifications = WPB\notifications();
$notifications->add_notice('Operation successful!', 'success');
$notifications->add_notice('Warning message', 'warning');
```

### OptionsService
Manage plugin options with automatic prefixing:

```php
<?php
$options = WPB\options();

// Get option
$value = $options->get('my_key', 'default_value');

// Set option
$options->set('my_key', 'my_value');

// Delete option
$options->delete('my_key');

// Check if exists
if ($options->exists('my_key')) {
    // ...
}
```

### LoggerService
Log plugin activity:

```php
<?php
$logger = WPB\logger();

$logger->info('Information message');
$logger->warning('Warning message');
$logger->error('Error message');
$logger->debug('Debug message'); // Only logged if WP_DEBUG is true

// Logs are stored in: /plugins/wp-plugin-boilerplate/logs/plugin-YYYY-MM-DD.log
```

## Extending the Plugin

### Adding Activation/Deactivation Logic

Edit `includes/Core/Activate.php` and `includes/Core/Deactivate.php`:

```php
<?php

namespace WPB\Core;

class Activate {
    public static function activate() {
        // Your activation logic
    }
}
```

### Filtering Service Definitions

Hook into the DI definitions to add or modify services:

```php
<?php
add_filter('wpb_di_definitions', function($definitions) {
    $definitions['my_service'] = \DI\create(\MyPlugin\Services\MyService::class);
    return $definitions;
});
```

## Best Practices

1. **Use Contracts**: Implement contracts to define clear service interfaces
2. **Constructor Injection**: Prefer constructor injection over global access
3. **Single Responsibility**: Keep services focused on a single purpose
4. **Type Hints**: Always use type hints in your service classes
5. **Documentation**: Document your services and their dependencies
6. **Test Your Code**: Write tests for your services

## Requirements

- PHP 8.0 or higher
- WordPress 6.3 or higher
- Composer

## License

MIT License - See LICENSE.txt for details

## Support

For issues, questions, or contributions, visit the [GitHub repository](https://github.com/web-dev-prjs/wp-plugin-boilerplate).

## Additional Resources

- [PHP-DI Documentation](https://php-di.org/)
- [WordPress Plugin Development](https://developer.wordpress.org/plugins/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
