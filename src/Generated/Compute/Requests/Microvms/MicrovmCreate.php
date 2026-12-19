<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Requests\Microvms;

use stdClass;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

final readonly class MicrovmCreate extends Fields
{
    /**
     * @param  'public'|'vpc'|Omitted  $networking
     * @param  'http'|'http2'|Omitted  $httpProtocol
     * @param  list<int>|Omitted  $ports
     * @param  list<string>|Omitted  $entrypoint
     * @param  list<string>|Omitted  $command
     * @param  list<MicrovmImageMount>|Omitted  $imageMounts
     * @param  list<string>|Omitted  $tags
     */
    public function __construct(
        public string $name,
        public MicrovmSource $source,
        public string|Omitted $region = Omitted::Value,
        public MicrovmSize|Omitted $size = Omitted::Value,
        public string|Omitted $networking = Omitted::Value,
        public string|Omitted $vpcUuid = Omitted::Value,
        public MicrovmEgressPolicy|Omitted $egressPolicy = Omitted::Value,
        public string|Omitted $projectId = Omitted::Value,
        public bool|Omitted $ingress = Omitted::Value,
        public MicrovmAutoPause|Omitted $autoPause = Omitted::Value,
        public bool|Omitted $autoResume = Omitted::Value,
        public int|Omitted $httpPort = Omitted::Value,
        public string|Omitted $httpProtocol = Omitted::Value,
        public array|Omitted $ports = Omitted::Value,
        public stdClass|Omitted $environment = Omitted::Value,
        public array|Omitted $entrypoint = Omitted::Value,
        public array|Omitted $command = Omitted::Value,
        public array|Omitted $imageMounts = Omitted::Value,
        public bool|Omitted $privileged = Omitted::Value,
        public array|Omitted $tags = Omitted::Value,
    ) {}

    public function fields(): array
    {
        return [
            'name' => $this->name,
            'source' => $this->source,
            'region' => $this->region,
            'size' => $this->size,
            'networking' => $this->networking,
            'vpc_uuid' => $this->vpcUuid,
            'egress_policy' => $this->egressPolicy,
            'project_id' => $this->projectId,
            'ingress' => $this->ingress,
            'auto_pause' => $this->autoPause,
            'auto_resume' => $this->autoResume,
            'http_port' => $this->httpPort,
            'http_protocol' => $this->httpProtocol,
            'ports' => $this->ports,
            'environment' => $this->environment,
            'entrypoint' => $this->entrypoint,
            'command' => $this->command,
            'image_mounts' => $this->imageMounts,
            'privileged' => $this->privileged,
            'tags' => $this->tags,
        ];
    }
}
