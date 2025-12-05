# WP Plugin Boilerplate - Professional WordPress Plugin with Dependency Injection

A modern, professional-grade WordPress plugin boilerplate featuring **Dependency Injection (DI)** built with **PHP-DI**, designed for scalable, maintainable, and testable plugin development.

## 🎯 Overview

This boilerplate provides a solid foundation for WordPress plugin development with:

- **Dependency Injection Container** - Automatic dependency resolution using PHP-DI
- **Service-Oriented Architecture** - Organize code into reusable, testable services
- **Interface Contracts** - Define clear service boundaries with interfaces
- **Modern PHP 8.0+** - Utilize latest PHP features
- **WordPress Hooks Integration** - Seamless WordPress action/filter support
- **Built-in Services** - Logger, Options Manager, Notification System
- **Global Helpers** - Easy access to services throughout your plugin
- **Comprehensive Documentation** - Guides, examples, and best practices
- **Production Ready** - Used in professional WordPress development

## ✨ Key Features

### 🏗️ Architecture
- Clean separation of concerns with services
- Automatic dependency resolution
- Singleton pattern for services by default
- Lazy loading support for heavy services
- Factory pattern support for complex service creation

### 🔧 Services Included
- **LoggerService** - File-based logging with levels
- **OptionsService** - WordPress options with auto-prefixing
- **NotificationService** - Display admin notifications
- **Enqueue** - CSS/JS asset management
- **ActionLink** - Plugin action links

### 📚 Documentation
- Complete DI Guide (`DI_GUIDE.md`)
- Architecture & Best Practices (`ARCHITECTURE.md`)
- Real-world Examples (`EXAMPLES.php`)
- Quick Reference (`QUICK_REFERENCE.md`)
- Implementation Checklist (`IMPLEMENTATION_CHECKLIST.md`)
- Architecture Diagrams (`ARCHITECTURE_DIAGRAMS.md`)
- Setup Summary (`SETUP_SUMMARY.md`)

### 🧪 Quality Features
- Type hints on all methods
- PSR-4 Autoloading
- Composer dependency management
- Contract-based service definition
- Error handling with custom exceptions
- WordPress security standards

## 📋 Requirements

- **PHP**: 8.0 or higher
- **WordPress**: 6.3 or higher
- **Composer**: Latest version

## 🚀 Quick Start

### 1. Installation

Clone or download the boilerplate:
```bash
cd wp-content/plugins/
git clone https://github.com/web-dev-prjs/wp-plugin-boilerplate.git
cd wp-plugin-boilerplate
```

Install dependencies:
```bash
composer install
```

### 2. Basic Setup

1. Rename the plugin directory to your plugin name
2. Update `wp-plugin-boilerplate.php`:
   - Change Plugin Name
   - Change Plugin URI
   - Update other plugin headers

3. Update `composer.json`:
   - Change package name
   - Update description
   - Update your details

4. Activate the plugin in WordPress admin

### 3. Create Your First Service

Create `includes/Services/MyAwesomeService.php`:

```php
<?php
namespace WPB\Services;

use WPB\Contracts\Hookable;

class MyAwesomeService implements Hookable {
    
    public function __construct(
        private LoggerService $logger,
        private OptionsService $options
    ) {}
    
    public function hooks(): void {
        add_action('init', [$this, 'initialize']);
    }
    
    public function initialize(): void {
        $setting = $this->options->get('my_setting', 'default');
        $this->logger->info("Service initialized with setting: {$setting}");
    }
}
```

### 4. Register Your Service

Update `includes/Container/Config.php`:

```php
private static function get_definitions(): array {
    return apply_filters( PLUGIN_PREFIX . '_di_definitions', [
        // ... existing services ...
        'my_awesome' => \DI\create(\WPB\Services\MyAwesomeService::class),
    ] );
}
```

### 5. Use Your Service

Access your service anywhere:

```php
// Using helper
$service = \WPB\service('my_awesome');

// Or from container
$service = \WPB\container()->get('my_awesome');
```

## 📂 Project Structure

