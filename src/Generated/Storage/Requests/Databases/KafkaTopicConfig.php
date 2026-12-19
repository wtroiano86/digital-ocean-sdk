<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class KafkaTopicConfig extends Fields
{
    /**
     * @param  'delete'|'compact'|'compact_delete'|Omitted  $cleanupPolicy
     * @param  'producer'|'gzip'|'snappy'|'Iz4'|'zstd'|'uncompressed'|Omitted  $compressionType
     * @param  '0.8.0'|'0.8.1'|'0.8.2'|'0.9.0'|'0.10.0-IV0'|'0.10.0-IV1'|'0.10.1-IV0'|'0.10.1-IV1'|'0.10.1-IV2'|'0.10.2-IV0'|'0.11.0-IV0'|'0.11.0-IV1'|'0.11.0-IV2'|'1.0-IV0'|'1.1-IV0'|'2.0-IV0'|'2.0-IV1'|'2.1-IV0'|'2.1-IV1'|'2.1-IV2'|'2.2-IV0'|'2.2-IV1'|'2.3-IV0'|'2.3-IV1'|'2.4-IV0'|'2.4-IV1'|'2.5-IV0'|'2.6-IV0'|'2.7-IV0'|'2.7-IV1'|'2.7-IV2'|'2.8-IV0'|'2.8-IV1'|'3.0-IV0'|'3.0-IV1'|'3.1-IV0'|'3.2-IV0'|'3.3-IV0'|'3.3-IV1'|'3.3-IV2'|'3.3-IV3'|Omitted  $messageFormatVersion
     * @param  'create_time'|'log_append_time'|Omitted  $messageTimestampType
     */
    public function __construct(
        public string|Omitted $cleanupPolicy = Omitted::Value,
        public string|Omitted $compressionType = Omitted::Value,
        public int|Omitted $deleteRetentionMs = Omitted::Value,
        public int|Omitted $fileDeleteDelayMs = Omitted::Value,
        public int|Omitted $flushMessages = Omitted::Value,
        public int|Omitted $flushMs = Omitted::Value,
        public int|Omitted $indexIntervalBytes = Omitted::Value,
        public int|Omitted $maxCompactionLagMs = Omitted::Value,
        public int|Omitted $maxMessageBytes = Omitted::Value,
        public bool|Omitted $messageDownConversionEnable = Omitted::Value,
        public string|Omitted $messageFormatVersion = Omitted::Value,
        public string|Omitted $messageTimestampType = Omitted::Value,
        public float|Omitted $minCleanableDirtyRatio = Omitted::Value,
        public int|Omitted $minCompactionLagMs = Omitted::Value,
        public int|Omitted $minInsyncReplicas = Omitted::Value,
        public bool|Omitted $preallocate = Omitted::Value,
        public int|Omitted $retentionBytes = Omitted::Value,
        public int|Omitted $retentionMs = Omitted::Value,
        public int|Omitted $segmentBytes = Omitted::Value,
        public int|Omitted $segmentJitterMs = Omitted::Value,
        public int|Omitted $segmentMs = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'cleanup_policy' => $this->cleanupPolicy,
            'compression_type' => $this->compressionType,
            'delete_retention_ms' => $this->deleteRetentionMs,
            'file_delete_delay_ms' => $this->fileDeleteDelayMs,
            'flush_messages' => $this->flushMessages,
            'flush_ms' => $this->flushMs,
            'index_interval_bytes' => $this->indexIntervalBytes,
            'max_compaction_lag_ms' => $this->maxCompactionLagMs,
            'max_message_bytes' => $this->maxMessageBytes,
            'message_down_conversion_enable' => $this->messageDownConversionEnable,
            'message_format_version' => $this->messageFormatVersion,
            'message_timestamp_type' => $this->messageTimestampType,
            'min_cleanable_dirty_ratio' => $this->minCleanableDirtyRatio,
            'min_compaction_lag_ms' => $this->minCompactionLagMs,
            'min_insync_replicas' => $this->minInsyncReplicas,
            'preallocate' => $this->preallocate,
            'retention_bytes' => $this->retentionBytes,
            'retention_ms' => $this->retentionMs,
            'segment_bytes' => $this->segmentBytes,
            'segment_jitter_ms' => $this->segmentJitterMs,
            'segment_ms' => $this->segmentMs,
        ];
    }
}
