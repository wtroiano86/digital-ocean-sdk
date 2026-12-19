<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Monitoring\AlertPolicyRequest;
use WTroiano\DigitalOcean\Requests\Monitoring\CreateSinkRequest;
use WTroiano\DigitalOcean\Requests\Monitoring\DestinationRequest;

final readonly class Monitoring
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/monitoring/alerts
     *
     * @return Response<array{'policies': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listAlertPolicy(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policies': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/alerts',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_list_alertPolicy',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/monitoring/alerts
     *
     * @return Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}>
     */
    public function createAlertPolicy(
        AlertPolicyRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/monitoring/alerts',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'monitoring_create_alertPolicy',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/monitoring/alerts/{alert_uuid}
     *
     * @return Response<null>
     */
    public function deleteAlertPolicy(
        string $alertUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/monitoring/alerts/'.Transport::segment($alertUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_delete_alertPolicy',
            ['alert_uuid' => $alertUuid],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/alerts/{alert_uuid}
     *
     * @return Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}>
     */
    public function getAlertPolicy(
        string $alertUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/alerts/'.Transport::segment($alertUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_alertPolicy',
            ['alert_uuid' => $alertUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/monitoring/alerts/{alert_uuid}
     *
     * @return Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}>
     */
    public function updateAlertPolicy(
        string $alertUuid,
        AlertPolicyRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'policy'?: array{'alerts': array<string, mixed>, 'compare': string, 'description': string, 'enabled': bool, 'entities': list<string>, 'tags': list<string>, 'type': string, 'uuid': string, 'value': float, 'window': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/monitoring/alerts/'.Transport::segment($alertUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'monitoring_update_alertPolicy',
            ['alert_uuid' => $alertUuid],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/apps/cpu_percentage
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getAppCPUPercentageMetrics(
        string $appId,
        string $start,
        string $end,
        ?string $appComponent = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/apps/cpu_percentage',
            ['app_id' => $appId, 'app_component' => $appComponent, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_appCPUPercentageMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/apps/memory_percentage
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getAppMemoryPercentageMetrics(
        string $appId,
        string $start,
        string $end,
        ?string $appComponent = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/apps/memory_percentage',
            ['app_id' => $appId, 'app_component' => $appComponent, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_appMemoryPercentageMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/apps/restart_count
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getAppRestartCountMetricsYml(
        string $appId,
        string $start,
        string $end,
        ?string $appComponent = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/apps/restart_count',
            ['app_id' => $appId, 'app_component' => $appComponent, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_appRestartCountMetrics.yml',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/cpu_usage
     *
     * @param  'avg'|'max'|'min'  $aggregate
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlCpuUsage(
        string $dbId,
        string $aggregate,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/cpu_usage',
            ['db_id' => $dbId, 'aggregate' => $aggregate, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_cpu_usage',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/disk_usage
     *
     * @param  'avg'|'max'|'min'  $aggregate
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlDiskUsage(
        string $dbId,
        string $aggregate,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/disk_usage',
            ['db_id' => $dbId, 'aggregate' => $aggregate, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_disk_usage',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/index_vs_sequential_reads
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlIndexVsSequentialReads(
        string $dbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/index_vs_sequential_reads',
            ['db_id' => $dbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_index_vs_sequential_reads',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/load
     *
     * @param  'load1'|'load5'|'load15'  $metric
     * @param  'avg'|'max'  $aggregate
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlLoad(
        string $dbId,
        string $metric,
        string $aggregate,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/load',
            ['db_id' => $dbId, 'metric' => $metric, 'aggregate' => $aggregate, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_load',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/memory_usage
     *
     * @param  'avg'|'max'|'min'  $aggregate
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlMemoryUsage(
        string $dbId,
        string $aggregate,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/memory_usage',
            ['db_id' => $dbId, 'aggregate' => $aggregate, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_memory_usage',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/op_rates
     *
     * @param  'select'|'insert'|'update'|'delete'  $metric
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlOpRates(
        string $dbId,
        string $metric,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/op_rates',
            ['db_id' => $dbId, 'metric' => $metric, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_op_rates',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/schema_latency
     *
     * @param  'insert'|'fetch'|'update'|'delete'  $metric
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlSchemaLatency(
        string $dbId,
        string $schema,
        string $metric,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/schema_latency',
            ['db_id' => $dbId, 'schema' => $schema, 'metric' => $metric, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_schema_latency',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/schema_throughput
     *
     * @param  'insert'|'fetch'|'update'|'delete'  $metric
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlSchemaThroughput(
        string $dbId,
        string $schema,
        string $metric,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/schema_throughput',
            ['db_id' => $dbId, 'schema' => $schema, 'metric' => $metric, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_schema_throughput',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/threads_active
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlThreadsActive(
        string $dbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/threads_active',
            ['db_id' => $dbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_threads_active',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/threads_connected
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlThreadsConnected(
        string $dbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/threads_connected',
            ['db_id' => $dbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_threads_connected',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/database/mysql/threads_created_rate
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDatabaseMysqlThreadsCreatedRate(
        string $dbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/database/mysql/threads_created_rate',
            ['db_id' => $dbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_database_mysql_threads_created_rate',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/bandwidth
     *
     * @param  'private'|'public'  $interface
     * @param  'inbound'|'outbound'  $direction
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletBandwidthMetrics(
        string $hostId,
        string $interface,
        string $direction,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/bandwidth',
            ['host_id' => $hostId, 'interface' => $interface, 'direction' => $direction, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletBandwidthMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/cpu
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletCpuMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/cpu',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_DropletCpuMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/filesystem_free
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletFilesystemFreeMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/filesystem_free',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletFilesystemFreeMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/filesystem_size
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletFilesystemSizeMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/filesystem_size',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletFilesystemSizeMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/load_1
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletLoad1Metrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/load_1',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletLoad1Metrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/load_15
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletLoad15Metrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/load_15',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletLoad15Metrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/load_5
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletLoad5Metrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/load_5',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletLoad5Metrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/memory_available
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletMemoryAvailableMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/memory_available',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletMemoryAvailableMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/memory_cached
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletMemoryCachedMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/memory_cached',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletMemoryCachedMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/memory_free
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletMemoryFreeMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/memory_free',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletMemoryFreeMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet/memory_total
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletMemoryTotalMetrics(
        string $hostId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet/memory_total',
            ['host_id' => $hostId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_dropletMemoryTotalMetrics',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/current_cpu_utilization
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleCurrentCpuUtilizationYml(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/current_cpu_utilization',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_current_cpu_utilization.yml',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/current_instances
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleCurrentInstances(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/current_instances',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_current_instances',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/current_memory_utilization
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleCurrentMemoryUtilization(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/current_memory_utilization',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_current_memory_utilization',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/target_cpu_utilization
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleTargetCpuUtilization(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/target_cpu_utilization',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_target_cpu_utilization',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/target_instances
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleTargetInstances(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/target_instances',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_target_instances',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/droplet_autoscale/target_memory_utilization
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getDropletAutoscaleTargetMemoryUtilization(
        string $autoscalePoolId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/droplet_autoscale/target_memory_utilization',
            ['autoscale_pool_id' => $autoscalePoolId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_droplet_autoscale_target_memory_utilization',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_connections
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsConnections(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_connections',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_connections',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_downtime
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsDowntime(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_downtime',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_downtime',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_health_checks
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHealthChecks(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_health_checks',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_health_checks',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_50p
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpResponseTime50p(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_response_time_50p',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_response_time_50p',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_95p
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpResponseTime95p(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_response_time_95p',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_response_time_95p',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_99p
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpResponseTime99p(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_response_time_99p',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_response_time_99p',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_avg
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpResponseTimeAvg(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_response_time_avg',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_response_time_avg',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_responses
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpResponses(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_responses',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_responses',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_50p
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpSessionDuration50p(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_session_duration_50p',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_session_duration_50p',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_95p
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpSessionDuration95p(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_session_duration_95p',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_session_duration_95p',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_avg
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsHttpSessionDurationAvg(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_http_session_duration_avg',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_http_session_duration_avg',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/droplets_queue_size
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbDropletsQueueSize(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/droplets_queue_size',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_droplets_queue_size',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_connections_current
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendConnectionsCurrent(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_connections_current',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_connections_current',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_connections_limit
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendConnectionsLimit(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_connections_limit',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_connections_limit',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_cpu_utilization
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendCpuUtilization(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_cpu_utilization',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_cpu_utilization',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_bytes
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendFirewallDroppedBytes(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_bytes',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_firewall_dropped_bytes',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_packets
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendFirewallDroppedPackets(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_packets',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_firewall_dropped_packets',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_http_requests_per_second
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendHttpRequestsPerSecond(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_http_requests_per_second',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_http_requests_per_second',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_http_responses
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendHttpResponses(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_http_responses',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_http_responses',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_http
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendNetworkThroughputHttp(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_network_throughput_http',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_network_throughput_http',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_tcp
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendNetworkThroughputTcp(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_network_throughput_tcp',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_network_throughput_tcp',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_udp
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendNetworkThroughputUdp(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_network_throughput_udp',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_network_throughput_udp',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_nlb_tcp_network_throughput
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendNlbTcpNetworkThroughput(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_nlb_tcp_network_throughput',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_nlb_tcp_network_throughput',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_nlb_udp_network_throughput
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendNlbUdpNetworkThroughput(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_nlb_udp_network_throughput',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_nlb_udp_network_throughput',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_current
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendTlsConnectionsCurrent(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_tls_connections_current',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_tls_connections_current',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_exceeding_rate_limit
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendTlsConnectionsExceedingRateLimit(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_tls_connections_exceeding_rate_limit',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_tls_connections_exceeding_rate_limit',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_limit
     *
     * @return Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}>
     */
    public function getLbFrontendTlsConnectionsLimit(
        string $lbId,
        string $start,
        string $end,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'data': array{'result': list<array<string, mixed>>, 'resultType': string}, 'status': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/metrics/load_balancer/frontend_tls_connections_limit',
            ['lb_id' => $lbId, 'start' => $start, 'end' => $end],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_lb_frontend_tls_connections_limit',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/sinks
     *
     * @return Response<array{'sinks'?: list<array<string, mixed>>}>
     */
    public function listSinks(
        ?string $resourceId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sinks'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks',
            ['resource_id' => $resourceId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_list_sinks',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/monitoring/sinks
     *
     * @return Response<null>
     */
    public function createSink(
        CreateSinkRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'monitoring_create_sink',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/sinks/destinations
     *
     * @return Response<array{'destinations'?: list<array<string, mixed>>}>
     */
    public function listDestinations(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destinations'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/destinations',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_list_destinations',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/monitoring/sinks/destinations
     *
     * @return Response<array{'destination'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'config'?: array<string, mixed>}}>
     */
    public function createDestination(
        DestinationRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destination'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'config'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/destinations',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'monitoring_create_destination',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/monitoring/sinks/destinations/{destination_uuid}
     *
     * @return Response<null>
     */
    public function deleteDestination(
        string $destinationUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/destinations/'.Transport::segment($destinationUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_delete_destination',
            ['destination_uuid' => $destinationUuid],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/sinks/destinations/{destination_uuid}
     *
     * @return Response<array{'destination'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'config'?: array<string, mixed>}}>
     */
    public function getDestination(
        string $destinationUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'destination'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'config'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/destinations/'.Transport::segment($destinationUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_destination',
            ['destination_uuid' => $destinationUuid],
        );

        return $response;
    }

    /**
     * POST /v2/monitoring/sinks/destinations/{destination_uuid}
     *
     * @return Response<null>
     */
    public function updateDestination(
        string $destinationUuid,
        DestinationRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/destinations/'.Transport::segment($destinationUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'monitoring_update_destination',
            ['destination_uuid' => $destinationUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/monitoring/sinks/{sink_uuid}
     *
     * @return Response<null>
     */
    public function deleteSink(
        string $sinkUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/'.Transport::segment($sinkUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_delete_sink',
            ['sink_uuid' => $sinkUuid],
        );

        return $response;
    }

    /**
     * GET /v2/monitoring/sinks/{sink_uuid}
     *
     * @return Response<array{'sink'?: array{'id': string, 'destination'?: array<string, mixed>, 'resources'?: list<array<string, mixed>>}}>
     */
    public function getSink(
        string $sinkUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sink'?: array{'id': string, 'destination'?: array<string, mixed>, 'resources'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/monitoring/sinks/'.Transport::segment($sinkUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'monitoring_get_sink',
            ['sink_uuid' => $sinkUuid],
        );

        return $response;
    }
}