```
wp-plugin-boilerplate/
├── includes/
│   ├── App.php                          # Main application class
│   ├── Helpers.php                      # Global helper functions
│   ├── Container/
│   │   ├── Config.php                   # Service definitions
│   │   └── ServiceProvider.php          # Service interface
│   ├── Contracts/
│   │   ├── Hookable.php                 # Hook registration interface
│   │   ├── Registrable.php              # Activation/deactivation interface
│   │   └── Bootable.php                 # Boot initialization interface
│   ├── Services/
│   │   ├── NotificationService.php      # Admin notifications
│   │   ├── OptionsService.php           # WordPress options manager
│   │   ├── LoggerService.php            # File logging
│   │   └── YourService.php              # Your custom services
│   ├── Core/
│   │   ├── Enqueue.php                  # CSS/JS loading
│   │   ├── ActionLink.php               # Plugin action links
│   │   ├── Activate.php                 # Activation hook
│   │   └── Deactivate.php               # Deactivation hook
│   └── Utilities/
│       └── Helper.php                   # Helper utilities
├── configs/
│   └── constants.php                    # Plugin constants
├── assets/
│   ├── css/                             # Stylesheets
│   ├── js/                              # JavaScript
│   └── images/                          # Images
├── vendor/                              # Composer dependencies (auto-generated)
├── composer.json                        # Composer configuration
├── composer.lock                        # Composer lock file
├── wp-plugin-boilerplate.php            # Main plugin file
├── README.md                            # This file
├── DI_GUIDE.md                          # Complete DI guide
├── ARCHITECTURE.md                      # Architecture & patterns
├── ARCHITECTURE_DIAGRAMS.md             # Visual diagrams
├── EXAMPLES.php                         # Usage examples
├── QUICK_REFERENCE.md                   # Quick lookup
├── IMPLEMENTATION_CHECKLIST.md          # Development checklist
└── SETUP_SUMMARY.md                     # Setup overview
```

## 🎓 Documentation Guide

Start with these files in order:

1. **QUICK_REFERENCE.md** - Quick start and common tasks (5 min read)
2. **DI_GUIDE.md** - Complete guide to using DI (15 min read)
3. **ARCHITECTURE.md** - Best practices and patterns (20 min read)
4. **EXAMPLES.php** - Real-world usage examples (explore as needed)
5. **ARCHITECTURE_DIAGRAMS.md** - Visual understanding (reference)

## 💡 Usage Examples

### Access Logger Service
```php
\WPB\logger()->info('User action logged');
\WPB\logger()->error('An error occurred');
\WPB\logger()->warning('Warning message');
\WPB\logger()->debug('Debug info'); // Only if WP_DEBUG enabled
```

### Manage Options
```php
$options = \WPB\options();

// Get option
$value = $options->get('feature_enabled', false);

// Set option
$options->set('feature_enabled', true);

// Check existence
if ($options->exists('api_key')) {
    // ...
}

// Delete option
$options->delete('temporary_data');
```

### Show Notifications
```php
$notifications = \WPB\notifications();
$notifications->add_notice('Operation successful!', 'success');
$notifications->add_notice('Something went wrong', 'error');
$notifications->add_notice('Please review this', 'warning');
```

### Use with Dependency Injection
```php
<?php
namespace WPB\Services;

class PaymentService {
    
    public function __construct(
        private LoggerService $logger,
        private OptionsService $options,
        private NotificationService $notifications
    ) {}
    
    public function process_payment($amount) {
        $this->logger->info("Processing payment: $amount");
        
        if (!$this->options->get('payments_enabled')) {
            $this->notifications->add_notice('Payments disabled', 'warning');
            return false;
        }
        
        // Process payment...
        return true;
    }
}
```

## 🔌 Available Contracts

### Hookable Interface
For services that register WordPress hooks:

```php
use WPB\Contracts\Hookable;

class MyService implements Hookable {
    public function hooks(): void {
        add_action('init', [$this, 'method']);
    }
}
```

### Registrable Interface
For activation/deactivation logic:

```php
use WPB\Contracts\Registrable;

class DatabaseService implements Registrable {
    public function register(): void { /* Activation */ }
    public function unregister(): void { /* Deactivation */ }
}
```

### Bootable Interface
For boot-time initialization:

```php
use WPB\Contracts\Bootable;

class BootService implements Bootable {
    public function boot(): void { /* Boot logic */ }
}
```

