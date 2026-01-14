<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ===== Spatie Permission alias (deteksi otomatis namespace) =====
        $nsSingular  = '\Spatie\Permission\Middleware';   // ✅ mayoritas versi
        $nsPlural    = '\Spatie\Permission\Middlewares';  // beberapa versi lama

        $RoleClass         = class_exists($nsSingular.'\RoleMiddleware')
                                ? $nsSingular.'\RoleMiddleware'
                                : $nsPlural.'\RoleMiddleware';

        $PermClass         = class_exists($nsSingular.'\PermissionMiddleware')
                                ? $nsSingular.'\PermissionMiddleware'
                                : $nsPlural.'\PermissionMiddleware';

        $RoleOrPermClass   = class_exists($nsSingular.'\RoleOrPermissionMiddleware')
                                ? $nsSingular.'\RoleOrPermissionMiddleware'
                                : $nsPlural.'\RoleOrPermissionMiddleware';

        $middleware->alias([
            'role'               => $RoleClass,
            'permission'         => $PermClass,
            'role_or_permission' => $RoleOrPermClass,
        ]);
        // ================================================================
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // kustom exception handler (opsional)
    })
    ->create();
