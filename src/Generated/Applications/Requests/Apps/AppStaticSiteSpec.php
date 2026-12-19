<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Apps;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class AppStaticSiteSpec extends Fields
{
    /**
     * @param  list<AppVariableDefinition>|Omitted  $envs
     * @param  list<AppLogDestinationDefinition>|Omitted  $logDestinations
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
        public string|Omitted $indexDocument = Omitted::Value,
        public string|Omitted $errorDocument = Omitted::Value,
        public string|Omitted $catchallDocument = Omitted::Value,
        public string|Omitted $outputDir = Omitted::Value,
        public AppsCorsPolicy|Omitted $cors = Omitted::Value,
        public array|Omitted $routes = Omitted::Value,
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
            'index_document' => $this->indexDocument,
            'error_document' => $this->errorDocument,
            'catchall_document' => $this->catchallDocument,
            'output_dir' => $this->outputDir,
            'cors' => $this->cors,
            'routes' => $this->routes,
        ];
    }
}
