<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Kubernetes;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ClusterUpdate extends Fields
{
    /**
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public array|Omitted $tags = Omitted::Value,
        public MaintenancePolicy|null|Omitted $maintenancePolicy = Omitted::Value,
        public bool|Omitted $autoUpgrade = Omitted::Value,
        public bool|Omitted $surgeUpgrade = Omitted::Value,
        public bool|Omitted $ha = Omitted::Value,
        public bool|Omitted $gpuOperatorReady = Omitted::Value,
        public bool|Omitted $disableManagedGatewayApi = Omitted::Value,
        public ControlPlaneFirewall|null|Omitted $controlPlaneFirewall = Omitted::Value,
        public ClusterAutoscalerConfiguration|null|Omitted $clusterAutoscalerConfiguration = Omitted::Value,
        public Sso|null|Omitted $sso = Omitted::Value,
        public RoutingAgent|null|Omitted $routingAgent = Omitted::Value,
        public P2pOciRegistryPlugin|null|Omitted $p2pOciRegistryPlugin = Omitted::Value,
        public NfsCsiPlugin|null|Omitted $nfsCsiPlugin = Omitted::Value,
        public AmdGpuDevicePlugin|null|Omitted $amdGpuDevicePlugin = Omitted::Value,
        public AmdGpuDeviceMetricsExporterPlugin|null|Omitted $amdGpuDeviceMetricsExporterPlugin = Omitted::Value,
        public NvidiaGpuDevicePlugin|null|Omitted $nvidiaGpuDevicePlugin = Omitted::Value,
        public NvidiaGpuDraDriver|null|Omitted $nvidiaGpuDraDriver = Omitted::Value,
        public AmdGpuDraDriver|null|Omitted $amdGpuDraDriver = Omitted::Value,
        public RdmaSharedDevPlugin|null|Omitted $rdmaSharedDevPlugin = Omitted::Value,
        public CorednsAutoscaler|null|Omitted $corednsAutoscaler = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'tags' => $this->tags,
            'maintenance_policy' => $this->maintenancePolicy,
            'auto_upgrade' => $this->autoUpgrade,
            'surge_upgrade' => $this->surgeUpgrade,
            'ha' => $this->ha,
            'gpu_operator_ready' => $this->gpuOperatorReady,
            'disable_managed_gateway_api' => $this->disableManagedGatewayApi,
            'control_plane_firewall' => $this->controlPlaneFirewall,
            'cluster_autoscaler_configuration' => $this->clusterAutoscalerConfiguration,
            'sso' => $this->sso,
            'routing_agent' => $this->routingAgent,
            'p2p_oci_registry_plugin' => $this->p2pOciRegistryPlugin,
            'nfs_csi_plugin' => $this->nfsCsiPlugin,
            'amd_gpu_device_plugin' => $this->amdGpuDevicePlugin,
            'amd_gpu_device_metrics_exporter_plugin' => $this->amdGpuDeviceMetricsExporterPlugin,
            'nvidia_gpu_device_plugin' => $this->nvidiaGpuDevicePlugin,
            'nvidia_gpu_dra_driver' => $this->nvidiaGpuDraDriver,
            'amd_gpu_dra_driver' => $this->amdGpuDraDriver,
            'rdma_shared_dev_plugin' => $this->rdmaSharedDevPlugin,
            'coredns_autoscaler' => $this->corednsAutoscaler,
        ];
    }
}
