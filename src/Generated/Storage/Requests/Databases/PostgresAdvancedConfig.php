<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class PostgresAdvancedConfig extends Fields
{
    /**
     * @param  'lz4'|'pglz'|Omitted  $defaultToastCompression
     * @param  'TERSE'|'DEFAULT'|'VERBOSE'|Omitted  $logErrorVerbosity
     * @param  'pid=%p,user=%u,db=%d,app=%a,client=%h'|'%m [%p] %q[user=%u,db=%d,app=%a]'|'%t [%p]: [%l-1] user=%u,db=%d,app=%a,client=%h'|Omitted  $logLinePrefix
     * @param  'all'|'top'|'none'|Omitted  $pgStatStatementsTrack
     * @param  'off'|'on'|Omitted  $trackCommitTimestamp
     * @param  'all'|'pl'|'none'|Omitted  $trackFunctions
     * @param  'off'|'on'|Omitted  $trackIoTiming
     * @param  'off'|'quorum'|Omitted  $synchronousReplication
     */
    public function __construct(
        public int|Omitted $autovacuumFreezeMaxAge = Omitted::Value,
        public int|Omitted $autovacuumMaxWorkers = Omitted::Value,
        public int|Omitted $autovacuumNaptime = Omitted::Value,
        public int|Omitted $autovacuumVacuumThreshold = Omitted::Value,
        public int|Omitted $autovacuumAnalyzeThreshold = Omitted::Value,
        public float|Omitted $autovacuumVacuumScaleFactor = Omitted::Value,
        public float|Omitted $autovacuumAnalyzeScaleFactor = Omitted::Value,
        public int|Omitted $autovacuumVacuumCostDelay = Omitted::Value,
        public int|Omitted $autovacuumVacuumCostLimit = Omitted::Value,
        public int|Omitted $backupHour = Omitted::Value,
        public int|Omitted $backupMinute = Omitted::Value,
        public int|Omitted $bgwriterDelay = Omitted::Value,
        public int|Omitted $bgwriterFlushAfter = Omitted::Value,
        public int|Omitted $bgwriterLruMaxpages = Omitted::Value,
        public float|Omitted $bgwriterLruMultiplier = Omitted::Value,
        public int|Omitted $deadlockTimeout = Omitted::Value,
        public string|Omitted $defaultToastCompression = Omitted::Value,
        public int|Omitted $idleInTransactionSessionTimeout = Omitted::Value,
        public bool|Omitted $jit = Omitted::Value,
        public int|Omitted $logAutovacuumMinDuration = Omitted::Value,
        public string|Omitted $logErrorVerbosity = Omitted::Value,
        public string|Omitted $logLinePrefix = Omitted::Value,
        public int|Omitted $logMinDurationStatement = Omitted::Value,
        public int|Omitted $maxFilesPerProcess = Omitted::Value,
        public int|Omitted $maxPreparedTransactions = Omitted::Value,
        public int|Omitted $maxPredLocksPerTransaction = Omitted::Value,
        public int|Omitted $maxLocksPerTransaction = Omitted::Value,
        public int|Omitted $maxStackDepth = Omitted::Value,
        public int|Omitted $maxStandbyArchiveDelay = Omitted::Value,
        public int|Omitted $maxStandbyStreamingDelay = Omitted::Value,
        public int|Omitted $maxReplicationSlots = Omitted::Value,
        public int|Omitted $maxLogicalReplicationWorkers = Omitted::Value,
        public int|Omitted $maxParallelWorkers = Omitted::Value,
        public int|Omitted $maxParallelWorkersPerGather = Omitted::Value,
        public int|Omitted $maxWorkerProcesses = Omitted::Value,
        public string|Omitted $pgPartmanBgwRole = Omitted::Value,
        public int|Omitted $pgPartmanBgwInterval = Omitted::Value,
        public string|Omitted $pgStatStatementsTrack = Omitted::Value,
        public int|Omitted $tempFileLimit = Omitted::Value,
        public string|Omitted $timezone = Omitted::Value,
        public int|Omitted $trackActivityQuerySize = Omitted::Value,
        public string|Omitted $trackCommitTimestamp = Omitted::Value,
        public string|Omitted $trackFunctions = Omitted::Value,
        public string|Omitted $trackIoTiming = Omitted::Value,
        public int|Omitted $maxWalSenders = Omitted::Value,
        public int|Omitted $walSenderTimeout = Omitted::Value,
        public int|Omitted $walWriterDelay = Omitted::Value,
        public float|Omitted $sharedBuffersPercentage = Omitted::Value,
        public PgbouncerAdvancedConfig|Omitted $pgbouncer = Omitted::Value,
        public int|Omitted $workMem = Omitted::Value,
        public TimescaledbAdvancedConfig|Omitted $timescaledb = Omitted::Value,
        public string|Omitted $synchronousReplication = Omitted::Value,
        public bool|Omitted $statMonitorEnable = Omitted::Value,
        public int|Omitted $maxFailoverReplicationTimeLag = Omitted::Value,
        public int|Omitted $maxConnections = Omitted::Value,
        public int|Omitted $maxSlotWalKeepSize = Omitted::Value,
        public PostgresAdvancedConfigPgaudit|Omitted $pgaudit = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'autovacuum_freeze_max_age' => $this->autovacuumFreezeMaxAge,
            'autovacuum_max_workers' => $this->autovacuumMaxWorkers,
            'autovacuum_naptime' => $this->autovacuumNaptime,
            'autovacuum_vacuum_threshold' => $this->autovacuumVacuumThreshold,
            'autovacuum_analyze_threshold' => $this->autovacuumAnalyzeThreshold,
            'autovacuum_vacuum_scale_factor' => $this->autovacuumVacuumScaleFactor,
            'autovacuum_analyze_scale_factor' => $this->autovacuumAnalyzeScaleFactor,
            'autovacuum_vacuum_cost_delay' => $this->autovacuumVacuumCostDelay,
            'autovacuum_vacuum_cost_limit' => $this->autovacuumVacuumCostLimit,
            'backup_hour' => $this->backupHour,
            'backup_minute' => $this->backupMinute,
            'bgwriter_delay' => $this->bgwriterDelay,
            'bgwriter_flush_after' => $this->bgwriterFlushAfter,
            'bgwriter_lru_maxpages' => $this->bgwriterLruMaxpages,
            'bgwriter_lru_multiplier' => $this->bgwriterLruMultiplier,
            'deadlock_timeout' => $this->deadlockTimeout,
            'default_toast_compression' => $this->defaultToastCompression,
            'idle_in_transaction_session_timeout' => $this->idleInTransactionSessionTimeout,
            'jit' => $this->jit,
            'log_autovacuum_min_duration' => $this->logAutovacuumMinDuration,
            'log_error_verbosity' => $this->logErrorVerbosity,
            'log_line_prefix' => $this->logLinePrefix,
            'log_min_duration_statement' => $this->logMinDurationStatement,
            'max_files_per_process' => $this->maxFilesPerProcess,
            'max_prepared_transactions' => $this->maxPreparedTransactions,
            'max_pred_locks_per_transaction' => $this->maxPredLocksPerTransaction,
            'max_locks_per_transaction' => $this->maxLocksPerTransaction,
            'max_stack_depth' => $this->maxStackDepth,
            'max_standby_archive_delay' => $this->maxStandbyArchiveDelay,
            'max_standby_streaming_delay' => $this->maxStandbyStreamingDelay,
            'max_replication_slots' => $this->maxReplicationSlots,
            'max_logical_replication_workers' => $this->maxLogicalReplicationWorkers,
            'max_parallel_workers' => $this->maxParallelWorkers,
            'max_parallel_workers_per_gather' => $this->maxParallelWorkersPerGather,
            'max_worker_processes' => $this->maxWorkerProcesses,
            'pg_partman_bgw.role' => $this->pgPartmanBgwRole,
            'pg_partman_bgw.interval' => $this->pgPartmanBgwInterval,
            'pg_stat_statements.track' => $this->pgStatStatementsTrack,
            'temp_file_limit' => $this->tempFileLimit,
            'timezone' => $this->timezone,
            'track_activity_query_size' => $this->trackActivityQuerySize,
            'track_commit_timestamp' => $this->trackCommitTimestamp,
            'track_functions' => $this->trackFunctions,
            'track_io_timing' => $this->trackIoTiming,
            'max_wal_senders' => $this->maxWalSenders,
            'wal_sender_timeout' => $this->walSenderTimeout,
            'wal_writer_delay' => $this->walWriterDelay,
            'shared_buffers_percentage' => $this->sharedBuffersPercentage,
            'pgbouncer' => $this->pgbouncer,
            'work_mem' => $this->workMem,
            'timescaledb' => $this->timescaledb,
            'synchronous_replication' => $this->synchronousReplication,
            'stat_monitor_enable' => $this->statMonitorEnable,
            'max_failover_replication_time_lag' => $this->maxFailoverReplicationTimeLag,
            'max_connections' => $this->maxConnections,
            'max_slot_wal_keep_size' => $this->maxSlotWalKeepSize,
            'pgaudit' => $this->pgaudit,
        ];
    }
}
