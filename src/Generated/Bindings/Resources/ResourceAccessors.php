<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

trait ResourceAccessors
{
    public function account(): Account
    {
        return new Account($this->transport);
    }

    public function actions(): Actions
    {
        return new Actions($this->transport);
    }

    public function actorLimits(): ActorLimits
    {
        return new ActorLimits($this->transport);
    }

    public function addons(): Addons
    {
        return new Addons($this->transport);
    }

    public function agentInference(): AgentInference
    {
        return new AgentInference($this->transport);
    }

    public function apps(): Apps
    {
        return new Apps($this->transport);
    }

    public function autoscalepools(): Autoscalepools
    {
        return new Autoscalepools($this->transport);
    }

    public function balance(): Balance
    {
        return new Balance($this->transport);
    }

    public function bandwidthUsage(): BandwidthUsage
    {
        return new BandwidthUsage($this->transport);
    }

    public function billingCostDimensions(): BillingCostDimensions
    {
        return new BillingCostDimensions($this->transport);
    }

    public function billingCosts(): BillingCosts
    {
        return new BillingCosts($this->transport);
    }

    public function billingHistory(): BillingHistory
    {
        return new BillingHistory($this->transport);
    }

    public function billingInsights(): BillingInsights
    {
        return new BillingInsights($this->transport);
    }

    public function billingStanding(): BillingStanding
    {
        return new BillingStanding($this->transport);
    }

    public function byoipPrefixes(): ByoipPrefixes
    {
        return new ByoipPrefixes($this->transport);
    }

    public function catalog(): Catalog
    {
        return new Catalog($this->transport);
    }

    public function cdn(): Cdn
    {
        return new Cdn($this->transport);
    }

    public function certificates(): Certificates
    {
        return new Certificates($this->transport);
    }

    public function connections(): Connections
    {
        return new Connections($this->transport);
    }

    public function databases(): Databases
    {
        return new Databases($this->transport);
    }

    public function dedicatedInferences(): DedicatedInferences
    {
        return new DedicatedInferences($this->transport);
    }

    public function domains(): Domains
    {
        return new Domains($this->transport);
    }

    public function dropletActions(): DropletActions
    {
        return new DropletActions($this->transport);
    }

    public function droplets(): Droplets
    {
        return new Droplets($this->transport);
    }

    public function endpointVersions(): EndpointVersions
    {
        return new EndpointVersions($this->transport);
    }

    public function endpoints(): Endpoints
    {
        return new Endpoints($this->transport);
    }

    public function firewalls(): Firewalls
    {
        return new Firewalls($this->transport);
    }

    public function floatingIPs(): FloatingIPs
    {
        return new FloatingIPs($this->transport);
    }

    public function floatingIPsAction(): FloatingIPsAction
    {
        return new FloatingIPsAction($this->transport);
    }

    public function functions(): Functions
    {
        return new Functions($this->transport);
    }

    public function functionsAccessKey(): FunctionsAccessKey
    {
        return new FunctionsAccessKey($this->transport);
    }

    public function gatewayApprovals(): GatewayApprovals
    {
        return new GatewayApprovals($this->transport);
    }

    public function gatewayCode(): GatewayCode
    {
        return new GatewayCode($this->transport);
    }

    public function gatewaySessionApprovals(): GatewaySessionApprovals
    {
        return new GatewaySessionApprovals($this->transport);
    }

    public function gatewayTools(): GatewayTools
    {
        return new GatewayTools($this->transport);
    }

    public function genai(): Genai
    {
        return new Genai($this->transport);
    }

    public function harness(): Harness
    {
        return new Harness($this->transport);
    }

    public function imageActions(): ImageActions
    {
        return new ImageActions($this->transport);
    }

    public function images(): Images
    {
        return new Images($this->transport);
    }

    public function inference(): Inference
    {
        return new Inference($this->transport);
    }

    public function insights(): Insights
    {
        return new Insights($this->transport);
    }

    public function invoices(): Invoices
    {
        return new Invoices($this->transport);
    }

    public function kubernetes(): Kubernetes
    {
        return new Kubernetes($this->transport);
    }

    public function loadBalancers(): LoadBalancers
    {
        return new LoadBalancers($this->transport);
    }

    public function mcpServers(): McpServers
    {
        return new McpServers($this->transport);
    }

    public function microvmAccessTokens(): MicrovmAccessTokens
    {
        return new MicrovmAccessTokens($this->transport);
    }

    public function microvmCheckpoints(): MicrovmCheckpoints
    {
        return new MicrovmCheckpoints($this->transport);
    }

