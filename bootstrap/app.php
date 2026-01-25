<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Router;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
    using: function (Router $router) {
        $router->middleware('api')
               ->prefix('api')
               ->group(base_path('routes/api.php'));

        $router->middleware('web')
               ->group(function () {
                   require base_path('routes/web.php');

                   $roleRoutesPath = base_path('routes/roles');
                   if (is_dir($roleRoutesPath)) {
                       foreach (glob($roleRoutesPath . '/*.php') as $file) {
                           require $file;
                       }
                   }
               });
    }
)
    ->withMiddleware(function (Middleware $middleware) {
        // === GLOBAL ===
        $middleware->append([
            \Illuminate\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);

        // === WEB GROUP ===
        $middleware->web(append: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\CheckInstallation::class,
             \App\Http\Middleware\SyncRolesFromAssignments::class, // <-- KEMBALIKAN BARIS INI
             \App\Http\Middleware\ReadOnlyIfEmployeeExited::class,
            \App\Http\Middleware\LogActivity::class,
             //\App\Http\Middleware\EnsureActiveAcademicYear::class,

        ]);

        // === ALIAS (untuk dipakai di routes) ===
        $middleware->alias([
            // kalau kamu PUNYA App\Http\Middleware\Authenticate gunakan itu.
            // jika tidak ada, pakai bawaan framework:
            'auth'               => \Illuminate\Auth\Middleware\Authenticate::class,

            'verified'           => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

            // Spatie (perhatikan: \Middleware, bukan \Middlewares)
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // alias kustommu (pastikan file-nya ADA)
            'active_year'        => \App\Http\Middleware\EnsureActiveAcademicYear::class,
            'employee_readonly'  => \App\Http\Middleware\ReadOnlyIfEmployeeExited::class,
            'sync_roles'         => \App\Http\Middleware\SyncRolesFromAssignments::class,
            'block_readonly'     => \App\Http\Middleware\BlockIfRoleReadonly::class,
            'payment.lock'       => \App\Http\Middleware\PaymentLockMiddleware::class,

            'pip.fy' => \App\Http\Middleware\SetPipFiscalYear::class,
            'yayasan_api'       => \App\Http\Middleware\VerifyYayasanApiKey::class,
            'school.api'         => \App\Http\Middleware\SchoolApiMiddleware::class,
            'school_transfer_api' => \App\Http\Middleware\VerifySchoolApiKey::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
