<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class RedisAdvancedConfig extends Fields
{
    /**
     * @param  'noeviction'|'allkeys-lru'|'allkeys-random'|'volatile-lru'|'volatile-random'|'volatile-ttl'|Omitted  $redisMaxmemoryPolicy
     * @param  'off'|'rdb'|Omitted  $redisPersistence
     * @param  'allchannels'|'resetchannels'|Omitted  $redisAclChannelsDefault
     */
    public function __construct(
        public string|Omitted $redisMaxmemoryPolicy = Omitted::Value,
        public int|Omitted $redisPubsubClientOutputBufferLimit = Omitted::Value,
        public int|Omitted $redisNumberOfDatabases = Omitted::Value,
        public int|Omitted $redisIoThreads = Omitted::Value,
        public int|Omitted $redisLfuLogFactor = Omitted::Value,
        public int|Omitted $redisLfuDecayTime = Omitted::Value,
        public bool|Omitted $redisSsl = Omitted::Value,
        public int|Omitted $redisTimeout = Omitted::Value,
        public string|Omitted $redisNotifyKeyspaceEvents = Omitted::Value,
        public string|Omitted $redisPersistence = Omitted::Value,
        public string|Omitted $redisAclChannelsDefault = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'redis_maxmemory_policy' => $this->redisMaxmemoryPolicy,
            'redis_pubsub_client_output_buffer_limit' => $this->redisPubsubClientOutputBufferLimit,
            'redis_number_of_databases' => $this->redisNumberOfDatabases,
            'redis_io_threads' => $this->redisIoThreads,
            'redis_lfu_log_factor' => $this->redisLfuLogFactor,
            'redis_lfu_decay_time' => $this->redisLfuDecayTime,
            'redis_ssl' => $this->redisSsl,
            'redis_timeout' => $this->redisTimeout,
            'redis_notify_keyspace_events' => $this->redisNotifyKeyspaceEvents,
            'redis_persistence' => $this->redisPersistence,
            'redis_acl_channels_default' => $this->redisAclChannelsDefault,
        ];
    }
}
