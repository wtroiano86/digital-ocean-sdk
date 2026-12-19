<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Kubernetes\Cluster;
use WTroiano\DigitalOcean\Requests\Kubernetes\ClusterlintRequest;
use WTroiano\DigitalOcean\Requests\Kubernetes\ClusterRegistries;
use WTroiano\DigitalOcean\Requests\Kubernetes\ClusterRegistry;
use WTroiano\DigitalOcean\Requests\Kubernetes\ClusterUpdate;
use WTroiano\DigitalOcean\Requests\Kubernetes\DestroyAssociatedKubernetesResources;
use WTroiano\DigitalOcean\Requests\Kubernetes\KubernetesNodePool;
use WTroiano\DigitalOcean\Requests\Kubernetes\KubernetesNodePoolUpdate;
use WTroiano\DigitalOcean\Requests\Kubernetes\RecycleNodePoolRequest;
use WTroiano\DigitalOcean\Requests\Kubernetes\UpgradeClusterRequest;

final readonly class Kubernetes
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/kubernetes/clusters
     *
     * @return Response<array{'kubernetes_clusters'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listClusters(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kubernetes_clusters'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_list_clusters',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/clusters
     *
     * @return Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null}}>
     */
    public function createCluster(
        Cluster $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_create_cluster',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/clusters/{cluster_id}
     *
     * @return Response<null>
     */
    public function deleteCluster(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_delete_cluster',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}
     *
     * @return Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'disable_managed_gateway_api'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'registries'?: list<mixed>|null, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null}}>
     */
    public function getCluster(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'disable_managed_gateway_api'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'registries'?: list<mixed>|null, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_cluster',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * PUT /v2/kubernetes/clusters/{cluster_id}
     *
     * @return Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null}}>
     */
    public function updateCluster(
        string $clusterId,
        ClusterUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kubernetes_cluster'?: array{'id'?: string, 'name': string, 'region': string, 'version': string, 'cluster_subnet'?: string, 'service_subnet'?: string, 'vpc_uuid'?: string, 'worker_subnet_uuid'?: string, 'ipv4'?: string, 'endpoint'?: string, 'tags'?: list<string>, 'node_pools': list<array<string, mixed>>, 'maintenance_policy'?: array<string, mixed>|null, 'auto_upgrade'?: bool, 'isolated_workers'?: bool, 'max_pods_per_node'?: int, 'gpu_operator_ready'?: bool, 'status'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'surge_upgrade'?: bool, 'ha'?: bool, 'registry_enabled'?: bool, 'control_plane_firewall'?: array<string, mixed>|null, 'cluster_autoscaler_configuration'?: array<string, mixed>|null, 'sso'?: array<string, mixed>|null, 'routing_agent'?: array<string, mixed>|null, 'p2p_oci_registry_plugin'?: array<string, mixed>|null, 'nfs_csi_plugin'?: array<string, mixed>|null, 'amd_gpu_device_plugin'?: array<string, mixed>|null, 'amd_gpu_device_metrics_exporter_plugin'?: array<string, mixed>|null, 'nvidia_gpu_device_plugin'?: array<string, mixed>|null, 'nvidia_gpu_dra_driver'?: array<string, mixed>|null, 'amd_gpu_dra_driver'?: array<string, mixed>|null, 'rdma_shared_dev_plugin'?: array<string, mixed>|null, 'coredns_autoscaler'?: array<string, mixed>|null, 'insights'?: array<string, mixed>|null}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_update_cluster',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/clusterlint
     *
     * @return Response<array{'run_id'?: string, 'requested_at'?: string, 'completed_at'?: string, 'diagnostics'?: list<array<string, mixed>>}>
     */
    public function getClusterLintResults(
        string $clusterId,
        ?string $runId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run_id'?: string, 'requested_at'?: string, 'completed_at'?: string, 'diagnostics'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/clusterlint',
            ['run_id' => $runId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_clusterLintResults',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/clusters/{cluster_id}/clusterlint
     *
     * @return Response<array{'run_id'?: string}>
     */
    public function runClusterLint(
        string $clusterId,
        ClusterlintRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'run_id'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/clusterlint',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_run_clusterLint',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/credentials
     *
     * @return Response<array{'server'?: string, 'certificate_authority_data'?: string, 'client_certificate_data'?: string|null, 'client_key_data'?: string|null, 'token'?: string, 'expires_at'?: string}>
     */
    public function getCredentials(
        string $clusterId,
        ?int $expirySeconds = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'server'?: string, 'certificate_authority_data'?: string, 'client_certificate_data'?: string|null, 'client_key_data'?: string|null, 'token'?: string, 'expires_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/credentials',
            ['expiry_seconds' => $expirySeconds],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_credentials',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources
     *
     * @return Response<array{'load_balancers'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}>
     */
    public function listAssociatedResources(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'load_balancers'?: list<array<string, mixed>>, 'volumes'?: list<array<string, mixed>>, 'volume_snapshots'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/destroy_with_associated_resources',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_list_associatedResources',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources/dangerous
     *
     * @return Response<null>
     */
    public function destroyAssociatedResourcesDangerous(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/destroy_with_associated_resources/dangerous',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_destroy_associatedResourcesDangerous',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources/selective
     *
     * @return Response<null>
     */
    public function destroyAssociatedResourcesSelective(
        string $clusterId,
        DestroyAssociatedKubernetesResources $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/destroy_with_associated_resources/selective',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_destroy_associatedResourcesSelective',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/kubeconfig
     *
     * @param  'token'|'sso'|null  $type
     * @return Response<mixed>
     */
    public function getKubeconfig(
        string $clusterId,
        ?int $expirySeconds = null,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/kubeconfig',
            ['expiry_seconds' => $expirySeconds, 'type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_kubeconfig',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/node_pools
     *
     * @return Response<array{'node_pools'?: list<array<string, mixed>>}>
     */
    public function listNodePools(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'node_pools'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_list_nodePools',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/clusters/{cluster_id}/node_pools
     *
     * @return Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}>
     */
    public function addNodePool(
        string $clusterId,
        KubernetesNodePool $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_add_nodePool',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}
     *
     * @return Response<null>
     */
    public function deleteNodePool(
        string $clusterId,
        string $nodePoolId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools/'.Transport::segment($nodePoolId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_delete_nodePool',
            ['cluster_id' => $clusterId, 'node_pool_id' => $nodePoolId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}
     *
     * @return Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}>
     */
    public function getNodePool(
        string $clusterId,
        string $nodePoolId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools/'.Transport::segment($nodePoolId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_nodePool',
            ['cluster_id' => $clusterId, 'node_pool_id' => $nodePoolId],
        );

        return $response;
    }

    /**
     * PUT /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}
     *
     * @return Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}>
     */
    public function updateNodePool(
        string $clusterId,
        string $nodePoolId,
        KubernetesNodePoolUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'node_pool'?: array{'size': string, 'id'?: string, 'name': string, 'count': int, 'tags'?: list<string>, 'labels'?: array<string, mixed>|null, 'taints'?: list<array<string, mixed>>, 'auto_scale'?: bool, 'min_nodes'?: int, 'max_nodes'?: int, 'spot_reclaimed_at'?: string, 'nodes'?: list<array<string, mixed>>, 'gpu_partition_mode'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools/'.Transport::segment($nodePoolId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_update_nodePool',
            ['cluster_id' => $clusterId, 'node_pool_id' => $nodePoolId],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}/nodes/{node_id}
     *
     * @return Response<null>
     */
    public function deleteNode(
        string $clusterId,
        string $nodePoolId,
        string $nodeId,
        ?int $skipDrain = null,
        ?int $replace = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools/'.Transport::segment($nodePoolId).'/nodes/'.Transport::segment($nodeId),
            ['skip_drain' => $skipDrain, 'replace' => $replace],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_delete_node',
            ['cluster_id' => $clusterId, 'node_pool_id' => $nodePoolId, 'node_id' => $nodeId],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}/recycle
     *
     * @return Response<null>
     */
    public function recycleNodePool(
        string $clusterId,
        string $nodePoolId,
        RecycleNodePoolRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/node_pools/'.Transport::segment($nodePoolId).'/recycle',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_recycle_node_pool',
            ['cluster_id' => $clusterId, 'node_pool_id' => $nodePoolId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/status_messages
     *
     * @return Response<array{'messages'?: list<array<string, mixed>>}>
     */
    public function getStatusMessages(
        string $clusterId,
        ?string $since = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'messages'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/status_messages',
            ['since' => $since],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_status_messages',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/clusters/{cluster_id}/upgrade
     *
     * @return Response<null>
     */
    public function upgradeCluster(
        string $clusterId,
        UpgradeClusterRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/upgrade',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_upgrade_cluster',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/upgrades
     *
     * @return Response<array{'available_upgrade_versions'?: list<array<string, mixed>>|null}>
     */
    public function getAvailableUpgrades(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'available_upgrade_versions'?: list<array<string, mixed>>|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/upgrades',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_availableUpgrades',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/clusters/{cluster_id}/user
     *
     * @return Response<array{'kubernetes_cluster_user'?: array{'username'?: string, 'groups'?: list<string>}}>
     */
    public function getClusterUser(
        string $clusterId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'kubernetes_cluster_user'?: array{'username'?: string, 'groups'?: list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/clusters/'.Transport::segment($clusterId).'/user',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_get_clusterUser',
            ['cluster_id' => $clusterId],
        );

        return $response;
    }

    /**
     * GET /v2/kubernetes/options
     *
     * @return Response<array{'options'?: array{'regions'?: list<array<string, mixed>>, 'versions'?: list<array<string, mixed>>, 'sizes'?: list<array<string, mixed>>}}>
     */
    public function listOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'options'?: array{'regions'?: list<array<string, mixed>>, 'versions'?: list<array<string, mixed>>, 'sizes'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/kubernetes/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'kubernetes_list_options',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/registries
     *
     * @return Response<null>
     */
    public function removeRegistries(
        ClusterRegistries|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/registries',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_remove_registries',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/registries
     *
     * @return Response<null>
     */
    public function addRegistries(
        ClusterRegistries|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/registries',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_add_registries',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/kubernetes/registry
     *
     * @return Response<null>
     */
    public function removeRegistry(
        ClusterRegistry|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/kubernetes/registry',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_remove_registry',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/kubernetes/registry
     *
     * @return Response<null>
     */
    public function addRegistry(
        ClusterRegistry|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/kubernetes/registry',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'kubernetes_add_registry',
            [],
        );

        return $response;
    }
}
