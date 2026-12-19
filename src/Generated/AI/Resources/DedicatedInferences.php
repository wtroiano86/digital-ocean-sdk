<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\DedicatedInferences\DedicatedInferenceCreateRequest;
use WTroiano\DigitalOcean\Requests\DedicatedInferences\DedicatedInferenceTokenCreateRequest;
use WTroiano\DigitalOcean\Requests\DedicatedInferences\DedicatedInferenceUpdateRequest;

final readonly class DedicatedInferences
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/dedicated-inferences
     *
     * @param  'nyc2'|'tor1'|'atl1'|null  $region
     * @return Response<array{'dedicated_inferences': list<array<string, mixed>>, 'links': array{'pages'?: array<string, mixed>}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $region = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dedicated_inferences': list<array<string, mixed>>, 'links': array{'pages'?: array<string, mixed>}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences',
            ['per_page' => $perPage, 'page' => $page, 'region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/dedicated-inferences
     *
     * @return Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}, 'token'?: array{'id'?: string, 'name'?: string, 'value'?: string, 'created_at'?: string, 'is_managed'?: bool}}>
     */
    public function create(
        DedicatedInferenceCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}, 'token'?: array{'id'?: string, 'name'?: string, 'value'?: string, 'created_at'?: string, 'is_managed'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'dedicatedInferences_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/gpu-model-config
     *
     * @return Response<array{'gpu_model_configs'?: list<array<string, mixed>>}>
     */
    public function getGpuModelConfig(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'gpu_model_configs'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/gpu-model-config',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_get_gpu_model_config',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/sizes
     *
     * @return Response<array{'enabled_regions'?: list<string>, 'sizes'?: list<array<string, mixed>>}>
     */
    public function listSizes(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'enabled_regions'?: list<string>, 'sizes'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/sizes',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_list_sizes',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/dedicated-inferences/{dedicated_inference_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $dedicatedInferenceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_delete',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/{dedicated_inference_id}
     *
     * @return Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function get(
        string $dedicatedInferenceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_get',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * PATCH /v2/dedicated-inferences/{dedicated_inference_id}
     *
     * @return Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function patch(
        string $dedicatedInferenceId,
        DedicatedInferenceUpdateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'dedicated_inference'?: array{'id'?: string, 'status'?: string, 'region'?: string, 'vpc_uuid'?: string, 'spec'?: array<string, mixed>, 'pending_deployment_spec'?: array<string, mixed>, 'endpoints'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'dedicatedInferences_patch',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/{dedicated_inference_id}/accelerators
     *
     * @return Response<array{'accelerators'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listAccelerators(
        string $dedicatedInferenceId,
        ?int $perPage = null,
        ?int $page = null,
        ?string $slug = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'accelerators'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/accelerators',
            ['per_page' => $perPage, 'page' => $page, 'slug' => $slug],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_list_accelerators',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/{dedicated_inference_id}/accelerators/{accelerator_id}
     *
     * @return Response<array{'id'?: string, 'name'?: string, 'slug'?: string, 'role'?: string, 'status'?: string, 'created_at'?: string}>
     */
    public function getAccelerator(
        string $dedicatedInferenceId,
        string $acceleratorId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: string, 'name'?: string, 'slug'?: string, 'role'?: string, 'status'?: string, 'created_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/accelerators/'.Transport::segment($acceleratorId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_get_accelerator',
            ['dedicated_inference_id' => $dedicatedInferenceId, 'accelerator_id' => $acceleratorId],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/{dedicated_inference_id}/ca
     *
     * @return Response<array{'cert': string}>
     */
    public function getCa(
        string $dedicatedInferenceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'cert': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/ca',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_get_ca',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * GET /v2/dedicated-inferences/{dedicated_inference_id}/tokens
     *
     * @return Response<array{'tokens'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listTokens(
        string $dedicatedInferenceId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tokens'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/tokens',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_list_tokens',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * POST /v2/dedicated-inferences/{dedicated_inference_id}/tokens
     *
     * @return Response<array{'token'?: array{'id'?: string, 'name'?: string, 'value'?: string, 'created_at'?: string, 'is_managed'?: bool}}>
     */
    public function createTokens(
        string $dedicatedInferenceId,
        DedicatedInferenceTokenCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'token'?: array{'id'?: string, 'name'?: string, 'value'?: string, 'created_at'?: string, 'is_managed'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/tokens',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'dedicatedInferences_create_tokens',
            ['dedicated_inference_id' => $dedicatedInferenceId],
        );

        return $response;
    }

    /**
     * DELETE /v2/dedicated-inferences/{dedicated_inference_id}/tokens/{token_id}
     *
     * @return Response<null>
     */
    public function deleteTokens(
        string $dedicatedInferenceId,
        string $tokenId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/dedicated-inferences/'.Transport::segment($dedicatedInferenceId).'/tokens/'.Transport::segment($tokenId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'dedicatedInferences_delete_tokens',
            ['dedicated_inference_id' => $dedicatedInferenceId, 'token_id' => $tokenId],
        );

        return $response;
    }
}
