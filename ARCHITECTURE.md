# WordPress Plugin Boilerplate - Best Practices & Architecture

This guide covers best practices for using Dependency Injection in your WordPress plugin development.

## Architecture Overview

```
┌─────────────────────────────────────────────────┐
│           WordPress Core                        │
└────────────────────┬────────────────────────────┘
                     │
┌────────────────────▼────────────────────────────┐
│    Plugin Bootstrap (wp-plugin-boilerplate.php) │
└────────────────────┬────────────────────────────┘
                     │
┌────────────────────▼────────────────────────────┐
│    App Class (Initializes Container)            │
└────────────────────┬────────────────────────────┘
                     │
┌────────────────────▼────────────────────────────┐
│    DI Container (PHP-DI)                        │
└────────────────────┬────────────────────────────┘
                     │
        ┌────────────┼────────────┐
        │            │            │
    ┌───▼──┐    ┌───▼──┐    ┌───▼──┐
    │Core  │    │App   │    │User  │
    │Srvcs │    │Srvcs │    │Srvcs │
    └──────┘    └──────┘    └──────┘
```

## Design Principles

### 1. Single Responsibility Principle (SRP)
Each service should have a single, well-defined responsibility.

**❌ Bad:**
```php
class PluginManager {
    public function handle_options() {}
    public function send_emails() {}
    public function log_events() {}
    public function manage_users() {}
}
```

**✅ Good:**
```php
class OptionsService { public function get() {} }
class EmailService { public function send() {} }
class LoggerService { public function log() {} }
class UserService { public function get_user() {} }
```

### 2. Dependency Inversion Principle (DIP)
Depend on abstractions (interfaces), not concrete implementations.

**❌ Bad:**
```php
class ReportGenerator {
    public function __construct() {
        $this->db = new MySQLDatabase(); // Hard dependency
    }
}
```

**✅ Good:**
```php
interface Database {
    public function query($sql);
}

class ReportGenerator {
    public function __construct(Database $db) {
        $this->db = $db; // Depends on interface
    }
}
```

### 3. Open/Closed Principle (OCP)
Open for extension, closed for modification.

**Using contracts to extend functionality:**
```php
// Base implementation
interface PaymentGateway {
    public function process($amount);
}

// Extended implementations
class StripeGateway implements PaymentGateway {
    public function process($amount) { /* ... */ }
}

class PayPalGateway implements PaymentGateway {
    public function process($amount) { /* ... */ }
}
```

## Service Organization

### Core Services
Essential plugin services (already implemented):
- `Enqueue` - Handle CSS/JS enqueuing
- `ActionLink` - Plugin action links

### Application Services (extends Core)
Custom business logic services:
- `NotificationService` - Admin notifications
- `OptionsService` - WordPress options management
- `LoggerService` - Plugin logging

### Domain Services (your custom services)
Business domain specific services:
- `UserService` - User operations
- `PostService` - Post operations
- `ApiService` - External API calls

## Naming Conventions

### Service Classes
Use descriptive names ending with `Service`:
```php
// Correct
OptionsService
LoggerService
NotificationService

// Avoid
Options
Logger
Notification
```

### Interface/Contract Names
Use adjective-based names or suffixes:
```php
// Correct
Hookable
Registrable
Bootable
Cacheable
Loggable

// Avoid
HookInterface
CanRegister
ShouldBoot
```

### Configuration Keys
Use snake_case for DI container keys:
```php
// Correct
'options_service'
'logger_service'
'notification_service'

// Avoid
'optionsService'
'LoggerService'
'NOTIFICATION'
```

## Dependency Injection Patterns

### 1. Constructor Injection (Recommended)
Inject dependencies through the constructor:

```php
class UserNotifier {
    public function __construct(
        private EmailService $email,
        private LoggerService $logger,
        private OptionsService $options
    ) {}
}
```

**Pros:**
- Dependencies are clear and explicit
- Immutable after construction
- Easier to test

### 2. Setter Injection
For optional dependencies:

```php
class ReportGenerator {
    private LoggerService $logger;
    
    public function set_logger(LoggerService $logger): void {
        $this->logger = $logger;
    }
}
```

**Use when:**
- Dependency is optional
- Circular dependencies exist

### 3. Interface Injection
Services implement an interface to receive dependencies:

```php
interface LoggerAware {
    public function set_logger(LoggerService $logger): void;
}

class MyService implements LoggerAware {
    public function set_logger(LoggerService $logger): void {
        $this->logger = $logger;
    }
}
```

## Configuration Management

### Environment-Based Configuration
```php
// In includes/Container/Config.php
private static function get_definitions(): array {
    $env = wp_get_environment_type();
    
    return [
        'cache_enabled' => 'production' === $env,
        'debug_mode' => 'development' === $env,
    ];
}
```

### Options-Based Configuration
```php
class ApiService {
    public function __construct(OptionsService $options) {
        $this->api_key = $options->get('api_key');
        $this->api_url = $options->get('api_url');
    }
}
```

### Lazy Loading
Load services only when needed:

