<?php

return [

    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [

        /*
        |--------------------------------------------------------------
        | MySQL 8.x — Motor principal del sistema policial
        |--------------------------------------------------------------
        |
        | Configuración optimizada para:
        |  - UUIDs como primary keys (char 36)
        |  - Texto en español con tildes (utf8mb4)
        |  - Strict mode para detectar errores de datos temprano
        |  - Timezone UTC en el servidor, conversión en la app
        |
        */
        'mysql' => [
            'driver'         => 'mysql',
            'url'            => env('DATABASE_URL'),
            'host'           => env('DB_HOST', '127.0.0.1'),
            'port'           => env('DB_PORT', '3306'),
            'database'       => env('DB_DATABASE', 'police_system'),
            'username'       => env('DB_USERNAME', 'police_user'),
            'password'       => env('DB_PASSWORD', '1310'),
            'unix_socket'    => env('DB_SOCKET', ''),

            // Soporte completo para caracteres especiales en español
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',

            'prefix'         => '',
            'prefix_indexes' => true,

            // MySQL strict mode: rechaza datos inválidos en vez de silenciarlos
            'strict'         => true,

            'engine'         => 'InnoDB', // Soporte a FK y transacciones

            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                // Timeout de conexión: 10 segundos
                PDO::ATTR_TIMEOUT => 10,
            ]) : [],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    | Las migraciones de Laravel se rastrean en esta tabla MySQL.
    */
    'migrations' => [
        'table'  => 'migrations',
        'update_date_on_publish' => true,
    ],

];
