<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Firewalls\AddRulesRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\AddTagsRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\AssignDropletsRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\CreateRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\DeleteDropletsRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\DeleteRulesRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\DeleteTagsRequest;
use WTroiano\DigitalOcean\Requests\Firewalls\UpdateRequest;

final readonly class Firewalls
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/firewalls
     *
     * @return Response<array{'firewalls'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'firewalls'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/firewalls',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'firewalls_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/firewalls
     *
     * @return Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}>
     */
    public function create(
        CreateRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/firewalls',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/firewalls/{firewall_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $firewallId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'firewalls_delete',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * GET /v2/firewalls/{firewall_id}
     *
     * @return Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}>
     */
    public function get(
        string $firewallId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'firewalls_get',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * PUT /v2/firewalls/{firewall_id}
     *
     * @return Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}>
     */
    public function update(
        string $firewallId,
        UpdateRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'firewall'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'pending_changes'?: list<array<string, mixed>>, 'name'?: string, 'droplet_ids'?: list<mixed>|null, 'tags'?: list<mixed>|null, 'inbound_rules'?: list<mixed>|null, 'outbound_rules'?: list<mixed>|null}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_update',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * DELETE /v2/firewalls/{firewall_id}/droplets
     *
     * @return Response<null>
     */
    public function deleteDroplets(
        string $firewallId,
        DeleteDropletsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/droplets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_delete_droplets',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * POST /v2/firewalls/{firewall_id}/droplets
     *
     * @return Response<null>
     */
    public function assignDroplets(
        string $firewallId,
        AssignDropletsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/droplets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_assign_droplets',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * DELETE /v2/firewalls/{firewall_id}/rules
     *
     * @return Response<null>
     */
    public function deleteRules(
        string $firewallId,
        DeleteRulesRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_delete_rules',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * POST /v2/firewalls/{firewall_id}/rules
     *
     * @return Response<null>
     */
    public function addRules(
        string $firewallId,
        AddRulesRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_add_rules',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * DELETE /v2/firewalls/{firewall_id}/tags
     *
     * @return Response<null>
     */
    public function deleteTags(
        string $firewallId,
        DeleteTagsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/tags',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_delete_tags',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }

    /**
     * POST /v2/firewalls/{firewall_id}/tags
     *
     * @return Response<null>
     */
    public function addTags(
        string $firewallId,
        AddTagsRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/firewalls/'.Transport::segment($firewallId).'/tags',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'firewalls_add_tags',
            ['firewall_id' => $firewallId],
        );

        return $response;
    }
}
