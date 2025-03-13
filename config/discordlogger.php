<?php

return [
    'webhook_urls' => [
        'default' => env('DISCORD_LOGGER_WEBHOOK'),
        'scheduler' => env('DISCORD_SCHEDULER_WEBHOOK'),
    ],
];
