<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class CreateClusterRequest extends Fields
{
    /**
     * @param  'pg'|'mysql'|'redis'|'valkey'|'mongodb'|'kafka'|'opensearch'|'advanced_pg'|'advanced_mysql'  $engine
     * @param  list<string>|null|Omitted  $tags
     * @param  list<FirewallRule>|Omitted  $rules
     */
    public function __construct(
        public string $name,
        public string $engine,
        public int $numNodes,
        public string $size,
        public string $region,
        public string|Omitted $version = Omitted::Value,
        public string|Omitted $privateNetworkUuid = Omitted::Value,
        public array|null|Omitted $tags = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public array|Omitted $rules = Omitted::Value,
        public int|Omitted $storageSizeMib = Omitted::Value,
        public DatabaseStorageAutoscaleParams|Omitted $storageAutoscale = Omitted::Value,
        public DoSettings|Omitted $doSettings = Omitted::Value,
        public DatabaseBackup|Omitted $backupRestore = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'engine' => $this->engine,
            'num_nodes' => $this->numNodes,
            'size' => $this->size,
            'region' => $this->region,
            'version' => $this->version,
            'private_network_uuid' => $this->privateNetworkUuid,
            'tags' => $this->tags,
            'project_id' => $this->projectId,
            'rules' => $this->rules,
            'storage_size_mib' => $this->storageSizeMib,
            'storage_autoscale' => $this->storageAutoscale,
            'do_settings' => $this->doSettings,
            'backup_restore' => $this->backupRestore,
        ];
    }
}
