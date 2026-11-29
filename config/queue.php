<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection Name
    |--------------------------------------------------------------------------
    |
    | Hypervel's queue supports a variety of backends via a single, unified
    | API, giving you convenient access to each backend using identical
    | syntax for each. The default queue connection is defined below.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Concurrency Number
    |--------------------------------------------------------------------------
    |
    | This value determines the number of jobs that will be processed at once
    | by every worker.
    |
    */

    'concurrency' => (int) env('QUEUE_CONCURRENCY', 1),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure the connection options for every queue backend
    | used by your application. An example configuration is provided for
    | each backend supported by Hypervel. You're also free to add more.
    |
    | Drivers: "sync", "background", "deferred", "database", "beanstalkd", "sqs", "redis", "failover", "null"
    |
    | Omitting a database or Redis connection selects the corresponding
    | default connection. Database, Beanstalkd, and Redis retry timeouts
    | default to 60 seconds when omitted. Connection records for drivers
    | without named queues may omit the "queue" member. The sync, background,
    | and deferred drivers do not support configurable queue names and ignore
    | a "queue" member on their connections.
    |
    | Except for sync and database, a dispatch waits for the most recently
    | started applicable transaction and its enclosing stack to commit.
    | Database queue inserts remain in the business transaction by default;
    | enable after-commit dispatch when the queue does not share every
    | connection whose transactional data the job depends on. Failover waits
    | for every applicable transaction so failures remain in its fallback chain.
    |
    */

    'connections' => [
        'sync' => [
            'driver' => 'sync',
            'after_commit' => false,
            'outbox' => false,
        ],

        'background' => [
            'driver' => 'background',
            'after_commit' => true,
            'outbox' => false,
        ],

        'deferred' => [
            'driver' => 'deferred',
            'after_commit' => true,
            'outbox' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
            'outbox' => false,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'port' => (int) env('BEANSTALKD_QUEUE_PORT', 11300),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => true,
            'outbox' => false,
            'pool' => [
                'min_retained_objects' => 1,
                'max_objects' => 10,
                'wait_timeout' => 3.0,
                'max_lifetime' => 60.0,
                'max_idle_time' => null,
                'pool_idle_timeout' => 300.0,
            ],
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'token' => env('AWS_SESSION_TOKEN'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => true,
            'outbox' => false,
            'overflow' => [
                'enabled' => (bool) env('SQS_OVERFLOW_ENABLED', false),
                'store' => env('SQS_OVERFLOW_STORE'),
                'always' => false,
                'delete_after_processing' => true,
                'flush_on_clear' => (bool) env('SQS_OVERFLOW_FLUSH_ON_CLEAR', false),
            ],
            'pool' => [
                'min_retained_objects' => 1,
                'max_objects' => 10,
                'wait_timeout' => 3.0,
                'max_lifetime' => 60.0,
                'max_idle_time' => null,
                'pool_idle_timeout' => 300.0,
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'queue'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            // A value of 0 waits indefinitely and may delay worker shutdown.
            'block_for' => null,
            'after_commit' => true,
            'outbox' => false,
        ],

        'failover' => [
            'driver' => 'failover',
            'connections' => [
                'database',
                'deferred',
            ],
            'after_commit' => true,
            'outbox' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Transactional Outbox
    |--------------------------------------------------------------------------
    |
    | Outbox delivery stores jobs with your business transaction before sending
    | them to a durable queue. Create the table on every listed database and
    | run queue:relay. The retry timeout must exceed a full delivery batch,
    | including transport timeouts and SDK retries, to avoid early redelivery.
    |
    | Jobs opt in with viaOutbox(), ShouldQueueViaOutbox, or their connection's
    | outbox option. Local and failover queues retain after-commit behavior
    | without crash durability; an already-atomic database queue inserts directly.
    |
    */

    'outbox' => [
        'databases' => [
            env('QUEUE_OUTBOX_DATABASE', env('DB_CONNECTION', 'sqlite')),
        ],
        'table' => env('QUEUE_OUTBOX_TABLE', 'job_outbox'),
        'retry_after' => (int) env('QUEUE_OUTBOX_RETRY_AFTER', 300),
    ],

    /*
    |--------------------------------------------------------------------------
    | Job Batching
    |--------------------------------------------------------------------------
    |
    | Batches are stored in the database. Choose the database or Redis
    | driver to record the results of individual jobs in each batch.
    | Set "database" to null to use the default database connection.
    |
    */

    'batching' => [
        'driver' => env('QUEUE_BATCHING_DRIVER', 'database'),
        'redis_connection' => env('REDIS_QUEUE_BATCHING_CONNECTION', env('REDIS_QUEUE_CONNECTION', 'queue')),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
        'results_table' => 'job_batch_results',
        'deletions_table' => 'job_batch_deletions',

        // Prune finished batches and their results after the retention period.
        // Keep cleanup running to drain pending Redis result deletions, too.
        'pruning' => [
            'enabled' => (bool) env('QUEUE_BATCH_PRUNING_ENABLED', true),
            'schedule' => env('QUEUE_BATCH_PRUNING_SCHEDULE', '23 2 * * *'),
            'hours' => 24,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | These options configure the behavior of failed queue job logging so you
    | can control how and where failed jobs are stored. Hypervel ships with
    | support for storing failed jobs in a simple file or in a database.
    |
    | Supported drivers: "database", "database-uuids", "file", "null"
    |
    | Database drivers require "database" and "table". A null "database" uses
    | the default database connection. The file driver uses a "path" and
    | "limit" instead; omitting them stores up to 100 failures in
    | storage/framework/cache/failed-jobs.json.
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',

        // Keep failures available for retry unless scheduled pruning is enabled.
        'pruning' => [
            'enabled' => (bool) env('QUEUE_FAILED_JOB_PRUNING_ENABLED', false),
            'schedule' => env('QUEUE_FAILED_JOB_PRUNING_SCHEDULE', '29 4 * * *'),
            'hours' => 24,
        ],
    ],
];
