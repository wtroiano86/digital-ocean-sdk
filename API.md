# DigitalOcean API reference

Resource methods from the pinned OpenAPI contracts. Each heading links to the PHP signatures.

## [account()](src/Generated/Account/Resources/Account.php)

| Method | HTTP endpoint |
| --- | --- |
| [`get()`](docs/reference/Account.md#account-get) | `GET /v2/account` |
| [`listResourceLimits()`](docs/reference/Account.md#account-listresourcelimits) | `GET /v2/account/resource_limits` |

## [actions()](src/Generated/Account/Resources/Actions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Actions.md#actions-list) | `GET /v2/actions` |
| [`get()`](docs/reference/Actions.md#actions-get) | `GET /v2/actions/{action_id}` |

## [actorLimits()](src/Generated/ActionGateway/Resources/ActorLimits.php)

| Method | HTTP endpoint |
| --- | --- |
| [`get()`](docs/reference/ActorLimits.md#actorlimits-get) | `GET /v2/action-gateway/actors/{actor_id}/limits` |
| [`delete()`](docs/reference/ActorLimits.md#actorlimits-delete) | `POST /v2/action-gateway/actors/{actor_id}/limits:clear` |
| [`update()`](docs/reference/ActorLimits.md#actorlimits-update) | `POST /v2/action-gateway/actors/{actor_id}/limits:set` |

## [addons()](src/Generated/Applications/Resources/Addons.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getApp()`](docs/reference/Addons.md#addons-getapp) | `GET /v2/add-ons/apps` |
| [`getAppMetadata()`](docs/reference/Addons.md#addons-getappmetadata) | `GET /v2/add-ons/apps/{app_slug}/metadata` |
| [`list()`](docs/reference/Addons.md#addons-list) | `GET /v2/add-ons/saas` |
| [`create()`](docs/reference/Addons.md#addons-create) | `POST /v2/add-ons/saas` |
| [`delete()`](docs/reference/Addons.md#addons-delete) | `DELETE /v2/add-ons/saas/{resource_uuid}` |
| [`get()`](docs/reference/Addons.md#addons-get) | `GET /v2/add-ons/saas/{resource_uuid}` |
| [`patch()`](docs/reference/Addons.md#addons-patch) | `PATCH /v2/add-ons/saas/{resource_uuid}` |
| [`patchPlan()`](docs/reference/Addons.md#addons-patchplan) | `PATCH /v2/add-ons/saas/{resource_uuid}/plan` |

## [agentInference()](src/Generated/AI/Resources/AgentInference.php)

| Method | HTTP endpoint |
| --- | --- |
| [`createChatCompletion()`](docs/reference/AgentInference.md#agentinference-createchatcompletion) | `POST /api/v1/chat/completions` |

## [apps()](src/Generated/Applications/Resources/Apps.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Apps.md#apps-list) | `GET /v2/apps` |
| [`create()`](docs/reference/Apps.md#apps-create) | `POST /v2/apps` |
| [`listMetricsBandwidthDaily()`](docs/reference/Apps.md#apps-listmetricsbandwidthdaily) | `POST /v2/apps/metrics/bandwidth_daily` |
| [`validateAppSpec()`](docs/reference/Apps.md#apps-validateappspec) | `POST /v2/apps/propose` |
| [`listRegions()`](docs/reference/Apps.md#apps-listregions) | `GET /v2/apps/regions` |
| [`listInstanceSizes()`](docs/reference/Apps.md#apps-listinstancesizes) | `GET /v2/apps/tiers/instance_sizes` |
| [`getInstanceSize()`](docs/reference/Apps.md#apps-getinstancesize) | `GET /v2/apps/tiers/instance_sizes/{slug}` |
| [`listAlerts()`](docs/reference/Apps.md#apps-listalerts) | `GET /v2/apps/{app_id}/alerts` |
| [`assignAlertDestinations()`](docs/reference/Apps.md#apps-assignalertdestinations) | `POST /v2/apps/{app_id}/alerts/{alert_id}/destinations` |
| [`getExecActiveDeployment()`](docs/reference/Apps.md#apps-getexecactivedeployment) | `GET /v2/apps/{app_id}/components/{component_name}/exec` |
| [`getLogsActiveDeployment()`](docs/reference/Apps.md#apps-getlogsactivedeployment) | `GET /v2/apps/{app_id}/components/{component_name}/logs` |
| [`listDeployments()`](docs/reference/Apps.md#apps-listdeployments) | `GET /v2/apps/{app_id}/deployments` |
| [`createDeployment()`](docs/reference/Apps.md#apps-createdeployment) | `POST /v2/apps/{app_id}/deployments` |
| [`getDeployment()`](docs/reference/Apps.md#apps-getdeployment) | `GET /v2/apps/{app_id}/deployments/{deployment_id}` |
| [`cancelDeployment()`](docs/reference/Apps.md#apps-canceldeployment) | `POST /v2/apps/{app_id}/deployments/{deployment_id}/cancel` |
| [`getExec()`](docs/reference/Apps.md#apps-getexec) | `GET /v2/apps/{app_id}/deployments/{deployment_id}/components/{component_name}/exec` |
| [`getLogs()`](docs/reference/Apps.md#apps-getlogs) | `GET /v2/apps/{app_id}/deployments/{deployment_id}/components/{component_name}/logs` |
| [`getLogsAggregate()`](docs/reference/Apps.md#apps-getlogsaggregate) | `GET /v2/apps/{app_id}/deployments/{deployment_id}/logs` |
| [`listEvents()`](docs/reference/Apps.md#apps-listevents) | `GET /v2/apps/{app_id}/events` |
| [`getEvent()`](docs/reference/Apps.md#apps-getevent) | `GET /v2/apps/{app_id}/events/{event_id}` |
| [`cancelEvent()`](docs/reference/Apps.md#apps-cancelevent) | `POST /v2/apps/{app_id}/events/{event_id}/cancel` |
| [`getEventLogs()`](docs/reference/Apps.md#apps-geteventlogs) | `GET /v2/apps/{app_id}/events/{event_id}/logs` |
| [`getHealth()`](docs/reference/Apps.md#apps-gethealth) | `GET /v2/apps/{app_id}/health` |
| [`getInstances()`](docs/reference/Apps.md#apps-getinstances) | `GET /v2/apps/{app_id}/instances` |
| [`listJobInvocations()`](docs/reference/Apps.md#apps-listjobinvocations) | `GET /v2/apps/{app_id}/job-invocations` |
| [`getJobInvocation()`](docs/reference/Apps.md#apps-getjobinvocation) | `GET /v2/apps/{app_id}/job-invocations/{job_invocation_id}` |
| [`cancelJobInvocation()`](docs/reference/Apps.md#apps-canceljobinvocation) | `POST /v2/apps/{app_id}/job-invocations/{job_invocation_id}/cancel` |
| [`getJobInvocationLogs()`](docs/reference/Apps.md#apps-getjobinvocationlogs) | `GET /v2/apps/{app_id}/jobs/{job_name}/invocations/{job_invocation_id}/logs` |
| [`getLogsActiveDeploymentAggregate()`](docs/reference/Apps.md#apps-getlogsactivedeploymentaggregate) | `GET /v2/apps/{app_id}/logs` |
| [`getMetricsBandwidthDaily()`](docs/reference/Apps.md#apps-getmetricsbandwidthdaily) | `GET /v2/apps/{app_id}/metrics/bandwidth_daily` |
| [`restart()`](docs/reference/Apps.md#apps-restart) | `POST /v2/apps/{app_id}/restart` |
| [`createRollback()`](docs/reference/Apps.md#apps-createrollback) | `POST /v2/apps/{app_id}/rollback` |
| [`commitRollback()`](docs/reference/Apps.md#apps-commitrollback) | `POST /v2/apps/{app_id}/rollback/commit` |
| [`revertRollback()`](docs/reference/Apps.md#apps-revertrollback) | `POST /v2/apps/{app_id}/rollback/revert` |
| [`validateRollback()`](docs/reference/Apps.md#apps-validaterollback) | `POST /v2/apps/{app_id}/rollback/validate` |
| [`delete()`](docs/reference/Apps.md#apps-delete) | `DELETE /v2/apps/{id}` |
| [`get()`](docs/reference/Apps.md#apps-get) | `GET /v2/apps/{id}` |
| [`update()`](docs/reference/Apps.md#apps-update) | `PUT /v2/apps/{id}` |

## [autoscalepools()](src/Generated/Compute/Resources/Autoscalepools.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Autoscalepools.md#autoscalepools-list) | `GET /v2/droplets/autoscale` |
| [`create()`](docs/reference/Autoscalepools.md#autoscalepools-create) | `POST /v2/droplets/autoscale` |
| [`delete()`](docs/reference/Autoscalepools.md#autoscalepools-delete) | `DELETE /v2/droplets/autoscale/{autoscale_pool_id}` |
| [`get()`](docs/reference/Autoscalepools.md#autoscalepools-get) | `GET /v2/droplets/autoscale/{autoscale_pool_id}` |
| [`update()`](docs/reference/Autoscalepools.md#autoscalepools-update) | `PUT /v2/droplets/autoscale/{autoscale_pool_id}` |
| [`deleteDangerous()`](docs/reference/Autoscalepools.md#autoscalepools-deletedangerous) | `DELETE /v2/droplets/autoscale/{autoscale_pool_id}/dangerous` |
| [`listHistory()`](docs/reference/Autoscalepools.md#autoscalepools-listhistory) | `GET /v2/droplets/autoscale/{autoscale_pool_id}/history` |
| [`listMembers()`](docs/reference/Autoscalepools.md#autoscalepools-listmembers) | `GET /v2/droplets/autoscale/{autoscale_pool_id}/members` |

## [balance()](src/Generated/Billing/Resources/Balance.php)

| Method | HTTP endpoint |
| --- | --- |
| [`get()`](docs/reference/Balance.md#balance-get) | `GET /v2/customers/my/balance` |

## [bandwidthUsage()](src/Generated/Billing/Resources/BandwidthUsage.php)

| Method | HTTP endpoint |
| --- | --- |
| [`get()`](docs/reference/BandwidthUsage.md#bandwidthusage-get) | `GET /v2/billing/my/bandwidth_usage` |

## [billingCostDimensions()](src/Generated/Billing/Resources/BillingCostDimensions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/BillingCostDimensions.md#billingcostdimensions-list) | `GET /v2/billing/my/costs/dimensions/{type}` |

## [billingCosts()](src/Generated/Billing/Resources/BillingCosts.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/BillingCosts.md#billingcosts-list) | `GET /v2/billing/my/costs` |

## [billingHistory()](src/Generated/Billing/Resources/BillingHistory.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/BillingHistory.md#billinghistory-list) | `GET /v2/customers/my/billing_history` |

## [billingInsights()](src/Generated/Billing/Resources/BillingInsights.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/BillingInsights.md#billinginsights-list) | `GET /v2/billing/my/insights/{start_date}/{end_date}` |

## [billingStanding()](src/Generated/Billing/Resources/BillingStanding.php)

| Method | HTTP endpoint |
| --- | --- |
| [`get()`](docs/reference/BillingStanding.md#billingstanding-get) | `GET /v2/billing/my/standing` |

## [byoipPrefixes()](src/Generated/Networking/Resources/ByoipPrefixes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ByoipPrefixes.md#byoipprefixes-list) | `GET /v2/byoip_prefixes` |
| [`create()`](docs/reference/ByoipPrefixes.md#byoipprefixes-create) | `POST /v2/byoip_prefixes` |
| [`delete()`](docs/reference/ByoipPrefixes.md#byoipprefixes-delete) | `DELETE /v2/byoip_prefixes/{byoip_prefix_uuid}` |
| [`get()`](docs/reference/ByoipPrefixes.md#byoipprefixes-get) | `GET /v2/byoip_prefixes/{byoip_prefix_uuid}` |
| [`patch()`](docs/reference/ByoipPrefixes.md#byoipprefixes-patch) | `PATCH /v2/byoip_prefixes/{byoip_prefix_uuid}` |
| [`listResources()`](docs/reference/ByoipPrefixes.md#byoipprefixes-listresources) | `GET /v2/byoip_prefixes/{byoip_prefix_uuid}/ips` |

## [catalog()](src/Generated/Billing/Resources/Catalog.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listProductGroups()`](docs/reference/Catalog.md#catalog-listproductgroups) | `GET /v2/catalog/product-groups` |
| [`listGroupSkus()`](docs/reference/Catalog.md#catalog-listgroupskus) | `GET /v2/catalog/product-groups/{group_id}/skus` |
| [`listProducts()`](docs/reference/Catalog.md#catalog-listproducts) | `GET /v2/catalog/products` |
| [`listSkus()`](docs/reference/Catalog.md#catalog-listskus) | `GET /v2/catalog/skus` |

## [cdn()](src/Generated/Networking/Resources/Cdn.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listEndpoints()`](docs/reference/Cdn.md#cdn-listendpoints) | `GET /v2/cdn/endpoints` |
| [`createEndpoint()`](docs/reference/Cdn.md#cdn-createendpoint) | `POST /v2/cdn/endpoints` |
| [`deleteEndpoint()`](docs/reference/Cdn.md#cdn-deleteendpoint) | `DELETE /v2/cdn/endpoints/{cdn_id}` |
| [`getEndpoint()`](docs/reference/Cdn.md#cdn-getendpoint) | `GET /v2/cdn/endpoints/{cdn_id}` |
| [`updateEndpoints()`](docs/reference/Cdn.md#cdn-updateendpoints) | `PUT /v2/cdn/endpoints/{cdn_id}` |
| [`purgeCache()`](docs/reference/Cdn.md#cdn-purgecache) | `DELETE /v2/cdn/endpoints/{cdn_id}/cache` |

## [certificates()](src/Generated/Networking/Resources/Certificates.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Certificates.md#certificates-list) | `GET /v2/certificates` |
| [`create()`](docs/reference/Certificates.md#certificates-create) | `POST /v2/certificates` |
| [`delete()`](docs/reference/Certificates.md#certificates-delete) | `DELETE /v2/certificates/{certificate_id}` |
| [`get()`](docs/reference/Certificates.md#certificates-get) | `GET /v2/certificates/{certificate_id}` |

## [connections()](src/Generated/ActionGateway/Resources/Connections.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Connections.md#connections-list) | `GET /v2/action-gateway/connections` |
| [`create()`](docs/reference/Connections.md#connections-create) | `POST /v2/action-gateway/connections` |
| [`delete()`](docs/reference/Connections.md#connections-delete) | `DELETE /v2/action-gateway/connections/{id}` |
| [`get()`](docs/reference/Connections.md#connections-get) | `GET /v2/action-gateway/connections/{id}` |
| [`patch()`](docs/reference/Connections.md#connections-patch) | `PATCH /v2/action-gateway/connections/{id}` |
| [`runAuthorizationComplete()`](docs/reference/Connections.md#connections-runauthorizationcomplete) | `POST /v2/action-gateway/connections/{id}/authorization/complete` |
| [`runAuthorizationStart()`](docs/reference/Connections.md#connections-runauthorizationstart) | `POST /v2/action-gateway/connections/{id}/authorization/start` |
| [`restart()`](docs/reference/Connections.md#connections-restart) | `POST /v2/action-gateway/connections/{id}/reconnect` |

## [databases()](src/Generated/Storage/Resources/Databases.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listClusters()`](docs/reference/Databases.md#databases-listclusters) | `GET /v2/databases` |
| [`createCluster()`](docs/reference/Databases.md#databases-createcluster) | `POST /v2/databases` |
| [`getClusterMetricsCredentials()`](docs/reference/Databases.md#databases-getclustermetricscredentials) | `GET /v2/databases/metrics/credentials` |
| [`updateClusterMetricsCredentials()`](docs/reference/Databases.md#databases-updateclustermetricscredentials) | `PUT /v2/databases/metrics/credentials` |
| [`listOptions()`](docs/reference/Databases.md#databases-listoptions) | `GET /v2/databases/options` |
| [`destroyCluster()`](docs/reference/Databases.md#databases-destroycluster) | `DELETE /v2/databases/{database_cluster_uuid}` |
| [`getCluster()`](docs/reference/Databases.md#databases-getcluster) | `GET /v2/databases/{database_cluster_uuid}` |
| [`getAutoscale()`](docs/reference/Databases.md#databases-getautoscale) | `GET /v2/databases/{database_cluster_uuid}/autoscale` |
| [`updateAutoscale()`](docs/reference/Databases.md#databases-updateautoscale) | `PUT /v2/databases/{database_cluster_uuid}/autoscale` |
| [`listBackups()`](docs/reference/Databases.md#databases-listbackups) | `GET /v2/databases/{database_cluster_uuid}/backups` |
| [`getCa()`](docs/reference/Databases.md#databases-getca) | `GET /v2/databases/{database_cluster_uuid}/ca` |
| [`getConfig()`](docs/reference/Databases.md#databases-getconfig) | `GET /v2/databases/{database_cluster_uuid}/config` |
| [`patchConfig()`](docs/reference/Databases.md#databases-patchconfig) | `PATCH /v2/databases/{database_cluster_uuid}/config` |
| [`list()`](docs/reference/Databases.md#databases-list) | `GET /v2/databases/{database_cluster_uuid}/dbs` |
| [`add()`](docs/reference/Databases.md#databases-add) | `POST /v2/databases/{database_cluster_uuid}/dbs` |
| [`delete()`](docs/reference/Databases.md#databases-delete) | `DELETE /v2/databases/{database_cluster_uuid}/dbs/{database_name}` |
| [`get()`](docs/reference/Databases.md#databases-get) | `GET /v2/databases/{database_cluster_uuid}/dbs/{database_name}` |
| [`getDoSettings()`](docs/reference/Databases.md#databases-getdosettings) | `GET /v2/databases/{database_cluster_uuid}/do_settings` |
| [`updateDoSettings()`](docs/reference/Databases.md#databases-updatedosettings) | `PUT /v2/databases/{database_cluster_uuid}/do_settings` |
| [`listEventsLogs()`](docs/reference/Databases.md#databases-listeventslogs) | `GET /v2/databases/{database_cluster_uuid}/events` |
| [`getEvictionPolicy()`](docs/reference/Databases.md#databases-getevictionpolicy) | `GET /v2/databases/{database_cluster_uuid}/eviction_policy` |
| [`updateEvictionPolicy()`](docs/reference/Databases.md#databases-updateevictionpolicy) | `PUT /v2/databases/{database_cluster_uuid}/eviction_policy` |
| [`listFirewallRules()`](docs/reference/Databases.md#databases-listfirewallrules) | `GET /v2/databases/{database_cluster_uuid}/firewall` |
| [`updateFirewallRules()`](docs/reference/Databases.md#databases-updatefirewallrules) | `PUT /v2/databases/{database_cluster_uuid}/firewall` |
| [`listOpeasearchIndexes()`](docs/reference/Databases.md#databases-listopeasearchindexes) | `GET /v2/databases/{database_cluster_uuid}/indexes` |
| [`deleteOpensearchIndex()`](docs/reference/Databases.md#databases-deleteopensearchindex) | `DELETE /v2/databases/{database_cluster_uuid}/indexes/{index_name}` |
| [`installUpdate()`](docs/reference/Databases.md#databases-installupdate) | `PUT /v2/databases/{database_cluster_uuid}/install_update` |
| [`listLogsink()`](docs/reference/Databases.md#databases-listlogsink) | `GET /v2/databases/{database_cluster_uuid}/logsink` |
| [`createLogsink()`](docs/reference/Databases.md#databases-createlogsink) | `POST /v2/databases/{database_cluster_uuid}/logsink` |
| [`deleteLogsink()`](docs/reference/Databases.md#databases-deletelogsink) | `DELETE /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}` |
| [`getLogsink()`](docs/reference/Databases.md#databases-getlogsink) | `GET /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}` |
| [`updateLogsink()`](docs/reference/Databases.md#databases-updatelogsink) | `PUT /v2/databases/{database_cluster_uuid}/logsink/{logsink_id}` |
| [`updateMaintenanceWindow()`](docs/reference/Databases.md#databases-updatemaintenancewindow) | `PUT /v2/databases/{database_cluster_uuid}/maintenance` |
| [`updateRegion()`](docs/reference/Databases.md#databases-updateregion) | `PUT /v2/databases/{database_cluster_uuid}/migrate` |
| [`getMigrationStatus()`](docs/reference/Databases.md#databases-getmigrationstatus) | `GET /v2/databases/{database_cluster_uuid}/online-migration` |
| [`updateOnlineMigration()`](docs/reference/Databases.md#databases-updateonlinemigration) | `PUT /v2/databases/{database_cluster_uuid}/online-migration` |
| [`deleteOnlineMigration()`](docs/reference/Databases.md#databases-deleteonlinemigration) | `DELETE /v2/databases/{database_cluster_uuid}/online-migration/{migration_id}` |
| [`listConnectionPools()`](docs/reference/Databases.md#databases-listconnectionpools) | `GET /v2/databases/{database_cluster_uuid}/pools` |
| [`addConnectionPool()`](docs/reference/Databases.md#databases-addconnectionpool) | `POST /v2/databases/{database_cluster_uuid}/pools` |
| [`deleteConnectionPool()`](docs/reference/Databases.md#databases-deleteconnectionpool) | `DELETE /v2/databases/{database_cluster_uuid}/pools/{pool_name}` |
| [`getConnectionPool()`](docs/reference/Databases.md#databases-getconnectionpool) | `GET /v2/databases/{database_cluster_uuid}/pools/{pool_name}` |
| [`updateConnectionPool()`](docs/reference/Databases.md#databases-updateconnectionpool) | `PUT /v2/databases/{database_cluster_uuid}/pools/{pool_name}` |
| [`listReplicas()`](docs/reference/Databases.md#databases-listreplicas) | `GET /v2/databases/{database_cluster_uuid}/replicas` |
| [`createReplica()`](docs/reference/Databases.md#databases-createreplica) | `POST /v2/databases/{database_cluster_uuid}/replicas` |
| [`destroyReplica()`](docs/reference/Databases.md#databases-destroyreplica) | `DELETE /v2/databases/{database_cluster_uuid}/replicas/{replica_name}` |
| [`getReplica()`](docs/reference/Databases.md#databases-getreplica) | `GET /v2/databases/{database_cluster_uuid}/replicas/{replica_name}` |
| [`promoteReplica()`](docs/reference/Databases.md#databases-promotereplica) | `PUT /v2/databases/{database_cluster_uuid}/replicas/{replica_name}/promote` |
| [`updateClusterSize()`](docs/reference/Databases.md#databases-updateclustersize) | `PUT /v2/databases/{database_cluster_uuid}/resize` |
| [`listKafkaSchemas()`](docs/reference/Databases.md#databases-listkafkaschemas) | `GET /v2/databases/{database_cluster_uuid}/schema-registry` |
| [`createKafkaSchema()`](docs/reference/Databases.md#databases-createkafkaschema) | `POST /v2/databases/{database_cluster_uuid}/schema-registry` |
| [`getKafkaSchemaConfig()`](docs/reference/Databases.md#databases-getkafkaschemaconfig) | `GET /v2/databases/{database_cluster_uuid}/schema-registry/config` |
| [`updateKafkaSchemaConfig()`](docs/reference/Databases.md#databases-updatekafkaschemaconfig) | `PUT /v2/databases/{database_cluster_uuid}/schema-registry/config` |
| [`getKafkaSchemaSubjectConfig()`](docs/reference/Databases.md#databases-getkafkaschemasubjectconfig) | `GET /v2/databases/{database_cluster_uuid}/schema-registry/config/{subject_name}` |
| [`updateKafkaSchemaSubjectConfig()`](docs/reference/Databases.md#databases-updatekafkaschemasubjectconfig) | `PUT /v2/databases/{database_cluster_uuid}/schema-registry/config/{subject_name}` |
| [`deleteKafkaSchema()`](docs/reference/Databases.md#databases-deletekafkaschema) | `DELETE /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}` |
| [`getKafkaSchema()`](docs/reference/Databases.md#databases-getkafkaschema) | `GET /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}` |
| [`getKafkaSchemaVersion()`](docs/reference/Databases.md#databases-getkafkaschemaversion) | `GET /v2/databases/{database_cluster_uuid}/schema-registry/{subject_name}/versions/{version}` |
| [`getSqlMode()`](docs/reference/Databases.md#databases-getsqlmode) | `GET /v2/databases/{database_cluster_uuid}/sql_mode` |
| [`updateSqlMode()`](docs/reference/Databases.md#databases-updatesqlmode) | `PUT /v2/databases/{database_cluster_uuid}/sql_mode` |
| [`listKafkaTopics()`](docs/reference/Databases.md#databases-listkafkatopics) | `GET /v2/databases/{database_cluster_uuid}/topics` |
| [`createKafkaTopic()`](docs/reference/Databases.md#databases-createkafkatopic) | `POST /v2/databases/{database_cluster_uuid}/topics` |
| [`deleteKafkaTopic()`](docs/reference/Databases.md#databases-deletekafkatopic) | `DELETE /v2/databases/{database_cluster_uuid}/topics/{topic_name}` |
| [`getKafkaTopic()`](docs/reference/Databases.md#databases-getkafkatopic) | `GET /v2/databases/{database_cluster_uuid}/topics/{topic_name}` |
| [`updateKafkaTopic()`](docs/reference/Databases.md#databases-updatekafkatopic) | `PUT /v2/databases/{database_cluster_uuid}/topics/{topic_name}` |
| [`updateMajorVersion()`](docs/reference/Databases.md#databases-updatemajorversion) | `PUT /v2/databases/{database_cluster_uuid}/upgrade` |
| [`listUsers()`](docs/reference/Databases.md#databases-listusers) | `GET /v2/databases/{database_cluster_uuid}/users` |
| [`addUser()`](docs/reference/Databases.md#databases-adduser) | `POST /v2/databases/{database_cluster_uuid}/users` |
| [`deleteUser()`](docs/reference/Databases.md#databases-deleteuser) | `DELETE /v2/databases/{database_cluster_uuid}/users/{username}` |
| [`getUser()`](docs/reference/Databases.md#databases-getuser) | `GET /v2/databases/{database_cluster_uuid}/users/{username}` |
| [`updateUser()`](docs/reference/Databases.md#databases-updateuser) | `PUT /v2/databases/{database_cluster_uuid}/users/{username}` |
| [`resetAuth()`](docs/reference/Databases.md#databases-resetauth) | `POST /v2/databases/{database_cluster_uuid}/users/{username}/reset_auth` |

## [dedicatedInferences()](src/Generated/AI/Resources/DedicatedInferences.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/DedicatedInferences.md#dedicatedinferences-list) | `GET /v2/dedicated-inferences` |
| [`create()`](docs/reference/DedicatedInferences.md#dedicatedinferences-create) | `POST /v2/dedicated-inferences` |
| [`getGpuModelConfig()`](docs/reference/DedicatedInferences.md#dedicatedinferences-getgpumodelconfig) | `GET /v2/dedicated-inferences/gpu-model-config` |
| [`listSizes()`](docs/reference/DedicatedInferences.md#dedicatedinferences-listsizes) | `GET /v2/dedicated-inferences/sizes` |
| [`delete()`](docs/reference/DedicatedInferences.md#dedicatedinferences-delete) | `DELETE /v2/dedicated-inferences/{dedicated_inference_id}` |
| [`get()`](docs/reference/DedicatedInferences.md#dedicatedinferences-get) | `GET /v2/dedicated-inferences/{dedicated_inference_id}` |
| [`patch()`](docs/reference/DedicatedInferences.md#dedicatedinferences-patch) | `PATCH /v2/dedicated-inferences/{dedicated_inference_id}` |
| [`listAccelerators()`](docs/reference/DedicatedInferences.md#dedicatedinferences-listaccelerators) | `GET /v2/dedicated-inferences/{dedicated_inference_id}/accelerators` |
| [`getAccelerator()`](docs/reference/DedicatedInferences.md#dedicatedinferences-getaccelerator) | `GET /v2/dedicated-inferences/{dedicated_inference_id}/accelerators/{accelerator_id}` |
| [`getCa()`](docs/reference/DedicatedInferences.md#dedicatedinferences-getca) | `GET /v2/dedicated-inferences/{dedicated_inference_id}/ca` |
| [`listTokens()`](docs/reference/DedicatedInferences.md#dedicatedinferences-listtokens) | `GET /v2/dedicated-inferences/{dedicated_inference_id}/tokens` |
| [`createTokens()`](docs/reference/DedicatedInferences.md#dedicatedinferences-createtokens) | `POST /v2/dedicated-inferences/{dedicated_inference_id}/tokens` |
| [`deleteTokens()`](docs/reference/DedicatedInferences.md#dedicatedinferences-deletetokens) | `DELETE /v2/dedicated-inferences/{dedicated_inference_id}/tokens/{token_id}` |

## [domains()](src/Generated/Networking/Resources/Domains.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Domains.md#domains-list) | `GET /v2/domains` |
| [`create()`](docs/reference/Domains.md#domains-create) | `POST /v2/domains` |
| [`delete()`](docs/reference/Domains.md#domains-delete) | `DELETE /v2/domains/{domain_name}` |
| [`get()`](docs/reference/Domains.md#domains-get) | `GET /v2/domains/{domain_name}` |
| [`listRecords()`](docs/reference/Domains.md#domains-listrecords) | `GET /v2/domains/{domain_name}/records` |
| [`createRecord()`](docs/reference/Domains.md#domains-createrecord) | `POST /v2/domains/{domain_name}/records` |
| [`deleteRecord()`](docs/reference/Domains.md#domains-deleterecord) | `DELETE /v2/domains/{domain_name}/records/{domain_record_id}` |
| [`getRecord()`](docs/reference/Domains.md#domains-getrecord) | `GET /v2/domains/{domain_name}/records/{domain_record_id}` |
| [`patchRecord()`](docs/reference/Domains.md#domains-patchrecord) | `PATCH /v2/domains/{domain_name}/records/{domain_record_id}` |
| [`updateRecord()`](docs/reference/Domains.md#domains-updaterecord) | `PUT /v2/domains/{domain_name}/records/{domain_record_id}` |

## [dropletActions()](src/Generated/Compute/Resources/DropletActions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`postByTag()`](docs/reference/DropletActions.md#dropletactions-postbytag) | `POST /v2/droplets/actions` |
| [`list()`](docs/reference/DropletActions.md#dropletactions-list) | `GET /v2/droplets/{droplet_id}/actions` |
| [`post()`](docs/reference/DropletActions.md#dropletactions-post) | `POST /v2/droplets/{droplet_id}/actions` |
| [`get()`](docs/reference/DropletActions.md#dropletactions-get) | `GET /v2/droplets/{droplet_id}/actions/{action_id}` |

## [droplets()](src/Generated/Compute/Resources/Droplets.php)

| Method | HTTP endpoint |
| --- | --- |
| [`destroyByTag()`](docs/reference/Droplets.md#droplets-destroybytag) | `DELETE /v2/droplets` |
| [`list()`](docs/reference/Droplets.md#droplets-list) | `GET /v2/droplets` |
| [`create()`](docs/reference/Droplets.md#droplets-create) | `POST /v2/droplets` |
| [`listBackupPolicies()`](docs/reference/Droplets.md#droplets-listbackuppolicies) | `GET /v2/droplets/backups/policies` |
| [`listSupportedBackupPolicies()`](docs/reference/Droplets.md#droplets-listsupportedbackuppolicies) | `GET /v2/droplets/backups/supported_policies` |
| [`destroy()`](docs/reference/Droplets.md#droplets-destroy) | `DELETE /v2/droplets/{droplet_id}` |
| [`get()`](docs/reference/Droplets.md#droplets-get) | `GET /v2/droplets/{droplet_id}` |
| [`listBackups()`](docs/reference/Droplets.md#droplets-listbackups) | `GET /v2/droplets/{droplet_id}/backups` |
| [`getBackupPolicy()`](docs/reference/Droplets.md#droplets-getbackuppolicy) | `GET /v2/droplets/{droplet_id}/backups/policy` |
| [`listAssociatedResources()`](docs/reference/Droplets.md#droplets-listassociatedresources) | `GET /v2/droplets/{droplet_id}/destroy_with_associated_resources` |
| [`destroyWithAssociatedResourcesDangerous()`](docs/reference/Droplets.md#droplets-destroywithassociatedresourcesdangerous) | `DELETE /v2/droplets/{droplet_id}/destroy_with_associated_resources/dangerous` |
| [`destroyRetryWithAssociatedResources()`](docs/reference/Droplets.md#droplets-destroyretrywithassociatedresources) | `POST /v2/droplets/{droplet_id}/destroy_with_associated_resources/retry` |
| [`destroyWithAssociatedResourcesSelective()`](docs/reference/Droplets.md#droplets-destroywithassociatedresourcesselective) | `DELETE /v2/droplets/{droplet_id}/destroy_with_associated_resources/selective` |
| [`getDestroyAssociatedResourcesStatus()`](docs/reference/Droplets.md#droplets-getdestroyassociatedresourcesstatus) | `GET /v2/droplets/{droplet_id}/destroy_with_associated_resources/status` |
| [`listFirewalls()`](docs/reference/Droplets.md#droplets-listfirewalls) | `GET /v2/droplets/{droplet_id}/firewalls` |
| [`listKernels()`](docs/reference/Droplets.md#droplets-listkernels) | `GET /v2/droplets/{droplet_id}/kernels` |
| [`listNeighbors()`](docs/reference/Droplets.md#droplets-listneighbors) | `GET /v2/droplets/{droplet_id}/neighbors` |
| [`listSnapshots()`](docs/reference/Droplets.md#droplets-listsnapshots) | `GET /v2/droplets/{droplet_id}/snapshots` |
| [`listNeighborsIds()`](docs/reference/Droplets.md#droplets-listneighborsids) | `GET /v2/reports/droplet_neighbors_ids` |
| [`listPendingReclaim()`](docs/reference/Droplets.md#droplets-listpendingreclaim) | `GET /v2/reports/droplet_pending_reclaim` |

## [endpointVersions()](src/Generated/AI/Resources/EndpointVersions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`delete()`](docs/reference/EndpointVersions.md#endpointversions-delete) | `DELETE /v2/action-gateway/endpoint-versions/{version_id}` |
| [`get()`](docs/reference/EndpointVersions.md#endpointversions-get) | `GET /v2/action-gateway/endpoint-versions/{version_id}` |
| [`list()`](docs/reference/EndpointVersions.md#endpointversions-list) | `GET /v2/action-gateway/endpoints/{endpoint_id}/versions` |
| [`create()`](docs/reference/EndpointVersions.md#endpointversions-create) | `POST /v2/action-gateway/endpoints/{endpoint_id}/versions` |
| [`createPromotion()`](docs/reference/EndpointVersions.md#endpointversions-createpromotion) | `POST /v2/action-gateway/endpoints/{endpoint_id}/versions:promote` |

## [endpoints()](src/Generated/AI/Resources/Endpoints.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Endpoints.md#endpoints-list) | `GET /v2/action-gateway/endpoints` |
| [`create()`](docs/reference/Endpoints.md#endpoints-create) | `POST /v2/action-gateway/endpoints` |
| [`listSearch()`](docs/reference/Endpoints.md#endpoints-listsearch) | `GET /v2/action-gateway/endpoints/search` |
| [`delete()`](docs/reference/Endpoints.md#endpoints-delete) | `DELETE /v2/action-gateway/endpoints/{endpoint_id}` |
| [`get()`](docs/reference/Endpoints.md#endpoints-get) | `GET /v2/action-gateway/endpoints/{endpoint_id}` |
| [`patch()`](docs/reference/Endpoints.md#endpoints-patch) | `PATCH /v2/action-gateway/endpoints/{endpoint_id}` |

## [firewalls()](src/Generated/Networking/Resources/Firewalls.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Firewalls.md#firewalls-list) | `GET /v2/firewalls` |
| [`create()`](docs/reference/Firewalls.md#firewalls-create) | `POST /v2/firewalls` |
| [`delete()`](docs/reference/Firewalls.md#firewalls-delete) | `DELETE /v2/firewalls/{firewall_id}` |
| [`get()`](docs/reference/Firewalls.md#firewalls-get) | `GET /v2/firewalls/{firewall_id}` |
| [`update()`](docs/reference/Firewalls.md#firewalls-update) | `PUT /v2/firewalls/{firewall_id}` |
| [`deleteDroplets()`](docs/reference/Firewalls.md#firewalls-deletedroplets) | `DELETE /v2/firewalls/{firewall_id}/droplets` |
| [`assignDroplets()`](docs/reference/Firewalls.md#firewalls-assigndroplets) | `POST /v2/firewalls/{firewall_id}/droplets` |
| [`deleteRules()`](docs/reference/Firewalls.md#firewalls-deleterules) | `DELETE /v2/firewalls/{firewall_id}/rules` |
| [`addRules()`](docs/reference/Firewalls.md#firewalls-addrules) | `POST /v2/firewalls/{firewall_id}/rules` |
| [`deleteTags()`](docs/reference/Firewalls.md#firewalls-deletetags) | `DELETE /v2/firewalls/{firewall_id}/tags` |
| [`addTags()`](docs/reference/Firewalls.md#firewalls-addtags) | `POST /v2/firewalls/{firewall_id}/tags` |

## [floatingIPs()](src/Generated/Networking/Resources/FloatingIPs.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/FloatingIPs.md#floatingips-list) | `GET /v2/floating_ips` |
| [`create()`](docs/reference/FloatingIPs.md#floatingips-create) | `POST /v2/floating_ips` |
| [`delete()`](docs/reference/FloatingIPs.md#floatingips-delete) | `DELETE /v2/floating_ips/{floating_ip}` |
| [`get()`](docs/reference/FloatingIPs.md#floatingips-get) | `GET /v2/floating_ips/{floating_ip}` |

## [floatingIPsAction()](src/Generated/Networking/Resources/FloatingIPsAction.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/FloatingIPsAction.md#floatingipsaction-list) | `GET /v2/floating_ips/{floating_ip}/actions` |
| [`post()`](docs/reference/FloatingIPsAction.md#floatingipsaction-post) | `POST /v2/floating_ips/{floating_ip}/actions` |
| [`get()`](docs/reference/FloatingIPsAction.md#floatingipsaction-get) | `GET /v2/floating_ips/{floating_ip}/actions/{action_id}` |

## [functions()](src/Generated/Applications/Resources/Functions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listNamespaces()`](docs/reference/Functions.md#functions-listnamespaces) | `GET /v2/functions/namespaces` |
| [`createNamespace()`](docs/reference/Functions.md#functions-createnamespace) | `POST /v2/functions/namespaces` |
| [`deleteNamespace()`](docs/reference/Functions.md#functions-deletenamespace) | `DELETE /v2/functions/namespaces/{namespace_id}` |
| [`getNamespace()`](docs/reference/Functions.md#functions-getnamespace) | `GET /v2/functions/namespaces/{namespace_id}` |
| [`listTriggers()`](docs/reference/Functions.md#functions-listtriggers) | `GET /v2/functions/namespaces/{namespace_id}/triggers` |
| [`createTrigger()`](docs/reference/Functions.md#functions-createtrigger) | `POST /v2/functions/namespaces/{namespace_id}/triggers` |
| [`deleteTrigger()`](docs/reference/Functions.md#functions-deletetrigger) | `DELETE /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}` |
| [`getTrigger()`](docs/reference/Functions.md#functions-gettrigger) | `GET /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}` |
| [`updateTrigger()`](docs/reference/Functions.md#functions-updatetrigger) | `PUT /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}` |

## [functionsAccessKey()](src/Generated/Applications/Resources/FunctionsAccessKey.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/FunctionsAccessKey.md#functionsaccesskey-list) | `GET /v2/functions/namespaces/{namespace_id}/keys` |
| [`create()`](docs/reference/FunctionsAccessKey.md#functionsaccesskey-create) | `POST /v2/functions/namespaces/{namespace_id}/keys` |
| [`delete()`](docs/reference/FunctionsAccessKey.md#functionsaccesskey-delete) | `DELETE /v2/functions/namespaces/{namespace_id}/keys/{key_id}` |
| [`update()`](docs/reference/FunctionsAccessKey.md#functionsaccesskey-update) | `PUT /v2/functions/namespaces/{namespace_id}/keys/{key_id}` |

## [gatewayApprovals()](src/Generated/ActionGateway/Resources/GatewayApprovals.php)

| Method | HTTP endpoint |
| --- | --- |
| [`update()`](docs/reference/GatewayApprovals.md#gatewayapprovals-update) | `POST /approvals/{approval_id}` |

## [gatewayCode()](src/Generated/ActionGateway/Resources/GatewayCode.php)

| Method | HTTP endpoint |
| --- | --- |
| [`run()`](docs/reference/GatewayCode.md#gatewaycode-run) | `POST /code/execute` |

## [gatewaySessionApprovals()](src/Generated/ActionGateway/Resources/GatewaySessionApprovals.php)

| Method | HTTP endpoint |
| --- | --- |
| [`update()`](docs/reference/GatewaySessionApprovals.md#gatewaysessionapprovals-update) | `POST /approvals/session/{session_id}/{approval_id}` |

## [gatewayTools()](src/Generated/ActionGateway/Resources/GatewayTools.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/GatewayTools.md#gatewaytools-list) | `GET /tools` |
| [`run()`](docs/reference/GatewayTools.md#gatewaytools-run) | `POST /tools/invoke` |
| [`listSearch()`](docs/reference/GatewayTools.md#gatewaytools-listsearch) | `POST /tools/search` |

## [genai()](src/Generated/AI/Resources/Genai.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listAgents()`](docs/reference/Genai.md#genai-listagents) | `GET /v2/gen-ai/agents` |
| [`createAgent()`](docs/reference/Genai.md#genai-createagent) | `POST /v2/gen-ai/agents` |
| [`listAgentApiKeys()`](docs/reference/Genai.md#genai-listagentapikeys) | `GET /v2/gen-ai/agents/{agent_uuid}/api_keys` |
| [`createAgentApiKey()`](docs/reference/Genai.md#genai-createagentapikey) | `POST /v2/gen-ai/agents/{agent_uuid}/api_keys` |
| [`deleteAgentApiKey()`](docs/reference/Genai.md#genai-deleteagentapikey) | `DELETE /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}` |
| [`updateAgentApiKey()`](docs/reference/Genai.md#genai-updateagentapikey) | `PUT /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}` |
| [`regenerateAgentApiKey()`](docs/reference/Genai.md#genai-regenerateagentapikey) | `PUT /v2/gen-ai/agents/{agent_uuid}/api_keys/{api_key_uuid}/regenerate` |
| [`attachAgentFunction()`](docs/reference/Genai.md#genai-attachagentfunction) | `POST /v2/gen-ai/agents/{agent_uuid}/functions` |
| [`detachAgentFunction()`](docs/reference/Genai.md#genai-detachagentfunction) | `DELETE /v2/gen-ai/agents/{agent_uuid}/functions/{function_uuid}` |
| [`updateAgentFunction()`](docs/reference/Genai.md#genai-updateagentfunction) | `PUT /v2/gen-ai/agents/{agent_uuid}/functions/{function_uuid}` |
| [`attachAgentGuardrails()`](docs/reference/Genai.md#genai-attachagentguardrails) | `POST /v2/gen-ai/agents/{agent_uuid}/guardrails` |
| [`detachAgentGuardrail()`](docs/reference/Genai.md#genai-detachagentguardrail) | `DELETE /v2/gen-ai/agents/{agent_uuid}/guardrails/{guardrail_uuid}` |
| [`attachKnowledgeBases()`](docs/reference/Genai.md#genai-attachknowledgebases) | `POST /v2/gen-ai/agents/{agent_uuid}/knowledge_bases` |
| [`detachKnowledgeBase()`](docs/reference/Genai.md#genai-detachknowledgebase) | `DELETE /v2/gen-ai/agents/{agent_uuid}/knowledge_bases/{knowledge_base_uuid}` |
| [`attachKnowledgeBase()`](docs/reference/Genai.md#genai-attachknowledgebase) | `POST /v2/gen-ai/agents/{agent_uuid}/knowledge_bases/{knowledge_base_uuid}` |
| [`detachAgent()`](docs/reference/Genai.md#genai-detachagent) | `DELETE /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}` |
| [`attachAgent()`](docs/reference/Genai.md#genai-attachagent) | `POST /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}` |
| [`updateAttachedAgent()`](docs/reference/Genai.md#genai-updateattachedagent) | `PUT /v2/gen-ai/agents/{parent_agent_uuid}/child_agents/{child_agent_uuid}` |
| [`deleteAgent()`](docs/reference/Genai.md#genai-deleteagent) | `DELETE /v2/gen-ai/agents/{uuid}` |
| [`getAgent()`](docs/reference/Genai.md#genai-getagent) | `GET /v2/gen-ai/agents/{uuid}` |
| [`updateAgent()`](docs/reference/Genai.md#genai-updateagent) | `PUT /v2/gen-ai/agents/{uuid}` |
| [`getAgentChildren()`](docs/reference/Genai.md#genai-getagentchildren) | `GET /v2/gen-ai/agents/{uuid}/child_agents` |
| [`updateAgentDeploymentVisibility()`](docs/reference/Genai.md#genai-updateagentdeploymentvisibility) | `PUT /v2/gen-ai/agents/{uuid}/deployment_visibility` |
| [`getAgentUsage()`](docs/reference/Genai.md#genai-getagentusage) | `GET /v2/gen-ai/agents/{uuid}/usage` |
| [`listAgentVersions()`](docs/reference/Genai.md#genai-listagentversions) | `GET /v2/gen-ai/agents/{uuid}/versions` |
| [`rollbackToAgentVersion()`](docs/reference/Genai.md#genai-rollbacktoagentversion) | `PUT /v2/gen-ai/agents/{uuid}/versions` |
| [`listAnthropicApiKeys()`](docs/reference/Genai.md#genai-listanthropicapikeys) | `GET /v2/gen-ai/anthropic/keys` |
| [`createAnthropicApiKey()`](docs/reference/Genai.md#genai-createanthropicapikey) | `POST /v2/gen-ai/anthropic/keys` |
| [`deleteAnthropicApiKey()`](docs/reference/Genai.md#genai-deleteanthropicapikey) | `DELETE /v2/gen-ai/anthropic/keys/{api_key_uuid}` |
| [`getAnthropicApiKey()`](docs/reference/Genai.md#genai-getanthropicapikey) | `GET /v2/gen-ai/anthropic/keys/{api_key_uuid}` |
| [`updateAnthropicApiKey()`](docs/reference/Genai.md#genai-updateanthropicapikey) | `PUT /v2/gen-ai/anthropic/keys/{api_key_uuid}` |
| [`listAgentsByAnthropicKey()`](docs/reference/Genai.md#genai-listagentsbyanthropickey) | `GET /v2/gen-ai/anthropic/keys/{uuid}/agents` |
| [`createCustomEvaluationMetric()`](docs/reference/Genai.md#genai-createcustomevaluationmetric) | `POST /v2/gen-ai/custom_evaluation_metrics` |
| [`deleteCustomEvaluationMetric()`](docs/reference/Genai.md#genai-deletecustomevaluationmetric) | `DELETE /v2/gen-ai/custom_evaluation_metrics/{metric_uuid}` |
| [`updateCustomEvaluationMetric()`](docs/reference/Genai.md#genai-updatecustomevaluationmetric) | `PUT /v2/gen-ai/custom_evaluation_metrics/{metric_uuid}` |
| [`listCustomModels()`](docs/reference/Genai.md#genai-listcustommodels) | `GET /v2/gen-ai/custom_models` |
| [`importCustomModel()`](docs/reference/Genai.md#genai-importcustommodel) | `POST /v2/gen-ai/custom_models/import` |
| [`deleteCustomModel()`](docs/reference/Genai.md#genai-deletecustommodel) | `DELETE /v2/gen-ai/custom_models/{uuid}` |
| [`getCustomModel()`](docs/reference/Genai.md#genai-getcustommodel) | `GET /v2/gen-ai/custom_models/{uuid}` |
| [`updateCustomModelMetadata()`](docs/reference/Genai.md#genai-updatecustommodelmetadata) | `PATCH /v2/gen-ai/custom_models/{uuid}/metadata` |
| [`listEvaluationDatasets()`](docs/reference/Genai.md#genai-listevaluationdatasets) | `GET /v2/gen-ai/evaluation_datasets` |
| [`createEvaluationDataset()`](docs/reference/Genai.md#genai-createevaluationdataset) | `POST /v2/gen-ai/evaluation_datasets` |
| [`createEvaluationDatasetFileUploadPresignedUrls()`](docs/reference/Genai.md#genai-createevaluationdatasetfileuploadpresignedurls) | `POST /v2/gen-ai/evaluation_datasets/file_upload_presigned_urls` |
| [`deleteEvaluationDataset()`](docs/reference/Genai.md#genai-deleteevaluationdataset) | `DELETE /v2/gen-ai/evaluation_datasets/{dataset_uuid}` |
| [`getEvaluationDatasetDownloadUrl()`](docs/reference/Genai.md#genai-getevaluationdatasetdownloadurl) | `GET /v2/gen-ai/evaluation_datasets/{dataset_uuid}/download_url` |
| [`listEvaluationMetrics()`](docs/reference/Genai.md#genai-listevaluationmetrics) | `GET /v2/gen-ai/evaluation_metrics` |
| [`runEvaluationTestCase()`](docs/reference/Genai.md#genai-runevaluationtestcase) | `POST /v2/gen-ai/evaluation_runs` |
| [`getEvaluationRun()`](docs/reference/Genai.md#genai-getevaluationrun) | `GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}` |
| [`getEvaluationRunResults()`](docs/reference/Genai.md#genai-getevaluationrunresults) | `GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}/results` |
| [`getEvaluationRunPromptResults()`](docs/reference/Genai.md#genai-getevaluationrunpromptresults) | `GET /v2/gen-ai/evaluation_runs/{evaluation_run_uuid}/results/{prompt_id}` |
| [`listEvaluationTestCases()`](docs/reference/Genai.md#genai-listevaluationtestcases) | `GET /v2/gen-ai/evaluation_test_cases` |
| [`createEvaluationTestCase()`](docs/reference/Genai.md#genai-createevaluationtestcase) | `POST /v2/gen-ai/evaluation_test_cases` |
| [`listEvaluationRunsByTestCase()`](docs/reference/Genai.md#genai-listevaluationrunsbytestcase) | `GET /v2/gen-ai/evaluation_test_cases/{evaluation_test_case_uuid}/evaluation_runs` |
| [`getEvaluationTestCase()`](docs/reference/Genai.md#genai-getevaluationtestcase) | `GET /v2/gen-ai/evaluation_test_cases/{test_case_uuid}` |
| [`updateEvaluationTestCase()`](docs/reference/Genai.md#genai-updateevaluationtestcase) | `PUT /v2/gen-ai/evaluation_test_cases/{test_case_uuid}` |
| [`listIndexingJobs()`](docs/reference/Genai.md#genai-listindexingjobs) | `GET /v2/gen-ai/indexing_jobs` |
| [`createIndexingJob()`](docs/reference/Genai.md#genai-createindexingjob) | `POST /v2/gen-ai/indexing_jobs` |
| [`listIndexingJobDataSources()`](docs/reference/Genai.md#genai-listindexingjobdatasources) | `GET /v2/gen-ai/indexing_jobs/{indexing_job_uuid}/data_sources` |
| [`getIndexingJobDetailsSignedUrl()`](docs/reference/Genai.md#genai-getindexingjobdetailssignedurl) | `GET /v2/gen-ai/indexing_jobs/{indexing_job_uuid}/details_signed_url` |
| [`getIndexingJob()`](docs/reference/Genai.md#genai-getindexingjob) | `GET /v2/gen-ai/indexing_jobs/{uuid}` |
| [`cancelIndexingJob()`](docs/reference/Genai.md#genai-cancelindexingjob) | `PUT /v2/gen-ai/indexing_jobs/{uuid}/cancel` |
| [`listKnowledgeBases()`](docs/reference/Genai.md#genai-listknowledgebases) | `GET /v2/gen-ai/knowledge_bases` |
| [`createKnowledgeBase()`](docs/reference/Genai.md#genai-createknowledgebase) | `POST /v2/gen-ai/knowledge_bases` |
| [`createDataSourceFileUploadPresignedUrls()`](docs/reference/Genai.md#genai-createdatasourcefileuploadpresignedurls) | `POST /v2/gen-ai/knowledge_bases/data_sources/file_upload_presigned_urls` |
| [`listKnowledgeBaseDataSources()`](docs/reference/Genai.md#genai-listknowledgebasedatasources) | `GET /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources` |
| [`createKnowledgeBaseDataSource()`](docs/reference/Genai.md#genai-createknowledgebasedatasource) | `POST /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources` |
| [`deleteKnowledgeBaseDataSource()`](docs/reference/Genai.md#genai-deleteknowledgebasedatasource) | `DELETE /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources/{data_source_uuid}` |
| [`updateKnowledgeBaseDataSource()`](docs/reference/Genai.md#genai-updateknowledgebasedatasource) | `PUT /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/data_sources/{data_source_uuid}` |
| [`listIndexingJobsByKnowledgeBase()`](docs/reference/Genai.md#genai-listindexingjobsbyknowledgebase) | `GET /v2/gen-ai/knowledge_bases/{knowledge_base_uuid}/indexing_jobs` |
| [`deleteKnowledgeBase()`](docs/reference/Genai.md#genai-deleteknowledgebase) | `DELETE /v2/gen-ai/knowledge_bases/{uuid}` |
| [`getKnowledgeBase()`](docs/reference/Genai.md#genai-getknowledgebase) | `GET /v2/gen-ai/knowledge_bases/{uuid}` |
| [`updateKnowledgeBase()`](docs/reference/Genai.md#genai-updateknowledgebase) | `PUT /v2/gen-ai/knowledge_bases/{uuid}` |
| [`createModelEvalDatasetUploadPresignedUrls()`](docs/reference/Genai.md#genai-createmodelevaldatasetuploadpresignedurls) | `POST /v2/gen-ai/model_evaluation/datasets/file_upload_presigned_urls` |
| [`listModelEvaluationMetrics()`](docs/reference/Genai.md#genai-listmodelevaluationmetrics) | `GET /v2/gen-ai/model_evaluation_metrics` |
| [`listModelEvaluationPresets()`](docs/reference/Genai.md#genai-listmodelevaluationpresets) | `GET /v2/gen-ai/model_evaluation_presets` |
| [`deleteModelEvaluationPreset()`](docs/reference/Genai.md#genai-deletemodelevaluationpreset) | `DELETE /v2/gen-ai/model_evaluation_presets/{eval_preset_uuid}` |
| [`getModelEvaluationPreset()`](docs/reference/Genai.md#genai-getmodelevaluationpreset) | `GET /v2/gen-ai/model_evaluation_presets/{eval_preset_uuid}` |
| [`listModelEvaluationRuns()`](docs/reference/Genai.md#genai-listmodelevaluationruns) | `GET /v2/gen-ai/model_evaluation_runs` |
| [`createModelEvaluationRun()`](docs/reference/Genai.md#genai-createmodelevaluationrun) | `POST /v2/gen-ai/model_evaluation_runs` |
| [`deleteModelEvaluationRun()`](docs/reference/Genai.md#genai-deletemodelevaluationrun) | `DELETE /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}` |
| [`getModelEvaluationRun()`](docs/reference/Genai.md#genai-getmodelevaluationrun) | `GET /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}` |
| [`updateModelEvaluationRun()`](docs/reference/Genai.md#genai-updatemodelevaluationrun) | `PATCH /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}` |
| [`cancelModelEvaluationRun()`](docs/reference/Genai.md#genai-cancelmodelevaluationrun) | `PUT /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}/cancel` |
| [`getModelEvaluationRunResultsDownloadUrl()`](docs/reference/Genai.md#genai-getmodelevaluationrunresultsdownloadurl) | `GET /v2/gen-ai/model_evaluation_runs/{eval_run_uuid}/results/download_url` |
| [`listModels()`](docs/reference/Genai.md#genai-listmodels) | `GET /v2/gen-ai/models` |
| [`listModelApiKeys()`](docs/reference/Genai.md#genai-listmodelapikeys) | `GET /v2/gen-ai/models/api_keys` |
| [`createModelApiKey()`](docs/reference/Genai.md#genai-createmodelapikey) | `POST /v2/gen-ai/models/api_keys` |
| [`deleteModelApiKey()`](docs/reference/Genai.md#genai-deletemodelapikey) | `DELETE /v2/gen-ai/models/api_keys/{api_key_uuid}` |
| [`updateModelApiKey()`](docs/reference/Genai.md#genai-updatemodelapikey) | `PUT /v2/gen-ai/models/api_keys/{api_key_uuid}` |
| [`regenerateModelApiKey()`](docs/reference/Genai.md#genai-regeneratemodelapikey) | `PUT /v2/gen-ai/models/api_keys/{api_key_uuid}/regenerate` |
| [`listModelCatalog()`](docs/reference/Genai.md#genai-listmodelcatalog) | `GET /v2/gen-ai/models/catalog` |
| [`getModelCatalogCard()`](docs/reference/Genai.md#genai-getmodelcatalogcard) | `GET /v2/gen-ai/models/catalog/{id}` |
| [`listModelCatalogV2()`](docs/reference/Genai.md#genai-listmodelcatalogv2) | `GET /v2/gen-ai/models/catalog_v2` |
| [`getModelCatalogCardV2()`](docs/reference/Genai.md#genai-getmodelcatalogcardv2) | `GET /v2/gen-ai/models/catalog_v2/{id}` |
| [`listModelRouters()`](docs/reference/Genai.md#genai-listmodelrouters) | `GET /v2/gen-ai/models/routers` |
| [`createModelRouter()`](docs/reference/Genai.md#genai-createmodelrouter) | `POST /v2/gen-ai/models/routers` |
| [`listModelRouterPresets()`](docs/reference/Genai.md#genai-listmodelrouterpresets) | `GET /v2/gen-ai/models/routers/presets` |
| [`listModelRouterTaskPresets()`](docs/reference/Genai.md#genai-listmodelroutertaskpresets) | `GET /v2/gen-ai/models/routers/tasks/presets` |
| [`deleteModelRouter()`](docs/reference/Genai.md#genai-deletemodelrouter) | `DELETE /v2/gen-ai/models/routers/{uuid}` |
| [`getModelRouter()`](docs/reference/Genai.md#genai-getmodelrouter) | `GET /v2/gen-ai/models/routers/{uuid}` |
| [`updateModelRouter()`](docs/reference/Genai.md#genai-updatemodelrouter) | `PUT /v2/gen-ai/models/routers/{uuid}` |
| [`createOauth2DropboxTokens()`](docs/reference/Genai.md#genai-createoauth2dropboxtokens) | `POST /v2/gen-ai/oauth2/dropbox/tokens` |
| [`getOauth2Url()`](docs/reference/Genai.md#genai-getoauth2url) | `GET /v2/gen-ai/oauth2/url` |
| [`listOpenaiApiKeys()`](docs/reference/Genai.md#genai-listopenaiapikeys) | `GET /v2/gen-ai/openai/keys` |
| [`createOpenaiApiKey()`](docs/reference/Genai.md#genai-createopenaiapikey) | `POST /v2/gen-ai/openai/keys` |
| [`deleteOpenaiApiKey()`](docs/reference/Genai.md#genai-deleteopenaiapikey) | `DELETE /v2/gen-ai/openai/keys/{api_key_uuid}` |
| [`getOpenaiApiKey()`](docs/reference/Genai.md#genai-getopenaiapikey) | `GET /v2/gen-ai/openai/keys/{api_key_uuid}` |
| [`updateOpenaiApiKey()`](docs/reference/Genai.md#genai-updateopenaiapikey) | `PUT /v2/gen-ai/openai/keys/{api_key_uuid}` |
| [`listAgentsByOpenaiKey()`](docs/reference/Genai.md#genai-listagentsbyopenaikey) | `GET /v2/gen-ai/openai/keys/{uuid}/agents` |
| [`listDatacenterRegions()`](docs/reference/Genai.md#genai-listdatacenterregions) | `GET /v2/gen-ai/regions` |
| [`listScenarioLibrary()`](docs/reference/Genai.md#genai-listscenariolibrary) | `GET /v2/gen-ai/scenario_library` |
| [`createScenarioSetFromLibrary()`](docs/reference/Genai.md#genai-createscenariosetfromlibrary) | `POST /v2/gen-ai/scenario_library/{library_scenario_uuid}/create_scenario_set` |
| [`listScenarioLibraryScenarios()`](docs/reference/Genai.md#genai-listscenariolibraryscenarios) | `GET /v2/gen-ai/scenario_library/{library_scenario_uuid}/scenarios` |
| [`listScenarioSets()`](docs/reference/Genai.md#genai-listscenariosets) | `GET /v2/gen-ai/scenario_sets` |
| [`createScenarioSet()`](docs/reference/Genai.md#genai-createscenarioset) | `POST /v2/gen-ai/scenario_sets` |
| [`createScenarioSetUploadPresignedUrls()`](docs/reference/Genai.md#genai-createscenariosetuploadpresignedurls) | `POST /v2/gen-ai/scenario_sets/file_upload_presigned_urls` |
| [`createGeneratedScenarioSet()`](docs/reference/Genai.md#genai-creategeneratedscenarioset) | `POST /v2/gen-ai/scenario_sets/generate` |
| [`deleteScenarioSet()`](docs/reference/Genai.md#genai-deletescenarioset) | `DELETE /v2/gen-ai/scenario_sets/{scenario_set_uuid}` |
| [`getScenarioSet()`](docs/reference/Genai.md#genai-getscenarioset) | `GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}` |
| [`updateScenarioSet()`](docs/reference/Genai.md#genai-updatescenarioset) | `PUT /v2/gen-ai/scenario_sets/{scenario_set_uuid}` |
| [`getScenarioSetDownloadUrl()`](docs/reference/Genai.md#genai-getscenariosetdownloadurl) | `GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}/download_url` |
| [`createDuplicateScenarioSet()`](docs/reference/Genai.md#genai-createduplicatescenarioset) | `POST /v2/gen-ai/scenario_sets/{scenario_set_uuid}/duplicate` |
| [`listScenarios()`](docs/reference/Genai.md#genai-listscenarios) | `GET /v2/gen-ai/scenario_sets/{scenario_set_uuid}/scenarios` |
| [`createScheduledIndexing()`](docs/reference/Genai.md#genai-createscheduledindexing) | `POST /v2/gen-ai/scheduled-indexing` |
| [`getScheduledIndexing()`](docs/reference/Genai.md#genai-getscheduledindexing) | `GET /v2/gen-ai/scheduled-indexing/knowledge-base/{knowledge_base_uuid}` |
| [`deleteScheduledIndexing()`](docs/reference/Genai.md#genai-deletescheduledindexing) | `DELETE /v2/gen-ai/scheduled-indexing/{uuid}` |
| [`listSimulationRuns()`](docs/reference/Genai.md#genai-listsimulationruns) | `GET /v2/gen-ai/simulation_runs` |
| [`createSimulationRun()`](docs/reference/Genai.md#genai-createsimulationrun) | `POST /v2/gen-ai/simulation_runs` |
| [`deleteSimulationRun()`](docs/reference/Genai.md#genai-deletesimulationrun) | `DELETE /v2/gen-ai/simulation_runs/{run_uuid}` |
| [`getSimulationRun()`](docs/reference/Genai.md#genai-getsimulationrun) | `GET /v2/gen-ai/simulation_runs/{run_uuid}` |
| [`updateSimulationRun()`](docs/reference/Genai.md#genai-updatesimulationrun) | `PUT /v2/gen-ai/simulation_runs/{run_uuid}` |
| [`patchCancelSimulationRun()`](docs/reference/Genai.md#genai-patchcancelsimulationrun) | `PATCH /v2/gen-ai/simulation_runs/{run_uuid}/cancel` |
| [`listSimulationEpisodes()`](docs/reference/Genai.md#genai-listsimulationepisodes) | `GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes` |
| [`getSimulationEpisode()`](docs/reference/Genai.md#genai-getsimulationepisode) | `GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}` |
| [`getSimulationEpisodeTrajectory()`](docs/reference/Genai.md#genai-getsimulationepisodetrajectory) | `GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}/trajectory` |
| [`getSimulationEpisodeTrajectoryUrl()`](docs/reference/Genai.md#genai-getsimulationepisodetrajectoryurl) | `GET /v2/gen-ai/simulation_runs/{run_uuid}/episodes/{episode_uuid}/trajectory_url` |
| [`listWorkspaces()`](docs/reference/Genai.md#genai-listworkspaces) | `GET /v2/gen-ai/workspaces` |
| [`createWorkspace()`](docs/reference/Genai.md#genai-createworkspace) | `POST /v2/gen-ai/workspaces` |
| [`deleteWorkspace()`](docs/reference/Genai.md#genai-deleteworkspace) | `DELETE /v2/gen-ai/workspaces/{workspace_uuid}` |
| [`getWorkspace()`](docs/reference/Genai.md#genai-getworkspace) | `GET /v2/gen-ai/workspaces/{workspace_uuid}` |
| [`updateWorkspace()`](docs/reference/Genai.md#genai-updateworkspace) | `PUT /v2/gen-ai/workspaces/{workspace_uuid}` |
| [`listAgentsByWorkspace()`](docs/reference/Genai.md#genai-listagentsbyworkspace) | `GET /v2/gen-ai/workspaces/{workspace_uuid}/agents` |
| [`updateAgentsWorkspace()`](docs/reference/Genai.md#genai-updateagentsworkspace) | `PUT /v2/gen-ai/workspaces/{workspace_uuid}/agents` |
| [`listEvaluationTestCasesByWorkspace()`](docs/reference/Genai.md#genai-listevaluationtestcasesbyworkspace) | `GET /v2/gen-ai/workspaces/{workspace_uuid}/evaluation_test_cases` |

## [harness()](src/Generated/AI/Resources/Harness.php)

| Method | HTTP endpoint |
| --- | --- |
| [`createProviderConnect()`](docs/reference/Harness.md#harness-createproviderconnect) | `POST /v2/harness-runtime/auth/{provider}` |
| [`listProviderConnections()`](docs/reference/Harness.md#harness-listproviderconnections) | `GET /v2/harness-runtime/auth/{provider}/connections` |
| [`createProviderConnection()`](docs/reference/Harness.md#harness-createproviderconnection) | `POST /v2/harness-runtime/auth/{provider}/connections` |
| [`deleteProviderConnection()`](docs/reference/Harness.md#harness-deleteproviderconnection) | `DELETE /v2/harness-runtime/auth/{provider}/connections/{connection_id}` |
| [`getProviderConnection()`](docs/reference/Harness.md#harness-getproviderconnection) | `GET /v2/harness-runtime/auth/{provider}/connections/{connection_id}` |
| [`postProviderConnectionReconnect()`](docs/reference/Harness.md#harness-postproviderconnectionreconnect) | `POST /v2/harness-runtime/auth/{provider}/connections/{connection_id}/reconnect` |
| [`getProviderConnect()`](docs/reference/Harness.md#harness-getproviderconnect) | `GET /v2/harness-runtime/auth/{provider}/poll` |
| [`listConfigs()`](docs/reference/Harness.md#harness-listconfigs) | `GET /v2/harness-runtime/configs` |
| [`createConfig()`](docs/reference/Harness.md#harness-createconfig) | `POST /v2/harness-runtime/configs` |
| [`deleteConfig()`](docs/reference/Harness.md#harness-deleteconfig) | `DELETE /v2/harness-runtime/configs/{config_id}` |
| [`getConfig()`](docs/reference/Harness.md#harness-getconfig) | `GET /v2/harness-runtime/configs/{config_id}` |
| [`createConfigClone()`](docs/reference/Harness.md#harness-createconfigclone) | `POST /v2/harness-runtime/configs/{config_id}/clone` |
| [`listConfigSessions()`](docs/reference/Harness.md#harness-listconfigsessions) | `GET /v2/harness-runtime/configs/{config_id}/sessions` |
| [`listImageMessages()`](docs/reference/Harness.md#harness-listimagemessages) | `GET /v2/harness-runtime/image-messages` |
| [`listRegions()`](docs/reference/Harness.md#harness-listregions) | `GET /v2/harness-runtime/regions` |
| [`listSessions()`](docs/reference/Harness.md#harness-listsessions) | `GET /v2/harness-runtime/sessions` |
| [`createSession()`](docs/reference/Harness.md#harness-createsession) | `POST /v2/harness-runtime/sessions` |
| [`validateSessionPolicy()`](docs/reference/Harness.md#harness-validatesessionpolicy) | `POST /v2/harness-runtime/sessions/policy/validate` |
| [`listSessionSandboxSizes()`](docs/reference/Harness.md#harness-listsessionsandboxsizes) | `GET /v2/harness-runtime/sessions/sandbox/sizes` |
| [`deleteSession()`](docs/reference/Harness.md#harness-deletesession) | `DELETE /v2/harness-runtime/sessions/{session_id}` |
| [`getSession()`](docs/reference/Harness.md#harness-getsession) | `GET /v2/harness-runtime/sessions/{session_id}` |
| [`updateSession()`](docs/reference/Harness.md#harness-updatesession) | `PATCH /v2/harness-runtime/sessions/{session_id}` |
| [`cancelSessionTurn()`](docs/reference/Harness.md#harness-cancelsessionturn) | `POST /v2/harness-runtime/sessions/{session_id}/cancel` |
| [`listSessionCheckpoints()`](docs/reference/Harness.md#harness-listsessioncheckpoints) | `GET /v2/harness-runtime/sessions/{session_id}/checkpoints` |
| [`createSessionCheckpoint()`](docs/reference/Harness.md#harness-createsessioncheckpoint) | `POST /v2/harness-runtime/sessions/{session_id}/checkpoints` |
| [`deleteSessionCheckpoint()`](docs/reference/Harness.md#harness-deletesessioncheckpoint) | `DELETE /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}` |
| [`getSessionCheckpoint()`](docs/reference/Harness.md#harness-getsessioncheckpoint) | `GET /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}` |
| [`getCheckpointImageMessages()`](docs/reference/Harness.md#harness-getcheckpointimagemessages) | `GET /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}/image-messages` |
| [`revertSessionCheckpoint()`](docs/reference/Harness.md#harness-revertsessioncheckpoint) | `POST /v2/harness-runtime/sessions/{session_id}/checkpoints/{checkpoint_id}/rollback` |
| [`getSessionEvents()`](docs/reference/Harness.md#harness-getsessionevents) | `GET /v2/harness-runtime/sessions/{session_id}/events` |
| [`createSessionFork()`](docs/reference/Harness.md#harness-createsessionfork) | `POST /v2/harness-runtime/sessions/{session_id}/fork` |
| [`postSessionHitl()`](docs/reference/Harness.md#harness-postsessionhitl) | `POST /v2/harness-runtime/sessions/{session_id}/hitl/{request_id}` |
| [`getSessionImageMessages()`](docs/reference/Harness.md#harness-getsessionimagemessages) | `GET /v2/harness-runtime/sessions/{session_id}/image-messages` |
| [`getSessionIngress()`](docs/reference/Harness.md#harness-getsessioningress) | `GET /v2/harness-runtime/sessions/{session_id}/ingress` |
| [`createSessionInput()`](docs/reference/Harness.md#harness-createsessioninput) | `POST /v2/harness-runtime/sessions/{session_id}/input` |
| [`postSessionPause()`](docs/reference/Harness.md#harness-postsessionpause) | `POST /v2/harness-runtime/sessions/{session_id}/pause` |
| [`getSessionPortForward()`](docs/reference/Harness.md#harness-getsessionportforward) | `GET /v2/harness-runtime/sessions/{session_id}/port-forward/{port}` |
| [`postSessionResume()`](docs/reference/Harness.md#harness-postsessionresume) | `POST /v2/harness-runtime/sessions/{session_id}/resume` |
| [`postSessionSandboxExec()`](docs/reference/Harness.md#harness-postsessionsandboxexec) | `POST /v2/harness-runtime/sessions/{session_id}/sandbox/exec` |
| [`postSessionSandboxExecStdin()`](docs/reference/Harness.md#harness-postsessionsandboxexecstdin) | `POST /v2/harness-runtime/sessions/{session_id}/sandbox/exec/{exec_id}/stdin` |
| [`createSessionUpgrade()`](docs/reference/Harness.md#harness-createsessionupgrade) | `POST /v2/harness-runtime/sessions/{session_id}/upgrade` |
| [`getSessionUpgrade()`](docs/reference/Harness.md#harness-getsessionupgrade) | `GET /v2/harness-runtime/sessions/{session_id}/upgrades/{upgrade_id}` |
| [`getSessionWorkspaceDownload()`](docs/reference/Harness.md#harness-getsessionworkspacedownload) | `GET /v2/harness-runtime/sessions/{session_id}/workspace/download` |
| [`createSessionWorkspaceTransfer()`](docs/reference/Harness.md#harness-createsessionworkspacetransfer) | `POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers` |
| [`getSessionWorkspaceTransfer()`](docs/reference/Harness.md#harness-getsessionworkspacetransfer) | `GET /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}` |
| [`cancelSessionWorkspaceTransfer()`](docs/reference/Harness.md#harness-cancelsessionworkspacetransfer) | `POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/cancel` |
| [`commitSessionWorkspaceTransfer()`](docs/reference/Harness.md#harness-commitsessionworkspacetransfer) | `POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/commit` |
| [`createSessionWorkspacePartUploadUrls()`](docs/reference/Harness.md#harness-createsessionworkspacepartuploadurls) | `POST /v2/harness-runtime/sessions/{session_id}/workspace/transfers/{transfer_id}/part-upload-urls` |
| [`createSessionWorkspaceUpload()`](docs/reference/Harness.md#harness-createsessionworkspaceupload) | `POST /v2/harness-runtime/sessions/{session_id}/workspace/upload` |
| [`listTemplates()`](docs/reference/Harness.md#harness-listtemplates) | `GET /v2/harness-runtime/templates` |
| [`createTemplate()`](docs/reference/Harness.md#harness-createtemplate) | `POST /v2/harness-runtime/templates` |
| [`deleteTemplate()`](docs/reference/Harness.md#harness-deletetemplate) | `DELETE /v2/harness-runtime/templates/{template_id}` |
| [`getTemplate()`](docs/reference/Harness.md#harness-gettemplate) | `GET /v2/harness-runtime/templates/{template_id}` |
| [`updateTemplate()`](docs/reference/Harness.md#harness-updatetemplate) | `PUT /v2/harness-runtime/templates/{template_id}` |
| [`listTemplateBuilds()`](docs/reference/Harness.md#harness-listtemplatebuilds) | `GET /v2/harness-runtime/templates/{template_id}/builds` |
| [`getTemplateBuild()`](docs/reference/Harness.md#harness-gettemplatebuild) | `GET /v2/harness-runtime/templates/{template_id}/builds/{build_id}` |
| [`listTriggers()`](docs/reference/Harness.md#harness-listtriggers) | `GET /v2/harness-runtime/triggers` |
| [`createTrigger()`](docs/reference/Harness.md#harness-createtrigger) | `POST /v2/harness-runtime/triggers` |
| [`getTriggerBySession()`](docs/reference/Harness.md#harness-gettriggerbysession) | `GET /v2/harness-runtime/triggers/by-session/{session_id}` |
| [`listReusableSessions()`](docs/reference/Harness.md#harness-listreusablesessions) | `GET /v2/harness-runtime/triggers/reusable-sessions` |
| [`deleteTrigger()`](docs/reference/Harness.md#harness-deletetrigger) | `DELETE /v2/harness-runtime/triggers/{trigger_id}` |
| [`getTrigger()`](docs/reference/Harness.md#harness-gettrigger) | `GET /v2/harness-runtime/triggers/{trigger_id}` |
| [`updateTrigger()`](docs/reference/Harness.md#harness-updatetrigger) | `PATCH /v2/harness-runtime/triggers/{trigger_id}` |
| [`listTriggerExecutions()`](docs/reference/Harness.md#harness-listtriggerexecutions) | `GET /v2/harness-runtime/triggers/{trigger_id}/executions` |
| [`getTriggerExecution()`](docs/reference/Harness.md#harness-gettriggerexecution) | `GET /v2/harness-runtime/triggers/{trigger_id}/executions/{execution_id}` |
| [`cancelTriggerExecution()`](docs/reference/Harness.md#harness-canceltriggerexecution) | `POST /v2/harness-runtime/triggers/{trigger_id}/executions/{execution_id}/cancel` |
| [`postTriggerRotateSecret()`](docs/reference/Harness.md#harness-posttriggerrotatesecret) | `POST /v2/harness-runtime/triggers/{trigger_id}/rotate-secret` |
| [`postTriggerWebhook()`](docs/reference/Harness.md#harness-posttriggerwebhook) | `POST /v2/harness-runtime/triggers/{trigger_id}/webhook` |
| [`listWebhookProviders()`](docs/reference/Harness.md#harness-listwebhookproviders) | `GET /v2/harness-runtime/webhook-providers` |
| [`listWorkspaces()`](docs/reference/Harness.md#harness-listworkspaces) | `GET /v2/harness-runtime/workspaces` |
| [`createWorkspace()`](docs/reference/Harness.md#harness-createworkspace) | `POST /v2/harness-runtime/workspaces` |
| [`deleteWorkspace()`](docs/reference/Harness.md#harness-deleteworkspace) | `DELETE /v2/harness-runtime/workspaces/{workspace_id}` |
| [`getWorkspace()`](docs/reference/Harness.md#harness-getworkspace) | `GET /v2/harness-runtime/workspaces/{workspace_id}` |

## [imageActions()](src/Generated/Compute/Resources/ImageActions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ImageActions.md#imageactions-list) | `GET /v2/images/{image_id}/actions` |
| [`post()`](docs/reference/ImageActions.md#imageactions-post) | `POST /v2/images/{image_id}/actions` |
| [`get()`](docs/reference/ImageActions.md#imageactions-get) | `GET /v2/images/{image_id}/actions/{action_id}` |

## [images()](src/Generated/Compute/Resources/Images.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Images.md#images-list) | `GET /v2/images` |
| [`createCustom()`](docs/reference/Images.md#images-createcustom) | `POST /v2/images` |
| [`delete()`](docs/reference/Images.md#images-delete) | `DELETE /v2/images/{image_id}` |
| [`get()`](docs/reference/Images.md#images-get) | `GET /v2/images/{image_id}` |
| [`update()`](docs/reference/Images.md#images-update) | `PUT /v2/images/{image_id}` |
| [`postAccountTransferCreate()`](docs/reference/Images.md#images-postaccounttransfercreate) | `POST /v2/images/{image_id}/account_transfer` |
| [`postAccountTransferAccept()`](docs/reference/Images.md#images-postaccounttransferaccept) | `POST /v2/images/{image_id}/account_transfer/accept` |
| [`postAccountTransferCancel()`](docs/reference/Images.md#images-postaccounttransfercancel) | `POST /v2/images/{image_id}/account_transfer/cancel` |
| [`postAccountTransferDecline()`](docs/reference/Images.md#images-postaccounttransferdecline) | `POST /v2/images/{image_id}/account_transfer/decline` |

## [inference()](src/Generated/AI/Resources/Inference.php)

| Method | HTTP endpoint |
| --- | --- |
| [`uploadBatchFile()`](docs/reference/Inference.md#inference-uploadbatchfile) | `PUT /<upload_url>` |
| [`createAsyncInvoke()`](docs/reference/Inference.md#inference-createasyncinvoke) | `POST /v1/async-invoke` |
| [`createSpeech()`](docs/reference/Inference.md#inference-createspeech) | `POST /v1/audio/speech` |
| [`listBatches()`](docs/reference/Inference.md#inference-listbatches) | `GET /v1/batches` |
| [`createBatch()`](docs/reference/Inference.md#inference-createbatch) | `POST /v1/batches` |
| [`createBatchFile()`](docs/reference/Inference.md#inference-createbatchfile) | `POST /v1/batches/files` |
| [`getBatch()`](docs/reference/Inference.md#inference-getbatch) | `GET /v1/batches/{batch_id}` |
| [`cancelBatch()`](docs/reference/Inference.md#inference-cancelbatch) | `POST /v1/batches/{batch_id}/cancel` |
| [`getBatchResults()`](docs/reference/Inference.md#inference-getbatchresults) | `GET /v1/batches/{batch_id}/results` |
| [`createChatCompletion()`](docs/reference/Inference.md#inference-createchatcompletion) | `POST /v1/chat/completions` |
| [`createEmbedding()`](docs/reference/Inference.md#inference-createembedding) | `POST /v1/embeddings` |
| [`createImage()`](docs/reference/Inference.md#inference-createimage) | `POST /v1/images/generations` |
| [`createMessages()`](docs/reference/Inference.md#inference-createmessages) | `POST /v1/messages` |
| [`listModels()`](docs/reference/Inference.md#inference-listmodels) | `GET /v1/models` |
| [`createResponse()`](docs/reference/Inference.md#inference-createresponse) | `POST /v1/responses` |
| [`createSystemone()`](docs/reference/Inference.md#inference-createsystemone) | `POST /v1/systemone` |
| [`createVideo()`](docs/reference/Inference.md#inference-createvideo) | `POST /v1/videos` |
| [`getVideo()`](docs/reference/Inference.md#inference-getvideo) | `GET /v1/videos/{video_id}` |
| [`getVideoContent()`](docs/reference/Inference.md#inference-getvideocontent) | `GET /v1/videos/{video_id}/content` |

## [insights()](src/Generated/Observability/Resources/Insights.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listAlertInstances()`](docs/reference/Insights.md#insights-listalertinstances) | `GET /v2/insights/alert-instances` |
| [`getAlertInstance()`](docs/reference/Insights.md#insights-getalertinstance) | `GET /v2/insights/alert-instances/{id}` |
| [`listAlertRules()`](docs/reference/Insights.md#insights-listalertrules) | `GET /v2/insights/alert-rules` |
| [`createAlertRule()`](docs/reference/Insights.md#insights-createalertrule) | `POST /v2/insights/alert-rules` |
| [`deleteAlertRule()`](docs/reference/Insights.md#insights-deletealertrule) | `DELETE /v2/insights/alert-rules/{id}` |
| [`getAlertRule()`](docs/reference/Insights.md#insights-getalertrule) | `GET /v2/insights/alert-rules/{id}` |
| [`updateAlertRule()`](docs/reference/Insights.md#insights-updatealertrule) | `PUT /v2/insights/alert-rules/{id}` |
| [`listDashboards()`](docs/reference/Insights.md#insights-listdashboards) | `GET /v2/insights/dashboards` |
| [`createDashboard()`](docs/reference/Insights.md#insights-createdashboard) | `POST /v2/insights/dashboards` |
| [`getDashboardSchema()`](docs/reference/Insights.md#insights-getdashboardschema) | `GET /v2/insights/dashboards/schema` |
| [`deleteDashboard()`](docs/reference/Insights.md#insights-deletedashboard) | `DELETE /v2/insights/dashboards/{uuid}` |
| [`getDashboard()`](docs/reference/Insights.md#insights-getdashboard) | `GET /v2/insights/dashboards/{uuid}` |
| [`updateDashboard()`](docs/reference/Insights.md#insights-updatedashboard) | `PUT /v2/insights/dashboards/{uuid}` |
| [`listLogExportDestinations()`](docs/reference/Insights.md#insights-listlogexportdestinations) | `GET /v2/insights/log-export/destinations` |
| [`createLogExportDestination()`](docs/reference/Insights.md#insights-createlogexportdestination) | `POST /v2/insights/log-export/destinations` |
| [`validateLogExportDestinationConfig()`](docs/reference/Insights.md#insights-validatelogexportdestinationconfig) | `POST /v2/insights/log-export/destinations/test` |
| [`deleteLogExportDestination()`](docs/reference/Insights.md#insights-deletelogexportdestination) | `DELETE /v2/insights/log-export/destinations/{uuid}` |
| [`getLogExportDestination()`](docs/reference/Insights.md#insights-getlogexportdestination) | `GET /v2/insights/log-export/destinations/{uuid}` |
| [`updateLogExportDestination()`](docs/reference/Insights.md#insights-updatelogexportdestination) | `PUT /v2/insights/log-export/destinations/{uuid}` |
| [`validateLogExportDestination()`](docs/reference/Insights.md#insights-validatelogexportdestination) | `POST /v2/insights/log-export/destinations/{uuid}/test` |
| [`listLogExportPolicies()`](docs/reference/Insights.md#insights-listlogexportpolicies) | `GET /v2/insights/log-export/policies` |
| [`createLogExportPolicy()`](docs/reference/Insights.md#insights-createlogexportpolicy) | `POST /v2/insights/log-export/policies` |
| [`deleteLogExportPolicy()`](docs/reference/Insights.md#insights-deletelogexportpolicy) | `DELETE /v2/insights/log-export/policies/{uuid}` |
| [`getLogExportPolicy()`](docs/reference/Insights.md#insights-getlogexportpolicy) | `GET /v2/insights/log-export/policies/{uuid}` |
| [`updateLogExportPolicy()`](docs/reference/Insights.md#insights-updatelogexportpolicy) | `PUT /v2/insights/log-export/policies/{uuid}` |
| [`listNotificationChannels()`](docs/reference/Insights.md#insights-listnotificationchannels) | `GET /v2/insights/notification-channels` |
| [`createNotificationChannel()`](docs/reference/Insights.md#insights-createnotificationchannel) | `POST /v2/insights/notification-channels` |
| [`deleteNotificationChannel()`](docs/reference/Insights.md#insights-deletenotificationchannel) | `DELETE /v2/insights/notification-channels/{id}` |
| [`getNotificationChannel()`](docs/reference/Insights.md#insights-getnotificationchannel) | `GET /v2/insights/notification-channels/{id}` |
| [`updateNotificationChannel()`](docs/reference/Insights.md#insights-updatenotificationchannel) | `PUT /v2/insights/notification-channels/{id}` |
| [`postLogsSearch()`](docs/reference/Insights.md#insights-postlogssearch) | `POST /v2/insights/query/{region}/logs/search` |
| [`getPromLabelValues()`](docs/reference/Insights.md#insights-getpromlabelvalues) | `GET /v2/insights/query/{region}/prom/api/v1/label/{name}/values` |
| [`getPromLabels()`](docs/reference/Insights.md#insights-getpromlabels) | `GET /v2/insights/query/{region}/prom/api/v1/labels` |
| [`postPromLabels()`](docs/reference/Insights.md#insights-postpromlabels) | `POST /v2/insights/query/{region}/prom/api/v1/labels` |
| [`getPromQuery()`](docs/reference/Insights.md#insights-getpromquery) | `GET /v2/insights/query/{region}/prom/api/v1/query` |
| [`postPromQuery()`](docs/reference/Insights.md#insights-postpromquery) | `POST /v2/insights/query/{region}/prom/api/v1/query` |
| [`getPromQueryRange()`](docs/reference/Insights.md#insights-getpromqueryrange) | `GET /v2/insights/query/{region}/prom/api/v1/query_range` |
| [`postPromQueryRange()`](docs/reference/Insights.md#insights-postpromqueryrange) | `POST /v2/insights/query/{region}/prom/api/v1/query_range` |
| [`getPromSeries()`](docs/reference/Insights.md#insights-getpromseries) | `GET /v2/insights/query/{region}/prom/api/v1/series` |
| [`postPromSeries()`](docs/reference/Insights.md#insights-postpromseries) | `POST /v2/insights/query/{region}/prom/api/v1/series` |
| [`postSpansSearch()`](docs/reference/Insights.md#insights-postspanssearch) | `POST /v2/insights/query/{region}/spans/search` |
| [`postTracesSearch()`](docs/reference/Insights.md#insights-posttracessearch) | `POST /v2/insights/query/{region}/traces/search` |
| [`getTrace()`](docs/reference/Insights.md#insights-gettrace) | `GET /v2/insights/query/{region}/traces/{trace_id}` |
| [`listResources()`](docs/reference/Insights.md#insights-listresources) | `GET /v2/insights/resources` |
| [`getResource()`](docs/reference/Insights.md#insights-getresource) | `GET /v2/insights/resources/{resource_urn}` |
| [`updateResourceSignals()`](docs/reference/Insights.md#insights-updateresourcesignals) | `PUT /v2/insights/resources/{resource_urn}/signals` |

## [invoices()](src/Generated/Billing/Resources/Invoices.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getPreview()`](docs/reference/Invoices.md#invoices-getpreview) | `GET /v2/billing/my/invoices/preview` |
| [`list()`](docs/reference/Invoices.md#invoices-list) | `GET /v2/customers/my/invoices` |
| [`getByUUID()`](docs/reference/Invoices.md#invoices-getbyuuid) | `GET /v2/customers/my/invoices/{invoice_uuid}` |
| [`getCsvByUUID()`](docs/reference/Invoices.md#invoices-getcsvbyuuid) | `GET /v2/customers/my/invoices/{invoice_uuid}/csv` |
| [`getPdfByUUID()`](docs/reference/Invoices.md#invoices-getpdfbyuuid) | `GET /v2/customers/my/invoices/{invoice_uuid}/pdf` |
| [`getSummaryByUUID()`](docs/reference/Invoices.md#invoices-getsummarybyuuid) | `GET /v2/customers/my/invoices/{invoice_uuid}/summary` |

## [kubernetes()](src/Generated/Applications/Resources/Kubernetes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listClusters()`](docs/reference/Kubernetes.md#kubernetes-listclusters) | `GET /v2/kubernetes/clusters` |
| [`createCluster()`](docs/reference/Kubernetes.md#kubernetes-createcluster) | `POST /v2/kubernetes/clusters` |
| [`deleteCluster()`](docs/reference/Kubernetes.md#kubernetes-deletecluster) | `DELETE /v2/kubernetes/clusters/{cluster_id}` |
| [`getCluster()`](docs/reference/Kubernetes.md#kubernetes-getcluster) | `GET /v2/kubernetes/clusters/{cluster_id}` |
| [`updateCluster()`](docs/reference/Kubernetes.md#kubernetes-updatecluster) | `PUT /v2/kubernetes/clusters/{cluster_id}` |
| [`getClusterLintResults()`](docs/reference/Kubernetes.md#kubernetes-getclusterlintresults) | `GET /v2/kubernetes/clusters/{cluster_id}/clusterlint` |
| [`runClusterLint()`](docs/reference/Kubernetes.md#kubernetes-runclusterlint) | `POST /v2/kubernetes/clusters/{cluster_id}/clusterlint` |
| [`getCredentials()`](docs/reference/Kubernetes.md#kubernetes-getcredentials) | `GET /v2/kubernetes/clusters/{cluster_id}/credentials` |
| [`listAssociatedResources()`](docs/reference/Kubernetes.md#kubernetes-listassociatedresources) | `GET /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources` |
| [`destroyAssociatedResourcesDangerous()`](docs/reference/Kubernetes.md#kubernetes-destroyassociatedresourcesdangerous) | `DELETE /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources/dangerous` |
| [`destroyAssociatedResourcesSelective()`](docs/reference/Kubernetes.md#kubernetes-destroyassociatedresourcesselective) | `DELETE /v2/kubernetes/clusters/{cluster_id}/destroy_with_associated_resources/selective` |
| [`getKubeconfig()`](docs/reference/Kubernetes.md#kubernetes-getkubeconfig) | `GET /v2/kubernetes/clusters/{cluster_id}/kubeconfig` |
| [`listNodePools()`](docs/reference/Kubernetes.md#kubernetes-listnodepools) | `GET /v2/kubernetes/clusters/{cluster_id}/node_pools` |
| [`addNodePool()`](docs/reference/Kubernetes.md#kubernetes-addnodepool) | `POST /v2/kubernetes/clusters/{cluster_id}/node_pools` |
| [`deleteNodePool()`](docs/reference/Kubernetes.md#kubernetes-deletenodepool) | `DELETE /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}` |
| [`getNodePool()`](docs/reference/Kubernetes.md#kubernetes-getnodepool) | `GET /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}` |
| [`updateNodePool()`](docs/reference/Kubernetes.md#kubernetes-updatenodepool) | `PUT /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}` |
| [`deleteNode()`](docs/reference/Kubernetes.md#kubernetes-deletenode) | `DELETE /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}/nodes/{node_id}` |
| [`recycleNodePool()`](docs/reference/Kubernetes.md#kubernetes-recyclenodepool) | `POST /v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}/recycle` |
| [`getStatusMessages()`](docs/reference/Kubernetes.md#kubernetes-getstatusmessages) | `GET /v2/kubernetes/clusters/{cluster_id}/status_messages` |
| [`upgradeCluster()`](docs/reference/Kubernetes.md#kubernetes-upgradecluster) | `POST /v2/kubernetes/clusters/{cluster_id}/upgrade` |
| [`getAvailableUpgrades()`](docs/reference/Kubernetes.md#kubernetes-getavailableupgrades) | `GET /v2/kubernetes/clusters/{cluster_id}/upgrades` |
| [`getClusterUser()`](docs/reference/Kubernetes.md#kubernetes-getclusteruser) | `GET /v2/kubernetes/clusters/{cluster_id}/user` |
| [`listOptions()`](docs/reference/Kubernetes.md#kubernetes-listoptions) | `GET /v2/kubernetes/options` |
| [`removeRegistries()`](docs/reference/Kubernetes.md#kubernetes-removeregistries) | `DELETE /v2/kubernetes/registries` |
| [`addRegistries()`](docs/reference/Kubernetes.md#kubernetes-addregistries) | `POST /v2/kubernetes/registries` |
| [`removeRegistry()`](docs/reference/Kubernetes.md#kubernetes-removeregistry) | `DELETE /v2/kubernetes/registry` |
| [`addRegistry()`](docs/reference/Kubernetes.md#kubernetes-addregistry) | `POST /v2/kubernetes/registry` |

## [loadBalancers()](src/Generated/Networking/Resources/LoadBalancers.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/LoadBalancers.md#loadbalancers-list) | `GET /v2/load_balancers` |
| [`create()`](docs/reference/LoadBalancers.md#loadbalancers-create) | `POST /v2/load_balancers` |
| [`delete()`](docs/reference/LoadBalancers.md#loadbalancers-delete) | `DELETE /v2/load_balancers/{lb_id}` |
| [`get()`](docs/reference/LoadBalancers.md#loadbalancers-get) | `GET /v2/load_balancers/{lb_id}` |
| [`update()`](docs/reference/LoadBalancers.md#loadbalancers-update) | `PUT /v2/load_balancers/{lb_id}` |
| [`deleteCache()`](docs/reference/LoadBalancers.md#loadbalancers-deletecache) | `DELETE /v2/load_balancers/{lb_id}/cache` |
| [`removeDroplets()`](docs/reference/LoadBalancers.md#loadbalancers-removedroplets) | `DELETE /v2/load_balancers/{lb_id}/droplets` |
| [`addDroplets()`](docs/reference/LoadBalancers.md#loadbalancers-adddroplets) | `POST /v2/load_balancers/{lb_id}/droplets` |
| [`removeForwardingRules()`](docs/reference/LoadBalancers.md#loadbalancers-removeforwardingrules) | `DELETE /v2/load_balancers/{lb_id}/forwarding_rules` |
| [`addForwardingRules()`](docs/reference/LoadBalancers.md#loadbalancers-addforwardingrules) | `POST /v2/load_balancers/{lb_id}/forwarding_rules` |

## [mcpServers()](src/Generated/AI/Resources/McpServers.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/McpServers.md#mcpservers-list) | `GET /v2/action-gateway/mcp-servers` |
| [`create()`](docs/reference/McpServers.md#mcpservers-create) | `POST /v2/action-gateway/mcp-servers` |
| [`delete()`](docs/reference/McpServers.md#mcpservers-delete) | `DELETE /v2/action-gateway/mcp-servers/{server_ref}` |
| [`get()`](docs/reference/McpServers.md#mcpservers-get) | `GET /v2/action-gateway/mcp-servers/{server_ref}` |
| [`patch()`](docs/reference/McpServers.md#mcpservers-patch) | `PATCH /v2/action-gateway/mcp-servers/{server_ref}` |
| [`updateOpenapi()`](docs/reference/McpServers.md#mcpservers-updateopenapi) | `PUT /v2/action-gateway/mcp-servers/{server_ref}/openapi` |
| [`runResync()`](docs/reference/McpServers.md#mcpservers-runresync) | `POST /v2/action-gateway/mcp-servers/{server_ref}/resync` |
| [`listTools()`](docs/reference/McpServers.md#mcpservers-listtools) | `GET /v2/action-gateway/mcp-servers/{server_ref}/tools` |
| [`updateTools()`](docs/reference/McpServers.md#mcpservers-updatetools) | `PUT /v2/action-gateway/mcp-servers/{server_ref}/tools` |

## [microvmAccessTokens()](src/Generated/Compute/Resources/MicrovmAccessTokens.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/MicrovmAccessTokens.md#microvmaccesstokens-list) | `GET /v2/microvms/{microvm_id}/access_tokens` |
| [`create()`](docs/reference/MicrovmAccessTokens.md#microvmaccesstokens-create) | `POST /v2/microvms/{microvm_id}/access_tokens` |
| [`delete()`](docs/reference/MicrovmAccessTokens.md#microvmaccesstokens-delete) | `DELETE /v2/microvms/{microvm_id}/access_tokens/{token_id}` |

## [microvmCheckpoints()](src/Generated/Compute/Resources/MicrovmCheckpoints.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/MicrovmCheckpoints.md#microvmcheckpoints-list) | `GET /v2/microvms/checkpoints` |
| [`delete()`](docs/reference/MicrovmCheckpoints.md#microvmcheckpoints-delete) | `DELETE /v2/microvms/checkpoints/{checkpoint_id}` |
| [`get()`](docs/reference/MicrovmCheckpoints.md#microvmcheckpoints-get) | `GET /v2/microvms/checkpoints/{checkpoint_id}` |
| [`create()`](docs/reference/MicrovmCheckpoints.md#microvmcheckpoints-create) | `POST /v2/microvms/{microvm_id}/checkpoints` |

## [microvmImageCategories()](src/Generated/Compute/Resources/MicrovmImageCategories.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/MicrovmImageCategories.md#microvmimagecategories-list) | `GET /v2/microvms/microvm_image_categories` |

## [microvmImages()](src/Generated/Compute/Resources/MicrovmImages.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/MicrovmImages.md#microvmimages-list) | `GET /v2/microvms/microvm_images` |
| [`get()`](docs/reference/MicrovmImages.md#microvmimages-get) | `GET /v2/microvms/microvm_images/{slug}` |

## [microvmURLs()](src/Generated/Compute/Resources/MicrovmURLs.php)

| Method | HTTP endpoint |
| --- | --- |
| [`create()`](docs/reference/MicrovmURLs.md#microvmurls-create) | `POST /v2/microvms/{microvm_id}/urls` |
| [`delete()`](docs/reference/MicrovmURLs.md#microvmurls-delete) | `DELETE /v2/microvms/{microvm_id}/urls/{url_id}` |

## [microvms()](src/Generated/Compute/Resources/Microvms.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Microvms.md#microvms-list) | `GET /v2/microvms` |
| [`create()`](docs/reference/Microvms.md#microvms-create) | `POST /v2/microvms` |
| [`getOptions()`](docs/reference/Microvms.md#microvms-getoptions) | `GET /v2/microvms/options` |
| [`delete()`](docs/reference/Microvms.md#microvms-delete) | `DELETE /v2/microvms/{microvm_id}` |
| [`get()`](docs/reference/Microvms.md#microvms-get) | `GET /v2/microvms/{microvm_id}` |
| [`update()`](docs/reference/Microvms.md#microvms-update) | `PATCH /v2/microvms/{microvm_id}` |
| [`getConsole()`](docs/reference/Microvms.md#microvms-getconsole) | `GET /v2/microvms/{microvm_id}/console` |
| [`runCommand()`](docs/reference/Microvms.md#microvms-runcommand) | `POST /v2/microvms/{microvm_id}/exec` |
| [`getFile()`](docs/reference/Microvms.md#microvms-getfile) | `GET /v2/microvms/{microvm_id}/files` |
| [`uploadFile()`](docs/reference/Microvms.md#microvms-uploadfile) | `PUT /v2/microvms/{microvm_id}/files` |
| [`postPause()`](docs/reference/Microvms.md#microvms-postpause) | `POST /v2/microvms/{microvm_id}/pause` |
| [`getPortForward()`](docs/reference/Microvms.md#microvms-getportforward) | `GET /v2/microvms/{microvm_id}/port_forward` |
| [`postResume()`](docs/reference/Microvms.md#microvms-postresume) | `POST /v2/microvms/{microvm_id}/resume` |

## [monitoring()](src/Generated/Observability/Resources/Monitoring.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listAlertPolicy()`](docs/reference/Monitoring.md#monitoring-listalertpolicy) | `GET /v2/monitoring/alerts` |
| [`createAlertPolicy()`](docs/reference/Monitoring.md#monitoring-createalertpolicy) | `POST /v2/monitoring/alerts` |
| [`deleteAlertPolicy()`](docs/reference/Monitoring.md#monitoring-deletealertpolicy) | `DELETE /v2/monitoring/alerts/{alert_uuid}` |
| [`getAlertPolicy()`](docs/reference/Monitoring.md#monitoring-getalertpolicy) | `GET /v2/monitoring/alerts/{alert_uuid}` |
| [`updateAlertPolicy()`](docs/reference/Monitoring.md#monitoring-updatealertpolicy) | `PUT /v2/monitoring/alerts/{alert_uuid}` |
| [`getAppCPUPercentageMetrics()`](docs/reference/Monitoring.md#monitoring-getappcpupercentagemetrics) | `GET /v2/monitoring/metrics/apps/cpu_percentage` |
| [`getAppMemoryPercentageMetrics()`](docs/reference/Monitoring.md#monitoring-getappmemorypercentagemetrics) | `GET /v2/monitoring/metrics/apps/memory_percentage` |
| [`getAppRestartCountMetricsYml()`](docs/reference/Monitoring.md#monitoring-getapprestartcountmetricsyml) | `GET /v2/monitoring/metrics/apps/restart_count` |
| [`getDatabaseMysqlCpuUsage()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlcpuusage) | `GET /v2/monitoring/metrics/database/mysql/cpu_usage` |
| [`getDatabaseMysqlDiskUsage()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqldiskusage) | `GET /v2/monitoring/metrics/database/mysql/disk_usage` |
| [`getDatabaseMysqlIndexVsSequentialReads()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlindexvssequentialreads) | `GET /v2/monitoring/metrics/database/mysql/index_vs_sequential_reads` |
| [`getDatabaseMysqlLoad()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlload) | `GET /v2/monitoring/metrics/database/mysql/load` |
| [`getDatabaseMysqlMemoryUsage()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlmemoryusage) | `GET /v2/monitoring/metrics/database/mysql/memory_usage` |
| [`getDatabaseMysqlOpRates()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqloprates) | `GET /v2/monitoring/metrics/database/mysql/op_rates` |
| [`getDatabaseMysqlSchemaLatency()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlschemalatency) | `GET /v2/monitoring/metrics/database/mysql/schema_latency` |
| [`getDatabaseMysqlSchemaThroughput()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlschemathroughput) | `GET /v2/monitoring/metrics/database/mysql/schema_throughput` |
| [`getDatabaseMysqlThreadsActive()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlthreadsactive) | `GET /v2/monitoring/metrics/database/mysql/threads_active` |
| [`getDatabaseMysqlThreadsConnected()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlthreadsconnected) | `GET /v2/monitoring/metrics/database/mysql/threads_connected` |
| [`getDatabaseMysqlThreadsCreatedRate()`](docs/reference/Monitoring.md#monitoring-getdatabasemysqlthreadscreatedrate) | `GET /v2/monitoring/metrics/database/mysql/threads_created_rate` |
| [`getDropletBandwidthMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletbandwidthmetrics) | `GET /v2/monitoring/metrics/droplet/bandwidth` |
| [`getDropletCpuMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletcpumetrics) | `GET /v2/monitoring/metrics/droplet/cpu` |
| [`getDropletFilesystemFreeMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletfilesystemfreemetrics) | `GET /v2/monitoring/metrics/droplet/filesystem_free` |
| [`getDropletFilesystemSizeMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletfilesystemsizemetrics) | `GET /v2/monitoring/metrics/droplet/filesystem_size` |
| [`getDropletLoad1Metrics()`](docs/reference/Monitoring.md#monitoring-getdropletload1metrics) | `GET /v2/monitoring/metrics/droplet/load_1` |
| [`getDropletLoad15Metrics()`](docs/reference/Monitoring.md#monitoring-getdropletload15metrics) | `GET /v2/monitoring/metrics/droplet/load_15` |
| [`getDropletLoad5Metrics()`](docs/reference/Monitoring.md#monitoring-getdropletload5metrics) | `GET /v2/monitoring/metrics/droplet/load_5` |
| [`getDropletMemoryAvailableMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletmemoryavailablemetrics) | `GET /v2/monitoring/metrics/droplet/memory_available` |
| [`getDropletMemoryCachedMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletmemorycachedmetrics) | `GET /v2/monitoring/metrics/droplet/memory_cached` |
| [`getDropletMemoryFreeMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletmemoryfreemetrics) | `GET /v2/monitoring/metrics/droplet/memory_free` |
| [`getDropletMemoryTotalMetrics()`](docs/reference/Monitoring.md#monitoring-getdropletmemorytotalmetrics) | `GET /v2/monitoring/metrics/droplet/memory_total` |
| [`getDropletAutoscaleCurrentCpuUtilizationYml()`](docs/reference/Monitoring.md#monitoring-getdropletautoscalecurrentcpuutilizationyml) | `GET /v2/monitoring/metrics/droplet_autoscale/current_cpu_utilization` |
| [`getDropletAutoscaleCurrentInstances()`](docs/reference/Monitoring.md#monitoring-getdropletautoscalecurrentinstances) | `GET /v2/monitoring/metrics/droplet_autoscale/current_instances` |
| [`getDropletAutoscaleCurrentMemoryUtilization()`](docs/reference/Monitoring.md#monitoring-getdropletautoscalecurrentmemoryutilization) | `GET /v2/monitoring/metrics/droplet_autoscale/current_memory_utilization` |
| [`getDropletAutoscaleTargetCpuUtilization()`](docs/reference/Monitoring.md#monitoring-getdropletautoscaletargetcpuutilization) | `GET /v2/monitoring/metrics/droplet_autoscale/target_cpu_utilization` |
| [`getDropletAutoscaleTargetInstances()`](docs/reference/Monitoring.md#monitoring-getdropletautoscaletargetinstances) | `GET /v2/monitoring/metrics/droplet_autoscale/target_instances` |
| [`getDropletAutoscaleTargetMemoryUtilization()`](docs/reference/Monitoring.md#monitoring-getdropletautoscaletargetmemoryutilization) | `GET /v2/monitoring/metrics/droplet_autoscale/target_memory_utilization` |
| [`getLbDropletsConnections()`](docs/reference/Monitoring.md#monitoring-getlbdropletsconnections) | `GET /v2/monitoring/metrics/load_balancer/droplets_connections` |
| [`getLbDropletsDowntime()`](docs/reference/Monitoring.md#monitoring-getlbdropletsdowntime) | `GET /v2/monitoring/metrics/load_balancer/droplets_downtime` |
| [`getLbDropletsHealthChecks()`](docs/reference/Monitoring.md#monitoring-getlbdropletshealthchecks) | `GET /v2/monitoring/metrics/load_balancer/droplets_health_checks` |
| [`getLbDropletsHttpResponseTime50p()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpresponsetime50p) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_50p` |
| [`getLbDropletsHttpResponseTime95p()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpresponsetime95p) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_95p` |
| [`getLbDropletsHttpResponseTime99p()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpresponsetime99p) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_99p` |
| [`getLbDropletsHttpResponseTimeAvg()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpresponsetimeavg) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_response_time_avg` |
| [`getLbDropletsHttpResponses()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpresponses) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_responses` |
| [`getLbDropletsHttpSessionDuration50p()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpsessionduration50p) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_50p` |
| [`getLbDropletsHttpSessionDuration95p()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpsessionduration95p) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_95p` |
| [`getLbDropletsHttpSessionDurationAvg()`](docs/reference/Monitoring.md#monitoring-getlbdropletshttpsessiondurationavg) | `GET /v2/monitoring/metrics/load_balancer/droplets_http_session_duration_avg` |
| [`getLbDropletsQueueSize()`](docs/reference/Monitoring.md#monitoring-getlbdropletsqueuesize) | `GET /v2/monitoring/metrics/load_balancer/droplets_queue_size` |
| [`getLbFrontendConnectionsCurrent()`](docs/reference/Monitoring.md#monitoring-getlbfrontendconnectionscurrent) | `GET /v2/monitoring/metrics/load_balancer/frontend_connections_current` |
| [`getLbFrontendConnectionsLimit()`](docs/reference/Monitoring.md#monitoring-getlbfrontendconnectionslimit) | `GET /v2/monitoring/metrics/load_balancer/frontend_connections_limit` |
| [`getLbFrontendCpuUtilization()`](docs/reference/Monitoring.md#monitoring-getlbfrontendcpuutilization) | `GET /v2/monitoring/metrics/load_balancer/frontend_cpu_utilization` |
| [`getLbFrontendFirewallDroppedBytes()`](docs/reference/Monitoring.md#monitoring-getlbfrontendfirewalldroppedbytes) | `GET /v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_bytes` |
| [`getLbFrontendFirewallDroppedPackets()`](docs/reference/Monitoring.md#monitoring-getlbfrontendfirewalldroppedpackets) | `GET /v2/monitoring/metrics/load_balancer/frontend_firewall_dropped_packets` |
| [`getLbFrontendHttpRequestsPerSecond()`](docs/reference/Monitoring.md#monitoring-getlbfrontendhttprequestspersecond) | `GET /v2/monitoring/metrics/load_balancer/frontend_http_requests_per_second` |
| [`getLbFrontendHttpResponses()`](docs/reference/Monitoring.md#monitoring-getlbfrontendhttpresponses) | `GET /v2/monitoring/metrics/load_balancer/frontend_http_responses` |
| [`getLbFrontendNetworkThroughputHttp()`](docs/reference/Monitoring.md#monitoring-getlbfrontendnetworkthroughputhttp) | `GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_http` |
| [`getLbFrontendNetworkThroughputTcp()`](docs/reference/Monitoring.md#monitoring-getlbfrontendnetworkthroughputtcp) | `GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_tcp` |
| [`getLbFrontendNetworkThroughputUdp()`](docs/reference/Monitoring.md#monitoring-getlbfrontendnetworkthroughputudp) | `GET /v2/monitoring/metrics/load_balancer/frontend_network_throughput_udp` |
| [`getLbFrontendNlbTcpNetworkThroughput()`](docs/reference/Monitoring.md#monitoring-getlbfrontendnlbtcpnetworkthroughput) | `GET /v2/monitoring/metrics/load_balancer/frontend_nlb_tcp_network_throughput` |
| [`getLbFrontendNlbUdpNetworkThroughput()`](docs/reference/Monitoring.md#monitoring-getlbfrontendnlbudpnetworkthroughput) | `GET /v2/monitoring/metrics/load_balancer/frontend_nlb_udp_network_throughput` |
| [`getLbFrontendTlsConnectionsCurrent()`](docs/reference/Monitoring.md#monitoring-getlbfrontendtlsconnectionscurrent) | `GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_current` |
| [`getLbFrontendTlsConnectionsExceedingRateLimit()`](docs/reference/Monitoring.md#monitoring-getlbfrontendtlsconnectionsexceedingratelimit) | `GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_exceeding_rate_limit` |
| [`getLbFrontendTlsConnectionsLimit()`](docs/reference/Monitoring.md#monitoring-getlbfrontendtlsconnectionslimit) | `GET /v2/monitoring/metrics/load_balancer/frontend_tls_connections_limit` |
| [`listSinks()`](docs/reference/Monitoring.md#monitoring-listsinks) | `GET /v2/monitoring/sinks` |
| [`createSink()`](docs/reference/Monitoring.md#monitoring-createsink) | `POST /v2/monitoring/sinks` |
| [`listDestinations()`](docs/reference/Monitoring.md#monitoring-listdestinations) | `GET /v2/monitoring/sinks/destinations` |
| [`createDestination()`](docs/reference/Monitoring.md#monitoring-createdestination) | `POST /v2/monitoring/sinks/destinations` |
| [`deleteDestination()`](docs/reference/Monitoring.md#monitoring-deletedestination) | `DELETE /v2/monitoring/sinks/destinations/{destination_uuid}` |
| [`getDestination()`](docs/reference/Monitoring.md#monitoring-getdestination) | `GET /v2/monitoring/sinks/destinations/{destination_uuid}` |
| [`updateDestination()`](docs/reference/Monitoring.md#monitoring-updatedestination) | `POST /v2/monitoring/sinks/destinations/{destination_uuid}` |
| [`deleteSink()`](docs/reference/Monitoring.md#monitoring-deletesink) | `DELETE /v2/monitoring/sinks/{sink_uuid}` |
| [`getSink()`](docs/reference/Monitoring.md#monitoring-getsink) | `GET /v2/monitoring/sinks/{sink_uuid}` |

## [nfs()](src/Generated/Storage/Resources/Nfs.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Nfs.md#nfs-list) | `GET /v2/nfs` |
| [`create()`](docs/reference/Nfs.md#nfs-create) | `POST /v2/nfs` |
| [`deleteAccessPoint()`](docs/reference/Nfs.md#nfs-deleteaccesspoint) | `DELETE /v2/nfs/access_points/{access_point_id}` |
| [`getAccessPoint()`](docs/reference/Nfs.md#nfs-getaccesspoint) | `GET /v2/nfs/access_points/{access_point_id}` |
| [`listAccessPoints()`](docs/reference/Nfs.md#nfs-listaccesspoints) | `GET /v2/nfs/shares/{share_id}/access_points` |
| [`createAccessPoint()`](docs/reference/Nfs.md#nfs-createaccesspoint) | `POST /v2/nfs/shares/{share_id}/access_points` |
| [`listSnapshot()`](docs/reference/Nfs.md#nfs-listsnapshot) | `GET /v2/nfs/snapshots` |
| [`deleteSnapshot()`](docs/reference/Nfs.md#nfs-deletesnapshot) | `DELETE /v2/nfs/snapshots/{nfs_snapshot_id}` |
| [`getSnapshot()`](docs/reference/Nfs.md#nfs-getsnapshot) | `GET /v2/nfs/snapshots/{nfs_snapshot_id}` |
| [`delete()`](docs/reference/Nfs.md#nfs-delete) | `DELETE /v2/nfs/{nfs_id}` |
| [`get()`](docs/reference/Nfs.md#nfs-get) | `GET /v2/nfs/{nfs_id}` |
| [`createAction()`](docs/reference/Nfs.md#nfs-createaction) | `POST /v2/nfs/{nfs_id}/actions` |

## [oneClicks()](src/Generated/Applications/Resources/OneClicks.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/OneClicks.md#oneclicks-list) | `GET /v2/1-clicks` |
| [`installKubernetes()`](docs/reference/OneClicks.md#oneclicks-installkubernetes) | `POST /v2/1-clicks/kubernetes` |

## [organizations()](src/Generated/Account/Resources/Organizations.php)

| Method | HTTP endpoint |
| --- | --- |
| [`createTeam()`](docs/reference/Organizations.md#organizations-createteam) | `POST /v2/organizations/team` |
| [`listTeams()`](docs/reference/Organizations.md#organizations-listteams) | `GET /v2/organizations/teams` |

## [outputViews()](src/Generated/ActionGateway/Resources/OutputViews.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/OutputViews.md#outputviews-list) | `GET /v2/action-gateway/output-views` |
| [`create()`](docs/reference/OutputViews.md#outputviews-create) | `POST /v2/action-gateway/output-views` |
| [`validate()`](docs/reference/OutputViews.md#outputviews-validate) | `POST /v2/action-gateway/output-views/preview` |
| [`delete()`](docs/reference/OutputViews.md#outputviews-delete) | `DELETE /v2/action-gateway/output-views/{view_id}` |
| [`get()`](docs/reference/OutputViews.md#outputviews-get) | `GET /v2/action-gateway/output-views/{view_id}` |

## [partnerAttachments()](src/Generated/Networking/Resources/PartnerAttachments.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/PartnerAttachments.md#partnerattachments-list) | `GET /v2/partner_network_connect/attachments` |
| [`create()`](docs/reference/PartnerAttachments.md#partnerattachments-create) | `POST /v2/partner_network_connect/attachments` |
| [`delete()`](docs/reference/PartnerAttachments.md#partnerattachments-delete) | `DELETE /v2/partner_network_connect/attachments/{pa_id}` |
| [`get()`](docs/reference/PartnerAttachments.md#partnerattachments-get) | `GET /v2/partner_network_connect/attachments/{pa_id}` |
| [`patch()`](docs/reference/PartnerAttachments.md#partnerattachments-patch) | `PATCH /v2/partner_network_connect/attachments/{pa_id}` |
| [`getBgpAuthKey()`](docs/reference/PartnerAttachments.md#partnerattachments-getbgpauthkey) | `GET /v2/partner_network_connect/attachments/{pa_id}/bgp_auth_key` |
| [`listRemoteRoutes()`](docs/reference/PartnerAttachments.md#partnerattachments-listremoteroutes) | `GET /v2/partner_network_connect/attachments/{pa_id}/remote_routes` |
| [`getServiceKey()`](docs/reference/PartnerAttachments.md#partnerattachments-getservicekey) | `GET /v2/partner_network_connect/attachments/{pa_id}/service_key` |
| [`createServiceKey()`](docs/reference/PartnerAttachments.md#partnerattachments-createservicekey) | `POST /v2/partner_network_connect/attachments/{pa_id}/service_key` |

## [paymentMethods()](src/Generated/Billing/Resources/PaymentMethods.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/PaymentMethods.md#paymentmethods-list) | `GET /v2/billing/my/payment_methods` |

## [projects()](src/Generated/Account/Resources/Projects.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Projects.md#projects-list) | `GET /v2/projects` |
| [`create()`](docs/reference/Projects.md#projects-create) | `POST /v2/projects` |
| [`getDefault()`](docs/reference/Projects.md#projects-getdefault) | `GET /v2/projects/default` |
| [`patchDefault()`](docs/reference/Projects.md#projects-patchdefault) | `PATCH /v2/projects/default` |
| [`updateDefault()`](docs/reference/Projects.md#projects-updatedefault) | `PUT /v2/projects/default` |
| [`listResourcesDefault()`](docs/reference/Projects.md#projects-listresourcesdefault) | `GET /v2/projects/default/resources` |
| [`assignResourcesDefault()`](docs/reference/Projects.md#projects-assignresourcesdefault) | `POST /v2/projects/default/resources` |
| [`delete()`](docs/reference/Projects.md#projects-delete) | `DELETE /v2/projects/{project_id}` |
| [`get()`](docs/reference/Projects.md#projects-get) | `GET /v2/projects/{project_id}` |
| [`patch()`](docs/reference/Projects.md#projects-patch) | `PATCH /v2/projects/{project_id}` |
| [`update()`](docs/reference/Projects.md#projects-update) | `PUT /v2/projects/{project_id}` |
| [`listResources()`](docs/reference/Projects.md#projects-listresources) | `GET /v2/projects/{project_id}/resources` |
| [`assignResources()`](docs/reference/Projects.md#projects-assignresources) | `POST /v2/projects/{project_id}/resources` |

## [providerCredentials()](src/Generated/ActionGateway/Resources/ProviderCredentials.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ProviderCredentials.md#providercredentials-list) | `GET /v2/action-gateway/provider-credentials` |
| [`create()`](docs/reference/ProviderCredentials.md#providercredentials-create) | `POST /v2/action-gateway/provider-credentials` |
| [`delete()`](docs/reference/ProviderCredentials.md#providercredentials-delete) | `DELETE /v2/action-gateway/provider-credentials/{id}` |
| [`get()`](docs/reference/ProviderCredentials.md#providercredentials-get) | `GET /v2/action-gateway/provider-credentials/{id}` |
| [`update()`](docs/reference/ProviderCredentials.md#providercredentials-update) | `PATCH /v2/action-gateway/provider-credentials/{id}` |

## [regions()](src/Generated/Compute/Resources/Regions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Regions.md#regions-list) | `GET /v2/regions` |

## [registries()](src/Generated/Applications/Resources/Registries.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Registries.md#registries-list) | `GET /v2/registries` |
| [`create()`](docs/reference/Registries.md#registries-create) | `POST /v2/registries` |
| [`getOptions()`](docs/reference/Registries.md#registries-getoptions) | `GET /v2/registries/options` |
| [`getSubscription()`](docs/reference/Registries.md#registries-getsubscription) | `GET /v2/registries/subscription` |
| [`updateSubscription()`](docs/reference/Registries.md#registries-updatesubscription) | `POST /v2/registries/subscription` |
| [`validateName()`](docs/reference/Registries.md#registries-validatename) | `POST /v2/registries/validate-name` |
| [`delete()`](docs/reference/Registries.md#registries-delete) | `DELETE /v2/registries/{registry_name}` |
| [`get()`](docs/reference/Registries.md#registries-get) | `GET /v2/registries/{registry_name}` |
| [`getDockerCredentials()`](docs/reference/Registries.md#registries-getdockercredentials) | `GET /v2/registries/{registry_name}/docker-credentials` |
| [`getGarbageCollection()`](docs/reference/Registries.md#registries-getgarbagecollection) | `GET /v2/registries/{registry_name}/garbage-collection` |
| [`runGarbageCollection()`](docs/reference/Registries.md#registries-rungarbagecollection) | `POST /v2/registries/{registry_name}/garbage-collection` |
| [`updateGarbageCollection()`](docs/reference/Registries.md#registries-updategarbagecollection) | `PUT /v2/registries/{registry_name}/garbage-collection/{garbage_collection_uuid}` |
| [`listGarbageCollections()`](docs/reference/Registries.md#registries-listgarbagecollections) | `GET /v2/registries/{registry_name}/garbage-collections` |
| [`deleteRepository()`](docs/reference/Registries.md#registries-deleterepository) | `DELETE /v2/registries/{registry_name}/repositories/{repository_name}` |
| [`listRepositoryManifests()`](docs/reference/Registries.md#registries-listrepositorymanifests) | `GET /v2/registries/{registry_name}/repositories/{repository_name}/digests` |
| [`deleteRepositoryManifest()`](docs/reference/Registries.md#registries-deleterepositorymanifest) | `DELETE /v2/registries/{registry_name}/repositories/{repository_name}/digests/{manifest_digest}` |
| [`listRepositoryTags()`](docs/reference/Registries.md#registries-listrepositorytags) | `GET /v2/registries/{registry_name}/repositories/{repository_name}/tags` |
| [`deleteRepositoryTag()`](docs/reference/Registries.md#registries-deleterepositorytag) | `DELETE /v2/registries/{registry_name}/repositories/{repository_name}/tags/{repository_tag}` |
| [`listRepositoriesV2()`](docs/reference/Registries.md#registries-listrepositoriesv2) | `GET /v2/registries/{registry_name}/repositoriesV2` |

## [registry()](src/Generated/Applications/Resources/Registry.php)

| Method | HTTP endpoint |
| --- | --- |
| [`delete()`](docs/reference/Registry.md#registry-delete) | `DELETE /v2/registry` |
| [`get()`](docs/reference/Registry.md#registry-get) | `GET /v2/registry` |
| [`create()`](docs/reference/Registry.md#registry-create) | `POST /v2/registry` |
| [`getDockerCredentials()`](docs/reference/Registry.md#registry-getdockercredentials) | `GET /v2/registry/docker-credentials` |
| [`getOptions()`](docs/reference/Registry.md#registry-getoptions) | `GET /v2/registry/options` |
| [`getSubscription()`](docs/reference/Registry.md#registry-getsubscription) | `GET /v2/registry/subscription` |
| [`updateSubscription()`](docs/reference/Registry.md#registry-updatesubscription) | `POST /v2/registry/subscription` |
| [`validateName()`](docs/reference/Registry.md#registry-validatename) | `POST /v2/registry/validate-name` |
| [`getGarbageCollection()`](docs/reference/Registry.md#registry-getgarbagecollection) | `GET /v2/registry/{registry_name}/garbage-collection` |
| [`runGarbageCollection()`](docs/reference/Registry.md#registry-rungarbagecollection) | `POST /v2/registry/{registry_name}/garbage-collection` |
| [`updateGarbageCollection()`](docs/reference/Registry.md#registry-updategarbagecollection) | `PUT /v2/registry/{registry_name}/garbage-collection/{garbage_collection_uuid}` |
| [`listGarbageCollections()`](docs/reference/Registry.md#registry-listgarbagecollections) | `GET /v2/registry/{registry_name}/garbage-collections` |
| [`listRepositories()`](docs/reference/Registry.md#registry-listrepositories) | `GET /v2/registry/{registry_name}/repositories` |
| [`listRepositoryManifests()`](docs/reference/Registry.md#registry-listrepositorymanifests) | `GET /v2/registry/{registry_name}/repositories/{repository_name}/digests` |
| [`deleteRepositoryManifest()`](docs/reference/Registry.md#registry-deleterepositorymanifest) | `DELETE /v2/registry/{registry_name}/repositories/{repository_name}/digests/{manifest_digest}` |
| [`listRepositoryTags()`](docs/reference/Registry.md#registry-listrepositorytags) | `GET /v2/registry/{registry_name}/repositories/{repository_name}/tags` |
| [`deleteRepositoryTag()`](docs/reference/Registry.md#registry-deleterepositorytag) | `DELETE /v2/registry/{registry_name}/repositories/{repository_name}/tags/{repository_tag}` |
| [`listRepositoriesV2()`](docs/reference/Registry.md#registry-listrepositoriesv2) | `GET /v2/registry/{registry_name}/repositoriesV2` |

## [reservedIPs()](src/Generated/Networking/Resources/ReservedIPs.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ReservedIPs.md#reservedips-list) | `GET /v2/reserved_ips` |
| [`create()`](docs/reference/ReservedIPs.md#reservedips-create) | `POST /v2/reserved_ips` |
| [`delete()`](docs/reference/ReservedIPs.md#reservedips-delete) | `DELETE /v2/reserved_ips/{reserved_ip}` |
| [`get()`](docs/reference/ReservedIPs.md#reservedips-get) | `GET /v2/reserved_ips/{reserved_ip}` |

## [reservedIPsActions()](src/Generated/Networking/Resources/ReservedIPsActions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ReservedIPsActions.md#reservedipsactions-list) | `GET /v2/reserved_ips/{reserved_ip}/actions` |
| [`post()`](docs/reference/ReservedIPsActions.md#reservedipsactions-post) | `POST /v2/reserved_ips/{reserved_ip}/actions` |
| [`get()`](docs/reference/ReservedIPsActions.md#reservedipsactions-get) | `GET /v2/reserved_ips/{reserved_ip}/actions/{action_id}` |

## [reservedIPv6()](src/Generated/Networking/Resources/ReservedIPv6.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/ReservedIPv6.md#reservedipv6-list) | `GET /v2/reserved_ipv6` |
| [`create()`](docs/reference/ReservedIPv6.md#reservedipv6-create) | `POST /v2/reserved_ipv6` |
| [`delete()`](docs/reference/ReservedIPv6.md#reservedipv6-delete) | `DELETE /v2/reserved_ipv6/{reserved_ipv6}` |
| [`get()`](docs/reference/ReservedIPv6.md#reservedipv6-get) | `GET /v2/reserved_ipv6/{reserved_ipv6}` |

## [reservedIPv6Actions()](src/Generated/Networking/Resources/ReservedIPv6Actions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`post()`](docs/reference/ReservedIPv6Actions.md#reservedipv6actions-post) | `POST /v2/reserved_ipv6/{reserved_ipv6}/actions` |

## [sandboxes()](src/Generated/AI/Resources/Sandboxes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Sandboxes.md#sandboxes-list) | `GET /v2/sandboxes` |
| [`create()`](docs/reference/Sandboxes.md#sandboxes-create) | `POST /v2/sandboxes` |
| [`listSnapshots()`](docs/reference/Sandboxes.md#sandboxes-listsnapshots) | `GET /v2/sandboxes/snapshots` |
| [`deleteSnapshot()`](docs/reference/Sandboxes.md#sandboxes-deletesnapshot) | `DELETE /v2/sandboxes/snapshots/{snapshot_id}` |
| [`getSnapshot()`](docs/reference/Sandboxes.md#sandboxes-getsnapshot) | `GET /v2/sandboxes/snapshots/{snapshot_id}` |
| [`listTemplates()`](docs/reference/Sandboxes.md#sandboxes-listtemplates) | `GET /v2/sandboxes/templates` |
| [`createTemplate()`](docs/reference/Sandboxes.md#sandboxes-createtemplate) | `POST /v2/sandboxes/templates` |
| [`deleteTemplate()`](docs/reference/Sandboxes.md#sandboxes-deletetemplate) | `DELETE /v2/sandboxes/templates/{template_id}` |
| [`getTemplate()`](docs/reference/Sandboxes.md#sandboxes-gettemplate) | `GET /v2/sandboxes/templates/{template_id}` |
| [`updateTemplate()`](docs/reference/Sandboxes.md#sandboxes-updatetemplate) | `PUT /v2/sandboxes/templates/{template_id}` |
| [`listTemplateBuilds()`](docs/reference/Sandboxes.md#sandboxes-listtemplatebuilds) | `GET /v2/sandboxes/templates/{template_id}/builds` |
| [`getTemplateBuild()`](docs/reference/Sandboxes.md#sandboxes-gettemplatebuild) | `GET /v2/sandboxes/templates/{template_id}/builds/{build_id}` |
| [`listWorkspaces()`](docs/reference/Sandboxes.md#sandboxes-listworkspaces) | `GET /v2/sandboxes/workspaces` |
| [`createWorkspace()`](docs/reference/Sandboxes.md#sandboxes-createworkspace) | `POST /v2/sandboxes/workspaces` |
| [`deleteWorkspace()`](docs/reference/Sandboxes.md#sandboxes-deleteworkspace) | `DELETE /v2/sandboxes/workspaces/{workspace_id}` |
| [`getWorkspace()`](docs/reference/Sandboxes.md#sandboxes-getworkspace) | `GET /v2/sandboxes/workspaces/{workspace_id}` |
| [`delete()`](docs/reference/Sandboxes.md#sandboxes-delete) | `DELETE /v2/sandboxes/{sandbox_id}` |
| [`get()`](docs/reference/Sandboxes.md#sandboxes-get) | `GET /v2/sandboxes/{sandbox_id}` |
| [`update()`](docs/reference/Sandboxes.md#sandboxes-update) | `PATCH /v2/sandboxes/{sandbox_id}` |
| [`postAgentApprovals()`](docs/reference/Sandboxes.md#sandboxes-postagentapprovals) | `POST /v2/sandboxes/{sandbox_id}/agent/approvals/{request_id}` |
| [`postAgentCancel()`](docs/reference/Sandboxes.md#sandboxes-postagentcancel) | `POST /v2/sandboxes/{sandbox_id}/agent/cancel` |
| [`getAgentEvents()`](docs/reference/Sandboxes.md#sandboxes-getagentevents) | `GET /v2/sandboxes/{sandbox_id}/agent/events` |
| [`postAgentRuns()`](docs/reference/Sandboxes.md#sandboxes-postagentruns) | `POST /v2/sandboxes/{sandbox_id}/agent/runs` |
| [`listCommands()`](docs/reference/Sandboxes.md#sandboxes-listcommands) | `GET /v2/sandboxes/{sandbox_id}/commands` |
| [`createCommand()`](docs/reference/Sandboxes.md#sandboxes-createcommand) | `POST /v2/sandboxes/{sandbox_id}/commands` |
| [`postCommandsSignal()`](docs/reference/Sandboxes.md#sandboxes-postcommandssignal) | `POST /v2/sandboxes/{sandbox_id}/commands/{pid}/signal` |
| [`postCommandsStdin()`](docs/reference/Sandboxes.md#sandboxes-postcommandsstdin) | `POST /v2/sandboxes/{sandbox_id}/commands/{pid}/stdin` |
| [`getCommandsStream()`](docs/reference/Sandboxes.md#sandboxes-getcommandsstream) | `GET /v2/sandboxes/{sandbox_id}/commands/{pid}/stream` |
| [`listExecs()`](docs/reference/Sandboxes.md#sandboxes-listexecs) | `GET /v2/sandboxes/{sandbox_id}/exec` |
| [`createExec()`](docs/reference/Sandboxes.md#sandboxes-createexec) | `POST /v2/sandboxes/{sandbox_id}/exec` |
| [`postExecKill()`](docs/reference/Sandboxes.md#sandboxes-postexeckill) | `POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/kill` |
| [`postExecResize()`](docs/reference/Sandboxes.md#sandboxes-postexecresize) | `POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/resize` |
| [`postExecStdin()`](docs/reference/Sandboxes.md#sandboxes-postexecstdin) | `POST /v2/sandboxes/{sandbox_id}/exec/{exec_id}/stdin` |
| [`getExecStream()`](docs/reference/Sandboxes.md#sandboxes-getexecstream) | `GET /v2/sandboxes/{sandbox_id}/exec/{exec_id}/stream` |
| [`postFilesDownload()`](docs/reference/Sandboxes.md#sandboxes-postfilesdownload) | `POST /v2/sandboxes/{sandbox_id}/files/download` |
| [`getFilesDownload()`](docs/reference/Sandboxes.md#sandboxes-getfilesdownload) | `GET /v2/sandboxes/{sandbox_id}/files/download/{transfer_id}` |
| [`postFilesDownloadCancel()`](docs/reference/Sandboxes.md#sandboxes-postfilesdownloadcancel) | `POST /v2/sandboxes/{sandbox_id}/files/download/{transfer_id}/cancel` |
| [`getFilesExists()`](docs/reference/Sandboxes.md#sandboxes-getfilesexists) | `GET /v2/sandboxes/{sandbox_id}/files/exists` |
| [`getFileInfo()`](docs/reference/Sandboxes.md#sandboxes-getfileinfo) | `GET /v2/sandboxes/{sandbox_id}/files/info` |
| [`listFiles()`](docs/reference/Sandboxes.md#sandboxes-listfiles) | `GET /v2/sandboxes/{sandbox_id}/files/list` |
| [`postFilesMakeDirectory()`](docs/reference/Sandboxes.md#sandboxes-postfilesmakedirectory) | `POST /v2/sandboxes/{sandbox_id}/files/make-directory` |
| [`postFilesMove()`](docs/reference/Sandboxes.md#sandboxes-postfilesmove) | `POST /v2/sandboxes/{sandbox_id}/files/move` |
| [`postFilesRemove()`](docs/reference/Sandboxes.md#sandboxes-postfilesremove) | `POST /v2/sandboxes/{sandbox_id}/files/remove` |
| [`postFilesUpload()`](docs/reference/Sandboxes.md#sandboxes-postfilesupload) | `POST /v2/sandboxes/{sandbox_id}/files/upload` |
| [`getFilesUpload()`](docs/reference/Sandboxes.md#sandboxes-getfilesupload) | `GET /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}` |
| [`postFilesUploadCancel()`](docs/reference/Sandboxes.md#sandboxes-postfilesuploadcancel) | `POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/cancel` |
| [`postFilesUploadCommit()`](docs/reference/Sandboxes.md#sandboxes-postfilesuploadcommit) | `POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/commit` |
| [`postFilesUploadPartUploadUrls()`](docs/reference/Sandboxes.md#sandboxes-postfilesuploadpartuploadurls) | `POST /v2/sandboxes/{sandbox_id}/files/upload/{transfer_id}/part-upload-urls` |
| [`getFilesWatch()`](docs/reference/Sandboxes.md#sandboxes-getfileswatch) | `GET /v2/sandboxes/{sandbox_id}/files/watch` |
| [`postFork()`](docs/reference/Sandboxes.md#sandboxes-postfork) | `POST /v2/sandboxes/{sandbox_id}/fork` |
| [`getIngress()`](docs/reference/Sandboxes.md#sandboxes-getingress) | `GET /v2/sandboxes/{sandbox_id}/ingress` |
| [`postPause()`](docs/reference/Sandboxes.md#sandboxes-postpause) | `POST /v2/sandboxes/{sandbox_id}/pause` |
| [`postResume()`](docs/reference/Sandboxes.md#sandboxes-postresume) | `POST /v2/sandboxes/{sandbox_id}/resume` |
| [`postRollback()`](docs/reference/Sandboxes.md#sandboxes-postrollback) | `POST /v2/sandboxes/{sandbox_id}/rollback` |
| [`createSnapshot()`](docs/reference/Sandboxes.md#sandboxes-createsnapshot) | `POST /v2/sandboxes/{sandbox_id}/snapshots` |

## [security()](src/Generated/Account/Resources/Security.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listScans()`](docs/reference/Security.md#security-listscans) | `GET /v2/security/scans` |
| [`createScan()`](docs/reference/Security.md#security-createscan) | `POST /v2/security/scans` |
| [`getLatestScan()`](docs/reference/Security.md#security-getlatestscan) | `GET /v2/security/scans/latest` |
| [`createScanRule()`](docs/reference/Security.md#security-createscanrule) | `POST /v2/security/scans/rules` |
| [`getScan()`](docs/reference/Security.md#security-getscan) | `GET /v2/security/scans/{scan_id}` |
| [`listScanFindingAffectedResources()`](docs/reference/Security.md#security-listscanfindingaffectedresources) | `GET /v2/security/scans/{scan_id}/findings/{finding_uuid}/affected_resources` |
| [`listSecrets()`](docs/reference/Security.md#security-listsecrets) | `GET /v2/security/secrets` |
| [`createSecret()`](docs/reference/Security.md#security-createsecret) | `POST /v2/security/secrets` |
| [`deleteSecret()`](docs/reference/Security.md#security-deletesecret) | `DELETE /v2/security/secrets/{secret}` |
| [`getSecret()`](docs/reference/Security.md#security-getsecret) | `GET /v2/security/secrets/{secret}` |
| [`updateSecret()`](docs/reference/Security.md#security-updatesecret) | `PUT /v2/security/secrets/{secret}` |
| [`postRestoreSecret()`](docs/reference/Security.md#security-postrestoresecret) | `POST /v2/security/secrets/{secret}/restore` |
| [`listSecretVersions()`](docs/reference/Security.md#security-listsecretversions) | `GET /v2/security/secrets/{secret}/versions` |
| [`listSettings()`](docs/reference/Security.md#security-listsettings) | `GET /v2/security/settings` |
| [`updateSettingsPlan()`](docs/reference/Security.md#security-updatesettingsplan) | `PUT /v2/security/settings/plan` |
| [`createSuppression()`](docs/reference/Security.md#security-createsuppression) | `POST /v2/security/settings/suppressions` |
| [`deleteSuppression()`](docs/reference/Security.md#security-deletesuppression) | `DELETE /v2/security/settings/suppressions/{suppression_uuid}` |

## [sessions()](src/Generated/AI/Resources/Sessions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Sessions.md#sessions-list) | `GET /v2/action-gateway/sessions` |
| [`create()`](docs/reference/Sessions.md#sessions-create) | `POST /v2/action-gateway/sessions` |
| [`listSearch()`](docs/reference/Sessions.md#sessions-listsearch) | `GET /v2/action-gateway/sessions/search` |
| [`delete()`](docs/reference/Sessions.md#sessions-delete) | `DELETE /v2/action-gateway/sessions/{session_urn}` |

## [signals()](src/Generated/AI/Resources/Signals.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listConsents()`](docs/reference/Signals.md#signals-listconsents) | `GET /v1/consent` |
| [`updateTeamConsent()`](docs/reference/Signals.md#signals-updateteamconsent) | `PUT /v1/consent` |
| [`getConsent()`](docs/reference/Signals.md#signals-getconsent) | `GET /v1/consent/{environment_id}` |
| [`updateConsent()`](docs/reference/Signals.md#signals-updateconsent) | `PUT /v1/consent/{environment_id}` |
| [`listAgentSessions()`](docs/reference/Signals.md#signals-listagentsessions) | `GET /v1/signals/agents/{environment_id}/sessions` |
| [`listDeletions()`](docs/reference/Signals.md#signals-listdeletions) | `GET /v1/signals/deletions` |
| [`createDeletion()`](docs/reference/Signals.md#signals-createdeletion) | `POST /v1/signals/deletions` |
| [`getDeletion()`](docs/reference/Signals.md#signals-getdeletion) | `GET /v1/signals/deletions/{deletion_id}` |
| [`listExports()`](docs/reference/Signals.md#signals-listexports) | `GET /v1/signals/exports` |
| [`createExport()`](docs/reference/Signals.md#signals-createexport) | `POST /v1/signals/exports` |
| [`getExportOptions()`](docs/reference/Signals.md#signals-getexportoptions) | `GET /v1/signals/exports/options` |
| [`getExport()`](docs/reference/Signals.md#signals-getexport) | `GET /v1/signals/exports/{export_id}` |
| [`getExportDownload()`](docs/reference/Signals.md#signals-getexportdownload) | `GET /v1/signals/exports/{export_id}/download` |
| [`listSessionDialogues()`](docs/reference/Signals.md#signals-listsessiondialogues) | `GET /v1/signals/sessions/{session_id}/dialogues` |

## [sizes()](src/Generated/Compute/Resources/Sizes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Sizes.md#sizes-list) | `GET /v2/sizes` |

## [snapshots()](src/Generated/Storage/Resources/Snapshots.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Snapshots.md#snapshots-list) | `GET /v2/snapshots` |
| [`delete()`](docs/reference/Snapshots.md#snapshots-delete) | `DELETE /v2/snapshots/{snapshot_id}` |
| [`get()`](docs/reference/Snapshots.md#snapshots-get) | `GET /v2/snapshots/{snapshot_id}` |
| [`deleteRegion()`](docs/reference/Snapshots.md#snapshots-deleteregion) | `DELETE /v2/snapshots/{snapshot_id}/regions/{region}` |

## [spacesKey()](src/Generated/Storage/Resources/SpacesKey.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/SpacesKey.md#spaceskey-list) | `GET /v2/spaces/keys` |
| [`create()`](docs/reference/SpacesKey.md#spaceskey-create) | `POST /v2/spaces/keys` |
| [`delete()`](docs/reference/SpacesKey.md#spaceskey-delete) | `DELETE /v2/spaces/keys/{access_key}` |
| [`get()`](docs/reference/SpacesKey.md#spaceskey-get) | `GET /v2/spaces/keys/{access_key}` |
| [`patch()`](docs/reference/SpacesKey.md#spaceskey-patch) | `PATCH /v2/spaces/keys/{access_key}` |
| [`update()`](docs/reference/SpacesKey.md#spaceskey-update) | `PUT /v2/spaces/keys/{access_key}` |

## [spendAlerts()](src/Generated/Billing/Resources/SpendAlerts.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/SpendAlerts.md#spendalerts-list) | `GET /v2/billing/my/spend_alerts` |
| [`create()`](docs/reference/SpendAlerts.md#spendalerts-create) | `POST /v2/billing/my/spend_alerts` |
| [`delete()`](docs/reference/SpendAlerts.md#spendalerts-delete) | `DELETE /v2/billing/my/spend_alerts/{spend_alert_id}` |
| [`get()`](docs/reference/SpendAlerts.md#spendalerts-get) | `GET /v2/billing/my/spend_alerts/{spend_alert_id}` |
| [`update()`](docs/reference/SpendAlerts.md#spendalerts-update) | `PUT /v2/billing/my/spend_alerts/{spend_alert_id}` |

## [sshKeys()](src/Generated/Account/Resources/SshKeys.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/SshKeys.md#sshkeys-list) | `GET /v2/account/keys` |
| [`create()`](docs/reference/SshKeys.md#sshkeys-create) | `POST /v2/account/keys` |
| [`delete()`](docs/reference/SshKeys.md#sshkeys-delete) | `DELETE /v2/account/keys/{ssh_key_identifier}` |
| [`get()`](docs/reference/SshKeys.md#sshkeys-get) | `GET /v2/account/keys/{ssh_key_identifier}` |
| [`update()`](docs/reference/SshKeys.md#sshkeys-update) | `PUT /v2/account/keys/{ssh_key_identifier}` |

## [tags()](src/Generated/Account/Resources/Tags.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Tags.md#tags-list) | `GET /v2/tags` |
| [`create()`](docs/reference/Tags.md#tags-create) | `POST /v2/tags` |
| [`delete()`](docs/reference/Tags.md#tags-delete) | `DELETE /v2/tags/{tag_id}` |
| [`get()`](docs/reference/Tags.md#tags-get) | `GET /v2/tags/{tag_id}` |
| [`unassignResources()`](docs/reference/Tags.md#tags-unassignresources) | `DELETE /v2/tags/{tag_id}/resources` |
| [`assignResources()`](docs/reference/Tags.md#tags-assignresources) | `POST /v2/tags/{tag_id}/resources` |

## [toolbelts()](src/Generated/ActionGateway/Resources/Toolbelts.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Toolbelts.md#toolbelts-list) | `GET /v2/action-gateway/toolbelts` |
| [`create()`](docs/reference/Toolbelts.md#toolbelts-create) | `POST /v2/action-gateway/toolbelts` |
| [`listSearch()`](docs/reference/Toolbelts.md#toolbelts-listsearch) | `GET /v2/action-gateway/toolbelts/search` |
| [`delete()`](docs/reference/Toolbelts.md#toolbelts-delete) | `DELETE /v2/action-gateway/toolbelts/{name}` |
| [`get()`](docs/reference/Toolbelts.md#toolbelts-get) | `GET /v2/action-gateway/toolbelts/{name}` |
| [`listProviders()`](docs/reference/Toolbelts.md#toolbelts-listproviders) | `GET /v2/action-gateway/toolbelts/{name}/providers` |
| [`listProviderTools()`](docs/reference/Toolbelts.md#toolbelts-listprovidertools) | `GET /v2/action-gateway/toolbelts/{name}/providers/{provider}/tools` |
| [`addTools()`](docs/reference/Toolbelts.md#toolbelts-addtools) | `POST /v2/action-gateway/toolbelts/{name}/tools/add` |
| [`deleteTools()`](docs/reference/Toolbelts.md#toolbelts-deletetools) | `POST /v2/action-gateway/toolbelts/{name}/tools/remove` |

## [tools()](src/Generated/ActionGateway/Resources/Tools.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Tools.md#tools-list) | `GET /v2/action-gateway/tools` |
| [`listHealth()`](docs/reference/Tools.md#tools-listhealth) | `GET /v2/action-gateway/tools/health` |
| [`listHealthProviders()`](docs/reference/Tools.md#tools-listhealthproviders) | `GET /v2/action-gateway/tools/health/providers` |
| [`getHealth()`](docs/reference/Tools.md#tools-gethealth) | `GET /v2/action-gateway/tools/health/tools/{tool_slug}` |
| [`listProviders()`](docs/reference/Tools.md#tools-listproviders) | `GET /v2/action-gateway/tools/providers` |
| [`listSearchProviders()`](docs/reference/Tools.md#tools-listsearchproviders) | `GET /v2/action-gateway/tools/providers/search` |
| [`listSearch()`](docs/reference/Tools.md#tools-listsearch) | `GET /v2/action-gateway/tools/search` |
| [`listToolkits()`](docs/reference/Tools.md#tools-listtoolkits) | `GET /v2/action-gateway/tools/toolkits` |
| [`listVersions()`](docs/reference/Tools.md#tools-listversions) | `GET /v2/action-gateway/tools/{tool_slug}/versions` |

## [uptime()](src/Generated/Observability/Resources/Uptime.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listChecks()`](docs/reference/Uptime.md#uptime-listchecks) | `GET /v2/uptime/checks` |
| [`createCheck()`](docs/reference/Uptime.md#uptime-createcheck) | `POST /v2/uptime/checks` |
| [`deleteCheck()`](docs/reference/Uptime.md#uptime-deletecheck) | `DELETE /v2/uptime/checks/{check_id}` |
| [`getCheck()`](docs/reference/Uptime.md#uptime-getcheck) | `GET /v2/uptime/checks/{check_id}` |
| [`updateCheck()`](docs/reference/Uptime.md#uptime-updatecheck) | `PUT /v2/uptime/checks/{check_id}` |
| [`listAlerts()`](docs/reference/Uptime.md#uptime-listalerts) | `GET /v2/uptime/checks/{check_id}/alerts` |
| [`createAlert()`](docs/reference/Uptime.md#uptime-createalert) | `POST /v2/uptime/checks/{check_id}/alerts` |
| [`deleteAlert()`](docs/reference/Uptime.md#uptime-deletealert) | `DELETE /v2/uptime/checks/{check_id}/alerts/{alert_id}` |
| [`getAlert()`](docs/reference/Uptime.md#uptime-getalert) | `GET /v2/uptime/checks/{check_id}/alerts/{alert_id}` |
| [`updateAlert()`](docs/reference/Uptime.md#uptime-updatealert) | `PUT /v2/uptime/checks/{check_id}/alerts/{alert_id}` |
| [`getCheckState()`](docs/reference/Uptime.md#uptime-getcheckstate) | `GET /v2/uptime/checks/{check_id}/state` |

## [users()](src/Generated/Account/Resources/Users.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Users.md#users-list) | `GET /v2/action-gateway/users` |
| [`get()`](docs/reference/Users.md#users-get) | `GET /v2/action-gateway/users/{user_id}` |

## [vectorDatabases()](src/Generated/AI/Resources/VectorDatabases.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/VectorDatabases.md#vectordatabases-list) | `GET /v2/vector-databases` |
| [`create()`](docs/reference/VectorDatabases.md#vectordatabases-create) | `POST /v2/vector-databases` |
| [`delete()`](docs/reference/VectorDatabases.md#vectordatabases-delete) | `DELETE /v2/vector-databases/{id}` |
| [`get()`](docs/reference/VectorDatabases.md#vectordatabases-get) | `GET /v2/vector-databases/{id}` |
| [`update()`](docs/reference/VectorDatabases.md#vectordatabases-update) | `PUT /v2/vector-databases/{id}` |
| [`listBackups()`](docs/reference/VectorDatabases.md#vectordatabases-listbackups) | `GET /v2/vector-databases/{id}/backups` |
| [`getRestoreStatus()`](docs/reference/VectorDatabases.md#vectordatabases-getrestorestatus) | `GET /v2/vector-databases/{id}/backups/{backup_id}/restore` |
| [`postRestoreBackup()`](docs/reference/VectorDatabases.md#vectordatabases-postrestorebackup) | `POST /v2/vector-databases/{id}/backups/{backup_id}/restore` |
| [`getCredentials()`](docs/reference/VectorDatabases.md#vectordatabases-getcredentials) | `GET /v2/vector-databases/{id}/credentials` |
| [`postResize()`](docs/reference/VectorDatabases.md#vectordatabases-postresize) | `POST /v2/vector-databases/{id}/resize` |
| [`updateTags()`](docs/reference/VectorDatabases.md#vectordatabases-updatetags) | `PUT /v2/vector-databases/{id}/tags` |

## [volumeActions()](src/Generated/Storage/Resources/VolumeActions.php)

| Method | HTTP endpoint |
| --- | --- |
| [`post()`](docs/reference/VolumeActions.md#volumeactions-post) | `POST /v2/volumes/actions` |
| [`list()`](docs/reference/VolumeActions.md#volumeactions-list) | `GET /v2/volumes/{volume_id}/actions` |
| [`postById()`](docs/reference/VolumeActions.md#volumeactions-postbyid) | `POST /v2/volumes/{volume_id}/actions` |
| [`get()`](docs/reference/VolumeActions.md#volumeactions-get) | `GET /v2/volumes/{volume_id}/actions/{action_id}` |

## [volumeSnapshots()](src/Generated/Storage/Resources/VolumeSnapshots.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteById()`](docs/reference/VolumeSnapshots.md#volumesnapshots-deletebyid) | `DELETE /v2/volumes/snapshots/{snapshot_id}` |
| [`getById()`](docs/reference/VolumeSnapshots.md#volumesnapshots-getbyid) | `GET /v2/volumes/snapshots/{snapshot_id}` |
| [`list()`](docs/reference/VolumeSnapshots.md#volumesnapshots-list) | `GET /v2/volumes/{volume_id}/snapshots` |
| [`create()`](docs/reference/VolumeSnapshots.md#volumesnapshots-create) | `POST /v2/volumes/{volume_id}/snapshots` |

## [volumes()](src/Generated/Storage/Resources/Volumes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteByName()`](docs/reference/Volumes.md#volumes-deletebyname) | `DELETE /v2/volumes` |
| [`list()`](docs/reference/Volumes.md#volumes-list) | `GET /v2/volumes` |
| [`create()`](docs/reference/Volumes.md#volumes-create) | `POST /v2/volumes` |
| [`delete()`](docs/reference/Volumes.md#volumes-delete) | `DELETE /v2/volumes/{volume_id}` |
| [`get()`](docs/reference/Volumes.md#volumes-get) | `GET /v2/volumes/{volume_id}` |

## [vpcPeerings()](src/Generated/Networking/Resources/VpcPeerings.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/VpcPeerings.md#vpcpeerings-list) | `GET /v2/vpc_peerings` |
| [`create()`](docs/reference/VpcPeerings.md#vpcpeerings-create) | `POST /v2/vpc_peerings` |
| [`delete()`](docs/reference/VpcPeerings.md#vpcpeerings-delete) | `DELETE /v2/vpc_peerings/{vpc_peering_id}` |
| [`get()`](docs/reference/VpcPeerings.md#vpcpeerings-get) | `GET /v2/vpc_peerings/{vpc_peering_id}` |
| [`patch()`](docs/reference/VpcPeerings.md#vpcpeerings-patch) | `PATCH /v2/vpc_peerings/{vpc_peering_id}` |

## [vpcRoutes()](src/Generated/Networking/Resources/VpcRoutes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/VpcRoutes.md#vpcroutes-list) | `GET /v2/vpcs/{vpc_uuid}/routes` |

## [vpcSubnetRoutes()](src/Generated/Networking/Resources/VpcSubnetRoutes.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/VpcSubnetRoutes.md#vpcsubnetroutes-list) | `GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes` |
| [`create()`](docs/reference/VpcSubnetRoutes.md#vpcsubnetroutes-create) | `POST /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes` |
| [`delete()`](docs/reference/VpcSubnetRoutes.md#vpcsubnetroutes-delete) | `DELETE /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes/{route_uuid}` |
| [`update()`](docs/reference/VpcSubnetRoutes.md#vpcsubnetroutes-update) | `PATCH /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/routes/{route_uuid}` |

## [vpcSubnets()](src/Generated/Networking/Resources/VpcSubnets.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/VpcSubnets.md#vpcsubnets-list) | `GET /v2/vpcs/{vpc_uuid}/subnets` |
| [`create()`](docs/reference/VpcSubnets.md#vpcsubnets-create) | `POST /v2/vpcs/{vpc_uuid}/subnets` |
| [`delete()`](docs/reference/VpcSubnets.md#vpcsubnets-delete) | `DELETE /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}` |
| [`get()`](docs/reference/VpcSubnets.md#vpcsubnets-get) | `GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}` |
| [`update()`](docs/reference/VpcSubnets.md#vpcsubnets-update) | `PATCH /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}` |
| [`listMembers()`](docs/reference/VpcSubnets.md#vpcsubnets-listmembers) | `GET /v2/vpcs/{vpc_uuid}/subnets/{subnet_uuid}/members` |

## [vpcnatgateways()](src/Generated/Networking/Resources/Vpcnatgateways.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Vpcnatgateways.md#vpcnatgateways-list) | `GET /v2/vpc_nat_gateways` |
| [`create()`](docs/reference/Vpcnatgateways.md#vpcnatgateways-create) | `POST /v2/vpc_nat_gateways` |
| [`delete()`](docs/reference/Vpcnatgateways.md#vpcnatgateways-delete) | `DELETE /v2/vpc_nat_gateways/{id}` |
| [`get()`](docs/reference/Vpcnatgateways.md#vpcnatgateways-get) | `GET /v2/vpc_nat_gateways/{id}` |
| [`update()`](docs/reference/Vpcnatgateways.md#vpcnatgateways-update) | `PUT /v2/vpc_nat_gateways/{id}` |

## [vpcs()](src/Generated/Networking/Resources/Vpcs.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Vpcs.md#vpcs-list) | `GET /v2/vpcs` |
| [`create()`](docs/reference/Vpcs.md#vpcs-create) | `POST /v2/vpcs` |
| [`delete()`](docs/reference/Vpcs.md#vpcs-delete) | `DELETE /v2/vpcs/{vpc_id}` |
| [`get()`](docs/reference/Vpcs.md#vpcs-get) | `GET /v2/vpcs/{vpc_id}` |
| [`patch()`](docs/reference/Vpcs.md#vpcs-patch) | `PATCH /v2/vpcs/{vpc_id}` |
| [`update()`](docs/reference/Vpcs.md#vpcs-update) | `PUT /v2/vpcs/{vpc_id}` |
| [`listMembers()`](docs/reference/Vpcs.md#vpcs-listmembers) | `GET /v2/vpcs/{vpc_id}/members` |
| [`listPeerings()`](docs/reference/Vpcs.md#vpcs-listpeerings) | `GET /v2/vpcs/{vpc_id}/peerings` |
| [`createPeerings()`](docs/reference/Vpcs.md#vpcs-createpeerings) | `POST /v2/vpcs/{vpc_id}/peerings` |
| [`patchPeerings()`](docs/reference/Vpcs.md#vpcs-patchpeerings) | `PATCH /v2/vpcs/{vpc_id}/peerings/{vpc_peering_id}` |

## [walletAutoReload()](src/Generated/Billing/Resources/WalletAutoReload.php)

| Method | HTTP endpoint |
| --- | --- |
| [`patch()`](docs/reference/WalletAutoReload.md#walletautoreload-patch) | `PATCH /v2/billing/my/wallets/{wallet_type}/auto_reload` |

## [walletDeposits()](src/Generated/Billing/Resources/WalletDeposits.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/WalletDeposits.md#walletdeposits-list) | `GET /v2/billing/my/wallets/{wallet_type}/deposits` |
| [`create()`](docs/reference/WalletDeposits.md#walletdeposits-create) | `POST /v2/billing/my/wallets/{wallet_type}/deposits` |
| [`getPreview()`](docs/reference/WalletDeposits.md#walletdeposits-getpreview) | `GET /v2/billing/my/wallets/{wallet_type}/deposits/preview` |

## [wallets()](src/Generated/Billing/Resources/Wallets.php)

| Method | HTTP endpoint |
| --- | --- |
| [`list()`](docs/reference/Wallets.md#wallets-list) | `GET /v2/billing/my/wallets` |
