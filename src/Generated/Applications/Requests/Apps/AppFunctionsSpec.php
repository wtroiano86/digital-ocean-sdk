<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppFunctionsSpec extends Fields
{
    /**
     * @param  list<AppRouteSpec>|Omitted  $routes
     * @param  list<AppAlertSpec>|Omitted  $alerts
     * @param  list<AppVariableDefinition>|Omitted  $envs
     * @param  list<AppLogDestinationDefinition>|Omitted  $logDestinations
     */
    public function __construct(
        public string $name,
        public AppsCorsPolicy|Omitted $cors = Omitted::Value,
        public array|Omitted $routes = Omitted::Value,
        public string|Omitted $sourceDir = Omitted::Value,
        public array|Omitted $alerts = Omitted::Value,
        public array|Omitted $envs = Omitted::Value,
        public AppsGitSourceSpec|Omitted $git = Omitted::Value,
        public AppsGithubSourceSpec|Omitted $github = Omitted::Value,
        public AppsGitlabSourceSpec|Omitted $gitlab = Omitted::Value,
        public AppsBitbucketSourceSpec|Omitted $bitbucket = Omitted::Value,
        public array|Omitted $logDestinations = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'cors' => $this->cors,
            'routes' => $this->routes,
            'source_dir' => $this->sourceDir,
            'alerts' => $this->alerts,
            'envs' => $this->envs,
            'git' => $this->git,
            'github' => $this->github,
            'gitlab' => $this->gitlab,
            'bitbucket' => $this->bitbucket,
            'log_destinations' => $this->logDestinations,
        ];
    }
}
