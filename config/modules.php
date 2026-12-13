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
    | The modules listed here stay installed but are not loaded: none of
    | their service providers, routes, configuration, views, migrations
    | or commands are registered. Workers read this list as they boot.
    | List short module names (for example "billing", not "modules/billing").
    |
    */

    'disabled' => env_array('MODULES_DISABLED'),
];
