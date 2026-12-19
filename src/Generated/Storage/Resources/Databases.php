<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Databases\AddUserRequest;
use WTroiano\DigitalOcean\Requests\Databases\ConnectionPool;
use WTroiano\DigitalOcean\Requests\Databases\ConnectionPoolUpdate;
use WTroiano\DigitalOcean\Requests\Databases\CreateClusterRequest;
use WTroiano\DigitalOcean\Requests\Databases\CreateKafkaSchemaRequest;
use WTroiano\DigitalOcean\Requests\Databases\CreateKafkaTopicRequest;
use WTroiano\DigitalOcean\Requests\Databases\CreateLogsinkRequest;
use WTroiano\DigitalOcean\Requests\Databases\CreateReplicaRequest;
use WTroiano\DigitalOcean\Requests\Databases\Database;
use WTroiano\DigitalOcean\Requests\Databases\DatabaseAutoscaleParams;
use WTroiano\DigitalOcean\Requests\Databases\DatabaseClusterResize;
use WTroiano\DigitalOcean\Requests\Databases\DatabaseConfig;
use WTroiano\DigitalOcean\Requests\Databases\DatabaseMaintenanceWindow;
use WTroiano\DigitalOcean\Requests\Databases\DatabaseMetricsCredentials;
use WTroiano\DigitalOcean\Requests\Databases\KafkaTopicUpdate;
use WTroiano\DigitalOcean\Requests\Databases\LogsinkUpdate;
use WTroiano\DigitalOcean\Requests\Databases\ResetAuthRequest;
use WTroiano\DigitalOcean\Requests\Databases\SourceDatabase;
use WTroiano\DigitalOcean\Requests\Databases\SqlMode;
use WTroiano\DigitalOcean\Requests\Databases\UpdateDoSettingsRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateEvictionPolicyRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateFirewallRulesRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateKafkaSchemaConfigRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateKafkaSchemaSubjectConfigRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateRegionRequest;
use WTroiano\DigitalOcean\Requests\Databases\UpdateUserRequest;
use WTroiano\DigitalOcean\Requests\Databases\Version2;

