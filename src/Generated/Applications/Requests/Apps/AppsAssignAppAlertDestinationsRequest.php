<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppsAssignAppAlertDestinationsRequest extends Fields
{
    /**
     * @param  list<string>|Omitted  $emails
     * @param  list<AppAlertSlackWebhook>|Omitted  $slackWebhooks
     */
    public function __construct(
        public array|Omitted $emails = Omitted::Value,
        public array|Omitted $slackWebhooks = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'emails' => $this->emails,
            'slack_webhooks' => $this->slackWebhooks,
        ];
    }
}
