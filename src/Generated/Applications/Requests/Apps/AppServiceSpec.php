<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppServiceSpec extends Fields
{
    /**
     * @param  list<AppVariableDefinition>|Omitted  $envs
     * @param  list<AppLogDestinationDefinition>|Omitted  $logDestinations
     * @param  'apps-s-1vcpu-0.5gb'|'apps-s-1vcpu-1gb-fixed'|'apps-s-1vcpu-1gb'|'apps-s-1vcpu-2gb'|'apps-s-2vcpu-4gb'|'apps-d-1vcpu-0.5gb'|'apps-d-1vcpu-1gb'|'apps-d-1vcpu-2gb'|'apps-d-1vcpu-4gb'|'apps-d-2vcpu-4gb'|'apps-d-2vcpu-8gb'|'apps-d-4vcpu-8gb'|'apps-d-4vcpu-16gb'|'apps-d-8vcpu-32gb'|'basic-xxs'|'basic-xs'|'basic-s'|'basic-m'|'professional-xs'|'professional-s'|'professional-m'|'professional-1l'|'professional-l'|'professional-xl'|Omitted  $instanceSizeSlug
     * @param  'HTTP'|'HTTP2'|Omitted  $protocol
     * @param  list<int>|Omitted  $internalPorts
     * @param  list<AppRouteSpec>|Omitted  $routes
     */
    public function __construct(
        public string $name,
        public AppsGitSourceSpec|Omitted $git = Omitted::Value,
        public AppsGithubSourceSpec|Omitted $github = Omitted::Value,
        public AppsGitlabSourceSpec|Omitted $gitlab = Omitted::Value,
        public AppsBitbucketSourceSpec|Omitted $bitbucket = Omitted::Value,
        public AppsImageSourceSpec|Omitted $image = Omitted::Value,
        public string|Omitted $dockerfilePath = Omitted::Value,
        public string|Omitted $buildCommand = Omitted::Value,
        public string|Omitted $runCommand = Omitted::Value,
        public string|Omitted $sourceDir = Omitted::Value,
        public array|Omitted $envs = Omitted::Value,
        public string|Omitted $environmentSlug = Omitted::Value,
        public array|Omitted $logDestinations = Omitted::Value,
        public int|Omitted $instanceCount = Omitted::Value,
        public string|Omitted $instanceSizeSlug = Omitted::Value,
        public AppAutoscalingSpecService|Omitted $autoscaling = Omitted::Value,
        public AppsCorsPolicy|Omitted $cors = Omitted::Value,
        public AppServiceSpecHealthCheck|Omitted $healthCheck = Omitted::Value,
        public AppHealthCheckSpec|Omitted $livenessHealthCheck = Omitted::Value,
        public string|Omitted $protocol = Omitted::Value,
        public int|Omitted $httpPort = Omitted::Value,
        public array|Omitted $internalPorts = Omitted::Value,
        public array|Omitted $routes = Omitted::Value,
        public AppServiceSpecTermination|Omitted $termination = Omitted::Value,
        public AppInsightsSpec|Omitted $insights = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'git' => $this->git,
            'github' => $this->github,
            'gitlab' => $this->gitlab,
            'bitbucket' => $this->bitbucket,
            'image' => $this->image,
            'dockerfile_path' => $this->dockerfilePath,
            'build_command' => $this->buildCommand,
            'run_command' => $this->runCommand,
            'source_dir' => $this->sourceDir,
            'envs' => $this->envs,
            'environment_slug' => $this->environmentSlug,
            'log_destinations' => $this->logDestinations,
            'instance_count' => $this->instanceCount,
            'instance_size_slug' => $this->instanceSizeSlug,
            'autoscaling' => $this->autoscaling,
            'cors' => $this->cors,
            'health_check' => $this->healthCheck,
            'liveness_health_check' => $this->livenessHealthCheck,
            'protocol' => $this->protocol,
            'http_port' => $this->httpPort,
            'internal_ports' => $this->internalPorts,
            'routes' => $this->routes,
            'termination' => $this->termination,
            'insights' => $this->insights,
        ];
    }
}
