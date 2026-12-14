<?php

return [
    // Set SKL_ASYNC_QUEUE=true in .env when running `php artisan queue:listen`
    'async_queue' => env('SKL_ASYNC_QUEUE', false),

    'chunk_size_bytes' => 2 * 1024 * 1024, // 2 MB chunks for low-spec & unstable networks
];
