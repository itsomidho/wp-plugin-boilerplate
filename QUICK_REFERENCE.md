# Quick Reference - WordPress Plugin Boilerplate with DI

## Quick Start

### 1. Install Dependencies
```bash
cd wp-content/plugins/wp-plugin-boilerplate
composer install
```

### 2. Create Your First Service
```php
<?php
// includes/Services/MyService.php
namespace WPB\Services;

class MyService {
    public function do_something() {
        return 'Hello World!';
    }
}
```

### 3. Register Service
```php
// In includes/Container/Config.php
'my_service' => \DI\create(\WPB\Services\MyService::class),
```

### 4. Use Service
```php
// Anywhere in your plugin
$service = \WPB\service('my_service');
echo $service->do_something(); // Outputs: Hello World!
```

## Common Tasks

### Access Built-in Services
```php
// Logger
\WPB\logger()->info('Something happened');
\WPB\logger()->error('An error occurred');

// Options
\WPB\options()->get('my_key', 'default');
\WPB\options()->set('my_key', 'my_value');

// Notifications
\WPB\notifications()->add_notice('Success!', 'success');
```

### Create Service with Dependencies
```php
<?php
namespace WPB\Services;
use WPB\Contracts\Hookable;

class EmailService implements Hookable {
    public function __construct(
        private LoggerService $logger,
        private OptionsService $options
    ) {}
    
    public function hooks(): void {
        add_action('send_email', [$this, 'send']);
    }
    
    public function send($to, $message) {
        $from = $this->options->get('from_email');
        wp_mail($to, 'Subject', $message, "From: $from");
        $this->logger->info("Email sent to: $to");
    }
}
```

### Register WordPress Hooks
```php
<?php
namespace WPB\Services;
use WPB\Contracts\Hookable;

class MyService implements Hookable {
    public function hooks(): void {
        add_action('init', [$this, 'on_init']);
        add_filter('the_title', [$this, 'filter_title']);
    }
    
    public function on_init() {
        // Called on WordPress init hook
    }
    
    public function filter_title($title) {
        return strtoupper($title);
    }
}
```

### Handle Activation/Deactivation
```php
<?php
namespace WPB\Services;
use WPB\Contracts\Registrable;

class DatabaseService implements Registrable {
    public function register(): void {
        // Called on plugin activation
        global $wpdb;
        $wpdb->query("CREATE TABLE ...");
    }
    
    public function unregister(): void {
        // Called on plugin deactivation
        global $wpdb;
        $wpdb->query("DROP TABLE ...");
    }
}
```

## Service Patterns

### Service with Configuration
```php
class StripeService {
    private string $api_key;
    
    public function __construct(OptionsService $options) {
        $this->api_key = $options->get('stripe_api_key');
    }
}
```

### Service with Multiple Dependencies
```php
class CheckoutService {
    public function __construct(
        private PaymentService $payment,
        private EmailService $email,
        private LoggerService $logger,
        private OptionsService $options
    ) {}
}
```

### Optional Service Usage
```php
class MyService {
    public function maybe_log($message) {
        try {
            $logger = \WPB\service('logger');
            $logger->info($message);
        } catch (NotFoundException $e) {
            // Logger not available, skip
        }
    }
}
```

## Directory Reference

| Directory | Purpose |
|-----------|---------|
| `includes/` | All PHP classes |
| `includes/Container/` | DI container configuration |
| `includes/Contracts/` | Service interfaces |
| `includes/Services/` | Application services |
| `includes/Core/` | Core plugin functionality |
| `includes/Utilities/` | Helper utilities |
| `configs/` | Plugin configuration files |
| `assets/` | CSS, JavaScript, images |
| `vendor/` | Composer dependencies (auto-generated) |

## File Reference

| File | Purpose |
|------|---------|
| `App.php` | Main application class |
| `Helpers.php` | Global helper functions |
| `Container/Config.php` | Service definitions |
| `Container/ServiceProvider.php` | Service provider interface |
| `Contracts/Hookable.php` | For services with WordPress hooks |
| `Contracts/Registrable.php` | For activation/deactivation |
| `Contracts/Bootable.php` | For boot-time initialization |

## CLI Commands

```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Autoload dump (if needed)
composer dump-autoload

# Run tests
composer test  # If configured

# Check code quality
composer lint  # If configured
```

## WordPress Hooks Cheatsheet

```php
// Register services on different hooks
add_action('init', [$this, 'initialize']);           // After WP loads
add_action('admin_init', [$this, 'admin_initialize']); // On admin pages
add_action('wp_enqueue_scripts', [$this, 'enqueue']); // Frontend scripts
add_action('admin_enqueue_scripts', [$this, 'admin_enqueue']); // Admin scripts
add_action('wp_footer', [$this, 'footer_content']);  // In footer
add_action('admin_menu', [$this, 'admin_menu']);     // Admin menu
```

## Debugging Tips

### Check if Service is Registered
```php
$container = \WPB\container();
if ($container->has('my_service')) {
    echo 'Service found!';
} else {
    echo 'Service not found!';
}
```

### Log Service Usage
```php
$logger = \WPB\logger();
$logger->debug('Service initialized: ' . get_class($service));
```

### Enable WordPress Debug Mode
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
// Logs to wp-content/debug.log
```

## Common Pitfalls

❌ **Don't:**
- Create services as static classes
- Use global variables instead of services
- Hardcode dependencies instead of injecting
- Ignore the ServiceProvider interface
- Forget to add nonces for admin actions

✅ **Do:**
- Use constructor injection
- Implement contracts for clarity
- Register all services in Container/Config.php
- Type hint all dependencies
- Use helper functions for quick access

## File Structure Example

```
wp-plugin-boilerplate/
├── includes/
│   ├── App.php
│   ├── Helpers.php
│   ├── Container/
│   │   ├── Config.php
│   │   └── ServiceProvider.php
│   ├── Contracts/
│   │   ├── Hookable.php
│   │   ├── Registrable.php
│   │   └── Bootable.php
│   ├── Services/
│   │   ├── NotificationService.php
│   │   ├── OptionsService.php
│   │   ├── LoggerService.php
│   │   └── YourCustomService.php
│   ├── Core/
│   │   ├── Enqueue.php
│   │   ├── ActionLink.php
│   │   └── ...
│   └── Utilities/
│       └── Helper.php
├── configs/
│   └── constants.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── vendor/
│   └── autoload.php
├── composer.json
├── DI_GUIDE.md
├── ARCHITECTURE.md
├── EXAMPLES.php
└── wp-plugin-boilerplate.php
```

## Support & Resources

- **Documentation**: See `DI_GUIDE.md`
- **Architecture**: See `ARCHITECTURE.md`
- **Examples**: See `EXAMPLES.php`
- **PHP-DI Docs**: https://php-di.org/
- **WordPress Hooks**: https://developer.wordpress.org/plugins/hooks/

---

Last Updated: 2025-12-05
