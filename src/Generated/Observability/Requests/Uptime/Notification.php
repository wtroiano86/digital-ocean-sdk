<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Uptime;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class Notification extends Fields
{
    /**
     * @param  list<string>  $email
     * @param  list<NotificationSlackItem>  $slack
     */
    public function __construct(
        public array $email,
        public array $slack,
    ) {}

    public function fields(): array
    {
        return [
            'email' => $this->email,
            'slack' => $this->slack,
        ];
    }
}
