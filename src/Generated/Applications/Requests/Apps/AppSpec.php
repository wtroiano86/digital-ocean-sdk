<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppSpec extends Fields
{
    /**
     * @param  'atl'|'nyc'|'sfo'|'tor'|'ams'|'fra'|'lon'|'blr'|'sgp'|'syd'|Omitted  $region
     * @param  list<AppDomainSpec>|Omitted  $domains
     * @param  list<AppServiceSpec>|Omitted  $services
     * @param  list<AppStaticSiteSpec>|Omitted  $staticSites
     * @param  list<AppJobSpec>|Omitted  $jobs
     * @param  list<AppWorkerSpec>|Omitted  $workers
     * @param  list<AppFunctionsSpec>|Omitted  $functions
     * @param  list<AppDatabaseSpec>|Omitted  $databases
     */
    public function __construct(
        public string $name,
        public string|Omitted $region = Omitted::Value,
        public bool|Omitted $disableEdgeCache = Omitted::Value,
        public bool|Omitted $disableEmailObfuscation = Omitted::Value,
        public bool|Omitted $enhancedThreatControlEnabled = Omitted::Value,
        public array|Omitted $domains = Omitted::Value,
        public array|Omitted $services = Omitted::Value,
        public array|Omitted $staticSites = Omitted::Value,
        public array|Omitted $jobs = Omitted::Value,
        public array|Omitted $workers = Omitted::Value,
        public array|Omitted $functions = Omitted::Value,
        public array|Omitted $databases = Omitted::Value,
        public AppIngressSpec|Omitted $ingress = Omitted::Value,
        public AppEgressSpec|Omitted $egress = Omitted::Value,
        public AppMaintenanceSpec|Omitted $maintenance = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'region' => $this->region,
            'disable_edge_cache' => $this->disableEdgeCache,
            'disable_email_obfuscation' => $this->disableEmailObfuscation,
            'enhanced_threat_control_enabled' => $this->enhancedThreatControlEnabled,
            'domains' => $this->domains,
            'services' => $this->services,
            'static_sites' => $this->staticSites,
            'jobs' => $this->jobs,
            'workers' => $this->workers,
            'functions' => $this->functions,
            'databases' => $this->databases,
            'ingress' => $this->ingress,
            'egress' => $this->egress,
            'maintenance' => $this->maintenance,
        ];
    }
}
