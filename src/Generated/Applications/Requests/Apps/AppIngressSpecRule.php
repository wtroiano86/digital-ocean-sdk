<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppIngressSpecRule extends Fields
{
    public function __construct(
        public AppIngressSpecRuleMatch|Omitted $match = Omitted::Value,
        public AppsCorsPolicy|Omitted $cors = Omitted::Value,
        public AppIngressSpecRuleRoutingComponent|Omitted $component = Omitted::Value,
        public AppIngressSpecRuleRoutingRedirect|Omitted $redirect = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'match' => $this->match,
            'cors' => $this->cors,
            'component' => $this->component,
            'redirect' => $this->redirect,
        ];
    }
}