final readonly class Databases
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/databases
     *
     * @return Response<array{'databases'?: list<array<string, mixed>>}>
     */
    public function listClusters(
        ?string $tagName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'databases'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases',
            ['tag_name' => $tagName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_clusters',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/databases
     *
     * @return Response<array{'database': array{'id'?: string, 'name': string, 'engine': string, 'version'?: string, 'semantic_version'?: string, 'num_nodes': int, 'size': string, 'region': string, 'status'?: string, 'created_at'?: string, 'private_network_uuid'?: string, 'tags'?: list<mixed>|null, 'db_names'?: list<mixed>|null, 'ui_connection'?: array<string, mixed>, 'schema_registry_connection'?: array<string, mixed>, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>, 'users'?: list<mixed>|null, 'maintenance_window'?: array<string, mixed>|null, 'project_id'?: string, 'rules'?: list<array<string, mixed>>, 'version_end_of_life'?: string, 'version_end_of_availability'?: string, 'storage_size_mib'?: int, 'metrics_endpoints'?: list<array<string, mixed>>, 'do_settings'?: array<string, mixed>}}>
     */
    public function createCluster(
        CreateClusterRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'database': array{'id'?: string, 'name': string, 'engine': string, 'version'?: string, 'semantic_version'?: string, 'num_nodes': int, 'size': string, 'region': string, 'status'?: string, 'created_at'?: string, 'private_network_uuid'?: string, 'tags'?: list<mixed>|null, 'db_names'?: list<mixed>|null, 'ui_connection'?: array<string, mixed>, 'schema_registry_connection'?: array<string, mixed>, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>, 'users'?: list<mixed>|null, 'maintenance_window'?: array<string, mixed>|null, 'project_id'?: string, 'rules'?: list<array<string, mixed>>, 'version_end_of_life'?: string, 'version_end_of_availability'?: string, 'storage_size_mib'?: int, 'metrics_endpoints'?: list<array<string, mixed>>, 'do_settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_create_cluster',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/databases/metrics/credentials
     *
     * @return Response<array{'credentials'?: array{'credentials'?: array<string, mixed>}}>
     */
    public function getClusterMetricsCredentials(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'credentials'?: array{'credentials'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/metrics/credentials',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_cluster_metrics_credentials',
            [],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/metrics/credentials
     *
     * @return Response<null>
     */
    public function updateClusterMetricsCredentials(
        DatabaseMetricsCredentials|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/metrics/credentials',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_cluster_metrics_credentials',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/databases/options
     *
     * @return Response<array{'options'?: array{'kafka'?: array<string, mixed>, 'mongodb'?: array<string, mixed>, 'pg'?: array<string, mixed>, 'mysql'?: array<string, mixed>, 'redis'?: array<string, mixed>, 'valkey'?: array<string, mixed>, 'opensearch'?: array<string, mixed>, 'advanced_pg'?: array<string, mixed>, 'advanced_mysql'?: array<string, mixed>}, 'version_availability'?: array{'kafka'?: list<array<string, mixed>>, 'pg'?: list<array<string, mixed>>, 'mysql'?: list<array<string, mixed>>, 'redis'?: list<array<string, mixed>>, 'valkey'?: list<array<string, mixed>>, 'mongodb'?: list<array<string, mixed>>, 'opensearch'?: list<array<string, mixed>>, 'advanced_pg'?: list<array<string, mixed>>, 'advanced_mysql'?: list<array<string, mixed>>}}>
     */
    public function listOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'options'?: array{'kafka'?: array<string, mixed>, 'mongodb'?: array<string, mixed>, 'pg'?: array<string, mixed>, 'mysql'?: array<string, mixed>, 'redis'?: array<string, mixed>, 'valkey'?: array<string, mixed>, 'opensearch'?: array<string, mixed>, 'advanced_pg'?: array<string, mixed>, 'advanced_mysql'?: array<string, mixed>}, 'version_availability'?: array{'kafka'?: list<array<string, mixed>>, 'pg'?: list<array<string, mixed>>, 'mysql'?: list<array<string, mixed>>, 'redis'?: list<array<string, mixed>>, 'valkey'?: list<array<string, mixed>>, 'mongodb'?: list<array<string, mixed>>, 'opensearch'?: list<array<string, mixed>>, 'advanced_pg'?: list<array<string, mixed>>, 'advanced_mysql'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_options',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}
     *
     * @return Response<null>
     */
    public function destroyCluster(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_destroy_cluster',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}
     *
     * @return Response<array{'database': array{'id'?: string, 'name': string, 'engine': string, 'version'?: string, 'semantic_version'?: string, 'num_nodes': int, 'size': string, 'region': string, 'status'?: string, 'created_at'?: string, 'private_network_uuid'?: string, 'tags'?: list<mixed>|null, 'db_names'?: list<mixed>|null, 'ui_connection'?: array<string, mixed>, 'schema_registry_connection'?: array<string, mixed>, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>, 'users'?: list<mixed>|null, 'maintenance_window'?: array<string, mixed>|null, 'project_id'?: string, 'rules'?: list<array<string, mixed>>, 'version_end_of_life'?: string, 'version_end_of_availability'?: string, 'storage_size_mib'?: int, 'metrics_endpoints'?: list<array<string, mixed>>, 'do_settings'?: array<string, mixed>}}>
     */
    public function getCluster(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'database': array{'id'?: string, 'name': string, 'engine': string, 'version'?: string, 'semantic_version'?: string, 'num_nodes': int, 'size': string, 'region': string, 'status'?: string, 'created_at'?: string, 'private_network_uuid'?: string, 'tags'?: list<mixed>|null, 'db_names'?: list<mixed>|null, 'ui_connection'?: array<string, mixed>, 'schema_registry_connection'?: array<string, mixed>, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>, 'users'?: list<mixed>|null, 'maintenance_window'?: array<string, mixed>|null, 'project_id'?: string, 'rules'?: list<array<string, mixed>>, 'version_end_of_life'?: string, 'version_end_of_availability'?: string, 'storage_size_mib'?: int, 'metrics_endpoints'?: list<array<string, mixed>>, 'do_settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_cluster',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/autoscale
     *
     * @return Response<array{'storage'?: array{'enabled': bool, 'threshold_percent'?: int, 'increment_gib'?: int}}>
     */
    public function getAutoscale(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'storage'?: array{'enabled': bool, 'threshold_percent'?: int, 'increment_gib'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/autoscale',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_autoscale',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/autoscale
     *
     * @return Response<null>
     */
    public function updateAutoscale(
        string $databaseClusterUuid,
        DatabaseAutoscaleParams $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/autoscale',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_autoscale',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/backups
     *
     * @return Response<array{'backups': list<array<string, mixed>>, 'scheduled_backup_time'?: array{'backup_hour'?: int, 'backup_minute'?: int, 'backup_interval_hours'?: int}, 'backup_progress'?: string}>
     */
    public function listBackups(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'backups': list<array<string, mixed>>, 'scheduled_backup_time'?: array{'backup_hour'?: int, 'backup_minute'?: int, 'backup_interval_hours'?: int}, 'backup_progress'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/backups',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_backups',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/ca
     *
     * @return Response<array{'ca': array{'certificate': string}}>
     */
    public function getCa(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'ca': array{'certificate': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/ca',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_ca',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/config
     *
     * @return Response<array{'config': array<string, mixed>}>
     */
    public function getConfig(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'config': array<string, mixed>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/config',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_config',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/databases/{database_cluster_uuid}/config
     *
     * @return Response<null>
     */
    public function patchConfig(
        string $databaseClusterUuid,
        DatabaseConfig $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/config',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_patch_config',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/dbs
     *
     * @return Response<array{'dbs'?: list<array<string, mixed>>}>
     */
    public function list(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dbs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/dbs',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/dbs
     *
     * @return Response<array{'db': array{'name': string}}>
     */
    public function add(
        string $databaseClusterUuid,
        Database $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'db': array{'name': string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/dbs',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_add',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/dbs/{database_name}
     *
     * @return Response<null>
     */
    public function delete(
        string $databaseClusterUuid,
        string $databaseName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/dbs/'.Transport::segment($databaseName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete',
            ['database_cluster_uuid' => $databaseClusterUuid, 'database_name' => $databaseName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/dbs/{database_name}
     *
     * @return Response<array{'db': array{'name': string}}>
     */
    public function get(
        string $databaseClusterUuid,
        string $databaseName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'db': array{'name': string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/dbs/'.Transport::segment($databaseName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get',
            ['database_cluster_uuid' => $databaseClusterUuid, 'database_name' => $databaseName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/do_settings
     *
     * @return Response<array{'do_settings': array{'service_cnames'?: list<string>}}>
     */
    public function getDoSettings(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'do_settings': array{'service_cnames'?: list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/do_settings',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_do_settings',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/do_settings
     *
     * @return Response<null>
     */
    public function updateDoSettings(
        string $databaseClusterUuid,
        UpdateDoSettingsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/do_settings',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_do_settings',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/events
     *
     * @return Response<array{'events'?: list<array<string, mixed>>}>
     */
    public function listEventsLogs(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'events'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/events',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_events_logs',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/eviction_policy
     *
     * @return Response<array{'eviction_policy': string}>
     */
    public function getEvictionPolicy(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'eviction_policy': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/eviction_policy',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_evictionPolicy',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/eviction_policy
     *
     * @return Response<null>
     */
    public function updateEvictionPolicy(
        string $databaseClusterUuid,
        UpdateEvictionPolicyRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/eviction_policy',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_evictionPolicy',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/firewall
     *
     * @return Response<array{'rules'?: list<array<string, mixed>>}>
     */
    public function listFirewallRules(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'rules'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/firewall',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_firewall_rules',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/firewall
     *
     * @return Response<null>
     */
    public function updateFirewallRules(
        string $databaseClusterUuid,
        UpdateFirewallRulesRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/firewall',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_firewall_rules',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/indexes
     *
     * @return Response<array{'indexes'?: list<array<string, mixed>>}>
     */
    public function listOpeasearchIndexes(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'indexes'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/indexes',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_opeasearch_indexes',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/indexes/{index_name}
     *
     * @return Response<null>
     */
    public function deleteOpensearchIndex(
        string $databaseClusterUuid,
        string $indexName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/indexes/'.Transport::segment($indexName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_opensearch_index',
            ['database_cluster_uuid' => $databaseClusterUuid, 'index_name' => $indexName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/install_update
     *
     * @return Response<null>
     */
    public function installUpdate(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/install_update',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_install_update',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/logsink
     *
     * @return Response<array{'sinks'?: list<array<string, mixed>>}>
     */
    public function listLogsink(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sinks'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/logsink',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_logsink',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/logsink
     *
     * @return Response<array{'sink'?: array{'sink_id': string, 'sink_name': string, 'sink_type': string, 'config': array<string, mixed>}}>
     */
    public function createLogsink(
        string $databaseClusterUuid,
        CreateLogsinkRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sink'?: array{'sink_id': string, 'sink_name': string, 'sink_type': string, 'config': array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/logsink',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_create_logsink',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}
     *
     * @return Response<null>
     */
    public function deleteLogsink(
        string $databaseClusterUuid,
        string $logsinkId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/logsink/'.Transport::segment($logsinkId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_logsink',
            ['database_cluster_uuid' => $databaseClusterUuid, 'logsink_id' => $logsinkId],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}
     *
     * @return Response<array{'sink_id': string, 'sink_name': string, 'sink_type': string, 'config': array<string, mixed>}>
     */
    public function getLogsink(
        string $databaseClusterUuid,
        string $logsinkId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sink_id': string, 'sink_name': string, 'sink_type': string, 'config': array<string, mixed>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/logsink/'.Transport::segment($logsinkId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_logsink',
            ['database_cluster_uuid' => $databaseClusterUuid, 'logsink_id' => $logsinkId],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}
     *
     * @return Response<null>
     */
    public function updateLogsink(
        string $databaseClusterUuid,
        string $logsinkId,
        LogsinkUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/logsink/'.Transport::segment($logsinkId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_logsink',
            ['database_cluster_uuid' => $databaseClusterUuid, 'logsink_id' => $logsinkId],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/maintenance
     *
     * @return Response<null>
     */
    public function updateMaintenanceWindow(
        string $databaseClusterUuid,
        ?DatabaseMaintenanceWindow $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/maintenance',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_maintenanceWindow',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/migrate
     *
     * @return Response<null>
     */
    public function updateRegion(
        string $databaseClusterUuid,
        UpdateRegionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/migrate',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_region',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/online-migration
     *
     * @return Response<array{'id'?: string, 'status'?: string, 'created_at'?: string}>
     */
    public function getMigrationStatus(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'status'?: string, 'created_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/online-migration',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_migrationStatus',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/online-migration
     *
     * @return Response<array{'id'?: string, 'status'?: string, 'created_at'?: string}>
     */
    public function updateOnlineMigration(
        string $databaseClusterUuid,
        SourceDatabase $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'status'?: string, 'created_at'?: string}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/online-migration',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_onlineMigration',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/online-migration/{migration_id}
     *
     * @return Response<null>
     */
    public function deleteOnlineMigration(
        string $databaseClusterUuid,
        string $migrationId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/online-migration/'.Transport::segment($migrationId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_onlineMigration',
            ['database_cluster_uuid' => $databaseClusterUuid, 'migration_id' => $migrationId],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/pools
     *
     * @return Response<array{'pools'?: list<array<string, mixed>>}>
     */
    public function listConnectionPools(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'pools'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/pools',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_connectionPools',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/pools
     *
     * @return Response<array{'pool': array{'name': string, 'mode': string, 'size': int, 'db': string, 'user'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>}}>
     */
    public function addConnectionPool(
        string $databaseClusterUuid,
        ConnectionPool $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'pool': array{'name': string, 'mode': string, 'size': int, 'db': string, 'user'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/pools',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_add_connectionPool',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/pools/{pool_name}
     *
     * @return Response<null>
     */
    public function deleteConnectionPool(
        string $databaseClusterUuid,
        string $poolName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/pools/'.Transport::segment($poolName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_connectionPool',
            ['database_cluster_uuid' => $databaseClusterUuid, 'pool_name' => $poolName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/pools/{pool_name}
     *
     * @return Response<array{'pool': array{'name': string, 'mode': string, 'size': int, 'db': string, 'user'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>}}>
     */
    public function getConnectionPool(
        string $databaseClusterUuid,
        string $poolName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'pool': array{'name': string, 'mode': string, 'size': int, 'db': string, 'user'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'standby_connection'?: array<string, mixed>, 'standby_private_connection'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/pools/'.Transport::segment($poolName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_connectionPool',
            ['database_cluster_uuid' => $databaseClusterUuid, 'pool_name' => $poolName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/pools/{pool_name}
     *
     * @return Response<null>
     */
    public function updateConnectionPool(
        string $databaseClusterUuid,
        string $poolName,
        ConnectionPoolUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/pools/'.Transport::segment($poolName),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_connectionPool',
            ['database_cluster_uuid' => $databaseClusterUuid, 'pool_name' => $poolName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/replicas
     *
     * @return Response<array{'replicas'?: list<array<string, mixed>>}>
     */
    public function listReplicas(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'replicas'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/replicas',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_replicas',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/replicas
     *
     * @return Response<array{'replica'?: array{'id'?: string, 'name': string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'created_at'?: string, 'private_network_uuid'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'storage_size_mib'?: int, 'do_settings'?: array<string, mixed>}}>
     */
    public function createReplica(
        string $databaseClusterUuid,
        CreateReplicaRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'replica'?: array{'id'?: string, 'name': string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'created_at'?: string, 'private_network_uuid'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'storage_size_mib'?: int, 'do_settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/replicas',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_create_replica',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/replicas/{replica_name}
     *
     * @return Response<null>
     */
    public function destroyReplica(
        string $databaseClusterUuid,
        string $replicaName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/replicas/'.Transport::segment($replicaName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_destroy_replica',
            ['database_cluster_uuid' => $databaseClusterUuid, 'replica_name' => $replicaName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/replicas/{replica_name}
     *
     * @return Response<array{'replica'?: array{'id'?: string, 'name': string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'created_at'?: string, 'private_network_uuid'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'storage_size_mib'?: int, 'do_settings'?: array<string, mixed>}}>
     */
    public function getReplica(
        string $databaseClusterUuid,
        string $replicaName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'replica'?: array{'id'?: string, 'name': string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'created_at'?: string, 'private_network_uuid'?: string, 'connection'?: array<string, mixed>, 'private_connection'?: array<string, mixed>, 'storage_size_mib'?: int, 'do_settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/replicas/'.Transport::segment($replicaName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_replica',
            ['database_cluster_uuid' => $databaseClusterUuid, 'replica_name' => $replicaName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/replicas/{replica_name}/promote
     *
     * @return Response<null>
     */
    public function promoteReplica(
        string $databaseClusterUuid,
        string $replicaName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/replicas/'.Transport::segment($replicaName).'/promote',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_promote_replica',
            ['database_cluster_uuid' => $databaseClusterUuid, 'replica_name' => $replicaName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/resize
     *
     * @return Response<null>
     */
    public function updateClusterSize(
        string $databaseClusterUuid,
        DatabaseClusterResize $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/resize',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_clusterSize',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/schema-registry
     *
     * @return Response<array{'subjects'?: list<array<string, mixed>>}>
     */
    public function listKafkaSchemas(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subjects'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_kafka_schemas',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/schema-registry
     *
     * @return Response<array{'schema_id': int, 'subject_name': string, 'schema_type': string, 'schema': string}>
     */
    public function createKafkaSchema(
        string $databaseClusterUuid,
        CreateKafkaSchemaRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'schema_id': int, 'subject_name': string, 'schema_type': string, 'schema': string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_create_kafka_schema',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/schema-registry/config
     *
     * @return Response<array{'compatibility_level': string}>
     */
    public function getKafkaSchemaConfig(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'compatibility_level': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/config',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_kafka_schema_config',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/schema-registry/config
     *
     * @return Response<array{'compatibility_level': string}>
     */
    public function updateKafkaSchemaConfig(
        string $databaseClusterUuid,
        UpdateKafkaSchemaConfigRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'compatibility_level': string}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/config',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_kafka_schema_config',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/schema-registry/config/{subject_name}
     *
     * @return Response<array{'subject_name': string, 'compatibility_level': string}>
     */
    public function getKafkaSchemaSubjectConfig(
        string $databaseClusterUuid,
        string $subjectName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subject_name': string, 'compatibility_level': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/config/'.Transport::segment($subjectName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_kafka_schema_subject_config',
            ['database_cluster_uuid' => $databaseClusterUuid, 'subject_name' => $subjectName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/schema-registry/config/{subject_name}
     *
     * @return Response<array{'subject_name': string, 'compatibility_level': string}>
     */
    public function updateKafkaSchemaSubjectConfig(
        string $databaseClusterUuid,
        string $subjectName,
        UpdateKafkaSchemaSubjectConfigRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subject_name': string, 'compatibility_level': string}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/config/'.Transport::segment($subjectName),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_kafka_schema_subject_config',
            ['database_cluster_uuid' => $databaseClusterUuid, 'subject_name' => $subjectName],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}
     *
     * @return Response<null>
     */
    public function deleteKafkaSchema(
        string $databaseClusterUuid,
        string $subjectName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/'.Transport::segment($subjectName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_kafka_schema',
            ['database_cluster_uuid' => $databaseClusterUuid, 'subject_name' => $subjectName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}
     *
     * @return Response<array{'schema_id': int, 'version': string, 'subject_name': string, 'schema_type': string, 'schema': string}>
     */
    public function getKafkaSchema(
        string $databaseClusterUuid,
        string $subjectName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'schema_id': int, 'version': string, 'subject_name': string, 'schema_type': string, 'schema': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/'.Transport::segment($subjectName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_kafka_schema',
            ['database_cluster_uuid' => $databaseClusterUuid, 'subject_name' => $subjectName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}/versions/{version}
     *
     * @return Response<array{'schema_id': int, 'version': string, 'subject_name': string, 'schema_type': string, 'schema': string}>
     */
    public function getKafkaSchemaVersion(
        string $databaseClusterUuid,
        string $subjectName,
        string $version,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'schema_id': int, 'version': string, 'subject_name': string, 'schema_type': string, 'schema': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/schema-registry/'.Transport::segment($subjectName).'/versions/'.Transport::segment($version),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_kafka_schema_version',
            ['database_cluster_uuid' => $databaseClusterUuid, 'subject_name' => $subjectName, 'version' => $version],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/sql_mode
     *
     * @return Response<array{'sql_mode': string}>
     */
    public function getSqlMode(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sql_mode': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/sql_mode',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_sql_mode',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/sql_mode
     *
     * @return Response<null>
     */
    public function updateSqlMode(
        string $databaseClusterUuid,
        SqlMode $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/sql_mode',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_sql_mode',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/topics
     *
     * @return Response<array{'topics'?: list<array<string, mixed>>}>
     */
    public function listKafkaTopics(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'topics'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/topics',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_kafka_topics',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/topics
     *
     * @return Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}>
     */
    public function createKafkaTopic(
        string $databaseClusterUuid,
        CreateKafkaTopicRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/topics',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_create_kafka_topic',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/topics/{topic_name}
     *
     * @return Response<null>
     */
    public function deleteKafkaTopic(
        string $databaseClusterUuid,
        string $topicName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/topics/'.Transport::segment($topicName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_kafka_topic',
            ['database_cluster_uuid' => $databaseClusterUuid, 'topic_name' => $topicName],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/topics/{topic_name}
     *
     * @return Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}>
     */
    public function getKafkaTopic(
        string $databaseClusterUuid,
        string $topicName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/topics/'.Transport::segment($topicName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_kafka_topic',
            ['database_cluster_uuid' => $databaseClusterUuid, 'topic_name' => $topicName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/topics/{topic_name}
     *
     * @return Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}>
     */
    public function updateKafkaTopic(
        string $databaseClusterUuid,
        string $topicName,
        KafkaTopicUpdate|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'topic'?: array{'name'?: string, 'state'?: string, 'replication_factor'?: int, 'partitions'?: list<array<string, mixed>>, 'config'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/topics/'.Transport::segment($topicName),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_kafka_topic',
            ['database_cluster_uuid' => $databaseClusterUuid, 'topic_name' => $topicName],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/upgrade
     *
     * @return Response<null>
     */
    public function updateMajorVersion(
        string $databaseClusterUuid,
        Version2 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/upgrade',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_major_version',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/users
     *
     * @return Response<array{'users'?: list<array<string, mixed>>}>
     */
    public function listUsers(
        string $databaseClusterUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'users'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_list_users',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/users
     *
     * @return Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}>
     */
    public function addUser(
        string $databaseClusterUuid,
        AddUserRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_add_user',
            ['database_cluster_uuid' => $databaseClusterUuid],
        );

        return $response;
    }

    /**
     * DELETE /v2/databases/{database_cluster_uuid}/users/{username}
     *
     * @return Response<null>
     */
    public function deleteUser(
        string $databaseClusterUuid,
        string $username,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users/'.Transport::segment($username),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_delete_user',
            ['database_cluster_uuid' => $databaseClusterUuid, 'username' => $username],
        );

        return $response;
    }

    /**
     * GET /v2/databases/{database_cluster_uuid}/users/{username}
     *
     * @return Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}>
     */
    public function getUser(
        string $databaseClusterUuid,
        string $username,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users/'.Transport::segment($username),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'databases_get_user',
            ['database_cluster_uuid' => $databaseClusterUuid, 'username' => $username],
        );

        return $response;
    }

    /**
     * PUT /v2/databases/{database_cluster_uuid}/users/{username}
     *
     * @return Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}>
     */
    public function updateUser(
        string $databaseClusterUuid,
        string $username,
        UpdateUserRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users/'.Transport::segment($username),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_update_user',
            ['database_cluster_uuid' => $databaseClusterUuid, 'username' => $username],
        );

        return $response;
    }

    /**
     * POST /v2/databases/{database_cluster_uuid}/users/{username}/reset_auth
     *
     * @return Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}>
     */
    public function resetAuth(
        string $databaseClusterUuid,
        string $username,
        ResetAuthRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'user': array{'name': string, 'role'?: string, 'password'?: string, 'access_cert'?: string, 'access_key'?: string, 'mysql_settings'?: array<string, mixed>, 'settings'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/databases/'.Transport::segment($databaseClusterUuid).'/users/'.Transport::segment($username).'/reset_auth',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'databases_reset_auth',
            ['database_cluster_uuid' => $databaseClusterUuid, 'username' => $username],
        );

        return $response;
    }
}
