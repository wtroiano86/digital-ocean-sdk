<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Organizations\CreateTeamRequest;

final readonly class Organizations
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /v2/organizations/team
     *
     * @return Response<array{'team': array{'uuid': string, 'name': string}, 'invitations'?: array<string, mixed>}>
     */
    public function createTeam(
        CreateTeamRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'team': array{'uuid': string, 'name': string}, 'invitations'?: array<string, mixed>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/organizations/team',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'organizations_create_team',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/organizations/teams
     *
     * @return Response<array{'teams': list<array<string, mixed>>}>
     */
    public function listTeams(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'teams': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/organizations/teams',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'organizations_list_teams',
            [],
        );

        return $response;
    }
}
