protected $routeMiddleware = [
    // ... other middleware
    'role' => \App\Http\Middleware\RoleMiddleware::class,
    'is_admin' => \App\Http\Middleware\IsAdmin::class,
];