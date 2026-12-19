<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class KafkaAdvancedConfig extends Fields
{
    /**
     * @param  'gzip'|'snappy'|'lz4'|'zstd'|'uncompressed'|'producer'|Omitted  $compressionType
     * @param  'delete'|'compact'|'compact,delete'|Omitted  $logCleanupPolicy
     * @param  'CreateTime'|'LogAppendTime'|Omitted  $logMessageTimestampType
     */
    public function __construct(
        public string|Omitted $compressionType = Omitted::Value,
        public int|Omitted $groupInitialRebalanceDelayMs = Omitted::Value,
        public int|Omitted $groupMinSessionTimeoutMs = Omitted::Value,
        public int|Omitted $groupMaxSessionTimeoutMs = Omitted::Value,
        public int|Omitted $connectionsMaxIdleMs = Omitted::Value,
        public int|Omitted $maxIncrementalFetchSessionCacheSlots = Omitted::Value,
        public int|Omitted $messageMaxBytes = Omitted::Value,
        public int|Omitted $offsetsRetentionMinutes = Omitted::Value,
        public int|Omitted $logCleanerDeleteRetentionMs = Omitted::Value,
        public float|Omitted $logCleanerMinCleanableRatio = Omitted::Value,
        public int|Omitted $logCleanerMaxCompactionLagMs = Omitted::Value,
        public int|Omitted $logCleanerMinCompactionLagMs = Omitted::Value,
        public string|Omitted $logCleanupPolicy = Omitted::Value,
        public int|Omitted $logFlushIntervalMessages = Omitted::Value,
        public int|Omitted $logFlushIntervalMs = Omitted::Value,
        public int|Omitted $logIndexIntervalBytes = Omitted::Value,
        public int|Omitted $logIndexSizeMaxBytes = Omitted::Value,
        public bool|Omitted $logMessageDownconversionEnable = Omitted::Value,
        public string|Omitted $logMessageTimestampType = Omitted::Value,
        public int|Omitted $logMessageTimestampDifferenceMaxMs = Omitted::Value,
        public bool|Omitted $logPreallocate = Omitted::Value,
        public int|Omitted $logRetentionBytes = Omitted::Value,
        public int|Omitted $logRetentionHours = Omitted::Value,
        public int|Omitted $logRetentionMs = Omitted::Value,
        public int|Omitted $logRollJitterMs = Omitted::Value,
        public int|Omitted $logRollMs = Omitted::Value,
        public int|Omitted $logSegmentBytes = Omitted::Value,
        public int|Omitted $logSegmentDeleteDelayMs = Omitted::Value,
        public bool|Omitted $autoCreateTopicsEnable = Omitted::Value,
        public int|Omitted $minInsyncReplicas = Omitted::Value,
        public int|Omitted $numPartitions = Omitted::Value,
        public int|Omitted $defaultReplicationFactor = Omitted::Value,
        public int|Omitted $replicaFetchMaxBytes = Omitted::Value,
        public int|Omitted $replicaFetchResponseMaxBytes = Omitted::Value,
        public int|Omitted $maxConnectionsPerIp = Omitted::Value,
        public int|Omitted $producerPurgatoryPurgeIntervalRequests = Omitted::Value,
        public int|Omitted $socketRequestMaxBytes = Omitted::Value,
        public int|Omitted $transactionStateLogSegmentBytes = Omitted::Value,
        public int|Omitted $transactionRemoveExpiredTransactionCleanupIntervalMs = Omitted::Value,
        public bool|Omitted $schemaRegistry = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'compression_type' => $this->compressionType,
            'group_initial_rebalance_delay_ms' => $this->groupInitialRebalanceDelayMs,
            'group_min_session_timeout_ms' => $this->groupMinSessionTimeoutMs,
            'group_max_session_timeout_ms' => $this->groupMaxSessionTimeoutMs,
            'connections_max_idle_ms' => $this->connectionsMaxIdleMs,
            'max_incremental_fetch_session_cache_slots' => $this->maxIncrementalFetchSessionCacheSlots,
            'message_max_bytes' => $this->messageMaxBytes,
            'offsets_retention_minutes' => $this->offsetsRetentionMinutes,
            'log_cleaner_delete_retention_ms' => $this->logCleanerDeleteRetentionMs,
            'log_cleaner_min_cleanable_ratio' => $this->logCleanerMinCleanableRatio,
            'log_cleaner_max_compaction_lag_ms' => $this->logCleanerMaxCompactionLagMs,
            'log_cleaner_min_compaction_lag_ms' => $this->logCleanerMinCompactionLagMs,
            'log_cleanup_policy' => $this->logCleanupPolicy,
            'log_flush_interval_messages' => $this->logFlushIntervalMessages,
            'log_flush_interval_ms' => $this->logFlushIntervalMs,
            'log_index_interval_bytes' => $this->logIndexIntervalBytes,
            'log_index_size_max_bytes' => $this->logIndexSizeMaxBytes,
            'log_message_downconversion_enable' => $this->logMessageDownconversionEnable,
            'log_message_timestamp_type' => $this->logMessageTimestampType,
            'log_message_timestamp_difference_max_ms' => $this->logMessageTimestampDifferenceMaxMs,
            'log_preallocate' => $this->logPreallocate,
            'log_retention_bytes' => $this->logRetentionBytes,
            'log_retention_hours' => $this->logRetentionHours,
            'log_retention_ms' => $this->logRetentionMs,
            'log_roll_jitter_ms' => $this->logRollJitterMs,
            'log_roll_ms' => $this->logRollMs,
            'log_segment_bytes' => $this->logSegmentBytes,
            'log_segment_delete_delay_ms' => $this->logSegmentDeleteDelayMs,
            'auto_create_topics_enable' => $this->autoCreateTopicsEnable,
            'min_insync_replicas' => $this->minInsyncReplicas,
            'num_partitions' => $this->numPartitions,
            'default_replication_factor' => $this->defaultReplicationFactor,
            'replica_fetch_max_bytes' => $this->replicaFetchMaxBytes,
            'replica_fetch_response_max_bytes' => $this->replicaFetchResponseMaxBytes,
            'max_connections_per_ip' => $this->maxConnectionsPerIp,
            'producer_purgatory_purge_interval_requests' => $this->producerPurgatoryPurgeIntervalRequests,
            'socket_request_max_bytes' => $this->socketRequestMaxBytes,
            'transaction_state_log_segment_bytes' => $this->transactionStateLogSegmentBytes,
            'transaction_remove_expired_transaction_cleanup_interval_ms' => $this->transactionRemoveExpiredTransactionCleanupIntervalMs,
            'schema_registry' => $this->schemaRegistry,
        ];
    }
}
