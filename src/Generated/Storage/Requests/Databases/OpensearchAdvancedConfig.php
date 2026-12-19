<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class OpensearchAdvancedConfig extends Fields
{
    /**
     * @param  list<string>|Omitted  $reindexRemoteWhitelist
     */
    public function __construct(
        public int|Omitted $httpMaxContentLengthBytes = Omitted::Value,
        public int|Omitted $httpMaxHeaderSizeBytes = Omitted::Value,
        public int|Omitted $httpMaxInitialLineLengthBytes = Omitted::Value,
        public int|Omitted $indicesQueryBoolMaxClauseCount = Omitted::Value,
        public int|Omitted $indicesFielddataCacheSizePercentage = Omitted::Value,
        public int|Omitted $indicesMemoryIndexBufferSizePercentage = Omitted::Value,
        public int|Omitted $indicesMemoryMinIndexBufferSizeMb = Omitted::Value,
        public int|Omitted $indicesMemoryMaxIndexBufferSizeMb = Omitted::Value,
        public int|Omitted $indicesQueriesCacheSizePercentage = Omitted::Value,
        public int|Omitted $indicesRecoveryMaxMbPerSec = Omitted::Value,
        public int|Omitted $indicesRecoveryMaxConcurrentFileChunks = Omitted::Value,
        public int|Omitted $threadPoolSearchSize = Omitted::Value,
        public int|Omitted $threadPoolSearchThrottledSize = Omitted::Value,
        public int|Omitted $threadPoolGetSize = Omitted::Value,
        public int|Omitted $threadPoolAnalyzeSize = Omitted::Value,
        public int|Omitted $threadPoolWriteSize = Omitted::Value,
        public int|Omitted $threadPoolForceMergeSize = Omitted::Value,
        public int|Omitted $threadPoolSearchQueueSize = Omitted::Value,
        public int|Omitted $threadPoolSearchThrottledQueueSize = Omitted::Value,
        public int|Omitted $threadPoolGetQueueSize = Omitted::Value,
        public int|Omitted $threadPoolAnalyzeQueueSize = Omitted::Value,
        public int|Omitted $threadPoolWriteQueueSize = Omitted::Value,
        public bool|Omitted $ismEnabled = Omitted::Value,
        public bool|Omitted $ismHistoryEnabled = Omitted::Value,
        public int|Omitted $ismHistoryMaxAgeHours = Omitted::Value,
        public int|Omitted $ismHistoryMaxDocs = Omitted::Value,
        public int|Omitted $ismHistoryRolloverCheckPeriodHours = Omitted::Value,
        public int|Omitted $ismHistoryRolloverRetentionPeriodDays = Omitted::Value,
        public int|Omitted $searchMaxBuckets = Omitted::Value,
        public bool|Omitted $actionAutoCreateIndexEnabled = Omitted::Value,
        public bool|Omitted $enableSecurityAudit = Omitted::Value,
        public bool|Omitted $actionDestructiveRequiresName = Omitted::Value,
        public int|Omitted $clusterMaxShardsPerNode = Omitted::Value,
        public bool|Omitted $overrideMainResponseVersion = Omitted::Value,
        public string|Omitted $scriptMaxCompilationsRate = Omitted::Value,
        public int|Omitted $clusterRoutingAllocationNodeConcurrentRecoveries = Omitted::Value,
        public array|Omitted $reindexRemoteWhitelist = Omitted::Value,
        public bool|Omitted $pluginsAlertingFilterByBackendRolesEnabled = Omitted::Value,
        public bool|Omitted $knnMemoryCircuitBreakerEnabled = Omitted::Value,
        public int|Omitted $knnMemoryCircuitBreakerLimit = Omitted::Value,
        public bool|Omitted $keepIndexRefreshInterval = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'http_max_content_length_bytes' => $this->httpMaxContentLengthBytes,
            'http_max_header_size_bytes' => $this->httpMaxHeaderSizeBytes,
            'http_max_initial_line_length_bytes' => $this->httpMaxInitialLineLengthBytes,
            'indices_query_bool_max_clause_count' => $this->indicesQueryBoolMaxClauseCount,
            'indices_fielddata_cache_size_percentage' => $this->indicesFielddataCacheSizePercentage,
            'indices_memory_index_buffer_size_percentage' => $this->indicesMemoryIndexBufferSizePercentage,
            'indices_memory_min_index_buffer_size_mb' => $this->indicesMemoryMinIndexBufferSizeMb,
            'indices_memory_max_index_buffer_size_mb' => $this->indicesMemoryMaxIndexBufferSizeMb,
            'indices_queries_cache_size_percentage' => $this->indicesQueriesCacheSizePercentage,
            'indices_recovery_max_mb_per_sec' => $this->indicesRecoveryMaxMbPerSec,
            'indices_recovery_max_concurrent_file_chunks' => $this->indicesRecoveryMaxConcurrentFileChunks,
            'thread_pool_search_size' => $this->threadPoolSearchSize,
            'thread_pool_search_throttled_size' => $this->threadPoolSearchThrottledSize,
            'thread_pool_get_size' => $this->threadPoolGetSize,
            'thread_pool_analyze_size' => $this->threadPoolAnalyzeSize,
            'thread_pool_write_size' => $this->threadPoolWriteSize,
            'thread_pool_force_merge_size' => $this->threadPoolForceMergeSize,
            'thread_pool_search_queue_size' => $this->threadPoolSearchQueueSize,
            'thread_pool_search_throttled_queue_size' => $this->threadPoolSearchThrottledQueueSize,
            'thread_pool_get_queue_size' => $this->threadPoolGetQueueSize,
            'thread_pool_analyze_queue_size' => $this->threadPoolAnalyzeQueueSize,
            'thread_pool_write_queue_size' => $this->threadPoolWriteQueueSize,
            'ism_enabled' => $this->ismEnabled,
            'ism_history_enabled' => $this->ismHistoryEnabled,
            'ism_history_max_age_hours' => $this->ismHistoryMaxAgeHours,
            'ism_history_max_docs' => $this->ismHistoryMaxDocs,
            'ism_history_rollover_check_period_hours' => $this->ismHistoryRolloverCheckPeriodHours,
            'ism_history_rollover_retention_period_days' => $this->ismHistoryRolloverRetentionPeriodDays,
            'search_max_buckets' => $this->searchMaxBuckets,
            'action_auto_create_index_enabled' => $this->actionAutoCreateIndexEnabled,
            'enable_security_audit' => $this->enableSecurityAudit,
            'action_destructive_requires_name' => $this->actionDestructiveRequiresName,
            'cluster_max_shards_per_node' => $this->clusterMaxShardsPerNode,
            'override_main_response_version' => $this->overrideMainResponseVersion,
            'script_max_compilations_rate' => $this->scriptMaxCompilationsRate,
            'cluster_routing_allocation_node_concurrent_recoveries' => $this->clusterRoutingAllocationNodeConcurrentRecoveries,
            'reindex_remote_whitelist' => $this->reindexRemoteWhitelist,
            'plugins_alerting_filter_by_backend_roles_enabled' => $this->pluginsAlertingFilterByBackendRolesEnabled,
            'knn_memory_circuit_breaker_enabled' => $this->knnMemoryCircuitBreakerEnabled,
            'knn_memory_circuit_breaker_limit' => $this->knnMemoryCircuitBreakerLimit,
            'keep_index_refresh_interval' => $this->keepIndexRefreshInterval,
        ];
    }
}
