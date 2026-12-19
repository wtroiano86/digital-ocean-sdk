<?php

declare(strict_types=1);

return [
    'token' => env('DIGITALOCEAN_TOKEN', ''),
    'timeout' => (int) env('DIGITALOCEAN_TIMEOUT', 30),
];
