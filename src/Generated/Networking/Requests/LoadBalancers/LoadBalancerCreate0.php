<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\LoadBalancers;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class LoadBalancerCreate0 extends Fields
{
    /**
     * @param  list<int>  $dropletIds
     * @param  'ams1'|'ams2'|'ams3'|'blr1'|'fra1'|'lon1'|'nyc1'|'nyc2'|'nyc3'|'sfo1'|'sfo2'|'sfo3'|'sgp1'|'tor1'|'syd1'  $region
     * @param  list<ForwardingRule>  $forwardingRules
     * @param  'lb-small'|'lb-medium'|'lb-large'|Omitted  $size
     * @param  'round_robin'|'least_connections'|Omitted  $algorithm
     * @param  'EXTERNAL'|'INTERNAL'|Omitted  $network
     * @param  'IPV4'|'DUALSTACK'|Omitted  $networkStack
     * @param  'REGIONAL'|'REGIONAL_NETWORK'|'GLOBAL'|Omitted  $type
     * @param  list<Domains>|Omitted  $domains
     * @param  list<string>|Omitted  $targetLoadBalancerIds
     * @param  'DEFAULT'|'STRONG'|Omitted  $tlsCipherPolicy
     */
    public function __construct(
        public array $dropletIds,
        public string $region,
        public array $forwardingRules,
        public string|Omitted $ip = Omitted::Value,
        public string|Omitted $name = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public int|Omitted $sizeUnit = Omitted::Value,
        public string|Omitted $size = Omitted::Value,
        public string|Omitted $algorithm = Omitted::Value,
        public HealthCheck|Omitted $healthCheck = Omitted::Value,
        public StickySessions|Omitted $stickySessions = Omitted::Value,
        public bool|Omitted $redirectHttpToHttps = Omitted::Value,
        public bool|Omitted $enableProxyProtocol = Omitted::Value,
        public bool|Omitted $enableBackendKeepalive = Omitted::Value,
        public int|Omitted $httpIdleTimeoutSeconds = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
        public string|Omitted $subnetUuid = Omitted::Value,
        public bool|Omitted $disableLetsEncryptDnsRecords = Omitted::Value,
        public LbFirewall|Omitted $firewall = Omitted::Value,
        public string|Omitted $network = Omitted::Value,
        public string|Omitted $networkStack = Omitted::Value,
        public string|Omitted $type = Omitted::Value,
        public array|Omitted $domains = Omitted::Value,
        public GlbSettings|Omitted $glbSettings = Omitted::Value,
        public array|Omitted $targetLoadBalancerIds = Omitted::Value,
        public string|Omitted $tlsCipherPolicy = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'droplet_ids' => $this->dropletIds,
            'region' => $this->region,
            'forwarding_rules' => $this->forwardingRules,
            'ip' => $this->ip,
            'name' => $this->name,
            'project_id' => $this->projectId,
            'size_unit' => $this->sizeUnit,
            'size' => $this->size,
            'algorithm' => $this->algorithm,
            'health_check' => $this->healthCheck,
            'sticky_sessions' => $this->stickySessions,
            'redirect_http_to_https' => $this->redirectHttpToHttps,
            'enable_proxy_protocol' => $this->enableProxyProtocol,
            'enable_backend_keepalive' => $this->enableBackendKeepalive,
            'http_idle_timeout_seconds' => $this->httpIdleTimeoutSeconds,
            'vpc_uuid' => $this->vpcUuid,
            'subnet_uuid' => $this->subnetUuid,
            'disable_lets_encrypt_dns_records' => $this->disableLetsEncryptDnsRecords,
            'firewall' => $this->firewall,
            'network' => $this->network,
            'network_stack' => $this->networkStack,
            'type' => $this->type,
            'domains' => $this->domains,
            'glb_settings' => $this->glbSettings,
            'target_load_balancer_ids' => $this->targetLoadBalancerIds,
            'tls_cipher_policy' => $this->tlsCipherPolicy,
        ];
    }
}