```php
$definitions['heavy_service'] = \DI\factory(function(Container $c) {
    // This only executes if the service is requested
    return new HeavyService($c->get('dependency'));
});
```

## Testing Services

### Unit Testing
Services should be testable in isolation:

```php
class OptionsServiceTest extends TestCase {
    private OptionsService $service;
    
    protected function setUp(): void {
        $this->service = new OptionsService();
    }
    
    public function test_get_option() {
        add_option('wpb_test_key', 'test_value');
        $result = $this->service->get('test_key');
        $this->assertEquals('test_value', $result);
    }
}
```

### Mocking Services
```php
$mock_logger = $this->createMock(LoggerService::class);
$mock_logger->expects($this->once())
    ->method('info')
    ->with('Test message');

$service = new MyService($mock_logger);
$service->do_something();
```

## Performance Optimization

### 1. Service Caching
The DI container caches singleton services by default:

```php
// Singleton (reused)
'logger' => \DI\create(LoggerService::class),

// Prototype (new instance each time)
'request' => \DI\factory(function() {
    return new Request();
}),
```

### 2. Lazy Dependencies
Only instantiate services when needed:

```php
add_action('admin_menu', function() {
    // Service only instantiated when admin menu is accessed
    $admin = \WPB\service('admin_service');
    $admin->setup();
});
```

### 3. Service Locator Pattern (Use Sparingly)
For truly optional dependencies:

```php
class OptionalService {
    public function __construct(private Container $container) {}
    
    public function maybe_log($message) {
        if ($this->container->has('logger')) {
            $this->container->get('logger')->info($message);
        }
    }
}
```

## Error Handling

### Service Not Found
```php
use DI\NotFoundException;

try {
    $service = App::get_service('unknown_service');
} catch (NotFoundException $e) {
    // Handle gracefully
    error_log('Service not found: ' . $e->getMessage());
}
```

### Circular Dependencies
Avoid circular dependencies using interfaces:

```php
// Bad: Circular
class ServiceA {
    public function __construct(ServiceB $b) {}
}
class ServiceB {
    public function __construct(ServiceA $a) {}
}

// Good: Use interface
interface Logger {}
class ServiceA {
    public function __construct(Logger $logger) {}
}
class ServiceB {
    public function __construct(Logger $logger) {}
}
```

## Common Patterns

### Factory Pattern
```php
$definitions['cache'] = \DI\factory(function(Container $c) {
    $driver = $c->get('config')->get('cache.driver');
    
    return match($driver) {
        'redis' => new RedisCache(),
        'memcached' => new MemcachedCache(),
        default => new TransientCache(),
    };
});
```

### Strategy Pattern
```php
interface PaymentStrategy {
    public function pay($amount);
}

class PaymentProcessor {
    public function __construct(private PaymentStrategy $strategy) {}
    
    public function process($amount) {
        return $this->strategy->pay($amount);
    }
}
```

### Observer Pattern
```php
interface EventListener {
    public function handle(Event $event);
}

class EventDispatcher {
    private array $listeners = [];
    
    public function subscribe(string $event, EventListener $listener) {
        $this->listeners[$event][] = $listener;
    }
    
    public function dispatch(string $event, Event $data) {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener->handle($data);
        }
    }
}
```

## Migration from Old Code

### Step 1: Create Services for Related Functions
```php
// Old: Scattered functions
function get_plugin_option($key) {}
function set_plugin_option($key, $value) {}

// New: Encapsulated in service
class OptionsService {
    public function get($key) {}
    public function set($key, $value) {}
}
```

### Step 2: Register in Container
```php
$definitions['options'] = \DI\create(OptionsService::class);
```

### Step 3: Replace Usage Gradually
```php
// Old
$value = get_plugin_option('key');

// New
$options = \WPB\options();
$value = $options->get('key');
```

## Security Considerations

1. **Validate All Inputs**
```php
class OptionsService {
    public function set(string $key, $value): bool {
        if (!$this->validate_key($key)) {
            return false;
        }
        return update_option($this->prefix_key($key), $value);
    }
}
```

2. **Use Nonces for Actions**
```php
class AdminService implements Hookable {
    public function hooks(): void {
        add_action('admin_post_save_settings', [$this, 'save_settings']);
    }
    
    public function save_settings() {
        check_admin_referer('wpb_save_settings_nonce');
        // Process...
    }
}
```

3. **Escape Output**
```php
class NotificationService {
    public function display_notices(): void {
        foreach ($this->notices as $notice) {
            echo wp_kses_post($notice['message']);
        }
    }
}
```

## Debugging

### Enable Debug Mode
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

// Logs to wp-content/debug.log
$logger = \WPB\logger();
$logger->debug('Debug information');
```

### Container Analysis
```php
$container = \WPB\container();

// Get all defined services
$definitions = $container->getDefinitions();

// Check if service exists
if ($container->has('my_service')) {
    // Service is available
}
```

## Further Reading

- [PHP-DI Documentation](https://php-di.org/)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Design Patterns in PHP](https://designpatternsphp.readthedocs.io/)
- [WordPress Plugin Development](https://developer.wordpress.org/plugins/)
