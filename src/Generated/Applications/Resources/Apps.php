<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Apps\AppMetricsBandwidthUsageRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppPropose;
use WTroiano\DigitalOcean\Requests\Apps\AppsAssignAppAlertDestinationsRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppsCreateAppRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppsCreateDeploymentRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppsRestartRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppsRollbackAppRequest;
use WTroiano\DigitalOcean\Requests\Apps\AppsUpdateAppRequest;

final readonly class Apps
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/apps
     *
     * @return Response<array{'apps'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?bool $withProjects = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'apps'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps',
            ['page' => $page, 'per_page' => $perPage, 'with_projects' => $withProjects],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/apps
     *
     * @param  'application/json'|'application/yaml'|null  $accept
     * @return Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}>
     */
    public function create(
        AppsCreateAppRequest $body,
        ?string $accept = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps',
            [],
            ['Accept' => $accept],
            $body,
            $options,
            'application/json',
            true,
            'apps_create',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/apps/metrics/bandwidth_daily
     *
     * @return Response<array{'app_bandwidth_usage'?: list<array<string, mixed>>, 'date'?: string}>
     */
    public function listMetricsBandwidthDaily(
        AppMetricsBandwidthUsageRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app_bandwidth_usage'?: list<array<string, mixed>>, 'date'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/metrics/bandwidth_daily',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_list_metrics_bandwidth_daily',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/apps/propose
     *
     * @return Response<array{'app_is_static'?: bool, 'app_name_available'?: bool, 'app_name_suggestion'?: string, 'existing_static_apps'?: string, 'spec'?: array{'name': string, 'region'?: string, 'disable_edge_cache'?: bool, 'disable_email_obfuscation'?: bool, 'enhanced_threat_control_enabled'?: bool, 'domains'?: list<array<string, mixed>>, 'services'?: list<array<string, mixed>>, 'static_sites'?: list<array<string, mixed>>, 'jobs'?: list<array<string, mixed>>, 'workers'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'databases'?: list<array<string, mixed>>, 'ingress'?: array<string, mixed>, 'egress'?: array<string, mixed>, 'maintenance'?: array<string, mixed>, 'vpc'?: array<string, mixed>}, 'app_cost'?: int, 'app_tier_downgrade_cost'?: int}>
     */
    public function validateAppSpec(
        AppPropose $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app_is_static'?: bool, 'app_name_available'?: bool, 'app_name_suggestion'?: string, 'existing_static_apps'?: string, 'spec'?: array{'name': string, 'region'?: string, 'disable_edge_cache'?: bool, 'disable_email_obfuscation'?: bool, 'enhanced_threat_control_enabled'?: bool, 'domains'?: list<array<string, mixed>>, 'services'?: list<array<string, mixed>>, 'static_sites'?: list<array<string, mixed>>, 'jobs'?: list<array<string, mixed>>, 'workers'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'databases'?: list<array<string, mixed>>, 'ingress'?: array<string, mixed>, 'egress'?: array<string, mixed>, 'maintenance'?: array<string, mixed>, 'vpc'?: array<string, mixed>}, 'app_cost'?: int, 'app_tier_downgrade_cost'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/propose',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_validate_appSpec',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/apps/regions
     *
     * @return Response<array{'regions'?: list<array<string, mixed>>}>
     */
    public function listRegions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'regions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/regions',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_regions',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/apps/tiers/instance_sizes
     *
     * @return Response<array{'discount_percent'?: float, 'instance_sizes'?: list<array<string, mixed>>}>
     */
    public function listInstanceSizes(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'discount_percent'?: float, 'instance_sizes'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/tiers/instance_sizes',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_instanceSizes',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/apps/tiers/instance_sizes/{slug}
     *
     * @return Response<array{'instance_size'?: array{'bandwidth_allowance_gib'?: string, 'cpu_type'?: string, 'cpus'?: string, 'deprecation_intent'?: bool, 'memory_bytes'?: string, 'name'?: string, 'scalable'?: bool, 'single_instance_only'?: bool, 'slug'?: string, 'tier_downgrade_to'?: string, 'tier_slug'?: string, 'tier_upgrade_to'?: string, 'usd_per_month'?: string, 'usd_per_second'?: string}}>
     */
    public function getInstanceSize(
        string $slug,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'instance_size'?: array{'bandwidth_allowance_gib'?: string, 'cpu_type'?: string, 'cpus'?: string, 'deprecation_intent'?: bool, 'memory_bytes'?: string, 'name'?: string, 'scalable'?: bool, 'single_instance_only'?: bool, 'slug'?: string, 'tier_downgrade_to'?: string, 'tier_slug'?: string, 'tier_upgrade_to'?: string, 'usd_per_month'?: string, 'usd_per_second'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/tiers/instance_sizes/'.Transport::segment($slug),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_instanceSize',
            ['slug' => $slug],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/alerts
     *
     * @return Response<array{'alerts'?: list<array<string, mixed>>}>
     */
    public function listAlerts(
        string $appId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alerts'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/alerts',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_alerts',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/alerts/{alert_id}/destinations
     *
     * @return Response<array{'alert'?: array{'id'?: string, 'component_name'?: string, 'spec'?: array<string, mixed>, 'emails'?: list<string>, 'slack_webhooks'?: list<array<string, mixed>>, 'phase'?: string, 'progress'?: array<string, mixed>}}>
     */
    public function assignAlertDestinations(
        string $appId,
        string $alertId,
        AppsAssignAppAlertDestinationsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert'?: array{'id'?: string, 'component_name'?: string, 'spec'?: array<string, mixed>, 'emails'?: list<string>, 'slack_webhooks'?: list<array<string, mixed>>, 'phase'?: string, 'progress'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/alerts/'.Transport::segment($alertId).'/destinations',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_assign_alertDestinations',
            ['app_id' => $appId, 'alert_id' => $alertId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/components/{component_name}/exec
     *
     * @return Response<array{'url'?: string}>
     */
    public function getExecActiveDeployment(
        string $appId,
        string $componentName,
        ?string $instanceName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/components/'.Transport::segment($componentName).'/exec',
            ['instance_name' => $instanceName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_exec_active_deployment',
            ['app_id' => $appId, 'component_name' => $componentName],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/components/{component_name}/logs
     *
     * @param  'UNSPECIFIED'|'BUILD'|'DEPLOY'|'RUN'|'RUN_RESTARTED'|'AUTOSCALE_EVENT'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getLogsActiveDeployment(
        string $appId,
        string $componentName,
        string $type,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/components/'.Transport::segment($componentName).'/logs',
            ['follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_logs_active_deployment',
            ['app_id' => $appId, 'component_name' => $componentName],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/deployments
     *
     * @param  list<'MANUAL'|'DEPLOY_ON_PUSH'|'MAINTENANCE'|'MANUAL_ROLLBACK'|'AUTO_ROLLBACK'|'UPDATE_DATABASE_TRUSTED_SOURCES'|'AUTOSCALED'>|null  $deploymentTypes
     * @return Response<array{'deployments'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listDeployments(
        string $appId,
        ?int $page = null,
        ?int $perPage = null,
        ?array $deploymentTypes = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployments'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments',
            ['page' => $page, 'per_page' => $perPage, 'deployment_types' => $deploymentTypes],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_deployments',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/deployments
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function createDeployment(
        string $appId,
        AppsCreateDeploymentRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_create_deployment',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/deployments/{deployment_id}
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function getDeployment(
        string $appId,
        string $deploymentId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments/'.Transport::segment($deploymentId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_deployment',
            ['app_id' => $appId, 'deployment_id' => $deploymentId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/deployments/{deployment_id}/cancel
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function cancelDeployment(
        string $appId,
        string $deploymentId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments/'.Transport::segment($deploymentId).'/cancel',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_cancel_deployment',
            ['app_id' => $appId, 'deployment_id' => $deploymentId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/deployments/{deployment_id}/components/{component_name}/exec
     *
     * @return Response<array{'url'?: string}>
     */
    public function getExec(
        string $appId,
        string $deploymentId,
        string $componentName,
        ?string $instanceName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments/'.Transport::segment($deploymentId).'/components/'.Transport::segment($componentName).'/exec',
            ['instance_name' => $instanceName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_exec',
            ['app_id' => $appId, 'deployment_id' => $deploymentId, 'component_name' => $componentName],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/deployments/{deployment_id}/components/{component_name}/logs
     *
     * @param  'UNSPECIFIED'|'BUILD'|'DEPLOY'|'RUN'|'RUN_RESTARTED'|'AUTOSCALE_EVENT'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getLogs(
        string $appId,
        string $deploymentId,
        string $componentName,
        string $type,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments/'.Transport::segment($deploymentId).'/components/'.Transport::segment($componentName).'/logs',
            ['follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_logs',
            ['app_id' => $appId, 'deployment_id' => $deploymentId, 'component_name' => $componentName],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/deployments/{deployment_id}/logs
     *
     * @param  'UNSPECIFIED'|'BUILD'|'DEPLOY'|'RUN'|'RUN_RESTARTED'|'AUTOSCALE_EVENT'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getLogsAggregate(
        string $appId,
        string $deploymentId,
        string $type,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/deployments/'.Transport::segment($deploymentId).'/logs',
            ['follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_logs_aggregate',
            ['app_id' => $appId, 'deployment_id' => $deploymentId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/events
     *
     * @param  list<'UNKNOWN'|'DEPLOYMENT'|'AUTOSCALING'>|null  $eventTypes
     * @return Response<array{'events'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}}>
     */
    public function listEvents(
        string $appId,
        ?int $page = null,
        ?int $perPage = null,
        ?array $eventTypes = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'events'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/events',
            ['page' => $page, 'per_page' => $perPage, 'event_types' => $eventTypes],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_events',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/events/{event_id}
     *
     * @return Response<array{'event'?: array{'id'?: string, 'type'?: string, 'created_at'?: string, 'deployment_id'?: string, 'deployment'?: array<string, mixed>, 'autoscaling'?: array<string, mixed>}}>
     */
    public function getEvent(
        string $appId,
        string $eventId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'event'?: array{'id'?: string, 'type'?: string, 'created_at'?: string, 'deployment_id'?: string, 'deployment'?: array<string, mixed>, 'autoscaling'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/events/'.Transport::segment($eventId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_event',
            ['app_id' => $appId, 'event_id' => $eventId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/events/{event_id}/cancel
     *
     * @return Response<array{'event'?: array{'id'?: string, 'type'?: string, 'created_at'?: string, 'deployment_id'?: string, 'deployment'?: array<string, mixed>, 'autoscaling'?: array<string, mixed>}}>
     */
    public function cancelEvent(
        string $appId,
        string $eventId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'event'?: array{'id'?: string, 'type'?: string, 'created_at'?: string, 'deployment_id'?: string, 'deployment'?: array<string, mixed>, 'autoscaling'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/events/'.Transport::segment($eventId).'/cancel',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_cancel_event',
            ['app_id' => $appId, 'event_id' => $eventId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/events/{event_id}/logs
     *
     * @param  'UNSPECIFIED'|'BUILD'|'DEPLOY'|'RUN'|'RUN_RESTARTED'|'AUTOSCALE_EVENT'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getEventLogs(
        string $appId,
        string $eventId,
        string $type,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/events/'.Transport::segment($eventId).'/logs',
            ['follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_event_logs',
            ['app_id' => $appId, 'event_id' => $eventId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/health
     *
     * @return Response<array{'app_health'?: array{'components'?: list<array<string, mixed>>, 'functions_components'?: list<array<string, mixed>>}}>
     */
    public function getHealth(
        string $appId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app_health'?: array{'components'?: list<array<string, mixed>>, 'functions_components'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/health',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_health',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/instances
     *
     * @return Response<array{'instances'?: list<array<string, mixed>>}>
     */
    public function getInstances(
        string $appId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'instances'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/instances',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_instances',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/job-invocations
     *
     * @param  list<string>|null  $jobNames
     * @return Response<array{'job_invocations'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}}>
     */
    public function listJobInvocations(
        string $appId,
        ?array $jobNames = null,
        ?string $deploymentId = null,
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'job_invocations'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/job-invocations',
            ['job_names' => $jobNames, 'deployment_id' => $deploymentId, 'page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_list_job_invocations',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/job-invocations/{job_invocation_id}
     *
     * @return Response<array{'id'?: string, 'job_name'?: string, 'deployment_id'?: string, 'phase'?: string, 'trigger'?: array{'type'?: string, 'scheduled'?: array<string, mixed>, 'manual'?: array<string, mixed>}, 'created_at'?: string, 'started_at'?: string, 'completed_at'?: string}>
     */
    public function getJobInvocation(
        string $appId,
        string $jobInvocationId,
        ?string $jobName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'job_name'?: string, 'deployment_id'?: string, 'phase'?: string, 'trigger'?: array{'type'?: string, 'scheduled'?: array<string, mixed>, 'manual'?: array<string, mixed>}, 'created_at'?: string, 'started_at'?: string, 'completed_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/job-invocations/'.Transport::segment($jobInvocationId),
            ['job_name' => $jobName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_job_invocation',
            ['app_id' => $appId, 'job_invocation_id' => $jobInvocationId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/job-invocations/{job_invocation_id}/cancel
     *
     * @return Response<array{'id'?: string, 'job_name'?: string, 'deployment_id'?: string, 'phase'?: string, 'trigger'?: array{'type'?: string, 'scheduled'?: array<string, mixed>, 'manual'?: array<string, mixed>}, 'created_at'?: string, 'started_at'?: string, 'completed_at'?: string}>
     */
    public function cancelJobInvocation(
        string $appId,
        string $jobInvocationId,
        ?string $jobName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'job_name'?: string, 'deployment_id'?: string, 'phase'?: string, 'trigger'?: array{'type'?: string, 'scheduled'?: array<string, mixed>, 'manual'?: array<string, mixed>}, 'created_at'?: string, 'started_at'?: string, 'completed_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/job-invocations/'.Transport::segment($jobInvocationId).'/cancel',
            ['job_name' => $jobName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_cancel_job_invocation',
            ['app_id' => $appId, 'job_invocation_id' => $jobInvocationId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/jobs/{job_name}/invocations/{job_invocation_id}/logs
     *
     * @param  'JOB_INVOCATION'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getJobInvocationLogs(
        string $appId,
        string $jobName,
        string $jobInvocationId,
        string $type,
        ?string $deploymentId = null,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?string $tailLines = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/jobs/'.Transport::segment($jobName).'/invocations/'.Transport::segment($jobInvocationId).'/logs',
            ['deployment_id' => $deploymentId, 'follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout, 'tail_lines' => $tailLines],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_job_invocation_logs',
            ['app_id' => $appId, 'job_name' => $jobName, 'job_invocation_id' => $jobInvocationId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/logs
     *
     * @param  'UNSPECIFIED'|'BUILD'|'DEPLOY'|'RUN'|'RUN_RESTARTED'|'AUTOSCALE_EVENT'  $type
     * @return Response<array{'historic_urls'?: list<string>, 'live_url'?: string}>
     */
    public function getLogsActiveDeploymentAggregate(
        string $appId,
        string $type,
        ?bool $follow = null,
        ?string $podConnectionTimeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'historic_urls'?: list<string>, 'live_url'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/logs',
            ['follow' => $follow, 'type' => $type, 'pod_connection_timeout' => $podConnectionTimeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_logs_active_deployment_aggregate',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{app_id}/metrics/bandwidth_daily
     *
     * @return Response<array{'app_bandwidth_usage'?: list<array<string, mixed>>, 'date'?: string}>
     */
    public function getMetricsBandwidthDaily(
        string $appId,
        ?string $date = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app_bandwidth_usage'?: list<array<string, mixed>>, 'date'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/metrics/bandwidth_daily',
            ['date' => $date],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get_metrics_bandwidth_daily',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/restart
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function restart(
        string $appId,
        AppsRestartRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/restart',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_restart',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/rollback
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function createRollback(
        string $appId,
        AppsRollbackAppRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/rollback',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_create_rollback',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/rollback/commit
     *
     * @return Response<null>
     */
    public function commitRollback(
        string $appId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/rollback/commit',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_commit_rollback',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/rollback/revert
     *
     * @return Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}>
     */
    public function revertRollback(
        string $appId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deployment'?: array{'cause'?: string, 'cloned_from'?: string, 'created_at'?: string, 'id'?: string, 'jobs'?: list<array<string, mixed>>, 'functions'?: list<array<string, mixed>>, 'phase'?: string, 'phase_last_updated_at'?: string, 'progress'?: array<string, mixed>, 'services'?: list<array<string, mixed>>, 'spec'?: array<string, mixed>, 'static_sites'?: list<array<string, mixed>>, 'tier_slug'?: string, 'updated_at'?: string, 'workers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/rollback/revert',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_revert_rollback',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * POST /v2/apps/{app_id}/rollback/validate
     *
     * @return Response<array{'valid'?: bool, 'error'?: array{'code'?: string, 'message'?: string, 'components'?: list<string>}, 'warnings'?: list<array<string, mixed>>}>
     */
    public function validateRollback(
        string $appId,
        AppsRollbackAppRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'valid'?: bool, 'error'?: array{'code'?: string, 'message'?: string, 'components'?: list<string>}, 'warnings'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($appId).'/rollback/validate',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_validate_rollback',
            ['app_id' => $appId],
        );

        return $response;
    }

    /**
     * DELETE /v2/apps/{id}
     *
     * @return Response<array{'id'?: string}>
     */
    public function delete(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_delete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/apps/{id}
     *
     * @return Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}>
     */
    public function get(
        string $id,
        ?string $name = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($id),
            ['name' => $name],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'apps_get',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/apps/{id}
     *
     * @return Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}>
     */
    public function update(
        string $id,
        AppsUpdateAppRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'app'?: array{'active_deployment'?: array<string, mixed>, 'created_at'?: string, 'default_ingress'?: string, 'domains'?: list<array<string, mixed>>, 'id'?: string, 'in_progress_deployment'?: array<string, mixed>, 'last_deployment_created_at'?: string, 'live_domain'?: string, 'live_url'?: string, 'live_url_base'?: string, 'owner_uuid'?: string, 'pending_deployment'?: array<string, mixed>, 'project_id'?: string, 'region'?: array<string, mixed>, 'spec': array<string, mixed>, 'tier_slug'?: string, 'updated_at'?: string, 'pinned_deployment'?: array<string, mixed>, 'dedicated_ips'?: list<array<string, mixed>>, 'vpc'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/apps/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'apps_update',
            ['id' => $id],
        );

        return $response;
    }
}
