# WordPress Plugin Boilerplate - Architecture Diagrams

## 1. Plugin Initialization Flow

```
┌─────────────────────────────────────────────────────────────────┐
│  WordPress Core Loads                                           │
└──────────────────────┬──────────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────────┐
│  wp-plugin-boilerplate.php (Bootstrap)                          │
│  ├─ Load constants                                              │
│  ├─ Check vendor/autoload.php                                   │
│  └─ Load Helpers.php                                            │
└──────────────────────┬──────────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────────┐
│  App::run()                                                      │
│  ├─ Build DI Container (Container/Config.php)                   │
│  ├─ Initialize Services                                         │
│  ├─ Register Modules                                            │
│  └─ Call boot() on Bootable services                            │
└──────────────────────┬──────────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────────┐
│  All Services Initialized and Ready                             │
│  ├─ WordPress hooks registered                                  │
│  ├─ Options available                                           │
│  └─ Logger ready                                                │
└─────────────────────────────────────────────────────────────────┘
```

## 2. Dependency Injection Flow

```
                    ┌─────────────────────┐
                    │   DI Container      │
                    │  (PHP-DI)           │
                    └──────────┬──────────┘
                               │
                ┌──────────────┼──────────────┐
                │              │              │
        ┌───────▼────┐  ┌──────▼──────┐ ┌───▼────────┐
        │  Services  │  │  Contracts  │ │  Factory   │
        │  (Concrete)│  │ (Interfaces)│ │  Functions │
        └────────────┘  └─────────────┘ └────────────┘
                │              │              │
                └──────────────┼──────────────┘
                               │
        ┌──────────────────────▼─────────────────────┐
        │  Service Instantiation with Dependencies   │
        │  LoggerService(OptionsService $options)   │
        └────────────────────────────────────────────┘
```

## 3. Service Request Flow

```
User Code (Action/Filter)
        │
        ▼
Helper Function: WPB\service('logger')
        │
        ▼
App::get_service('logger')
        │
        ▼
Container::get('logger')
        │
        ▼
Create LoggerService with Dependencies
        │
        ├─> Resolved Dependency 1
        ├─> Resolved Dependency 2
        └─> Resolved Dependency N
        │
        ▼
Return Cached Singleton Instance
        │
        ▼
Use Service
```

## 4. Container Architecture

```
┌───────────────────────────────────────────────────┐
│          PHP-DI Container                         │
├───────────────────────────────────────────────────┤
│                                                   │
│  ┌─────────────────────────────────────────────┐ │
│  │  Service Definitions (Config.php)           │ │
│  │  ├─ 'logger' => LoggerService::class        │ │
│  │  ├─ 'options' => OptionsService::class      │ │
│  │  ├─ 'notifications' => NotificationSvc::cls│ │
│  │  └─ 'my_service' => MyService::class        │ │
│  └─────────────────────────────────────────────┘ │
│                     │                             │
│                     ▼                             │
│  ┌─────────────────────────────────────────────┐ │
│  │  Singleton Cache                            │ │
│  │  ├─ 'logger' => LoggerService instance     │ │
│  │  ├─ 'options' => OptionsService instance   │ │
│  │  └─ ...                                     │ │
│  └─────────────────────────────────────────────┘ │
│                                                   │
└───────────────────────────────────────────────────┘
```

## 5. Service Hierarchy

```
                    ┌──────────────┐
                    │  WordPress   │
                    └────────┬─────┘
                             │
            ┌────────────────┼────────────────┐
            │                │                │
      ┌─────▼──────┐  ┌──────▼──────┐ ┌──────▼──────┐
      │  Core      │  │  Services   │ │  Your Custom│
      │  Services  │  │  (Built-in) │ │  Services   │
      ├────────────┤  ├─────────────┤ ├─────────────┤
      │ Enqueue    │  │ Logger      │ │ MyService   │
      │ ActionLink │  │ Options     │ │ ApiService  │
      └────────────┘  │ Notif.      │ │ UserService │
                      └─────────────┘ └─────────────┘
                             │                │
                             └────────┬───────┘
                                      │
                            ┌─────────▼──────────┐
                            │   Your Plugin      │
                            │   Functionality    │
                            └────────────────────┘
```

## 6. Module Registration Flow

```
App::run()
    │
    ├─> apply_filters('wpb_base_modules_endpoint', [])
    │   │
    │   └─> Returns array of module classes
    │
    └─> register_modules($modules)
        │
        ├─> Loop through each module
        │
        ├─> For each module:
        │   │
        │   ├─> Check class exists
        │   │
        │   ├─> Get/Create from container
        │   │
        │   ├─> If implements Hookable:
        │   │   └─> Call hooks()
        │   │
        │   ├─> If has build() method:
        │   │   └─> Call build()
        │   │
        │   └─> Handle exceptions
        │
        └─> All services initialized
```

## 7. Hook Registration Pattern

```
┌──────────────────────────────────────┐
│  Service implements Hookable         │
└──────────────┬───────────────────────┘
               │
               ▼
        ┌──────────────────┐
        │  hooks() method  │
        └──────┬───────────┘
               │
        ┌──────┼──────────┐
        │      │          │
    ┌───▼──┐ ┌─▼───┐ ┌────▼──┐
    │add   │ │add  │ │ apply  │
    │action│ │filter│ │filters │
    └──────┘ └─────┘ └───────┘
        │      │          │
        └──────┼──────────┘
               │
        ┌──────▼──────────────┐
        │  WordPress Hooks    │
        │  Registered         │
        └─────────────────────┘
```

