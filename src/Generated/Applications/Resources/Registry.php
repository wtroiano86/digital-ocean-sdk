<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Registry\RegistryCreate;
use WTroiano\DigitalOcean\Requests\Registry\RegistryRunGc;
use WTroiano\DigitalOcean\Requests\Registry\UpdateRegistry;
use WTroiano\DigitalOcean\Requests\Registry\UpdateSubscriptionRequest;
use WTroiano\DigitalOcean\Requests\Registry\ValidateRegistry;

final readonly class Registry
{
    public function __construct(private Transport $transport) {}

    /**
     * DELETE /v2/registry
     *
     * @return Response<null>
     */
    public function delete(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/registry',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_delete',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registry
     *
     * @return Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string, 'subscription'?: array<string, mixed>}}>
     */
    public function get(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string, 'subscription'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registry',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_get',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registry
     *
     * @return Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string, 'subscription'?: array<string, mixed>}}>
     */
    public function create(
        RegistryCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'registry'?: array{'name'?: string, 'created_at'?: string, 'region'?: string, 'storage_usage_bytes'?: int, 'storage_usage_bytes_updated_at'?: string, 'subscription'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registry',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registry_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registry/docker-credentials
     *
     * @return Response<array{'auths'?: array{'registry.digitalocean.com'?: array<string, mixed>}}>
     */
    public function getDockerCredentials(
        ?int $expirySeconds = null,
        ?bool $readWrite = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'auths'?: array{'registry.digitalocean.com'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registry/docker-credentials',
            ['expiry_seconds' => $expirySeconds, 'read_write' => $readWrite],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_get_dockerCredentials',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registry/options
     *
     * @return Response<array{'options'?: array{'available_regions'?: list<string>, 'subscription_tiers'?: list<array<string, mixed>>}}>
     */
    public function getOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'options'?: array{'available_regions'?: list<string>, 'subscription_tiers'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registry/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_get_options',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registry/subscription
     *
     * @return Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function getSubscription(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'subscription'?: array{'tier'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registry/subscription',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_get_subscription',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registry/subscription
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
            'https://api.digitalocean.com'.'/v2/registry/subscription',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registry_update_subscription',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/registry/validate-name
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
            'https://api.digitalocean.com'.'/v2/registry/validate-name',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registry_validate_name',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/garbage-collection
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/garbage-collection',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_get_garbageCollection',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * POST /v2/registry/{registry_name}/garbage-collection
     *
     * @return Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}>
     */
    public function runGarbageCollection(
        string $registryName,
        RegistryRunGc|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'garbage_collection'?: array{'uuid'?: string, 'registry_name'?: string, 'status'?: string, 'created_at'?: string, 'updated_at'?: string, 'blobs_deleted'?: int, 'freed_bytes'?: int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/garbage-collection',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registry_run_garbageCollection',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * PUT /v2/registry/{registry_name}/garbage-collection/{garbage_collection_uuid}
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/garbage-collection/'.Transport::segment($garbageCollectionUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'registry_update_garbageCollection',
            ['registry_name' => $registryName, 'garbage_collection_uuid' => $garbageCollectionUuid],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/garbage-collections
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/garbage-collections',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_list_garbageCollections',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/repositories
     *
     * @return Response<array{'repositories'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRepositories(
        string $registryName,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'repositories'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositories',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_list_repositories',
            ['registry_name' => $registryName],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/repositories/{repository_name}/digests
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/digests',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_list_repositoryManifests',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName],
        );

        return $response;
    }

    /**
     * DELETE /v2/registry/{registry_name}/repositories/{repository_name}/digests/{manifest_digest}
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/digests/'.Transport::segment($manifestDigest),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_delete_repositoryManifest',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName, 'manifest_digest' => $manifestDigest],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/repositories/{repository_name}/tags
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/tags',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_list_repositoryTags',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName],
        );

        return $response;
    }

    /**
     * DELETE /v2/registry/{registry_name}/repositories/{repository_name}/tags/{repository_tag}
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositories/'.Transport::segment($repositoryName).'/tags/'.Transport::segment($repositoryTag),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_delete_repositoryTag',
            ['registry_name' => $registryName, 'repository_name' => $repositoryName, 'repository_tag' => $repositoryTag],
        );

        return $response;
    }

    /**
     * GET /v2/registry/{registry_name}/repositoriesV2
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
            'https://api.digitalocean.com'.'/v2/registry/'.Transport::segment($registryName).'/repositoriesV2',
            ['per_page' => $perPage, 'page' => $page, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'registry_list_repositoriesV2',
            ['registry_name' => $registryName],
        );

        return $response;
    }
}
