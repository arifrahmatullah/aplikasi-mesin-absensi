<?php

return [
    /*
     * URL lengkap server yang dikonfigurasi di mesin ZKTeco.
     * Set ICLOCK_SERVER di .env — contoh: http://192.168.1.100:8765
     */
    'server' => env('ICLOCK_SERVER', env('APP_URL', 'http://localhost')),
];
