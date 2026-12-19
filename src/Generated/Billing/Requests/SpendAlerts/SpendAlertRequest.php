<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\SpendAlerts;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class SpendAlertRequest extends Fields
{
    /**
     * @param  list<int>  $milestonesPercentages
     */
    public function __construct(
        public string $name,
        public string $thresholdAmount,
        public array $milestonesPercentages,
        public SpendAlertRequestScope|Omitted $scope = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'threshold_amount' => $this->thresholdAmount,
            'milestones_percentages' => $this->milestonesPercentages,
            'scope' => $this->scope,
        ];
    }
}
