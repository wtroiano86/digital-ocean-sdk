<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Databases;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class UserSettings extends Fields
{
    /**
     * @param  list<UserSettingsOpensearchAclItem>|Omitted  $opensearchAcl
     * @param  list<UserSettingsAclItem>|Omitted  $acl
     * @param  list<string>|Omitted  $valkeyAclCategories
     * @param  list<string>|Omitted  $valkeyAclCommands
     * @param  list<string>|Omitted  $valkeyAclKeys
     * @param  list<string>|Omitted  $valkeyAclChannels
     */
    public function __construct(
        public bool|Omitted $pgAllowReplication = Omitted::Value,
        public array|Omitted $opensearchAcl = Omitted::Value,
        public array|Omitted $acl = Omitted::Value,
        public array|Omitted $valkeyAclCategories = Omitted::Value,
        public array|Omitted $valkeyAclCommands = Omitted::Value,
        public array|Omitted $valkeyAclKeys = Omitted::Value,
        public array|Omitted $valkeyAclChannels = Omitted::Value,
        public UserSettingsMongoUserSettings|Omitted $mongoUserSettings = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'pg_allow_replication' => $this->pgAllowReplication,
            'opensearch_acl' => $this->opensearchAcl,
            'acl' => $this->acl,
            'valkey_acl_categories' => $this->valkeyAclCategories,
            'valkey_acl_commands' => $this->valkeyAclCommands,
            'valkey_acl_keys' => $this->valkeyAclKeys,
            'valkey_acl_channels' => $this->valkeyAclChannels,
            'mongo_user_settings' => $this->mongoUserSettings,
        ];
    }
}
