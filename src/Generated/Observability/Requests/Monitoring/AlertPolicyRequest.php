<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Monitoring;

use WTroiano\DigitalOcean\Data\Fields;

final readonly class AlertPolicyRequest extends Fields
{
    /**
     * @param  'GreaterThan'|'LessThan'  $compare
     * @param  list<string>  $entities
     * @param  list<string>  $tags
     * @param  'v1/insights/droplet/load_1'|'v1/insights/droplet/load_5'|'v1/insights/droplet/load_15'|'v1/insights/droplet/memory_utilization_percent'|'v1/insights/droplet/disk_utilization_percent'|'v1/insights/droplet/cpu'|'v1/insights/droplet/disk_read'|'v1/insights/droplet/disk_write'|'v1/insights/droplet/public_outbound_bandwidth'|'v1/insights/droplet/public_inbound_bandwidth'|'v1/insights/droplet/private_outbound_bandwidth'|'v1/insights/droplet/private_inbound_bandwidth'|'v1/insights/lbaas/avg_cpu_utilization_percent'|'v1/insights/lbaas/connection_utilization_percent'|'v1/insights/lbaas/droplet_health'|'v1/insights/lbaas/tls_connections_per_second_utilization_percent'|'v1/insights/lbaas/increase_in_http_error_rate_percentage_5xx'|'v1/insights/lbaas/increase_in_http_error_rate_percentage_4xx'|'v1/insights/lbaas/increase_in_http_error_rate_count_5xx'|'v1/insights/lbaas/increase_in_http_error_rate_count_4xx'|'v1/insights/lbaas/high_http_request_response_time'|'v1/insights/lbaas/high_http_request_response_time_50p'|'v1/insights/lbaas/high_http_request_response_time_95p'|'v1/insights/lbaas/high_http_request_response_time_99p'|'v1/dbaas/alerts/load_15_alerts'|'v1/dbaas/alerts/memory_utilization_alerts'|'v1/dbaas/alerts/disk_utilization_alerts'|'v1/dbaas/alerts/cpu_alerts'|'v1/droplet/autoscale_alerts/current_instances'|'v1/droplet/autoscale_alerts/target_instances'|'v1/droplet/autoscale_alerts/current_cpu_utilization'|'v1/droplet/autoscale_alerts/target_cpu_utilization'|'v1/droplet/autoscale_alerts/current_memory_utilization'|'v1/droplet/autoscale_alerts/target_memory_utilization'|'v1/droplet/autoscale_alerts/scale_up'|'v1/droplet/autoscale_alerts/scale_down'  $type
     * @param  '5m'|'10m'|'30m'|'1h'  $window
     */
    public function __construct(
        public Alerts $alerts,
        public string $compare,
        public string $description,
        public bool $enabled,
        public array $entities,
        public array $tags,
        public string $type,
        public float $value,
        public string $window,
    ) {}

    public function fields(): array
    {
        return [
            'alerts' => $this->alerts,
            'compare' => $this->compare,
            'description' => $this->description,
            'enabled' => $this->enabled,
            'entities' => $this->entities,
            'tags' => $this->tags,
            'type' => $this->type,
            'value' => $this->value,
            'window' => $this->window,
        ];
    }
}