## 8. Data Flow: Options Management

```
┌─────────────────────────────┐
│  User Code                  │
│  WPB\options()->get('key')  │
└──────────────┬──────────────┘
               │
               ▼
      ┌────────────────────┐
      │  OptionsService    │
      │  get($key, $def)   │
      └──────┬─────────────┘
             │
             ▼
      ┌────────────────────┐
      │  Prefix Key        │
      │  'wpb_' . $key     │
      └──────┬─────────────┘
             │
             ▼
      ┌────────────────────┐
      │  get_option()      │
      │  WordPress API     │
      └──────┬─────────────┘
             │
             ▼
      ┌────────────────────┐
      │  Fetch from DB     │
      │  wp_options table  │
      └──────┬─────────────┘
             │
             ▼
      ┌────────────────────┐
      │  Return Value      │
      │  To User Code      │
      └────────────────────┘
```

## 9. Logging Flow

```
┌────────────────────────────────────────┐
│  User Code                             │
│  WPB\logger()->info('message')         │
└──────────────┬─────────────────────────┘
               │
               ▼
        ┌──────────────────┐
        │  LoggerService   │
        │  info($message)  │
        └──────┬───────────┘
               │
               ├─> Check WP_DEBUG
               │   (for debug level)
               │
               ├─> Build log message
               │   [YYYY-MM-DD HH:MM:SS]
               │   [LEVEL]
               │   Message text
               │
               ├─> Get log directory
               │   /plugins/.../logs/
               │
               ├─> Create daily log
               │   plugin-YYYY-MM-DD.log
               │
               └─> Write to file
                   error_log()
```

## 10. Error Handling Flow

```
Try to get service from container
           │
    ┌──────┴──────┐
    │             │
 Success      NotFoundException
    │             │
    ▼             ▼
Return      Check if can gracefully
Service     handle missing service
    │             │
    │        ┌────┴────┐
    │        │          │
    │     Fall back   Skip
    │     to default  functionality
    │        │
    │        ▼
    └───► Return to User
```

## 11. Plugin Lifecycle

```
┌─────────────────────────────────┐
│  Plugin Activation              │
│  register_activation_hook()     │
└────────────┬────────────────────┘
             │
             ▼
      ┌──────────────────────┐
      │  Activate::activate()│
      │  - Create tables     │
      │  - Set up options    │
      │  - Initialize data   │
      └──────────┬───────────┘
                 │
      ┌──────────┴──────────┐
      │                     │
      ▼                     ▼
┌─────────────────┐  ┌─────────────────┐
│  Plugin Active  │  │  Plugin in Use  │
│  Services ready │  │  Hooks active   │
└─────────────────┘  └────────┬────────┘
                              │
                              ▼
                      ┌──────────────────────┐
                      │  Plugin Deactivation │
                      │  deregister_hook()   │
                      └──────┬───────────────┘
                             │
                             ▼
                      ┌──────────────────────┐
                      │ Deactivate::deactivate()
                      │ - Remove tables      │
                      │ - Clean up options   │
                      │ - Delete temp data   │
                      └──────────────────────┘
```

## 12. Service Dependency Graph

```
                        ┌──────────────┐
                        │ WordPress    │
                        │ (Global)     │
                        └──────┬───────┘
                               │
        ┌──────────────────────┼──────────────────────┐
        │                      │                      │
    ┌───▼─────┐         ┌─────▼───┐          ┌───────▼──┐
    │ Logger  │         │ Options │          │Notif     │
    │ Service │         │ Service │          │ Service  │
    └────┬────┘         └────┬────┘          └────┬─────┘
         │                   │                    │
         └───────────┬───────┴────────────┬───────┘
                     │                    │
              ┌──────▼─────────────────────▼──────┐
              │  Your Custom Services             │
              │  (depend on core services)        │
              └──────────────────────────────────┘
                     │
              ┌──────▼──────────┐
              │  Plugin Feature │
              │  Implementation │
              └─────────────────┘
```

## 13. Request Lifecycle

```
WordPress Action/Filter Triggered
           │
           ▼
   ┌───────────────┐
   │ Hook Callback │ (Your service method)
   │ (Hookable)    │
   └───────┬───────┘
           │
    ┌──────▼──────────┐
    │ Inject Services │ (Constructor already done)
    │ Use Services    │
    └───────┬─────────┘
            │
     ┌──────▼─────────┐
     │ Service Logic  │
     │ - Get options  │
     │ - Log event    │
     │ - Send notice  │
     └───────┬────────┘
             │
      ┌──────▼───────┐
      │ Return Result│
      └───────┬──────┘
              │
      ┌───────▼─────────┐
      │ To WordPress    │
      │ Processing      │
      └─────────────────┘
```

## 14. Service Resolution Order

```
Container receives request for service
            │
            ▼
    Check if in cache
    (singleton)
            │
       ┌────┴────┐
       │          │
    Found   Not Found
       │          │
       │          ▼
       │    Get definition
       │          │
       │          ▼
       │    Check dependencies
       │          │
       │    ┌─────┴──────┐
       │    │            │
       │  Has      No dependencies
       │  deps          │
       │    │           │
       │    ▼           │
       │  Resolve       │
       │  each      ┌───┴──┐
       │  dependency    │
       │    │           │
       │    └─────┬─────┘
       │          │
       │          ▼
       │    Instantiate service
       │          │
       │          ▼
       │    Cache in singleton
       │          │
       └────┬─────┘
            │
            ▼
       Return instance
```

---

These diagrams help visualize how the Dependency Injection system works in your WordPress plugin boilerplate.
