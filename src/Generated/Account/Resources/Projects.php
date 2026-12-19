<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Projects\CreateRequest;
use WTroiano\DigitalOcean\Requests\Projects\Project;
use WTroiano\DigitalOcean\Requests\Projects\ProjectAssignment;
use WTroiano\DigitalOcean\Requests\Projects\UpdateDefaultRequest;
use WTroiano\DigitalOcean\Requests\Projects\UpdateRequest;

final readonly class Projects
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/projects
     *
     * @return Response<array{'projects'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'projects'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/projects',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/projects
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function create(
        CreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/projects',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/projects/default
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function getDefault(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/projects/default',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_get_default',
            [],
        );

        return $response;
    }

    /**
     * PATCH /v2/projects/default
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function patchDefault(
        Project $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/projects/default',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_patch_default',
            [],
        );

        return $response;
    }

    /**
     * PUT /v2/projects/default
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function updateDefault(
        UpdateDefaultRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/projects/default',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_update_default',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/projects/default/resources
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listResourcesDefault(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/projects/default/resources',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_list_resources_default',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/projects/default/resources
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>}>
     */
    public function assignResourcesDefault(
        ProjectAssignment $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/projects/default/resources',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_assign_resources_default',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/projects/{project_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $projectId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_delete',
            ['project_id' => $projectId],
        );

        return $response;
    }

    /**
     * GET /v2/projects/{project_id}
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function get(
        string $projectId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_get',
            ['project_id' => $projectId],
        );

        return $response;
    }

    /**
     * PATCH /v2/projects/{project_id}
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function patch(
        string $projectId,
        Project $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_patch',
            ['project_id' => $projectId],
        );

        return $response;
    }

    /**
     * PUT /v2/projects/{project_id}
     *
     * @return Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}>
     */
    public function update(
        string $projectId,
        UpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'project'?: array{'id'?: string, 'owner_uuid'?: string, 'owner_id'?: int, 'name'?: string, 'description'?: string, 'purpose'?: string, 'environment'?: string, 'created_at'?: string, 'updated_at'?: string, 'is_default'?: bool}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_update',
            ['project_id' => $projectId],
        );

        return $response;
    }

    /**
     * GET /v2/projects/{project_id}/resources
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listResources(
        string $projectId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId).'/resources',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'projects_list_resources',
            ['project_id' => $projectId],
        );

        return $response;
    }

    /**
     * POST /v2/projects/{project_id}/resources
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>}>
     */
    public function assignResources(
        string $projectId,
        ProjectAssignment $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/projects/'.Transport::segment($projectId).'/resources',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'projects_assign_resources',
            ['project_id' => $projectId],
        );

        return $response;
    }
}
