<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\LoadBalancers\AddDropletsRequest;
use WTroiano\DigitalOcean\Requests\LoadBalancers\AddForwardingRulesRequest;
use WTroiano\DigitalOcean\Requests\LoadBalancers\LoadBalancerCreate0;
use WTroiano\DigitalOcean\Requests\LoadBalancers\LoadBalancerCreate1;
use WTroiano\DigitalOcean\Requests\LoadBalancers\LoadBalancerUpdate0;
use WTroiano\DigitalOcean\Requests\LoadBalancers\LoadBalancerUpdate1;
use WTroiano\DigitalOcean\Requests\LoadBalancers\RemoveDropletsRequest;
use WTroiano\DigitalOcean\Requests\LoadBalancers\RemoveForwardingRulesRequest;

final readonly class LoadBalancers
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/load_balancers
     *
     * @return Response<array{'load_balancers'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'load_balancers'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/load_balancers',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'loadBalancers_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/load_balancers
     *
     * @return Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}>
     */
    public function create(
        LoadBalancerCreate0|LoadBalancerCreate1 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/load_balancers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/load_balancers/{lb_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $lbId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'loadBalancers_delete',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * GET /v2/load_balancers/{lb_id}
     *
     * @return Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}>
     */
    public function get(
        string $lbId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'loadBalancers_get',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * PUT /v2/load_balancers/{lb_id}
     *
     * @return Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}>
     */
    public function update(
        string $lbId,
        LoadBalancerUpdate0|LoadBalancerUpdate1 $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'load_balancer'?: array{'id'?: string, 'name'?: string, 'project_id'?: string, 'ipv6'?: string, 'size_unit'?: int, 'size'?: string, 'algorithm'?: string, 'status'?: string, 'created_at'?: string, 'forwarding_rules': list<array<string, mixed>>, 'health_check'?: array<string, mixed>, 'sticky_sessions'?: array<string, mixed>, 'redirect_http_to_https'?: bool, 'enable_proxy_protocol'?: bool, 'enable_backend_keepalive'?: bool, 'http_idle_timeout_seconds'?: int, 'vpc_uuid'?: string, 'subnet_uuid'?: string, 'disable_lets_encrypt_dns_records'?: bool, 'firewall'?: array<string, mixed>, 'network'?: string, 'network_stack'?: string, 'type'?: string, 'domains'?: list<array<string, mixed>>, 'glb_settings'?: array<string, mixed>, 'target_load_balancer_ids'?: list<string>, 'tls_cipher_policy'?: string, 'ip'?: string, 'region'?: array<string, mixed>, 'droplet_ids'?: list<int>, 'tag'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_update',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * DELETE /v2/load_balancers/{lb_id}/cache
     *
     * @return Response<null>
     */
    public function deleteCache(
        string $lbId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId).'/cache',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'loadBalancers_delete_cache',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * DELETE /v2/load_balancers/{lb_id}/droplets
     *
     * @return Response<null>
     */
    public function removeDroplets(
        string $lbId,
        RemoveDropletsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId).'/droplets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_remove_droplets',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * POST /v2/load_balancers/{lb_id}/droplets
     *
     * @return Response<null>
     */
    public function addDroplets(
        string $lbId,
        AddDropletsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId).'/droplets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_add_droplets',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * DELETE /v2/load_balancers/{lb_id}/forwarding_rules
     *
     * @return Response<null>
     */
    public function removeForwardingRules(
        string $lbId,
        RemoveForwardingRulesRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId).'/forwarding_rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_remove_forwardingRules',
            ['lb_id' => $lbId],
        );

        return $response;
    }

    /**
     * POST /v2/load_balancers/{lb_id}/forwarding_rules
     *
     * @return Response<null>
     */
    public function addForwardingRules(
        string $lbId,
        AddForwardingRulesRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/load_balancers/'.Transport::segment($lbId).'/forwarding_rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'loadBalancers_add_forwardingRules',
            ['lb_id' => $lbId],
        );

        return $response;
    }
}
