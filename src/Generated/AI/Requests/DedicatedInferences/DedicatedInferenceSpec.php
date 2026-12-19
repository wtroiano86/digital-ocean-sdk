<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\DedicatedInferences;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class DedicatedInferenceSpec extends Fields
{
    /**
     * @param  'atl1'|'nyc2'|'tor1'  $region
     * @param  list<ModelDeploymentSpec>  $modelDeployments
     */
    public function __construct(
        public int $version,
        public string $name,
        public string $region,
        public DedicatedInferenceSpecVpc $vpc,
        public bool $enablePublicEndpoint,
        public array $modelDeployments,
    ) {}

    public function fields(): array
    {
        return [
            'version' => $this->version,
            'name' => $this->name,
            'region' => $this->region,
            'vpc' => $this->vpc,
            'enable_public_endpoint' => $this->enablePublicEndpoint,
            'model_deployments' => $this->modelDeployments,
        ];
    }
}
