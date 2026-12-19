<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Insights\AlertRuleCreateRequest;
use WTroiano\DigitalOcean\Requests\Insights\AlertRuleRequest;
use WTroiano\DigitalOcean\Requests\Insights\DashboardRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogExportDestinationCreateRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogExportDestinationTestRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogExportDestinationUpdateRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogExportPolicyCreateRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogExportPolicyUpdateRequest;
use WTroiano\DigitalOcean\Requests\Insights\LogsSearchRequest;
use WTroiano\DigitalOcean\Requests\Insights\NotificationChannelRequest;
use WTroiano\DigitalOcean\Requests\Insights\PostPromLabelsRequest;
use WTroiano\DigitalOcean\Requests\Insights\PostPromQueryRangeRequest;
use WTroiano\DigitalOcean\Requests\Insights\PostPromQueryRequest;
use WTroiano\DigitalOcean\Requests\Insights\PostPromSeriesRequest;
use WTroiano\DigitalOcean\Requests\Insights\ResourceSignalsUpdateRequest;
use WTroiano\DigitalOcean\Requests\Insights\SpansSearchRequest;
use WTroiano\DigitalOcean\Requests\Insights\TracesSearchRequest;

final readonly class Insights
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/insights/alert-instances
     *
     * @param  'active'|'resolved'|null  $status
     * @return Response<array{'alert_instances'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listAlertInstances(
        ?int $perPage = null,
        ?int $page = null,
        ?string $status = null,
        ?string $ruleId = null,
        ?string $resourceUrn = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_instances'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/alert-instances',
            ['per_page' => $perPage, 'page' => $page, 'status' => $status, 'rule_id' => $ruleId, 'resource_urn' => $resourceUrn],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_alertInstances',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/insights/alert-instances/{id}
     *
     * @return Response<array{'alert_instance': array{'id': string, 'rule_id': string, 'severity': string, 'status': string, 'resource_urn'?: string, 'value': float, 'triggered_at': string, 'last_triggered_at': string, 'resolved_at'?: string, 'last_notified_at'?: string}}>
     */
    public function getAlertInstance(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_instance': array{'id': string, 'rule_id': string, 'severity': string, 'status': string, 'resource_urn'?: string, 'value': float, 'triggered_at': string, 'last_triggered_at': string, 'resolved_at'?: string, 'last_notified_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/alert-instances/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_alertInstance',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/insights/alert-rules
     *
     * @return Response<array{'alert_rules': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listAlertRules(
        ?int $page = null,
        ?int $perPage = null,
        ?string $resourceUrn = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_rules': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/alert-rules',
            ['page' => $page, 'per_page' => $perPage, 'resource_urn' => $resourceUrn],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_alertRules',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/alert-rules
     *
     * @return Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function createAlertRule(
        AlertRuleCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/alert-rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_create_alertRule',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/insights/alert-rules/{id}
     *
     * @return Response<null>
     */
    public function deleteAlertRule(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/insights/alert-rules/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_delete_alertRule',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/insights/alert-rules/{id}
     *
     * @return Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function getAlertRule(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/alert-rules/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_alertRule',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/alert-rules/{id}
     *
     * @return Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}>
     */
    public function updateAlertRule(
        string $id,
        AlertRuleRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert_rule': array{'id': string, 'spec': array<string, mixed>, 'status': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/alert-rules/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_alertRule',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/insights/dashboards
     *
     * @param  'name'|'created_at'|'updated_at'|null  $paginationSort
     * @param  'asc'|'desc'|null  $paginationSortDirection
     * @return Response<array{'dashboards'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}>
     */
    public function listDashboards(
        ?int $paginationPage = null,
        ?int $paginationPerPage = null,
        ?string $paginationSort = null,
        ?string $paginationSortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dashboards'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/dashboards',
            ['pagination.page' => $paginationPage, 'pagination.per_page' => $paginationPerPage, 'pagination.sort' => $paginationSort, 'pagination.sort_direction' => $paginationSortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_dashboards',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/dashboards
     *
     * @return Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}>
     */
    public function createDashboard(
        DashboardRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/dashboards',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_create_dashboard',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/insights/dashboards/schema
     *
     * @return Response<array<string, mixed>>
     */
    public function getDashboardSchema(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/dashboards/schema',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_dashboardSchema',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/insights/dashboards/{uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteDashboard(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/insights/dashboards/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_delete_dashboard',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/dashboards/{uuid}
     *
     * @return Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}>
     */
    public function getDashboard(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/dashboards/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_dashboard',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/dashboards/{uuid}
     *
     * @return Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}>
     */
    public function updateDashboard(
        string $uuid,
        DashboardRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dashboard': array{'uuid': string, 'name'?: string, 'description'?: string, 'spec': string, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/dashboards/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_dashboard',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/log-export/destinations
     *
     * @param  'name'|'created_at'|'updated_at'|null  $paginationSort
     * @param  'asc'|'desc'|null  $paginationSortDirection
     * @return Response<array{'destinations'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}>
     */
    public function listLogExportDestinations(
        ?int $paginationPage = null,
        ?int $paginationPerPage = null,
        ?string $paginationSort = null,
        ?string $paginationSortDirection = null,
        ?string $name = null,
        ?bool $enabled = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destinations'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations',
            ['pagination.page' => $paginationPage, 'pagination.per_page' => $paginationPerPage, 'pagination.sort' => $paginationSort, 'pagination.sort_direction' => $paginationSortDirection, 'name' => $name, 'enabled' => $enabled],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_logExportDestinations',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/log-export/destinations
     *
     * @return Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function createLogExportDestination(
        LogExportDestinationCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_create_logExportDestination',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/log-export/destinations/test
     *
     * @return Response<array{'success'?: bool, 'error'?: array{'code'?: string, 'http_status'?: int, 'message'?: string}}>
     */
    public function validateLogExportDestinationConfig(
        LogExportDestinationTestRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'success'?: bool, 'error'?: array{'code'?: string, 'http_status'?: int, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations/test',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_validate_logExportDestinationConfig',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/insights/log-export/destinations/{uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteLogExportDestination(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_delete_logExportDestination',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/log-export/destinations/{uuid}
     *
     * @return Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getLogExportDestination(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_logExportDestination',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/log-export/destinations/{uuid}
     *
     * @return Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function updateLogExportDestination(
        string $uuid,
        LogExportDestinationUpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destination': array{'uuid'?: string, 'name': string, 'endpoint': string, 'headers'?: list<array<string, mixed>>, 'enabled'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_logExportDestination',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * POST /v2/insights/log-export/destinations/{uuid}/test
     *
     * @return Response<array{'success'?: bool, 'error'?: array{'code'?: string, 'http_status'?: int, 'message'?: string}}>
     */
    public function validateLogExportDestination(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'success'?: bool, 'error'?: array{'code'?: string, 'http_status'?: int, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/log-export/destinations/'.Transport::segment($uuid).'/test',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_validate_logExportDestination',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/log-export/policies
     *
     * @param  'name'|'region'|'created_at'|'updated_at'|null  $paginationSort
     * @param  'asc'|'desc'|null  $paginationSortDirection
     * @return Response<array{'policies'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}>
     */
    public function listLogExportPolicies(
        ?int $paginationPage = null,
        ?int $paginationPerPage = null,
        ?string $paginationSort = null,
        ?string $paginationSortDirection = null,
        ?string $name = null,
        ?string $destinationUuid = null,
        ?string $region = null,
        ?bool $enabled = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policies'?: list<array<string, mixed>>, 'pagination': array{'page': int, 'pages'?: int, 'per_page': int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/log-export/policies',
            ['pagination.page' => $paginationPage, 'pagination.per_page' => $paginationPerPage, 'pagination.sort' => $paginationSort, 'pagination.sort_direction' => $paginationSortDirection, 'name' => $name, 'destination_uuid' => $destinationUuid, 'region' => $region, 'enabled' => $enabled],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_logExportPolicies',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/log-export/policies
     *
     * @return Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function createLogExportPolicy(
        LogExportPolicyCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/log-export/policies',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_create_logExportPolicy',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/insights/log-export/policies/{uuid}
     *
     * @return Response<array<string, mixed>>
     */
    public function deleteLogExportPolicy(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/insights/log-export/policies/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_delete_logExportPolicy',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/log-export/policies/{uuid}
     *
     * @return Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getLogExportPolicy(
        string $uuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/log-export/policies/'.Transport::segment($uuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_logExportPolicy',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/log-export/policies/{uuid}
     *
     * @return Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function updateLogExportPolicy(
        string $uuid,
        LogExportPolicyUpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy': array{'uuid'?: string, 'name': string, 'destination_uuid': string, 'resource_urns'?: list<string>, 'region': string, 'enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/log-export/policies/'.Transport::segment($uuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_logExportPolicy',
            ['uuid' => $uuid],
        );

        return $response;
    }

    /**
     * GET /v2/insights/notification-channels
     *
     * @return Response<array{'notification_channels': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listNotificationChannels(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'notification_channels': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/notification-channels',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_notificationChannels',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/insights/notification-channels
     *
     * @return Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}>
     */
    public function createNotificationChannel(
        NotificationChannelRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/notification-channels',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_create_notificationChannel',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/insights/notification-channels/{id}
     *
     * @return Response<null>
     */
    public function deleteNotificationChannel(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/insights/notification-channels/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_delete_notificationChannel',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/insights/notification-channels/{id}
     *
     * @return Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}>
     */
    public function getNotificationChannel(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/notification-channels/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_notificationChannel',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/notification-channels/{id}
     *
     * @return Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}>
     */
    public function updateNotificationChannel(
        string $id,
        NotificationChannelRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'notification_channel': array{'id': string, 'name': string, 'channel_type': string, 'email'?: array<string, mixed>, 'slack'?: array<string, mixed>, 'webhook'?: array<string, mixed>, 'usage'?: array<string, mixed>, 'created_at': string, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/notification-channels/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_notificationChannel',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/logs/search
     *
     * @return Response<array{'data'?: list<array<string, mixed>>, 'pagination'?: array{'has_more'?: bool, 'next_cursor'?: string}}>
     */
    public function postLogsSearch(
        string $region,
        LogsSearchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data'?: list<array<string, mixed>>, 'pagination'?: array{'has_more'?: bool, 'next_cursor'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/logs/search',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_post_logsSearch',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/prom/api/v1/label/{name}/values
     *
     * @param  list<string>|null  $match
     * @return Response<array{'status': string, 'data': list<string>}>
     */
    public function getPromLabelValues(
        string $region,
        string $name,
        ?string $start = null,
        ?string $end = null,
        ?array $match = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': list<string>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/label/'.Transport::segment($name).'/values',
            ['start' => $start, 'end' => $end, 'match[]' => $match],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_promLabelValues',
            ['region' => $region, 'name' => $name],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/prom/api/v1/labels
     *
     * @param  list<string>|null  $match
     * @return Response<array{'status': string, 'data': list<string>}>
     */
    public function getPromLabels(
        string $region,
        ?string $start = null,
        ?string $end = null,
        ?array $match = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': list<string>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/labels',
            ['start' => $start, 'end' => $end, 'match[]' => $match],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_promLabels',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/prom/api/v1/labels
     *
     * @return Response<array{'status': string, 'data': list<string>}>
     */
    public function postPromLabels(
        string $region,
        PostPromLabelsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': list<string>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/labels',
            [],
            [],
            $body,
            $options,
            'application/x-www-form-urlencoded',
            true,
            'insights_post_promLabels',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/prom/api/v1/query
     *
     * @return Response<array{'status': string, 'data': array{'resultType': string, 'result': list<mixed>}}>
     */
    public function getPromQuery(
        string $region,
        string $query,
        ?string $time = null,
        ?string $timeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': array{'resultType': string, 'result': list<mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/query',
            ['query' => $query, 'time' => $time, 'timeout' => $timeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_promQuery',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/prom/api/v1/query
     *
     * @return Response<array{'status': string, 'data': array{'resultType': string, 'result': list<mixed>}}>
     */
    public function postPromQuery(
        string $region,
        PostPromQueryRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': array{'resultType': string, 'result': list<mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/query',
            [],
            [],
            $body,
            $options,
            'application/x-www-form-urlencoded',
            true,
            'insights_post_promQuery',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/prom/api/v1/query_range
     *
     * @return Response<array{'status': string, 'data': array{'resultType': string, 'result': list<array<string, mixed>>}}>
     */
    public function getPromQueryRange(
        string $region,
        string $query,
        string $start,
        string $end,
        string $step,
        ?string $timeout = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': array{'resultType': string, 'result': list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/query_range',
            ['query' => $query, 'start' => $start, 'end' => $end, 'step' => $step, 'timeout' => $timeout],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_promQueryRange',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/prom/api/v1/query_range
     *
     * @return Response<array{'status': string, 'data': array{'resultType': string, 'result': list<array<string, mixed>>}}>
     */
    public function postPromQueryRange(
        string $region,
        PostPromQueryRangeRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': array{'resultType': string, 'result': list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/query_range',
            [],
            [],
            $body,
            $options,
            'application/x-www-form-urlencoded',
            true,
            'insights_post_promQueryRange',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/prom/api/v1/series
     *
     * @param  list<string>  $match
     * @return Response<array{'status': string, 'data': list<array<string, mixed>>}>
     */
    public function getPromSeries(
        string $region,
        array $match,
        ?string $start = null,
        ?string $end = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/series',
            ['match[]' => $match, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_promSeries',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/prom/api/v1/series
     *
     * @return Response<array{'status': string, 'data': list<array<string, mixed>>}>
     */
    public function postPromSeries(
        string $region,
        PostPromSeriesRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'status': string, 'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/prom/api/v1/series',
            [],
            [],
            $body,
            $options,
            'application/x-www-form-urlencoded',
            true,
            'insights_post_promSeries',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/spans/search
     *
     * @return Response<array{'data'?: list<array<string, mixed>>, 'pagination'?: array{'has_more'?: bool}}>
     */
    public function postSpansSearch(
        string $region,
        SpansSearchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data'?: list<array<string, mixed>>, 'pagination'?: array{'has_more'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/spans/search',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_post_spansSearch',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * POST /v2/insights/query/{region}/traces/search
     *
     * @return Response<array{'data': list<array<string, mixed>>, 'pagination': array{'has_more': bool}}>
     */
    public function postTracesSearch(
        string $region,
        TracesSearchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': list<array<string, mixed>>, 'pagination': array{'has_more': bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/traces/search',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_post_tracesSearch',
            ['region' => $region],
        );

        return $response;
    }

    /**
     * GET /v2/insights/query/{region}/traces/{trace_id}
     *
     * @return Response<array{'trace_id'?: string, 'spans'?: list<array<string, mixed>>, 'truncated'?: bool}>
     */
    public function getTrace(
        string $region,
        string $traceId,
        ?string $from = null,
        ?string $to = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trace_id'?: string, 'spans'?: list<array<string, mixed>>, 'truncated'?: bool}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/query/'.Transport::segment($region).'/traces/'.Transport::segment($traceId),
            ['from' => $from, 'to' => $to],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_trace',
            ['region' => $region, 'trace_id' => $traceId],
        );

        return $response;
    }

    /**
     * GET /v2/insights/resources
     *
     * @param  list<string>|null  $filterProductTypes
     * @param  list<string>|null  $filterRegions
     * @param  'resource_urn'|'effective_at'|null  $paginationSort
     * @param  'asc'|'desc'|null  $paginationSortDirection
     * @return Response<array{'resources'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'pages'?: int, 'per_page'?: int, 'total'?: int}}>
     */
    public function listResources(
        ?array $filterProductTypes = null,
        ?array $filterRegions = null,
        ?int $paginationPage = null,
        ?int $paginationPerPage = null,
        ?string $paginationSort = null,
        ?string $paginationSortDirection = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>, 'pagination'?: array{'page'?: int, 'pages'?: int, 'per_page'?: int, 'total'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/resources',
            ['filter.product_types' => $filterProductTypes, 'filter.regions' => $filterRegions, 'pagination.page' => $paginationPage, 'pagination.per_page' => $paginationPerPage, 'pagination.sort' => $paginationSort, 'pagination.sort_direction' => $paginationSortDirection],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_list_resources',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/insights/resources/{resource_urn}
     *
     * @return Response<array{'resource': array{'resource_urn': string, 'product_type': string, 'region'?: string, 'metrics'?: array<string, mixed>, 'logs'?: array<string, mixed>, 'traces'?: array<string, mixed>}}>
     */
    public function getResource(
        string $resourceUrn,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource': array{'resource_urn': string, 'product_type': string, 'region'?: string, 'metrics'?: array<string, mixed>, 'logs'?: array<string, mixed>, 'traces'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/insights/resources/'.Transport::segment($resourceUrn),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'insights_get_resource',
            ['resource_urn' => $resourceUrn],
        );

        return $response;
    }

    /**
     * PUT /v2/insights/resources/{resource_urn}/signals
     *
     * @return Response<array{'resource': array{'resource_urn': string, 'product_type': string, 'region'?: string, 'metrics'?: array<string, mixed>, 'logs'?: array<string, mixed>, 'traces'?: array<string, mixed>}}>
     */
    public function updateResourceSignals(
        string $resourceUrn,
        ResourceSignalsUpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource': array{'resource_urn': string, 'product_type': string, 'region'?: string, 'metrics'?: array<string, mixed>, 'logs'?: array<string, mixed>, 'traces'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/insights/resources/'.Transport::segment($resourceUrn).'/signals',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'insights_update_resourceSignals',
            ['resource_urn' => $resourceUrn],
        );

        return $response;
    }
}
