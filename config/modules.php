<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Module Location
    |--------------------------------------------------------------------------
    |
    | This is the directory, relative to the application's base path, that
    | holds your application's modules. The "make:module" command creates
    | new modules here, and "module:sync" installs the modules it finds.
    |
    */

    'path' => 'modules',

    /*
    |--------------------------------------------------------------------------
    | Module Naming
    |--------------------------------------------------------------------------
    |
    | New modules are created as Composer packages named "vendor/name" and
    | their classes are placed under this root namespace. If you plan to
    | publish your modules, you may change these to your own names.
    |
    */

    'vendor' => 'modules',

    'namespace' => 'Modules',

    /*
    |--------------------------------------------------------------------------
    | Disabled Modules
    |--------------------------------------------------------------------------
    |
    | Modules listed here by name ("billing", not "modules/billing") stay
    | installed but unloaded: none of their service providers, routes,
    | configuration, views, migrations or commands are registered.
    | Workers read this list as they boot.
    |
    */

    'disabled' => env_array('MODULES_DISABLED'),
];