    public function microvmImageCategories(): MicrovmImageCategories
    {
        return new MicrovmImageCategories($this->transport);
    }

    public function microvmImages(): MicrovmImages
    {
        return new MicrovmImages($this->transport);
    }

    public function microvmURLs(): MicrovmURLs
    {
        return new MicrovmURLs($this->transport);
    }

    public function microvms(): Microvms
    {
        return new Microvms($this->transport);
    }

    public function monitoring(): Monitoring
    {
        return new Monitoring($this->transport);
    }

    public function nfs(): Nfs
    {
        return new Nfs($this->transport);
    }

    public function oneClicks(): OneClicks
    {
        return new OneClicks($this->transport);
    }

    public function organizations(): Organizations
    {
        return new Organizations($this->transport);
    }

    public function outputViews(): OutputViews
    {
        return new OutputViews($this->transport);
    }

    public function partnerAttachments(): PartnerAttachments
    {
        return new PartnerAttachments($this->transport);
    }

    public function paymentMethods(): PaymentMethods
    {
        return new PaymentMethods($this->transport);
    }

    public function projects(): Projects
    {
        return new Projects($this->transport);
    }

    public function providerCredentials(): ProviderCredentials
    {
        return new ProviderCredentials($this->transport);
    }

    public function regions(): Regions
    {
        return new Regions($this->transport);
    }

    public function registries(): Registries
    {
        return new Registries($this->transport);
    }

    public function registry(): Registry
    {
        return new Registry($this->transport);
    }

    public function reservedIPs(): ReservedIPs
    {
        return new ReservedIPs($this->transport);
    }

    public function reservedIPsActions(): ReservedIPsActions
    {
        return new ReservedIPsActions($this->transport);
    }

    public function reservedIPv6(): ReservedIPv6
    {
        return new ReservedIPv6($this->transport);
    }

    public function reservedIPv6Actions(): ReservedIPv6Actions
    {
        return new ReservedIPv6Actions($this->transport);
    }

    public function sandboxes(): Sandboxes
    {
        return new Sandboxes($this->transport);
    }

    public function security(): Security
    {
        return new Security($this->transport);
    }

    public function sessions(): Sessions
    {
        return new Sessions($this->transport);
    }

    public function signals(): Signals
    {
        return new Signals($this->transport);
    }

    public function sizes(): Sizes
    {
        return new Sizes($this->transport);
    }

    public function snapshots(): Snapshots
    {
        return new Snapshots($this->transport);
    }

    public function spacesKey(): SpacesKey
    {
        return new SpacesKey($this->transport);
    }

    public function spendAlerts(): SpendAlerts
    {
        return new SpendAlerts($this->transport);
    }

    public function sshKeys(): SshKeys
    {
        return new SshKeys($this->transport);
    }

    public function tags(): Tags
    {
        return new Tags($this->transport);
    }

    public function toolbelts(): Toolbelts
    {
        return new Toolbelts($this->transport);
    }

    public function tools(): Tools
    {
        return new Tools($this->transport);
    }

    public function uptime(): Uptime
    {
        return new Uptime($this->transport);
    }

    public function users(): Users
    {
        return new Users($this->transport);
    }

    public function vectorDatabases(): VectorDatabases
    {
        return new VectorDatabases($this->transport);
    }

    public function volumeActions(): VolumeActions
    {
        return new VolumeActions($this->transport);
    }

    public function volumeSnapshots(): VolumeSnapshots
    {
        return new VolumeSnapshots($this->transport);
    }

    public function volumes(): Volumes
    {
        return new Volumes($this->transport);
    }

    public function vpcPeerings(): VpcPeerings
    {
        return new VpcPeerings($this->transport);
    }

    public function vpcRoutes(): VpcRoutes
    {
        return new VpcRoutes($this->transport);
    }

    public function vpcSubnetRoutes(): VpcSubnetRoutes
    {
        return new VpcSubnetRoutes($this->transport);
    }

    public function vpcSubnets(): VpcSubnets
    {
        return new VpcSubnets($this->transport);
    }

    public function vpcnatgateways(): Vpcnatgateways
    {
        return new Vpcnatgateways($this->transport);
    }

    public function vpcs(): Vpcs
    {
        return new Vpcs($this->transport);
    }

    public function walletAutoReload(): WalletAutoReload
    {
        return new WalletAutoReload($this->transport);
    }

    public function walletDeposits(): WalletDeposits
    {
        return new WalletDeposits($this->transport);
    }

    public function wallets(): Wallets
    {
        return new Wallets($this->transport);
    }
}
