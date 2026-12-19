<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\VectorDatabases\VectordbCreateVectorDBRequest;
use WTroiano\DigitalOcean\Requests\VectorDatabases\VectordbResizeVectorDBRequest;
use WTroiano\DigitalOcean\Requests\VectorDatabases\VectordbRestoreBackupRequest;
use WTroiano\DigitalOcean\Requests\VectorDatabases\VectordbUpdateVectorDBRequest;
use WTroiano\DigitalOcean\Requests\VectorDatabases\VectordbUpdateVectorDBTagsRequest;

final readonly class VectorDatabases
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/vector-databases
     *
     * @return Response<array{'total'?: int, 'vector_dbs'?: list<array<string, mixed>>}>
     */
    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'total'?: int, 'vector_dbs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vector-databases',
            ['page' => $page, 'per_page' => $perPage],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/vector-databases
     *
     * @return Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}>
     */
    public function create(
        VectordbCreateVectorDBRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vector-databases',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vectorDatabases_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/vector-databases/{id}
     *
     * @return Response<null>
     */
    public function delete(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_delete',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/vector-databases/{id}
     *
     * @return Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}>
     */
    public function get(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_get',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/vector-databases/{id}
     *
     * @return Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}>
     */
    public function update(
        string $id,
        VectordbUpdateVectorDBRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vectorDatabases_update',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/vector-databases/{id}/backups
     *
     * @return Response<array{'backups'?: list<array<string, mixed>>}>
     */
    public function listBackups(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'backups'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/backups',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_list_backups',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * GET /v2/vector-databases/{id}/backups/{backup_id}/restore
     *
     * @return Response<array{'backup_id'?: string, 'error'?: string, 'status'?: string}>
     */
    public function getRestoreStatus(
        string $id,
        string $backupId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'backup_id'?: string, 'error'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/backups/'.Transport::segment($backupId).'/restore',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_get_restore_status',
            ['id' => $id, 'backup_id' => $backupId],
        );

        return $response;
    }

    /**
     * POST /v2/vector-databases/{id}/backups/{backup_id}/restore
     *
     * @return Response<array{'backup_id'?: string, 'status'?: string}>
     */
    public function postRestoreBackup(
        string $id,
        string $backupId,
        VectordbRestoreBackupRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'backup_id'?: string, 'status'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/backups/'.Transport::segment($backupId).'/restore',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vectorDatabases_post_restore_backup',
            ['id' => $id, 'backup_id' => $backupId],
        );

        return $response;
    }

    /**
     * GET /v2/vector-databases/{id}/credentials
     *
     * @return Response<array{'api_token'?: string, 'user_id'?: string}>
     */
    public function getCredentials(
        string $id,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'api_token'?: string, 'user_id'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/credentials',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'vectorDatabases_get_credentials',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * POST /v2/vector-databases/{id}/resize
     *
     * @return Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}>
     */
    public function postResize(
        string $id,
        VectordbResizeVectorDBRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/resize',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vectorDatabases_post_resize',
            ['id' => $id],
        );

        return $response;
    }

    /**
     * PUT /v2/vector-databases/{id}/tags
     *
     * @return Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}>
     */
    public function updateTags(
        string $id,
        VectordbUpdateVectorDBTagsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'vector_db'?: array{'config'?: array<string, mixed>, 'created_at'?: string, 'endpoints'?: array<string, mixed>, 'forked_from_id'?: string, 'id'?: string, 'last_restore_id'?: string, 'name'?: string, 'owner_uuid'?: string, 'project_id'?: string, 'region'?: string, 'size'?: string, 'status'?: string, 'tags'?: list<string>, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/vector-databases/'.Transport::segment($id).'/tags',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'vectorDatabases_update_tags',
            ['id' => $id],
        );

        return $response;
    }
}
