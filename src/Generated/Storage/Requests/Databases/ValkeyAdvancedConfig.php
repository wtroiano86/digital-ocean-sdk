<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class ValkeyAdvancedConfig extends Fields
{
    /**
     * @param  'noeviction'|'allkeys_lru'|'allkeys_random'|'volatile_lru'|'volatile_random'|'volatile_ttl'|Omitted  $valkeyMaxmemoryPolicy
     * @param  'off'|'rdb'|Omitted  $valkeyPersistence
     * @param  'allchannels'|'resetchannels'|Omitted  $valkeyAclChannelsDefault
     */
    public function __construct(
        public string|Omitted $valkeyMaxmemoryPolicy = Omitted::Value,
        public int|Omitted $valkeyPubsubClientOutputBufferLimit = Omitted::Value,
        public int|Omitted $valkeyNumberOfDatabases = Omitted::Value,
        public int|Omitted $valkeyIoThreads = Omitted::Value,
        public int|Omitted $valkeyLfuLogFactor = Omitted::Value,
        public int|Omitted $valkeyLfuDecayTime = Omitted::Value,
        public bool|Omitted $valkeySsl = Omitted::Value,
        public int|Omitted $valkeyTimeout = Omitted::Value,
        public string|Omitted $valkeyNotifyKeyspaceEvents = Omitted::Value,
        public string|Omitted $valkeyPersistence = Omitted::Value,
        public string|Omitted $valkeyAclChannelsDefault = Omitted::Value,
        public bool|Omitted $frequentSnapshots = Omitted::Value,
        public int|Omitted $valkeyActiveExpireEffort = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'valkey_maxmemory_policy' => $this->valkeyMaxmemoryPolicy,
            'valkey_pubsub_client_output_buffer_limit' => $this->valkeyPubsubClientOutputBufferLimit,
            'valkey_number_of_databases' => $this->valkeyNumberOfDatabases,
            'valkey_io_threads' => $this->valkeyIoThreads,
            'valkey_lfu_log_factor' => $this->valkeyLfuLogFactor,
            'valkey_lfu_decay_time' => $this->valkeyLfuDecayTime,
            'valkey_ssl' => $this->valkeySsl,
            'valkey_timeout' => $this->valkeyTimeout,
            'valkey_notify_keyspace_events' => $this->valkeyNotifyKeyspaceEvents,
            'valkey_persistence' => $this->valkeyPersistence,
            'valkey_acl_channels_default' => $this->valkeyAclChannelsDefault,
            'frequent_snapshots' => $this->frequentSnapshots,
            'valkey_active_expire_effort' => $this->valkeyActiveExpireEffort,
        ];
    }
}
