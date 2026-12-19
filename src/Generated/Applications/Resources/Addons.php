<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Addons\CreateRequest;
use WTroiano\DigitalOcean\Requests\Addons\PatchPlanRequest;
use WTroiano\DigitalOcean\Requests\Addons\PatchRequest;

final readonly class Addons
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/add-ons/apps
     *
     * @return Response<array{'apps'?: list<array<string, mixed>>}>
     */
    public function getApp(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'apps'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/add-ons/apps',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'addons_get_app',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/add-ons/apps/{app_slug}/metadata
     *
     * @return Response<array{'metadata'?: list<array<string, mixed>>}>
     */
    public function getAppMetadata(
        string $appSlug,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'metadata'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/add-ons/apps/'.Transport::segment($appSlug).'/metadata',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'addons_get_app_metadata',
            ['app_slug' => $appSlug],
        );

        return $response;
    }

    /**
     * GET /v2/add-ons/saas
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/add-ons/saas',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'addons_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/add-ons/saas
     *
     * @return Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}>
     */
    public function create(
        CreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/add-ons/saas',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'addons_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/add-ons/saas/{resource_uuid}
     *
     * @return Response<null>
     */
    public function delete(
        string $resourceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/add-ons/saas/'.Transport::segment($resourceUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'addons_delete',
            ['resource_uuid' => $resourceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/add-ons/saas/{resource_uuid}
     *
     * @return Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}>
     */
    public function get(
        string $resourceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/add-ons/saas/'.Transport::segment($resourceUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'addons_get',
            ['resource_uuid' => $resourceUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/add-ons/saas/{resource_uuid}
     *
     * @return Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}>
     */
    public function patch(
        string $resourceUuid,
        PatchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/add-ons/saas/'.Transport::segment($resourceUuid),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'addons_patch',
            ['resource_uuid' => $resourceUuid],
        );

        return $response;
    }

    /**
     * PATCH /v2/add-ons/saas/{resource_uuid}/plan
     *
     * @return Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}>
     */
    public function patchPlan(
        string $resourceUuid,
        PatchPlanRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resource'?: array{'uuid': string, 'name': string, 'state': string, 'app_name'?: string, 'app_slug': string, 'plan_name'?: string, 'plan_slug': string, 'plan_price_per_month'?: int, 'has_config': bool, 'metadata'?: list<array<string, mixed>>, 'sso_url'?: string, 'message'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/add-ons/saas/'.Transport::segment($resourceUuid).'/plan',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'addons_patch_plan',
            ['resource_uuid' => $resourceUuid],
        );

        return $response;
    }
}
