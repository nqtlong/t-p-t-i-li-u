<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | Mặc định Laravel sẽ dùng guard "web" và provider "users".
    | Bạn có thể đổi mặc định này nếu muốn.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Bạn có thể định nghĩa nhiều guard cho từng nhóm người dùng khác nhau.
    | "web" dành cho khách hàng, "admin" dành cho quản trị viên.
    |
    */

    'guards' => [
        // Guard mặc định cho khách hàng
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Guard riêng cho admin
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Provider xác định cách lấy thông tin người dùng từ database.
    | Ở đây cả users và admins cùng dùng bảng users,
    | nhưng bạn có thể tách model riêng nếu sau này cần.
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Model cho khách hàng
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Model cho admin (dựa theo role_id)
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */

    'password_timeout' => 10800,

];
