<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Registries\MultiregistryCreate;
use WTroiano\DigitalOcean\Requests\Registries\UpdateRegistry;
use WTroiano\DigitalOcean\Requests\Registries\UpdateSubscriptionRequest;
use WTroiano\DigitalOcean\Requests\Registries\ValidateRegistry;

final readonly class Registries
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/registries
     *
     * @return Response<array{'registries'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'registries'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registries
     *
     * @return Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string}}>
     */
    public function create(
        MultiregistryCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registries',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registries_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registries/options
     *
     * @return Response<array{'options'?: array{'available_regions'?: list<string>, 'subscription_tiers'?: list<array<string, mixed>>}}>
     */
    public function getOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'options'?: array{'available_regions'?: list<string>, 'subscription_tiers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_get_options',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registries/subscription
     *
     * @return Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getSubscription(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/subscription',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_get_subscription',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registries/subscription
     *
     * @return Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function updateSubscription(
        UpdateSubscriptionRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registries/subscription',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registries_update_subscription',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registries/validate-name
     *
     * @return Response<null>
     */
    public function validateName(
        ValidateRegistry $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registries/validate-name',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registries_validate_name',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/registries/{registry_name}
     *
     * @return Response<null>
     */
    public function delete(
        string $registryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_delete',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}
     *
     * @return Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string}}>
     */
    public function get(
        string $registryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_get',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/docker-credentials
     *
     * @return Response<array{'auths'?: array{'registry.digitalocean.com'?: array<string, mixed>}}>
     */
    public function getDockerCredentials(
        string $registryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'auths'?: array{'registry.digitalocean.com'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/docker-credentials',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_get_dockerCredentials',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/garbage-collection
     *
     * @return Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}>
     */
    public function getGarbageCollection(
        string $registryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/garbage-collection',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_get_garbageCollection',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * POST /v2/registries/{registry_name}/garbage-collection
     *
     * @return Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}>
     */
    public function runGarbageCollection(
        string $registryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/garbage-collection',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_run_garbageCollection',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * PUT /v2/registries/{registry_name}/garbage-collection/{garbage_collection_uuid}
     *
     * @return Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}>
     */
    public function updateGarbageCollection(
        string $registryName,
        string $garbageCollectionUuid,
        UpdateRegistry $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/garbage-collection/'.Transport::segment($garbageCollectionUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registries_update_garbageCollection',
            ['registry_name' => $registryName, 'garbage_collection_uuid' => $garbageCollectionUuid],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/garbage-collections
     *
     * @return Response<array{'garbage_collections'?: list<array<string, mixed>>}>
     */
    public function listGarbageCollections(
        string $registryName,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'garbage_collections'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/garbage-collections',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_list_garbageCollections',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * DELETE /v2/registries/{registry_name}/repositories/{repository_name}
     *
     * @return Response<null>
     */
    public function deleteRepository(
        string $registryName,
        string $repositoryName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_delete_repository',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/repositories/{repository_name}/digests
     *
     * @return Response<array{'manifests'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRepositoryManifests(
        string $registryName,
        string $repositoryName,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'manifests'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/digests',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_list_repositoryManifests',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName],
        );

        return $response;
    }

    /**
     * DELETE /v2/registries/{registry_name}/repositories/{repository_name}/digests/{manifest_digest}
     *
     * @return Response<null>
     */
    public function deleteRepositoryManifest(
        string $registryName,
        string $repositoryName,
        string $manifestDigest,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/digests/'.Transport::segment($manifestDigest),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_delete_repositoryManifest',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName, 'manifest_digest' => $manifestDigest],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/repositories/{repository_name}/tags
     *
     * @return Response<array{'tags'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRepositoryTags(
        string $registryName,
        string $repositoryName,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tags'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/tags',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_list_repositoryTags',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName],
        );

        return $response;
    }

    /**
     * DELETE /v2/registries/{registry_name}/repositories/{repository_name}/tags/{repository_tag}
     *
     * @return Response<null>
     */
    public function deleteRepositoryTag(
        string $registryName,
        string $repositoryName,
        string $repositoryTag,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/tags/'.Transport::segment($repositoryTag),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_delete_repositoryTag',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName, 'repository_tag' => $repositoryTag],
        );

        return $response;
    }

    /**
     * GET /v2/registries/{registry_name}/repositoriesV2
     *
     * @return Response<array{'repositories'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRepositoriesV2(
        string $registryName,
        ?int $perPage = null,
        ?int $page = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'repositories'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registries/'.Transport::segment($registryName).'/repositoriesV2',
            ['per_page' => $perPage, 'page' => $page, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registries_list_repositoriesV2',
            ['registry_name' => $registryName],
        );

        return $response;
    }
}
