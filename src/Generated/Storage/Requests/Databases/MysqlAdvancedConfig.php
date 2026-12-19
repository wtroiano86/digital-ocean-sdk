<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MysqlAdvancedConfig extends Fields
{
    /**
     * @param  'TempTable'|'MEMORY'|Omitted  $internalTmpMemStorageEngine
     * @param  'INSIGHTS'|'TABLE'|'INSIGHTS,TABLE'|'NONE'|Omitted  $logOutput
     */
    public function __construct(
        public int|Omitted $backupHour = Omitted::Value,
        public int|Omitted $backupMinute = Omitted::Value,
        public bool|Omitted $automaticSpPrivileges = Omitted::Value,
        public string|Omitted $sqlMode = Omitted::Value,
        public int|Omitted $connectTimeout = Omitted::Value,
        public string|Omitted $defaultTimeZone = Omitted::Value,
        public int|Omitted $divPrecisionIncrement = Omitted::Value,
        public bool|Omitted $endMarkersInJson = Omitted::Value,
        public int|Omitted $eqRangeIndexDiveLimit = Omitted::Value,
        public int|Omitted $groupConcatMaxLen = Omitted::Value,
        public int|Omitted $informationSchemaStatsExpiry = Omitted::Value,
        public bool|Omitted $innodbAdaptiveHashIndex = Omitted::Value,
        public bool|Omitted $innodbFtEnableStopword = Omitted::Value,
        public int|Omitted $innodbFtMaxTokenSize = Omitted::Value,
        public int|Omitted $innodbFtMinTokenSize = Omitted::Value,
        public int|Omitted $innodbFtNumWordOptimize = Omitted::Value,
        public int|Omitted $innodbFtResultCacheLimit = Omitted::Value,
        public string|Omitted $innodbFtServerStopwordTable = Omitted::Value,
        public string|null|Omitted $innodbFtUserStopwordTable = Omitted::Value,
        public int|Omitted $innodbLockWaitTimeout = Omitted::Value,
        public int|Omitted $innodbLogBufferSize = Omitted::Value,
        public int|Omitted $innodbOnlineAlterLogMaxSize = Omitted::Value,
        public bool|Omitted $innodbOptimizeFulltextOnly = Omitted::Value,
        public bool|Omitted $innodbPrintAllDeadlocks = Omitted::Value,
        public bool|Omitted $innodbRollbackOnTimeout = Omitted::Value,
        public int|Omitted $interactiveTimeout = Omitted::Value,
        public string|Omitted $internalTmpMemStorageEngine = Omitted::Value,
        public int|Omitted $netReadTimeout = Omitted::Value,
        public int|Omitted $netWriteTimeout = Omitted::Value,
        public bool|Omitted $sqlRequirePrimaryKey = Omitted::Value,
        public int|Omitted $waitTimeout = Omitted::Value,
        public bool|Omitted $windowingUseHighPrecision = Omitted::Value,
        public int|Omitted $maxAllowedPacket = Omitted::Value,
        public int|Omitted $maxExecutionTime = Omitted::Value,
        public int|Omitted $maxHeapTableSize = Omitted::Value,
        public int|Omitted $maxSeeksForKey = Omitted::Value,
        public int|Omitted $optimizerPruneLevel = Omitted::Value,
        public int|Omitted $optimizerSearchDepth = Omitted::Value,
        public string|Omitted $optimizerSwitch = Omitted::Value,
        public int|Omitted $sortBufferSize = Omitted::Value,
        public int|Omitted $tmpTableSize = Omitted::Value,
        public bool|Omitted $slowQueryLog = Omitted::Value,
        public float|Omitted $longQueryTime = Omitted::Value,
        public float|Omitted $binlogRetentionPeriod = Omitted::Value,
        public int|Omitted $innodbChangeBufferMaxSize = Omitted::Value,
        public int|Omitted $innodbFlushNeighbors = Omitted::Value,
        public int|Omitted $innodbReadIoThreads = Omitted::Value,
        public int|Omitted $innodbWriteIoThreads = Omitted::Value,
        public int|Omitted $innodbThreadConcurrency = Omitted::Value,
        public int|Omitted $netBufferLength = Omitted::Value,
        public string|Omitted $logOutput = Omitted::Value,
        public MysqlIncrementalBackup|Omitted $mysqlIncrementalBackup = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'backup_hour' => $this->backupHour,
            'backup_minute' => $this->backupMinute,
            'automatic_sp_privileges' => $this->automaticSpPrivileges,
            'sql_mode' => $this->sqlMode,
            'connect_timeout' => $this->connectTimeout,
            'default_time_zone' => $this->defaultTimeZone,
            'div_precision_increment' => $this->divPrecisionIncrement,
            'end_markers_in_json' => $this->endMarkersInJson,
            'eq_range_index_dive_limit' => $this->eqRangeIndexDiveLimit,
            'group_concat_max_len' => $this->groupConcatMaxLen,
            'information_schema_stats_expiry' => $this->informationSchemaStatsExpiry,
            'innodb_adaptive_hash_index' => $this->innodbAdaptiveHashIndex,
            'innodb_ft_enable_stopword' => $this->innodbFtEnableStopword,
            'innodb_ft_max_token_size' => $this->innodbFtMaxTokenSize,
            'innodb_ft_min_token_size' => $this->innodbFtMinTokenSize,
            'innodb_ft_num_word_optimize' => $this->innodbFtNumWordOptimize,
            'innodb_ft_result_cache_limit' => $this->innodbFtResultCacheLimit,
            'innodb_ft_server_stopword_table' => $this->innodbFtServerStopwordTable,
            'innodb_ft_user_stopword_table' => $this->innodbFtUserStopwordTable,
            'innodb_lock_wait_timeout' => $this->innodbLockWaitTimeout,
            'innodb_log_buffer_size' => $this->innodbLogBufferSize,
            'innodb_online_alter_log_max_size' => $this->innodbOnlineAlterLogMaxSize,
            'innodb_optimize_fulltext_only' => $this->innodbOptimizeFulltextOnly,
            'innodb_print_all_deadlocks' => $this->innodbPrintAllDeadlocks,
            'innodb_rollback_on_timeout' => $this->innodbRollbackOnTimeout,
            'interactive_timeout' => $this->interactiveTimeout,
            'internal_tmp_mem_storage_engine' => $this->internalTmpMemStorageEngine,
            'net_read_timeout' => $this->netReadTimeout,
            'net_write_timeout' => $this->netWriteTimeout,
            'sql_require_primary_key' => $this->sqlRequirePrimaryKey,
            'wait_timeout' => $this->waitTimeout,
            'windowing_use_high_precision' => $this->windowingUseHighPrecision,
            'max_allowed_packet' => $this->maxAllowedPacket,
            'max_execution_time' => $this->maxExecutionTime,
            'max_heap_table_size' => $this->maxHeapTableSize,
            'max_seeks_for_key' => $this->maxSeeksForKey,
            'optimizer_prune_level' => $this->optimizerPruneLevel,
            'optimizer_search_depth' => $this->optimizerSearchDepth,
            'optimizer_switch' => $this->optimizerSwitch,
            'sort_buffer_size' => $this->sortBufferSize,
            'tmp_table_size' => $this->tmpTableSize,
            'slow_query_log' => $this->slowQueryLog,
            'long_query_time' => $this->longQueryTime,
            'binlog_retention_period' => $this->binlogRetentionPeriod,
            'innodb_change_buffer_max_size' => $this->innodbChangeBufferMaxSize,
            'innodb_flush_neighbors' => $this->innodbFlushNeighbors,
            'innodb_read_io_threads' => $this->innodbReadIoThreads,
            'innodb_write_io_threads' => $this->innodbWriteIoThreads,
            'innodb_thread_concurrency' => $this->innodbThreadConcurrency,
            'net_buffer_length' => $this->netBufferLength,
            'log_output' => $this->logOutput,
            'mysql_incremental_backup' => $this->mysqlIncrementalBackup,
        ];
    }
}