## 🛠️ Creating Services

### Service with Logging
```php
<?php
namespace WPB\Services;

class ImportService {
    
    public function __construct(private LoggerService $logger) {}
    
    public function import_users($file) {
        $this->logger->info("Starting user import from: {$file}");
        // Import logic...
        $this->logger->info("User import completed");
    }
}
```

### Service with Configuration
```php
<?php
namespace WPB\Services;

class ApiClient {
    
    private string $api_key;
    private string $api_url;
    
    public function __construct(OptionsService $options) {
        $this->api_key = $options->get('api_key');
        $this->api_url = $options->get('api_url');
    }
    
    public function make_request($endpoint) {
        // Make API call...
    }
}
```

### Service with Multiple Dependencies
```php
<?php
namespace WPB\Services;

class EmailNotificationService {
    
    public function __construct(
        private EmailService $email,
        private TemplateService $template,
        private LoggerService $logger,
        private OptionsService $options
    ) {}
    
    public function send_notification($user_id, $type) {
        $user = get_user_by('id', $user_id);
        $template = $this->template->get($type);
        $email = $this->email->send(
            $user->user_email,
            $template['subject'],
            $template['body']
        );
        $this->logger->info("Notification sent to: {$user->user_email}");
    }
}
```

## 🧪 Best Practices

✅ **Do:**
- Use type hints everywhere
- Implement appropriate contracts
- Keep services small and focused
- Use constructor injection
- Document your services
- Write tests for services

❌ **Don't:**
- Use global variables
- Hardcode dependencies
- Create static service factories
- Mix concerns in services
- Skip documentation

## 🐛 Debugging

Enable WordPress debug mode in `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
// Logs to wp-content/debug.log
```

View plugin logs:
```bash
tail -f wp-content/plugins/wp-plugin-boilerplate/logs/plugin-2025-12-05.log
```

## 📦 Composer Commands

```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Validate composer.json
composer validate

# Show installed packages
composer show

# Check for outdated packages
composer outdated
```

## 🤝 Contributing

This is a boilerplate template. Customize it for your needs:

1. Fork or clone the repository
2. Update plugin details
3. Create your services
4. Write tests
5. Document your code

## 📝 License

MIT License - Feel free to use this boilerplate for any project.

## 🔗 Resources

- [PHP-DI Documentation](https://php-di.org/)
- [WordPress Plugin Development](https://developer.wordpress.org/plugins/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Design Patterns](https://designpatternsphp.readthedocs.io/)

## 👨‍💻 Author

**Omid Hosseini**
- Website: https://omidhosseini.info
- Email: web-dev-prjs@gmail.com
- GitHub: https://github.com/web-dev-prjs

## 📞 Support

For issues, questions, or suggestions:

1. Check the documentation files
2. Review the EXAMPLES.php
3. Visit the GitHub repository
4. Open an issue on GitHub

## 🎉 Getting Help

1. **Quick Questions?** → Check `QUICK_REFERENCE.md`
2. **How to Use DI?** → Read `DI_GUIDE.md`
3. **Architecture Questions?** → See `ARCHITECTURE.md`
4. **Code Examples?** → Review `EXAMPLES.php`
5. **Visual Understanding?** → Look at `ARCHITECTURE_DIAGRAMS.md`

## ✨ What's Included

- ✅ Dependency Injection Container (PHP-DI)
- ✅ Service-Oriented Architecture
- ✅ Interface Contracts
- ✅ 3 Built-in Services (Logger, Options, Notifications)
- ✅ Global Helper Functions
- ✅ Comprehensive Documentation
- ✅ Real-world Examples
- ✅ Best Practices Guide
- ✅ Implementation Checklist
- ✅ Architecture Diagrams
- ✅ PSR-4 Autoloading
- ✅ Composer Integration

## 🚀 Next Steps

1. ✅ Run `composer install`
2. ✅ Read `QUICK_REFERENCE.md`
3. ✅ Create your first service
4. ✅ Review `EXAMPLES.php`
5. ✅ Start building amazing plugins!

---

**Version**: 1.0.0 with Dependency Injection
**Last Updated**: December 5, 2025
**Status**: Production Ready ✅
