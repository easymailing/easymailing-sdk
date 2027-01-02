<!-- AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND. -->

# PHP Resource Reference

This file lists every generated public SDK resource and method. It is generated from `packages/contract/openapi.json` and `packages/contract/sdk-map.yml`.

Generated resources expose 118 resource groups and 554 non-deprecated API operations.

Deprecated OpenAPI operations are intentionally omitted from the SDK.

## Call Shape

- Top-level collections are readonly properties, e.g. `$em->audiences->list($query)`.
- Collections with item-scoped children are also methods, e.g. `$em->stores('storeResourceId')->orders->list()`.
- Deep nested resources keep the same rule, e.g. `$em->stores('storeResourceId')->products('productResourceId')->variants->list($query)`.
- Request bodies can be plain arrays or generated DTOs. Collection methods return `Page<T>`.
- List filters are passed as one query array. Non-list query filters are named arguments.

## Resource Index

| Resource | Access | Methods | API Path |
|---|---|---:|---|
| [accountMembers](#accountMembers) | `$em->accountMembers` | 2 | `/account_members` |
| [accountTeams](#accountTeams) | `$em->accountTeams` | 1 | `/account_teams` |
| [activities](#activities) | `$em->activities` | 1 | `/activities` |
| [activityHistoryStatus](#activityHistoryStatus) | `$em->activityHistoryStatus` | 1 | `/activity_history_status` |
| [aiAgents](#aiAgents) | `$em->aiAgents` | 7 | `/ai_agents` |
| [aiAgents.runs](#aiAgents.runs) | `$em->aiAgents('uuid')->runs` | 3 | `/ai_agents/{uuid}/runs` |
| [aiAgents.versions](#aiAgents.versions) | `$em->aiAgents('uuid')->versions` | 1 | `/ai_agents/{uuid}/versions` |
| [asyncTasks](#asyncTasks) | `$em->asyncTasks` | 2 | `/async_tasks` |
| [audiences](#audiences) | `$em->audiences` | 4 | `/audiences` |
| [audiences.conditionFields](#audiences.conditionFields) | `$em->audiences('audienceUuid')->conditionFields` | 2 | `/audiences/{audienceUuid}/condition_fields` |
| [audiences.groups](#audiences.groups) | `$em->audiences('audienceUuid')->groups` | 10 | `/audiences/{audienceUuid}/groups` |
| [audiences.listFields](#audiences.listFields) | `$em->audiences('audienceUuid')->listFields` | 9 | `/audiences/{audienceUuid}/list_fields` |
| [audiences.listSegments](#audiences.listSegments) | `$em->audiences('audienceUuid')->listSegments` | 6 | `/audiences/{audienceUuid}/list_segments` |
| [audiences.members](#audiences.members) | `$em->audiences('audienceUuid')->members` | 9 | `/audiences/{audienceUuid}/members` |
| [audiences.members.activities](#audiences.members.activities) | `$em->audiences('audienceUuid')->members('memberUuid')->activities` | 1 | `/audiences/{audienceUuid}/members/{memberUuid}/activities` |
| [audiences.mergeTags](#audiences.mergeTags) | `$em->audiences('audienceUuid')->mergeTags` | 1 | `/audiences/{audienceUuid}/merge_tags` |
| [audiences.subscriptionForms](#audiences.subscriptionForms) | `$em->audiences('audienceUuid')->subscriptionForms` | 12 | `/audiences/{audienceUuid}/suscription_forms` |
| [audiences.surveys](#audiences.surveys) | `$em->audiences('audienceUuid')->surveys` | 8 | `/audiences/{audienceUuid}/surveys` |
| [automations](#automations) | `$em->automations` | 7 | `/automations` |
| [automations.automationQueues](#automations.automationQueues) | `$em->automations('automationUuid')->automationQueues` | 3 | `/automations/{automationUuid}/automation_queues` |
| [automations.automationSteps](#automations.automationSteps) | `$em->automations('automationUuid')->automationSteps` | 30 | `/automations/{automationUuid}/automation_steps` |
| [automations.triggers](#automations.triggers) | `$em->automations('automationUuid')->triggers` | 55 | `/automations/{automationUuid}/automation_triggers` |
| [batchOperations](#batchOperations) | `$em->batchOperations` | 6 | `/batch_operations` |
| [bookingCalendars](#bookingCalendars) | `$em->bookingCalendars` | 1 | `/booking_calendars` |
| [bookingEmailSenders](#bookingEmailSenders) | `$em->bookingEmailSenders` | 1 | `/booking_email_senders` |
| [bookingFields](#bookingFields) | `$em->bookingFields` | 1 | `/booking_fields` |
| [bookingPageImages](#bookingPageImages) | `$em->bookingPageImages` | 1 | `/booking_page_images` |
| [bookingPages](#bookingPages) | `$em->bookingPages` | 11 | `/booking_pages` |
| [bookingPages.emailDesigns](#bookingPages.emailDesigns) | `$em->bookingPages('uuid')->emailDesigns` | 1 | `/booking_pages/{uuid}/email_designs` |
| [bookingPages.offers](#bookingPages.offers) | `$em->bookingPages('uuid')->offers` | 1 | `/booking_pages/{uuid}/offers` |
| [bookingPages.sharingCandidates](#bookingPages.sharingCandidates) | `$em->bookingPages('uuid')->sharingCandidates` | 1 | `/booking_pages/{uuid}/sharing_candidates` |
| [campaigns](#campaigns) | `$em->campaigns` | 17 | `/campaigns` |
| [companies](#companies) | `$em->companies` | 5 | `/companies` |
| [companyAttributes](#companyAttributes) | `$em->companyAttributes` | 6 | `/company_attributes` |
| [companyFilterFields](#companyFilterFields) | `$em->companyFilterFields` | 2 | `/company_filter_fields` |
| [companyFilterFields.suggestions](#companyFilterFields.suggestions) | `$em->companyFilterFields('fieldId')->suggestions` | 1 | `/company_filter_fields/{fieldId}/suggestions` |
| [companyIndustries](#companyIndustries) | `$em->companyIndustries` | 1 | `/company_industries` |
| [contactAttributes](#contactAttributes) | `$em->contactAttributes` | 6 | `/contact_attributes` |
| [contactFilterFields](#contactFilterFields) | `$em->contactFilterFields` | 2 | `/contact_filter_fields` |
| [contactFilterFields.suggestions](#contactFilterFields.suggestions) | `$em->contactFilterFields('fieldId')->suggestions` | 1 | `/contact_filter_fields/{fieldId}/suggestions` |
| [contacts](#contacts) | `$em->contacts` | 9 | `/contacts` |
| [contacts.audienceMemberships](#contacts.audienceMemberships) | `$em->contacts('contactUuid')->audienceMemberships` | 4 | `/contacts/{contactUuid}/audience_memberships` |
| [contactSegments](#contactSegments) | `$em->contactSegments` | 5 | `/contact_segments` |
| [contactTags](#contactTags) | `$em->contactTags` | 1 | `/contact_tags` |
| [dataManagers](#dataManagers) | `$em->dataManagers` | 5 | `/data_managers` |
| [designSettings](#designSettings) | `$em->designSettings` | 6 | `/design_settings` |
| [emailAccessGrantees](#emailAccessGrantees) | `$em->emailAccessGrantees` | 1 | `/email_access_grantees` |
| [emailAttachments](#emailAttachments) | `$em->emailAttachments` | 1 | `/email_attachments` |
| [emailBatches](#emailBatches) | `$em->emailBatches` | 5 | `/email_batches` |
| [emailDrafts](#emailDrafts) | `$em->emailDrafts` | 5 | `/email_drafts` |
| [emailMailboxes](#emailMailboxes) | `$em->emailMailboxes` | 1 | `/email_mailboxes` |
| [emailPersonalizationPreviews](#emailPersonalizationPreviews) | `$em->emailPersonalizationPreviews` | 1 | `/email_personalization_previews` |
| [emailPersonalizationTags](#emailPersonalizationTags) | `$em->emailPersonalizationTags` | 1 | `/email_personalization_tags` |
| [emailRecipientCandidates](#emailRecipientCandidates) | `$em->emailRecipientCandidates` | 1 | `/email_recipient_candidates` |
| [emailRecipientChecks](#emailRecipientChecks) | `$em->emailRecipientChecks` | 1 | `/email_recipient_checks` |
| [emails](#emails) | `$em->emails` | 5 | `/emails` |
| [emails.attachments](#emails.attachments) | `$em->emails('emailUuid')->attachments` | 1 | `/emails/{emailUuid}/attachments` |
| [emailSenderLimits](#emailSenderLimits) | `$em->emailSenderLimits` | 1 | `/email_sender_limits` |
| [emailSenders](#emailSenders) | `$em->emailSenders` | 2 | `/email_senders` |
| [emailSends](#emailSends) | `$em->emailSends` | 10 | `/email_sends` |
| [emailSequences](#emailSequences) | `$em->emailSequences` | 16 | `/email_sequences` |
| [emailSequences.activity](#emailSequences.activity) | `$em->emailSequences('uuid')->activity` | 1 | `/email_sequences/{uuid}/activity` |
| [emailSequences.assets](#emailSequences.assets) | `$em->emailSequences('uuid')->assets` | 1 | `/email_sequences/{uuid}/assets` |
| [emailSequences.enrollments](#emailSequences.enrollments) | `$em->emailSequences('uuid')->enrollments` | 5 | `/email_sequences/{uuid}/enrollments` |
| [emailSequences.versions](#emailSequences.versions) | `$em->emailSequences('uuid')->versions` | 1 | `/email_sequences/{uuid}/versions` |
| [externalForms](#externalForms) | `$em->externalForms` | 8 | `/external_forms` |
| [files](#files) | `$em->files` | 8 | `/files` |
| [formSubmissions](#formSubmissions) | `$em->formSubmissions` | 4 | `/form_submissions` |
| [inquiryForms](#inquiryForms) | `$em->inquiryForms` | 11 | `/inquiry_forms` |
| [invoices](#invoices) | `$em->invoices` | 2 | `/invoices` |
| [masterTemplates](#masterTemplates) | `$em->masterTemplates` | 3 | `/master_templates` |
| [meetingCalendars](#meetingCalendars) | `$em->meetingCalendars` | 1 | `/meeting_calendars` |
| [meetings](#meetings) | `$em->meetings` | 6 | `/meetings` |
| [meetingWriteReceipts](#meetingWriteReceipts) | `$em->meetingWriteReceipts` | 1 | `/meeting_write_receipts` |
| [members](#members) | `$em->members` | 1 | `/members` |
| [mySubscription](#mySubscription) | `$em->mySubscription` | 1 | `/my_suscription` |
| [notes](#notes) | `$em->notes` | 5 | `/notes` |
| [opportunities](#opportunities) | `$em->opportunities` | 11 | `/opportunities` |
| [opportunityAttributes](#opportunityAttributes) | `$em->opportunityAttributes` | 6 | `/opportunity_attributes` |
| [opportunityFilterFields](#opportunityFilterFields) | `$em->opportunityFilterFields` | 2 | `/opportunity_filter_fields` |
| [pipelines](#pipelines) | `$em->pipelines` | 11 | `/pipelines` |
| [pipelines.lossReasons](#pipelines.lossReasons) | `$em->pipelines('pipelineUuid')->lossReasons` | 4 | `/pipelines/{pipelineUuid}/loss_reasons` |
| [pipelines.stages](#pipelines.stages) | `$em->pipelines('pipelineUuid')->stages` | 3 | `/pipelines/{pipelineUuid}/stages` |
| [pipelineTemplates](#pipelineTemplates) | `$em->pipelineTemplates` | 1 | `/pipeline_templates` |
| [senderDomains](#senderDomains) | `$em->senderDomains` | 6 | `/sender_domains` |
| [senders](#senders) | `$em->senders` | 5 | `/senders` |
| [sentEmails](#sentEmails) | `$em->sentEmails` | 1 | `/sent_emails` |
| [smsCampaigns](#smsCampaigns) | `$em->smsCampaigns` | 9 | `/sms_campaigns` |
| [smsSenders](#smsSenders) | `$em->smsSenders` | 4 | `/sms_senders` |
| [stores](#stores) | `$em->stores` | 5 | `/stores` |
| [stores.categories](#stores.categories) | `$em->stores('storeResourceId')->categories` | 5 | `/stores/{storeResourceId}/categories` |
| [stores.customers](#stores.customers) | `$em->stores('storeResourceId')->customers` | 5 | `/stores/{storeResourceId}/customers` |
| [stores.orders](#stores.orders) | `$em->stores('storeResourceId')->orders` | 11 | `/stores/{storeResourceId}/orders` |
| [stores.products](#stores.products) | `$em->stores('storeResourceId')->products` | 5 | `/stores/{storeResourceId}/products` |
| [stores.products.variants](#stores.products.variants) | `$em->stores('storeResourceId')->products('productResourceId')->variants` | 5 | `/stores/{storeResourceId}/products/{productResourceId}/variants` |
| [subscriptionForms](#subscriptionForms) | `$em->subscriptionForms` | 12 | `/subscription_forms` |
| [subscriptionFormTemplates](#subscriptionFormTemplates) | `$em->subscriptionFormTemplates` | 1 | `/subscription_form_templates` |
| [support](#support) | `$em->support` | 2 | `/support` |
| [taskAssignees](#taskAssignees) | `$em->taskAssignees` | 1 | `/task_assignees` |
| [tasks](#tasks) | `$em->tasks` | 8 | `/tasks` |
| [templateImages](#templateImages) | `$em->templateImages` | 2 | `/template_images` |
| [templateImageUploadLinks](#templateImageUploadLinks) | `$em->templateImageUploadLinks` | 1 | `/template_image_upload_links` |
| [templateImageUploads](#templateImageUploads) | `$em->templateImageUploads` | 1 | `/template_image_uploads` |
| [templates](#templates) | `$em->templates` | 9 | `/templates` |
| [templatesSchema](#templatesSchema) | `$em->templatesSchema` | 1 | `/templates_schema` |
| [themeIndustries](#themeIndustries) | `$em->themeIndustries` | 1 | `/theme_industries` |
| [themes](#themes) | `$em->themes` | 3 | `/themes` |
| [themeTypes](#themeTypes) | `$em->themeTypes` | 1 | `/theme_types` |
| [treatmentPurposes](#treatmentPurposes) | `$em->treatmentPurposes` | 5 | `/treatment_purposes` |
| [usableBookingPages](#usableBookingPages) | `$em->usableBookingPages` | 2 | `/usable_booking_pages` |
| [webhookConfigs](#webhookConfigs) | `$em->webhookConfigs` | 5 | `/webhooks` |
| [webhookConfigs.webhookEvents](#webhookConfigs.webhookEvents) | `$em->webhookConfigs('webhookUuid')->webhookEvents` | 2 | `/webhooks/{webhookUuid}/webhook_events` |
| [webhookConfigs.webhookRequests](#webhookConfigs.webhookRequests) | `$em->webhookConfigs('webhookUuid')->webhookRequests` | 2 | `/webhooks/{webhookUuid}/webhook_requests` |
| [workflowAnswerFields](#workflowAnswerFields) | `$em->workflowAnswerFields` | 1 | `/workflow_answer_fields` |
| [workflowPieces](#workflowPieces) | `$em->workflowPieces` | 1 | `/workflow_pieces` |
| [workflowRecordFilterFields](#workflowRecordFilterFields) | `$em->workflowRecordFilterFields` | 1 | `/workflow_record_filter_fields` |
| [workflows](#workflows) | `$em->workflows` | 10 | `/workflows` |
| [workflows.executions](#workflows.executions) | `$em->workflows('uuid')->executions` | 2 | `/workflows/{uuid}/executions` |

## Methods

### <a id="accountMembers"></a>`accountMembers`

- Access: `$em->accountMembers`
- API path: `/account_members`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->accountMembers->list($query)` | `GET` | `/account_members` | search?: string, status?: string, team?: string | - | `Page<AccountMember-account_member.read>` | `list_account_members` |
| `get` | `$em->accountMembers->get('uuid')` | `GET` | `/account_members/{uuid}` | - | - | `AccountMember-account_member.read` | `get_account_member` |

### <a id="accountTeams"></a>`accountTeams`

- Access: `$em->accountTeams`
- API path: `/account_teams`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->accountTeams->list($query)` | `GET` | `/account_teams` | - | - | `Page<AccountTeam-account_team.read>` | `list_account_teams` |

### <a id="activities"></a>`activities`

- Access: `$em->activities`
- API path: `/activities`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->activities->list($query)` | `GET` | `/activities` | contact?: string, company?: string, opportunity?: string, category[]?: string, type[]?: string[], occurred_from?: string, occurred_to?: string, itemsPerPage?: int, cursor[gt]?: string | - | `Page<Activity-activity.list>` | `list_activities` |

### <a id="activityHistoryStatus"></a>`activityHistoryStatus`

- Access: `$em->activityHistoryStatus`
- API path: `/activity_history_status`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->activityHistoryStatus->get()` | `GET` | `/activity_history_status` | - | - | `ActivityHistoryStatus-activity_history_status.read` | `get_activity_history_status` |

### <a id="aiAgents"></a>`aiAgents`

- Access: `$em->aiAgents`
- API path: `/ai_agents`
- Child resources: `runs`, `versions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->aiAgents->list($query)` | `GET` | `/ai_agents` | search?: string, kind?: string, status?: string, page?: int, itemsPerPage?: int | - | `Page<AiAgent-ai_agent.list>` | `list_ai_agents` |
| `create` | `$em->aiAgents->create($body)` | `POST` | `/ai_agents` | - | `AiAgent.AiAgentCreateInput` | `AiAgent-ai_agent.read` | `create_ai_agent` |
| `get` | `$em->aiAgents->get('uuid')` | `GET` | `/ai_agents/{uuid}` | - | - | `AiAgent-ai_agent.read` | `get_ai_agent` |
| `update` | `$em->aiAgents->update('uuid', $body)` | `PUT` | `/ai_agents/{uuid}` | - | `AiAgent.AiAgentUpdateInput` | `AiAgent-ai_agent.read` | `update_ai_agent` |
| `archive` | `$em->aiAgents->archive('uuid')` | `POST` | `/ai_agents/{uuid}/actions/archive` | - | - | `AiAgent-ai_agent.read` | `archive_ai_agent` |
| `propose` | `$em->aiAgents->propose($body)` | `POST` | `/ai_agents/actions/propose` | - | `AiAgentProposal.AiAgentProposeInput` | `AiAgentProposal-ai_agent_proposal.read` | `propose_ai_agent` |
| `publish` | `$em->aiAgents->publish('uuid')` | `POST` | `/ai_agents/{uuid}/actions/publish` | - | - | `AiAgent-ai_agent.read` | `publish_ai_agent` |

### <a id="aiAgents.runs"></a>`aiAgents.runs`

- Access: `$em->aiAgents('uuid')->runs`
- API path: `/ai_agents/{uuid}/runs`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->aiAgents('uuid')->runs->list($query)` | `GET` | `/ai_agents/{uuid}/runs` | state?: string, page?: int, itemsPerPage?: int | - | `Page<AiAgentRun-ai_agent_run.read>` | `list_ai_agent_runs` |
| `create` | `$em->aiAgents('uuid')->runs->create($body)` | `POST` | `/ai_agents/{uuid}/runs` | - | `AiAgentRun.AiAgentRunInput` | `AiAgentRun-ai_agent_run.read` | `run_ai_agent` |
| `get` | `$em->aiAgents('uuid')->runs->get('runUuid')` | `GET` | `/ai_agents/{uuid}/runs/{runUuid}` | - | - | `AiAgentRun-ai_agent_run.read` | `get_ai_agent_run` |

### <a id="aiAgents.versions"></a>`aiAgents.versions`

- Access: `$em->aiAgents('uuid')->versions`
- API path: `/ai_agents/{uuid}/versions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->aiAgents('uuid')->versions->list($query)` | `GET` | `/ai_agents/{uuid}/versions` | page?: int, itemsPerPage?: int | - | `Page<AiAgentVersion-ai_agent_version.read>` | `list_ai_agent_versions` |

### <a id="asyncTasks"></a>`asyncTasks`

- Access: `$em->asyncTasks`
- API path: `/async_tasks`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->asyncTasks->list($query)` | `GET` | `/async_tasks` | page?: int, itemsPerPage?: int | - | `Page<AsyncTask-async_task.read>` | `list_async_tasks` |
| `get` | `$em->asyncTasks->get('uuid')` | `GET` | `/async_tasks/{uuid}` | - | - | `AsyncTask-async_task.read` | `get_async_task` |

### <a id="audiences"></a>`audiences`

- Access: `$em->audiences`
- API path: `/audiences`
- Child resources: `conditionFields`, `groups`, `listFields`, `listSegments`, `members`, `mergeTags`, `subscriptionForms`, `surveys`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences->list($query)` | `GET` | `/audiences` | page?: int, itemsPerPage?: int | - | `Page<Audience-audience.read>` | `list_audiences` |
| `create` | `$em->audiences->create($body)` | `POST` | `/audiences` | - | `Audience-audience.write.create_audience` | `Audience-audience.read` | `create_audience` |
| `get` | `$em->audiences->get('uuid')` | `GET` | `/audiences/{uuid}` | - | - | `Audience-audience.read` | `get_audience` |
| `update` | `$em->audiences->update('uuid', $body)` | `PUT` | `/audiences/{uuid}` | - | `Audience-audience.write` | `Audience-audience.read` | `update_audience` |

### <a id="audiences.conditionFields"></a>`audiences.conditionFields`

- Access: `$em->audiences('audienceUuid')->conditionFields`
- API path: `/audiences/{audienceUuid}/condition_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->conditionFields->list($query)` | `GET` | `/audiences/{audienceUuid}/condition_fields` | page?: int, itemsPerPage?: int | - | `Page<ConditionField-condition_field.read>` | `list_audience_condition_fields` |
| `get` | `$em->audiences('audienceUuid')->conditionFields->get('uuid')` | `GET` | `/audiences/{audienceUuid}/condition_fields/{uuid}` | - | - | `ConditionField-condition_field.read` | `get_audience_condition_field` |

### <a id="audiences.groups"></a>`audiences.groups`

- Access: `$em->audiences('audienceUuid')->groups`
- API path: `/audiences/{audienceUuid}/groups`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->groups->list($query)` | `GET` | `/audiences/{audienceUuid}/groups` | page?: int, itemsPerPage?: int, title?: string, audience?: string, order[created_at]?: string, order[updated_at]?: string, order[title]?: string | - | `Page<Group-group.read>` | `list_audience_groups` |
| `create` | `$em->audiences('audienceUuid')->groups->create($body)` | `POST` | `/audiences/{audienceUuid}/groups` | - | `Group-group.write` | `Group-group.read` | `create_audience_group` |
| `get` | `$em->audiences('audienceUuid')->groups->get('uuid')` | `GET` | `/audiences/{audienceUuid}/groups/{uuid}` | - | - | `Group-group.read` | `get_audience_group` |
| `update` | `$em->audiences('audienceUuid')->groups->update('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/groups/{uuid}` | - | `Group-group.write.update_audience_group` | `Group-group.read` | `update_audience_group` |
| `delete` | `$em->audiences('audienceUuid')->groups->delete('uuid')` | `DELETE` | `/audiences/{audienceUuid}/groups/{uuid}` | - | - | `void` | `delete_audience_group` |
| `addFromConditions` | `$em->audiences('audienceUuid')->groups->addFromConditions('uuid')` | `POST` | `/audiences/{audienceUuid}/groups/{uuid}/actions/add_from_conditions` | - | - | `Group.AsyncTaskResource` | `add_audience_members_to_group_by_conditions` |
| `clear` | `$em->audiences('audienceUuid')->groups->clear('uuid')` | `POST` | `/audiences/{audienceUuid}/groups/{uuid}/actions/clear` | - | - | `Group.AsyncTaskResource` | `clear_audience_group` |
| `export` | `$em->audiences('audienceUuid')->groups->export('uuid')` | `POST` | `/audiences/{audienceUuid}/groups/{uuid}/actions/export` | - | - | `Group.AsyncTaskResource` | `export_audience_group_members` |
| `removeFromConditions` | `$em->audiences('audienceUuid')->groups->removeFromConditions('uuid')` | `POST` | `/audiences/{audienceUuid}/groups/{uuid}/actions/remove_from_conditions` | - | - | `Group.AsyncTaskResource` | `remove_audience_members_from_group_by_conditions` |
| `removeFromSegment` | `$em->audiences('audienceUuid')->groups->removeFromSegment('uuid')` | `POST` | `/audiences/{audienceUuid}/groups/{uuid}/actions/remove_from_segment` | - | - | `Group.AsyncTaskResource` | `remove_audience_group_members_in_segment` |

### <a id="audiences.listFields"></a>`audiences.listFields`

- Access: `$em->audiences('audienceUuid')->listFields`
- API path: `/audiences/{audienceUuid}/list_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->listFields->list($query)` | `GET` | `/audiences/{audienceUuid}/list_fields` | page?: int, itemsPerPage?: int | - | `Page<ListField-list_field.read>` | `list_audience_custom_fields` |
| `get` | `$em->audiences('audienceUuid')->listFields->get('uuid')` | `GET` | `/audiences/{audienceUuid}/list_fields/{uuid}` | - | - | `ListField-list_field.read` | `get_audience_custom_field` |
| `delete` | `$em->audiences('audienceUuid')->listFields->delete('uuid')` | `DELETE` | `/audiences/{audienceUuid}/list_fields/{uuid}` | - | - | `void` | `delete_custom_field` |
| `createMultiselect` | `$em->audiences('audienceUuid')->listFields->createMultiselect($body)` | `POST` | `/audiences/{audienceUuid}/list_fields/multiselect` | - | `ListField.CustomFieldMultiselect-list_field.write` | `ListField-list_field.read` | `create_custom_field_multiselect` |
| `createSelect` | `$em->audiences('audienceUuid')->listFields->createSelect($body)` | `POST` | `/audiences/{audienceUuid}/list_fields/select` | - | `ListField.CustomFieldSelect-list_field.write.create_custom_field_select` | `ListField-list_field.read` | `create_custom_field_select` |
| `createSimple` | `$em->audiences('audienceUuid')->listFields->createSimple($body)` | `POST` | `/audiences/{audienceUuid}/list_fields/simple` | - | `ListField.CustomFieldSimple-list_field.write.create_custom_field_simple` | `ListField-list_field.read` | `create_custom_field_simple` |
| `updateMultiselect` | `$em->audiences('audienceUuid')->listFields->updateMultiselect('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/list_fields/{uuid}/multiselect` | - | `ListField.CustomFieldMultiselect-list_field.write` | `ListField-list_field.read` | `update_custom_field_multiselect` |
| `updateSelect` | `$em->audiences('audienceUuid')->listFields->updateSelect('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/list_fields/{uuid}/select` | - | `ListField.CustomFieldSelect-list_field.write.update_custom_field_select` | `ListField-list_field.read` | `update_custom_field_select` |
| `updateSimple` | `$em->audiences('audienceUuid')->listFields->updateSimple('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/list_fields/{uuid}/simple` | - | `ListField.CustomFieldSimple-list_field.write.update_custom_field_simple` | `ListField-list_field.read` | `update_custom_field_simple` |

### <a id="audiences.listSegments"></a>`audiences.listSegments`

- Access: `$em->audiences('audienceUuid')->listSegments`
- API path: `/audiences/{audienceUuid}/list_segments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `addToGroup` | `$em->audiences('audienceUuid')->listSegments->addToGroup('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/add_to_group` | - | - | `ListSegment.AsyncTaskResource` | `add_audience_segment_members_to_group` |
| `deleteContacts` | `$em->audiences('audienceUuid')->listSegments->deleteContacts('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/delete_contacts` | - | - | `ListSegment.AsyncTaskResource` | `async_task_segment_delete_contacts` |
| `deleteMembers` | `$em->audiences('audienceUuid')->listSegments->deleteMembers('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/delete_members` | - | - | `ListSegment.AsyncTaskResource` | `delete_audience_segment_members` |
| `export` | `$em->audiences('audienceUuid')->listSegments->export('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/export` | - | - | `ListSegment.AsyncTaskResource` | `export_audience_segment_members` |
| `removeFromGroup` | `$em->audiences('audienceUuid')->listSegments->removeFromGroup('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/remove_from_group` | - | - | `ListSegment.AsyncTaskResource` | `remove_audience_segment_members_from_group` |
| `unsubscribe` | `$em->audiences('audienceUuid')->listSegments->unsubscribe('uuid')` | `POST` | `/audiences/{audienceUuid}/list_segments/{uuid}/actions/unsubscribe` | - | - | `ListSegment.AsyncTaskResource` | `unsubscribe_audience_segment_members` |

### <a id="audiences.members"></a>`audiences.members`

- Access: `$em->audiences('audienceUuid')->members`
- API path: `/audiences/{audienceUuid}/members`
- Child resources: `activities`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->members->list($query)` | `GET` | `/audiences/{audienceUuid}/members` | page?: int, itemsPerPage?: int, email?: string, status?: string, phone?: string, sms_status?: string, whatsapp_status?: string, email_opt_in_source?: string, sms_opt_in_source?: string, source?: string, groups?: string, suscription_form?: string, order[created_at]?: string, order[updated_at]?: string, order[status]?: string, order[source]?: string, order[unique_opens]?: string, order[unique_clicks]?: string, order[delivered_emails]?: string, order[orders]?: string, order[revenue]?: string, order[rating]?: string | - | `Page<Member-member.read>` | `list_audience_members` |
| `create` | `$em->audiences('audienceUuid')->members->create($body, disableDoubleOptIn: true, disableWelcomeEmail: true, disableSmsDoubleOptIn: true)` | `POST` | `/audiences/{audienceUuid}/members` | disable_double_opt_in?: bool, disable_welcome_email?: bool, disable_sms_double_opt_in?: bool | `Member-member.write` | `Member-member.read` | `create_audience_member` |
| `get` | `$em->audiences('audienceUuid')->members->get('uuid')` | `GET` | `/audiences/{audienceUuid}/members/{uuid}` | - | - | `Member-member.read` | `get_audience_member` |
| `update` | `$em->audiences('audienceUuid')->members->update('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/members/{uuid}` | - | `Member-member.write.update_audience_member` | `Member-member.read` | `update_audience_member` |
| `delete` | `$em->audiences('audienceUuid')->members->delete('uuid')` | `DELETE` | `/audiences/{audienceUuid}/members/{uuid}` | - | - | `void` | `delete_audience_member` |
| `addToGroup` | `$em->audiences('audienceUuid')->members->addToGroup('uuid', 'groupUuid')` | `PUT` | `/audiences/{audienceUuid}/members/{uuid}/actions/add_to_group/{groupUuid}` | - | - | `Member-member.read` | `add_audience_member_to_group` |
| `removeFromGroup` | `$em->audiences('audienceUuid')->members->removeFromGroup('uuid', 'groupUuid')` | `PUT` | `/audiences/{audienceUuid}/members/{uuid}/actions/remove_from_group/{groupUuid}` | - | - | `Member-member.read` | `remove_audience_member_from_group` |
| `subscribe` | `$em->audiences('audienceUuid')->members->subscribe('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/members/{uuid}/actions/subscribe` | - | `Member-member.action.subscribe_audience_member` | `Member-member.read` | `subscribe_audience_member` |
| `unsubscribe` | `$em->audiences('audienceUuid')->members->unsubscribe('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/members/{uuid}/actions/unsubscribe` | - | `Member-member.action` | `Member-member.read` | `unsubscribe_audience_member` |

### <a id="audiences.members.activities"></a>`audiences.members.activities`

- Access: `$em->audiences('audienceUuid')->members('memberUuid')->activities`
- API path: `/audiences/{audienceUuid}/members/{memberUuid}/activities`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->members('memberUuid')->activities->list($query)` | `GET` | `/audiences/{audienceUuid}/members/{memberUuid}/activities` | type?: string, page?: int, itemsPerPage?: int | - | `Page<MemberActivity-member_activity.read>` | `list_member_activities` |

### <a id="audiences.mergeTags"></a>`audiences.mergeTags`

- Access: `$em->audiences('audienceUuid')->mergeTags`
- API path: `/audiences/{audienceUuid}/merge_tags`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->mergeTags->list($query)` | `GET` | `/audiences/{audienceUuid}/merge_tags` | - | - | `Page<MergeTag-merge_tag.read>` | `list_audience_merge_tags` |

### <a id="audiences.subscriptionForms"></a>`audiences.subscriptionForms`

- Access: `$em->audiences('audienceUuid')->subscriptionForms`
- API path: `/audiences/{audienceUuid}/suscription_forms`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->subscriptionForms->list($query)` | `GET` | `/audiences/{audienceUuid}/suscription_forms` | page?: int, itemsPerPage?: int, title?: string, type?: string, active?: string, audience?: string | - | `Page<SuscriptionForm-suscription_form.read>` | `list_audience_forms` |
| `get` | `$em->audiences('audienceUuid')->subscriptionForms->get('uuid')` | `GET` | `/audiences/{audienceUuid}/suscription_forms/{uuid}` | - | - | `SuscriptionForm-suscription_form.read` | `get_audience_form` |
| `delete` | `$em->audiences('audienceUuid')->subscriptionForms->delete('uuid')` | `DELETE` | `/audiences/{audienceUuid}/suscription_forms/{uuid}` | - | - | `void` | `delete_classic_form` |
| `pause` | `$em->audiences('audienceUuid')->subscriptionForms->pause('uuid')` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/actions/pause` | - | - | `SuscriptionForm-suscription_form.read` | `pause_classic_form` |
| `publish` | `$em->audiences('audienceUuid')->subscriptionForms->publish('uuid')` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/actions/publish` | - | - | `SuscriptionForm-suscription_form.read` | `publish_classic_form` |
| `resume` | `$em->audiences('audienceUuid')->subscriptionForms->resume('uuid')` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/actions/resume` | - | - | `SuscriptionForm-suscription_form.read` | `resume_classic_form` |
| `unpublish` | `$em->audiences('audienceUuid')->subscriptionForms->unpublish('uuid')` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/actions/unpublish` | - | - | `SuscriptionForm-suscription_form.read` | `unpublish_classic_form` |
| `createEmbedded` | `$em->audiences('audienceUuid')->subscriptionForms->createEmbedded($body)` | `POST` | `/audiences/{audienceUuid}/suscription_forms/embedded` | - | `SuscriptionForm.CreateEmbeddedFormDto-suscription_form.write` | `SuscriptionForm-suscription_form.read` | `create_classic_embedded_form` |
| `createPopup` | `$em->audiences('audienceUuid')->subscriptionForms->createPopup($body)` | `POST` | `/audiences/{audienceUuid}/suscription_forms/popup` | - | `SuscriptionForm.CreatePopupFormDto-suscription_form.write` | `SuscriptionForm-suscription_form.read` | `create_classic_popup_form` |
| `getPublishingInfo` | `$em->audiences('audienceUuid')->subscriptionForms->getPublishingInfo('uuid')` | `GET` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/publishing_info` | - | - | `SuscriptionForm.PublishingInfoDto-suscription_form.read` | `get_form_publishing_info` |
| `updateEmbedded` | `$em->audiences('audienceUuid')->subscriptionForms->updateEmbedded('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/embedded` | - | `SuscriptionForm.UpdateEmbeddedFormDto-suscription_form.write` | `SuscriptionForm-suscription_form.read` | `update_classic_embedded_form` |
| `updatePopup` | `$em->audiences('audienceUuid')->subscriptionForms->updatePopup('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/suscription_forms/{uuid}/popup` | - | `SuscriptionForm.UpdatePopupFormDto-suscription_form.write` | `SuscriptionForm-suscription_form.read` | `update_classic_popup_form` |

### <a id="audiences.surveys"></a>`audiences.surveys`

- Access: `$em->audiences('audienceUuid')->surveys`
- API path: `/audiences/{audienceUuid}/surveys`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->audiences('audienceUuid')->surveys->list($query)` | `GET` | `/audiences/{audienceUuid}/surveys` | page?: int, itemsPerPage?: int, name?: string, status?: string, type?: string | - | `Page<Survey-survey.read>` | `list_surveys` |
| `create` | `$em->audiences('audienceUuid')->surveys->create($body)` | `POST` | `/audiences/{audienceUuid}/surveys` | - | `Survey.CreateSurveyInput-survey.write.create_survey` | `Survey-survey.read_survey.read.detail` | `create_survey` |
| `get` | `$em->audiences('audienceUuid')->surveys->get('uuid')` | `GET` | `/audiences/{audienceUuid}/surveys/{uuid}` | - | - | `Survey-survey.read_survey.read.detail` | `get_survey` |
| `update` | `$em->audiences('audienceUuid')->surveys->update('uuid', $body)` | `PUT` | `/audiences/{audienceUuid}/surveys/{uuid}` | - | `Survey.UpdateSurveyInput-survey.write.update_survey` | `Survey-survey.read_survey.read.detail` | `update_survey` |
| `delete` | `$em->audiences('audienceUuid')->surveys->delete('uuid')` | `DELETE` | `/audiences/{audienceUuid}/surveys/{uuid}` | - | - | `void` | `delete_survey` |
| `activate` | `$em->audiences('audienceUuid')->surveys->activate('uuid')` | `PUT` | `/audiences/{audienceUuid}/surveys/{uuid}/actions/activate` | - | - | `array` | `activate_survey` |
| `close` | `$em->audiences('audienceUuid')->surveys->close('uuid')` | `PUT` | `/audiences/{audienceUuid}/surveys/{uuid}/actions/close` | - | - | `array` | `close_survey` |
| `getStats` | `$em->audiences('audienceUuid')->surveys->getStats('uuid')` | `GET` | `/audiences/{audienceUuid}/surveys/{uuid}/stats` | - | - | `Survey.SurveyStatsOutput-survey.stats` | `get_survey_stats` |

### <a id="automations"></a>`automations`

- Access: `$em->automations`
- API path: `/automations`
- Child resources: `automationQueues`, `automationSteps`, `triggers`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->automations->list($query)` | `GET` | `/automations` | page?: int, itemsPerPage?: int, title?: string, audience?: string | - | `Page<Automation-automation.read>` | `list_automations` |
| `create` | `$em->automations->create($body)` | `POST` | `/automations` | - | `Automation-automation.write.create_automation` | `Automation-automation.read` | `create_automation` |
| `get` | `$em->automations->get('uuid')` | `GET` | `/automations/{uuid}` | - | - | `Automation-automation.read_automation.read.detail` | `get_automation` |
| `update` | `$em->automations->update('uuid', $body)` | `PUT` | `/automations/{uuid}` | - | `Automation-automation.write` | `Automation-automation.read` | `update_automation` |
| `delete` | `$em->automations->delete('uuid')` | `DELETE` | `/automations/{uuid}` | - | - | `void` | `delete_automation` |
| `activate` | `$em->automations->activate('uuid')` | `PUT` | `/automations/{uuid}/actions/activate` | - | - | `Automation-automation.read` | `activate_automation` |
| `pause` | `$em->automations->pause('uuid')` | `PUT` | `/automations/{uuid}/actions/pause` | - | - | `Automation-automation.read` | `pause_automation` |

### <a id="automations.automationQueues"></a>`automations.automationQueues`

- Access: `$em->automations('automationUuid')->automationQueues`
- API path: `/automations/{automationUuid}/automation_queues`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->automations('automationUuid')->automationQueues->list($query)` | `GET` | `/automations/{automationUuid}/automation_queues` | page?: int, itemsPerPage?: int | - | `Page<AutomationQueue-automation_queue.read>` | `list_automation_queues` |
| `get` | `$em->automations('automationUuid')->automationQueues->get('uuid')` | `GET` | `/automations/{automationUuid}/automation_queues/{uuid}` | - | - | `AutomationQueue-automation_queue.read` | `get_automation_queue` |
| `createTriggerCustomApi` | `$em->automations('automationUuid')->automationQueues->createTriggerCustomApi($body)` | `POST` | `/automations/{automationUuid}/automation_queues/trigger_custom_api` | - | `AutomationQueue.AutomationQueueTriggerInput-automation_queue.write` | `AutomationQueue-automation_queue.read` | `trigger_custom_api` |

### <a id="automations.automationSteps"></a>`automations.automationSteps`

- Access: `$em->automations('automationUuid')->automationSteps`
- API path: `/automations/{automationUuid}/automation_steps`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->automations('automationUuid')->automationSteps->list($query)` | `GET` | `/automations/{automationUuid}/automation_steps` | page?: int, itemsPerPage?: int | - | `Page<AutomationStep-automation_step.read>` | `list_automation_steps` |
| `get` | `$em->automations('automationUuid')->automationSteps->get('uuid')` | `GET` | `/automations/{automationUuid}/automation_steps/{uuid}` | - | - | `AutomationStep-automation_step.read` | `get_automation_step` |
| `delete` | `$em->automations('automationUuid')->automationSteps->delete('uuid', mode: 'mode')` | `DELETE` | `/automations/{automationUuid}/automation_steps/{uuid}` | mode?: string | - | `void` | `delete_automation_step` |
| `createAddToGroup` | `$em->automations('automationUuid')->automationSteps->createAddToGroup($body)` | `POST` | `/automations/{automationUuid}/automation_steps/add_to_group` | - | `AutomationStep.AutomationStepAddToGroup-automation_step.write` | `AutomationStep.AutomationStepAddToGroupResource-automation_step.read` | `create_automation_step_add_to_group` |
| `createCondition` | `$em->automations('automationUuid')->automationSteps->createCondition($body)` | `POST` | `/automations/{automationUuid}/automation_steps/condition` | - | `AutomationStep.AutomationStepCondition-automation_step.write` | `AutomationStep.AutomationStepConditionResource-automation_step.read` | `create_automation_step_condition` |
| `createDelay` | `$em->automations('automationUuid')->automationSteps->createDelay($body)` | `POST` | `/automations/{automationUuid}/automation_steps/delay` | - | `AutomationStep.AutomationStepDelay-automation_step.write` | `AutomationStep.AutomationStepDelayResource-automation_step.read` | `create_automation_step_delay` |
| `createMoveToStep` | `$em->automations('automationUuid')->automationSteps->createMoveToStep($body)` | `POST` | `/automations/{automationUuid}/automation_steps/move_to_step` | - | `AutomationStep.AutomationStepMoveToStep-automation_step.write` | `AutomationStep.AutomationStepMoveToStepResource-automation_step.read` | `create_automation_step_move_to_step` |
| `createRemoveFromGroup` | `$em->automations('automationUuid')->automationSteps->createRemoveFromGroup($body)` | `POST` | `/automations/{automationUuid}/automation_steps/remove_from_group` | - | `AutomationStep.AutomationStepRemoveFromGroup-automation_step.write` | `AutomationStep.AutomationStepRemoveFromGroupResource-automation_step.read` | `create_automation_step_remove_from_group` |
| `createSendCampaign` | `$em->automations('automationUuid')->automationSteps->createSendCampaign($body)` | `POST` | `/automations/{automationUuid}/automation_steps/send_campaign` | - | `AutomationStep.AutomationStepSendCampaign-automation_step.write` | `AutomationStep.AutomationStepSendCampaignResource-automation_step.read` | `create_automation_step_send_campaign` |
| `createSendNotification` | `$em->automations('automationUuid')->automationSteps->createSendNotification($body)` | `POST` | `/automations/{automationUuid}/automation_steps/send_notification` | - | `AutomationStep.AutomationStepSendNotification-automation_step.write` | `AutomationStep.AutomationStepSendNotificationResource-automation_step.read` | `create_automation_step_send_notification` |
| `createSendSms` | `$em->automations('automationUuid')->automationSteps->createSendSms()` | `POST` | `/automations/{automationUuid}/automation_steps/send_sms` | - | - | `AutomationStep.AutomationStepSendSmsResource-automation_step.read` | `create_automation_step_send_sms` |
| `createSendWebhook` | `$em->automations('automationUuid')->automationSteps->createSendWebhook($body)` | `POST` | `/automations/{automationUuid}/automation_steps/send_webhook` | - | `AutomationStep.AutomationStepSendWebhook-automation_step.write` | `AutomationStep.AutomationStepSendWebhookResource-automation_step.read` | `create_automation_step_send_webhook` |
| `createTriggerAutomation` | `$em->automations('automationUuid')->automationSteps->createTriggerAutomation($body)` | `POST` | `/automations/{automationUuid}/automation_steps/trigger_automation` | - | `AutomationStep.AutomationStepTriggerAutomation-automation_step.write` | `AutomationStep.AutomationStepTriggerAutomationResource-automation_step.read` | `create_automation_step_trigger_automation` |
| `createUnsubscribe` | `$em->automations('automationUuid')->automationSteps->createUnsubscribe($body)` | `POST` | `/automations/{automationUuid}/automation_steps/unsubscribe` | - | `AutomationStep.AutomationStepUnsubscribe-automation_step.write` | `AutomationStep.AutomationStepUnsubscribeResource-automation_step.read` | `create_automation_step_unsubscribe` |
| `createUpdateCustomField` | `$em->automations('automationUuid')->automationSteps->createUpdateCustomField($body)` | `POST` | `/automations/{automationUuid}/automation_steps/update_custom_field` | - | `AutomationStep.AutomationStepUpdateCustomField-automation_step.write` | `AutomationStep.AutomationStepUpdateCustomFieldResource-automation_step.read` | `create_automation_step_update_custom_field` |
| `createUpdateScore` | `$em->automations('automationUuid')->automationSteps->createUpdateScore($body)` | `POST` | `/automations/{automationUuid}/automation_steps/update_score` | - | `AutomationStep.AutomationStepUpdateScore-automation_step.write` | `AutomationStep.AutomationStepUpdateScoreResource-automation_step.read` | `create_automation_step_update_score` |
| `updateAddToGroup` | `$em->automations('automationUuid')->automationSteps->updateAddToGroup('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/add_to_group` | - | `AutomationStep.AutomationStepAddToGroup-automation_step.write.update_automation_step_add_to_group` | `AutomationStep.AutomationStepAddToGroupResource-automation_step.read` | `update_automation_step_add_to_group` |
| `updateCondition` | `$em->automations('automationUuid')->automationSteps->updateCondition('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/condition` | - | `AutomationStep.AutomationStepCondition-automation_step.write.update_automation_step_condition` | `AutomationStep.AutomationStepConditionResource-automation_step.read` | `update_automation_step_condition` |
| `updateDelay` | `$em->automations('automationUuid')->automationSteps->updateDelay('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/delay` | - | `AutomationStep.AutomationStepDelay-automation_step.write.update_automation_step_delay` | `AutomationStep.AutomationStepDelayResource-automation_step.read` | `update_automation_step_delay` |
| `updateMoveToStep` | `$em->automations('automationUuid')->automationSteps->updateMoveToStep('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/move_to_step` | - | `AutomationStep.AutomationStepMoveToStep-automation_step.write.update_automation_step_move_to_step` | `AutomationStep.AutomationStepMoveToStepResource-automation_step.read` | `update_automation_step_move_to_step` |
| `updatePosition` | `$em->automations('automationUuid')->automationSteps->updatePosition('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/position` | - | `AutomationStep.AutomationStepPosition-automation_step.write` | `AutomationStep-automation_step.read` | `move_automation_step` |
| `updateRemoveFromGroup` | `$em->automations('automationUuid')->automationSteps->updateRemoveFromGroup('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/remove_from_group` | - | `AutomationStep.AutomationStepRemoveFromGroup-automation_step.write.update_automation_step_remove_from_group` | `AutomationStep.AutomationStepRemoveFromGroupResource-automation_step.read` | `update_automation_step_remove_from_group` |
| `updateSendCampaign` | `$em->automations('automationUuid')->automationSteps->updateSendCampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/send_campaign` | - | `AutomationStep.AutomationStepSendCampaign-automation_step.write.update_automation_step_send_campaign` | `AutomationStep.AutomationStepSendCampaignResource-automation_step.read` | `update_automation_step_send_campaign` |
| `updateSendNotification` | `$em->automations('automationUuid')->automationSteps->updateSendNotification('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/send_notification` | - | `AutomationStep.AutomationStepSendNotification-automation_step.write.update_automation_step_send_notification` | `AutomationStep.AutomationStepSendNotificationResource-automation_step.read` | `update_automation_step_send_notification` |
| `updateSendSms` | `$em->automations('automationUuid')->automationSteps->updateSendSms('uuid')` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/send_sms` | - | - | `AutomationStep.AutomationStepSendSmsResource-automation_step.read` | `update_automation_step_send_sms` |
| `updateSendWebhook` | `$em->automations('automationUuid')->automationSteps->updateSendWebhook('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/send_webhook` | - | `AutomationStep.AutomationStepSendWebhook-automation_step.write.update_automation_step_send_webhook` | `AutomationStep.AutomationStepSendWebhookResource-automation_step.read` | `update_automation_step_send_webhook` |
| `updateTriggerAutomation` | `$em->automations('automationUuid')->automationSteps->updateTriggerAutomation('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/trigger_automation` | - | `AutomationStep.AutomationStepTriggerAutomation-automation_step.write.update_automation_step_trigger_automation` | `AutomationStep.AutomationStepTriggerAutomationResource-automation_step.read` | `update_automation_step_trigger_automation` |
| `updateUnsubscribe` | `$em->automations('automationUuid')->automationSteps->updateUnsubscribe('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/unsubscribe` | - | `AutomationStep.AutomationStepUnsubscribe-automation_step.write.update_automation_step_unsubscribe` | `AutomationStep.AutomationStepUnsubscribeResource-automation_step.read` | `update_automation_step_unsubscribe` |
| `updateUpdateCustomField` | `$em->automations('automationUuid')->automationSteps->updateUpdateCustomField('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/update_custom_field` | - | `AutomationStep.AutomationStepUpdateCustomField-automation_step.write.update_automation_step_update_custom_field` | `AutomationStep.AutomationStepUpdateCustomFieldResource-automation_step.read` | `update_automation_step_update_custom_field` |
| `updateUpdateScore` | `$em->automations('automationUuid')->automationSteps->updateUpdateScore('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_steps/{uuid}/update_score` | - | `AutomationStep.AutomationStepUpdateScore-automation_step.write.update_automation_step_update_score` | `AutomationStep.AutomationStepUpdateScoreResource-automation_step.read` | `update_automation_step_update_score` |

### <a id="automations.triggers"></a>`automations.triggers`

- Access: `$em->automations('automationUuid')->triggers`
- API path: `/automations/{automationUuid}/automation_triggers`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->automations('automationUuid')->triggers->list($query)` | `GET` | `/automations/{automationUuid}/automation_triggers` | page?: int, itemsPerPage?: int | - | `Page<AutomationTrigger-automation_trigger.read>` | `list_automation_triggers` |
| `get` | `$em->automations('automationUuid')->triggers->get('uuid')` | `GET` | `/automations/{automationUuid}/automation_triggers/{uuid}` | - | - | `AutomationTrigger-automation_trigger.read` | `get_automation_trigger` |
| `delete` | `$em->automations('automationUuid')->triggers->delete('uuid')` | `DELETE` | `/automations/{automationUuid}/automation_triggers/{uuid}` | - | - | `void` | `delete_automation_trigger` |
| `createAbandonedCart` | `$em->automations('automationUuid')->triggers->createAbandonedCart($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/abandoned_cart` | - | `AutomationTrigger.AutomationTriggerAbandonedCart-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_abandoned_cart` |
| `createAdminManual` | `$em->automations('automationUuid')->triggers->createAdminManual($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/admin_manual` | - | `AutomationTrigger.AutomationTriggerAdminManual-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_admin_manual` |
| `createAniversaryDate` | `$em->automations('automationUuid')->triggers->createAniversaryDate($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/aniversary_date` | - | `AutomationTrigger.AutomationTriggerAniversaryDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_anniversary_date` |
| `createBuyAProduct` | `$em->automations('automationUuid')->triggers->createBuyAProduct($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/buy_a_product` | - | `AutomationTrigger.AutomationTriggerBuyAProduct-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_buy_a_product` |
| `createClickOnCampaign` | `$em->automations('automationUuid')->triggers->createClickOnCampaign($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/click_on_campaign` | - | `AutomationTrigger.AutomationTriggerClickOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_click_on_campaign` |
| `createClickOnCampaignLink` | `$em->automations('automationUuid')->triggers->createClickOnCampaignLink($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/click_on_campaign_link` | - | `AutomationTrigger.AutomationTriggerClickOnCampaignLink-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_click_on_campaign_link` |
| `createContactAddedToGroup` | `$em->automations('automationUuid')->triggers->createContactAddedToGroup($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/contact_added_to_group` | - | `AutomationTrigger.AutomationTriggerContactAddedToGroup-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_contact_added_to_group` |
| `createContactRemovedFromGroup` | `$em->automations('automationUuid')->triggers->createContactRemovedFromGroup($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/contact_removed_from_group` | - | `AutomationTrigger.AutomationTriggerContactRemovedFromGroup-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_contact_removed_from_group` |
| `createContactSubscribed` | `$em->automations('automationUuid')->triggers->createContactSubscribed($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/contact_subscribed` | - | `AutomationTrigger.AutomationTriggerContactSubscribed-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_contact_subscribed` |
| `createCustomApi` | `$em->automations('automationUuid')->triggers->createCustomApi($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/custom_api` | - | `AutomationTrigger.AutomationTriggerCustomApi-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_custom_api` |
| `createFormCompleted` | `$em->automations('automationUuid')->triggers->createFormCompleted($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/form_completed` | - | `AutomationTrigger.AutomationTriggerFormCompleted-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_form_completed` |
| `createNotClickOnCampaign` | `$em->automations('automationUuid')->triggers->createNotClickOnCampaign($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/not_click_on_campaign` | - | `AutomationTrigger.AutomationTriggerNotClickOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_not_click_on_campaign` |
| `createNotOpenOnCampaign` | `$em->automations('automationUuid')->triggers->createNotOpenOnCampaign($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/not_open_on_campaign` | - | `AutomationTrigger.AutomationTriggerNotOpenOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_not_open_on_campaign` |
| `createOpenOnCampaign` | `$em->automations('automationUuid')->triggers->createOpenOnCampaign($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/open_on_campaign` | - | `AutomationTrigger.AutomationTriggerOpenOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_open_on_campaign` |
| `createOrderCancelled` | `$em->automations('automationUuid')->triggers->createOrderCancelled($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/order_cancelled` | - | `AutomationTrigger.AutomationTriggerOrderCancelled-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_order_cancelled` |
| `createOrderPaid` | `$em->automations('automationUuid')->triggers->createOrderPaid($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/order_paid` | - | `AutomationTrigger.AutomationTriggerOrderPaid-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_order_paid` |
| `createOrderProcessed` | `$em->automations('automationUuid')->triggers->createOrderProcessed($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/order_processed` | - | `AutomationTrigger.AutomationTriggerOrderProcessed-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_order_processed` |
| `createOrderRefunded` | `$em->automations('automationUuid')->triggers->createOrderRefunded($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/order_refunded` | - | `AutomationTrigger.AutomationTriggerOrderRefunded-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_order_refunded` |
| `createOrderShipped` | `$em->automations('automationUuid')->triggers->createOrderShipped($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/order_shipped` | - | `AutomationTrigger.AutomationTriggerOrderShipped-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_order_shipped` |
| `createPaymentReminder` | `$em->automations('automationUuid')->triggers->createPaymentReminder($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/payment_reminder` | - | `AutomationTrigger.AutomationTriggerPaymentReminder-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_payment_reminder` |
| `createSendACampaign` | `$em->automations('automationUuid')->triggers->createSendACampaign($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/send_a_campaign` | - | `AutomationTrigger.AutomationTriggerSendACampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_send_a_campaign` |
| `createSpecificDate` | `$em->automations('automationUuid')->triggers->createSpecificDate($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/specific_date` | - | `AutomationTrigger.AutomationTriggerSpecificDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_specific_date` |
| `createSuscriberRevalidation` | `$em->automations('automationUuid')->triggers->createSuscriberRevalidation($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/suscriber_revalidation` | - | `AutomationTrigger.AutomationTriggerSuscriberRevalidation-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_subscriber_revalidation` |
| `createSuscriptionDate` | `$em->automations('automationUuid')->triggers->createSuscriptionDate($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/suscription_date` | - | `AutomationTrigger.AutomationTriggerSuscriptionDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_subscription_date` |
| `createTimeSinceLastPurchase` | `$em->automations('automationUuid')->triggers->createTimeSinceLastPurchase($body)` | `POST` | `/automations/{automationUuid}/automation_triggers/time_since_last_purchase` | - | `AutomationTrigger.AutomationTriggerTimeSinceLastPurchase-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `create_automation_trigger_time_since_last_purchase` |
| `updateAbandonedCart` | `$em->automations('automationUuid')->triggers->updateAbandonedCart('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/abandoned_cart` | - | `AutomationTrigger.AutomationTriggerAbandonedCart-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_abandoned_cart` |
| `updateAdminManual` | `$em->automations('automationUuid')->triggers->updateAdminManual('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/admin_manual` | - | `AutomationTrigger.AutomationTriggerAdminManual-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_admin_manual` |
| `updateAniversaryDate` | `$em->automations('automationUuid')->triggers->updateAniversaryDate('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/aniversary_date` | - | `AutomationTrigger.AutomationTriggerAniversaryDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_anniversary_date` |
| `updateBuyAProduct` | `$em->automations('automationUuid')->triggers->updateBuyAProduct('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/buy_a_product` | - | `AutomationTrigger.AutomationTriggerBuyAProduct-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_buy_a_product` |
| `updateClickOnCampaign` | `$em->automations('automationUuid')->triggers->updateClickOnCampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/click_on_campaign` | - | `AutomationTrigger.AutomationTriggerClickOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_click_on_campaign` |
| `updateClickOnCampaignLink` | `$em->automations('automationUuid')->triggers->updateClickOnCampaignLink('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/click_on_campaign_link` | - | `AutomationTrigger.AutomationTriggerClickOnCampaignLink-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_click_on_campaign_link` |
| `updateContactAddedToGroup` | `$em->automations('automationUuid')->triggers->updateContactAddedToGroup('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/contact_added_to_group` | - | `AutomationTrigger.AutomationTriggerContactAddedToGroup-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_contact_added_to_group` |
| `updateContactRemovedFromGroup` | `$em->automations('automationUuid')->triggers->updateContactRemovedFromGroup('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/contact_removed_from_group` | - | `AutomationTrigger.AutomationTriggerContactRemovedFromGroup-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_contact_removed_from_group` |
| `updateContactSubscribed` | `$em->automations('automationUuid')->triggers->updateContactSubscribed('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/contact_subscribed` | - | `AutomationTrigger.AutomationTriggerContactSubscribed-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_contact_subscribed` |
| `updateCustomApi` | `$em->automations('automationUuid')->triggers->updateCustomApi('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/custom_api` | - | `AutomationTrigger.AutomationTriggerCustomApi-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_custom_api` |
| `updateEnable` | `$em->automations('automationUuid')->triggers->updateEnable('uuid')` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/enable` | - | - | `AutomationTrigger-automation_trigger.read` | `enable_automation_trigger` |
| `updateFormCompleted` | `$em->automations('automationUuid')->triggers->updateFormCompleted('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/form_completed` | - | `AutomationTrigger.AutomationTriggerFormCompleted-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_form_completed` |
| `updateNotClickOnCampaign` | `$em->automations('automationUuid')->triggers->updateNotClickOnCampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/not_click_on_campaign` | - | `AutomationTrigger.AutomationTriggerNotClickOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_not_click_on_campaign` |
| `updateNotOpenOnCampaign` | `$em->automations('automationUuid')->triggers->updateNotOpenOnCampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/not_open_on_campaign` | - | `AutomationTrigger.AutomationTriggerNotOpenOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_not_open_on_campaign` |
| `updateOpenOnCampaign` | `$em->automations('automationUuid')->triggers->updateOpenOnCampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/open_on_campaign` | - | `AutomationTrigger.AutomationTriggerOpenOnCampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_open_on_campaign` |
| `updateOrderCancelled` | `$em->automations('automationUuid')->triggers->updateOrderCancelled('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/order_cancelled` | - | `AutomationTrigger.AutomationTriggerOrderCancelled-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_order_cancelled` |
| `updateOrderPaid` | `$em->automations('automationUuid')->triggers->updateOrderPaid('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/order_paid` | - | `AutomationTrigger.AutomationTriggerOrderPaid-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_order_paid` |
| `updateOrderProcessed` | `$em->automations('automationUuid')->triggers->updateOrderProcessed('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/order_processed` | - | `AutomationTrigger.AutomationTriggerOrderProcessed-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_order_processed` |
| `updateOrderRefunded` | `$em->automations('automationUuid')->triggers->updateOrderRefunded('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/order_refunded` | - | `AutomationTrigger.AutomationTriggerOrderRefunded-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_order_refunded` |
| `updateOrderShipped` | `$em->automations('automationUuid')->triggers->updateOrderShipped('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/order_shipped` | - | `AutomationTrigger.AutomationTriggerOrderShipped-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_order_shipped` |
| `updatePause` | `$em->automations('automationUuid')->triggers->updatePause('uuid')` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/pause` | - | - | `AutomationTrigger-automation_trigger.read` | `pause_automation_trigger` |
| `updatePaymentReminder` | `$em->automations('automationUuid')->triggers->updatePaymentReminder('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/payment_reminder` | - | `AutomationTrigger.AutomationTriggerPaymentReminder-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_payment_reminder` |
| `updateSendACampaign` | `$em->automations('automationUuid')->triggers->updateSendACampaign('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/send_a_campaign` | - | `AutomationTrigger.AutomationTriggerSendACampaign-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_send_a_campaign` |
| `updateSpecificDate` | `$em->automations('automationUuid')->triggers->updateSpecificDate('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/specific_date` | - | `AutomationTrigger.AutomationTriggerSpecificDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_specific_date` |
| `updateSuscriberRevalidation` | `$em->automations('automationUuid')->triggers->updateSuscriberRevalidation('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/suscriber_revalidation` | - | `AutomationTrigger.AutomationTriggerSuscriberRevalidation-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_subscriber_revalidation` |
| `updateSuscriptionDate` | `$em->automations('automationUuid')->triggers->updateSuscriptionDate('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/suscription_date` | - | `AutomationTrigger.AutomationTriggerSuscriptionDate-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_subscription_date` |
| `updateTimeSinceLastPurchase` | `$em->automations('automationUuid')->triggers->updateTimeSinceLastPurchase('uuid', $body)` | `PUT` | `/automations/{automationUuid}/automation_triggers/{uuid}/time_since_last_purchase` | - | `AutomationTrigger.AutomationTriggerTimeSinceLastPurchase-automation_trigger.write` | `AutomationTrigger-automation_trigger.read` | `update_automation_trigger_time_since_last_purchase` |

### <a id="batchOperations"></a>`batchOperations`

- Access: `$em->batchOperations`
- API path: `/batch_operations`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->batchOperations->list($query)` | `GET` | `/batch_operations` | page?: int, itemsPerPage?: int | - | `Page<BatchOperation-batch_operation.read>` | `list_batch_operations` |
| `create` | `$em->batchOperations->create($body)` | `POST` | `/batch_operations` | - | `BatchOperation-batch_operation.write` | `BatchOperation-batch_operation.read` | `create_batch_operation` |
| `get` | `$em->batchOperations->get('uuid')` | `GET` | `/batch_operations/{uuid}` | - | - | `BatchOperation-batch_operation.read` | `get_batch_operation` |
| `delete` | `$em->batchOperations->delete('uuid')` | `DELETE` | `/batch_operations/{uuid}` | - | - | `void` | `delete_batch_operation` |
| `regenerateResponseBodyUrl` | `$em->batchOperations->regenerateResponseBodyUrl('uuid')` | `PUT` | `/batch_operations/{uuid}/actions/regenerate_response_body_url` | - | - | `BatchOperationResource` | `regenerate_response_body_url` |
| `getErrors` | `$em->batchOperations->getErrors('uuid')` | `GET` | `/batch_operations/{uuid}/errors` | - | - | `BatchOperationResource.BatchOperationErrorsResource-batch_operation_errors.read` | `get_batch_operation_errors` |

### <a id="bookingCalendars"></a>`bookingCalendars`

- Access: `$em->bookingCalendars`
- API path: `/booking_calendars`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->bookingCalendars->list($query)` | `GET` | `/booking_calendars` | - | - | `Page<BookingCalendar-booking_calendar.read>` | `list_booking_calendars` |

### <a id="bookingEmailSenders"></a>`bookingEmailSenders`

- Access: `$em->bookingEmailSenders`
- API path: `/booking_email_senders`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->bookingEmailSenders->get()` | `GET` | `/booking_email_senders` | - | - | `BookingEmailSenderCatalog-booking_email_sender_catalog.read` | `list_booking_email_senders` |

### <a id="bookingFields"></a>`bookingFields`

- Access: `$em->bookingFields`
- API path: `/booking_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->bookingFields->list($query)` | `GET` | `/booking_fields` | - | - | `Page<BookingField-booking_field.read>` | `list_booking_fields` |

### <a id="bookingPageImages"></a>`bookingPageImages`

- Access: `$em->bookingPageImages`
- API path: `/booking_page_images`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->bookingPageImages->create()` | `POST` | `/booking_page_images` | - | - | `BookingPageImage-booking_page_image.read` | `upload_booking_page_image` |

### <a id="bookingPages"></a>`bookingPages`

- Access: `$em->bookingPages`
- API path: `/booking_pages`
- Child resources: `emailDesigns`, `offers`, `sharingCandidates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->bookingPages->list($query)` | `GET` | `/booking_pages` | state?: string, page?: int, itemsPerPage?: int | - | `Page<BookingPage-booking_page.read>` | `list_booking_pages` |
| `create` | `$em->bookingPages->create($body)` | `POST` | `/booking_pages` | - | `BookingPage.BookingPageCreateInput` | `BookingPage-booking_page.read` | `create_booking_page` |
| `get` | `$em->bookingPages->get('uuid')` | `GET` | `/booking_pages/{uuid}` | - | - | `BookingPage-booking_page.read` | `get_booking_page` |
| `update` | `$em->bookingPages->update('uuid', $body)` | `PUT` | `/booking_pages/{uuid}` | - | `BookingPage.BookingPageUpdateInput` | `BookingPage-booking_page.read` | `update_booking_page` |
| `archive` | `$em->bookingPages->archive('uuid', $body)` | `POST` | `/booking_pages/{uuid}/actions/archive` | - | `BookingPage.BookingPageStateInput` | `BookingPage-booking_page.read` | `archive_booking_page` |
| `pause` | `$em->bookingPages->pause('uuid', $body)` | `POST` | `/booking_pages/{uuid}/actions/pause` | - | `BookingPage.BookingPageStateInput` | `BookingPage-booking_page.read` | `pause_booking_page` |
| `publish` | `$em->bookingPages->publish('uuid', $body)` | `POST` | `/booking_pages/{uuid}/actions/publish` | - | `BookingPage.BookingPageStateInput` | `BookingPage-booking_page.read` | `publish_booking_page` |
| `getAvailability` | `$em->bookingPages->getAvailability('uuid', from: 'from', to: 'to', duration: 1, timeZone: 'timeZone')` | `GET` | `/booking_pages/{uuid}/availability` | from: string, to: string, duration: int, time_zone: string | - | `BookingPageAvailability-booking_page_availability.read` | `get_booking_page_availability` |
| `getEmailSettings` | `$em->bookingPages->getEmailSettings('uuid')` | `GET` | `/booking_pages/{uuid}/email_settings` | - | - | `BookingEmailSettings-booking_email_settings.read` | `get_booking_email_settings` |
| `updateEmailSettings` | `$em->bookingPages->updateEmailSettings('uuid', $body)` | `PUT` | `/booking_pages/{uuid}/email_settings` | - | `BookingEmailSettings.BookingEmailSettingsInput` | `BookingEmailSettings-booking_email_settings.read` | `update_booking_email_settings` |
| `updateSharing` | `$em->bookingPages->updateSharing('uuid', $body)` | `PUT` | `/booking_pages/{uuid}/sharing` | - | `BookingPage.BookingPageSharingInput` | `BookingPage-booking_page.read` | `set_booking_page_sharing` |

### <a id="bookingPages.emailDesigns"></a>`bookingPages.emailDesigns`

- Access: `$em->bookingPages('uuid')->emailDesigns`
- API path: `/booking_pages/{uuid}/email_designs`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `restoreDefault` | `$em->bookingPages('uuid')->emailDesigns->restoreDefault('type', $body)` | `POST` | `/booking_pages/{uuid}/email_designs/{type}/actions/restore_default` | - | `BookingEmailDesign.BookingEmailRestoreInput` | `BookingEmailDesign-booking_email_design.read` | `restore_booking_email_default` |

### <a id="bookingPages.offers"></a>`bookingPages.offers`

- Access: `$em->bookingPages('uuid')->offers`
- API path: `/booking_pages/{uuid}/offers`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->bookingPages('uuid')->offers->create($body)` | `POST` | `/booking_pages/{uuid}/offers` | - | `BookingOffer.BookingOfferInput` | `BookingOffer-booking_offer.read` | `create_booking_offer` |

### <a id="bookingPages.sharingCandidates"></a>`bookingPages.sharingCandidates`

- Access: `$em->bookingPages('uuid')->sharingCandidates`
- API path: `/booking_pages/{uuid}/sharing_candidates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->bookingPages('uuid')->sharingCandidates->list($query)` | `GET` | `/booking_pages/{uuid}/sharing_candidates` | page?: int, itemsPerPage?: int | - | `Page<BookingPageSharingCandidate-booking_page_sharing_candidate.read>` | `list_booking_page_sharing_candidates` |

### <a id="campaigns"></a>`campaigns`

- Access: `$em->campaigns`
- API path: `/campaigns`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->campaigns->list($query)` | `GET` | `/campaigns` | page?: int, itemsPerPage?: int, title?: string, status?: string, type?: string, hash?: string, audience?: string, order[created_at]?: string, order[updated_at]?: string, order[status]?: string, order[started_at]?: string, order[finished_at]?: string | - | `Page<Campaign-campaign.read>` | `list_campaigns` |
| `create` | `$em->campaigns->create($body)` | `POST` | `/campaigns` | - | `Campaign-campaign.write` | `Campaign-campaign.read` | `create_campaign` |
| `get` | `$em->campaigns->get('uuid')` | `GET` | `/campaigns/{uuid}` | - | - | `Campaign-campaign.read_campaign.read.detail` | `get_campaign` |
| `update` | `$em->campaigns->update('uuid', $body)` | `PUT` | `/campaigns/{uuid}` | - | `Campaign-campaign.write` | `Campaign-campaign.read` | `update_campaign` |
| `delete` | `$em->campaigns->delete('uuid')` | `DELETE` | `/campaigns/{uuid}` | - | - | `void` | `delete_campaign` |
| `duplicate` | `$em->campaigns->duplicate('uuid', $body)` | `POST` | `/campaigns/{uuid}/actions/duplicate` | - | `Campaign.CampaignDuplicateInput-campaign.write_duplicate` | `Campaign-campaign.read` | `duplicate_campaign` |
| `schedule` | `$em->campaigns->schedule('uuid', $body)` | `PUT` | `/campaigns/{uuid}/actions/schedule` | - | `Campaign.CampaignSendInput-campaign.write_schedule` | `array` | `schedule_campaign` |
| `selectSurvey` | `$em->campaigns->selectSurvey('uuid', $body)` | `PUT` | `/campaigns/{uuid}/actions/select_survey` | - | `Campaign.CampaignSelectSurveyInput-campaign.write` | `Campaign.CampaignSelectSurveyOutput-campaign.read` | `select_campaign_survey` |
| `sendNow` | `$em->campaigns->sendNow('uuid', $body)` | `PUT` | `/campaigns/{uuid}/actions/send_now` | - | `Campaign.CampaignSendInput-campaign.write_send` | `array` | `send_campaign_now` |
| `sendTest` | `$em->campaigns->sendTest('uuid', $body)` | `PUT` | `/campaigns/{uuid}/actions/send_test` | - | `Campaign.CampaignSendTestInput-campaign.write_send_test` | `array` | `send_campaign_test` |
| `unschedule` | `$em->campaigns->unschedule('uuid')` | `PUT` | `/campaigns/{uuid}/actions/unschedule` | - | - | `array` | `unschedule_campaign` |
| `createRevalidation` | `$em->campaigns->createRevalidation($body)` | `POST` | `/campaigns/revalidation` | - | `Campaign.CampaignRevalidationInput-campaign.write.create_campaign_revalidation` | `Campaign-campaign.read` | `create_campaign_revalidation` |
| `createSurvey` | `$em->campaigns->createSurvey($body)` | `POST` | `/campaigns/survey` | - | `Campaign.CampaignSurveyInput-campaign.write.create_campaign_survey` | `Campaign-campaign.read_campaign.read.detail` | `create_campaign_survey` |
| `createTestAbSender` | `$em->campaigns->createTestAbSender($body)` | `POST` | `/campaigns/test_ab/sender` | - | `Campaign.CampaignTestABSenderInput-campaign.write.test_ab_sender` | `Campaign-campaign.read` | `create_campaign_test_ab_sender` |
| `createTestAbSubject` | `$em->campaigns->createTestAbSubject($body)` | `POST` | `/campaigns/test_ab/subject` | - | `Campaign.CampaignTestABSubjectInput-campaign.write.test_ab_subject` | `Campaign-campaign.read` | `create_campaign_test_ab_subject` |
| `createTestAbTemplate` | `$em->campaigns->createTestAbTemplate($body)` | `POST` | `/campaigns/test_ab/template` | - | `Campaign.CampaignTestABTemplateInput-campaign.write.test_ab_template` | `Campaign-campaign.read` | `create_campaign_test_ab_template` |
| `getReport` | `$em->campaigns->getReport('uuid')` | `GET` | `/campaigns/{uuid}/report` | - | - | `CampaignReport-campaign_report.read` | `get_campaign_report` |

### <a id="companies"></a>`companies`

- Access: `$em->companies`
- API path: `/companies`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->companies->list($query)` | `GET` | `/companies` | page?: int, itemsPerPage?: int, name?: string, domain?: string, owner?: string, country_code?: string, city?: string, company_type?: string, industry?: string, record_source?: string, order[name]?: string | - | `Page<Company-company.list>` | `list_companies` |
| `create` | `$em->companies->create($body)` | `POST` | `/companies` | - | `Company.CompanyCreateInput` | `Company-company.list_company.detail` | `create_company` |
| `get` | `$em->companies->get('uuid')` | `GET` | `/companies/{uuid}` | - | - | `Company-company.list_company.detail` | `get_company` |
| `update` | `$em->companies->update('uuid', $body)` | `PUT` | `/companies/{uuid}` | - | `Company.CompanyUpdateInput` | `Company-company.list_company.detail` | `update_company` |
| `delete` | `$em->companies->delete('uuid')` | `DELETE` | `/companies/{uuid}` | - | - | `void` | `delete_company` |

### <a id="companyAttributes"></a>`companyAttributes`

- Access: `$em->companyAttributes`
- API path: `/company_attributes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->companyAttributes->list($query)` | `GET` | `/company_attributes` | - | - | `Page<CompanyAttribute-company_attribute.read>` | `list_company_attributes` |
| `create` | `$em->companyAttributes->create($body)` | `POST` | `/company_attributes` | - | `CompanyAttribute.CompanyAttributeCreateInput` | `CompanyAttribute-company_attribute.read` | `create_company_attribute` |
| `get` | `$em->companyAttributes->get('uuid')` | `GET` | `/company_attributes/{uuid}` | - | - | `CompanyAttribute-company_attribute.read` | `get_company_attribute` |
| `update` | `$em->companyAttributes->update('uuid', $body)` | `PUT` | `/company_attributes/{uuid}` | - | `CompanyAttribute.CompanyAttributeUpdateInput` | `CompanyAttribute-company_attribute.read` | `update_company_attribute` |
| `archive` | `$em->companyAttributes->archive('uuid', $body)` | `PUT` | `/company_attributes/{uuid}/actions/archive` | - | `CompanyAttribute.CompanyAttributeVersionInput` | `CompanyAttribute-company_attribute.read` | `archive_company_attribute` |
| `restore` | `$em->companyAttributes->restore('uuid', $body)` | `PUT` | `/company_attributes/{uuid}/actions/restore` | - | `CompanyAttribute.CompanyAttributeVersionInput` | `CompanyAttribute-company_attribute.read` | `restore_company_attribute` |

### <a id="companyFilterFields"></a>`companyFilterFields`

- Access: `$em->companyFilterFields`
- API path: `/company_filter_fields`
- Child resources: `suggestions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->companyFilterFields->list($query)` | `GET` | `/company_filter_fields` | search?: string, category?: string | - | `Page<CompanyFilterField-company_filter_field.read>` | `list_company_filter_fields` |
| `get` | `$em->companyFilterFields->get('fieldId')` | `GET` | `/company_filter_fields/{fieldId}` | - | - | `CompanyFilterField-company_filter_field.read` | `get_company_filter_field` |

### <a id="companyFilterFields.suggestions"></a>`companyFilterFields.suggestions`

- Access: `$em->companyFilterFields('fieldId')->suggestions`
- API path: `/company_filter_fields/{fieldId}/suggestions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->companyFilterFields('fieldId')->suggestions->list($query)` | `GET` | `/company_filter_fields/{fieldId}/suggestions` | - | - | `Page<CompanyFilterFieldSuggestion-company_filter_field_suggestion.read>` | `list_company_filter_field_suggestions` |

### <a id="companyIndustries"></a>`companyIndustries`

- Access: `$em->companyIndustries`
- API path: `/company_industries`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->companyIndustries->list($query)` | `GET` | `/company_industries` | - | - | `Page<CompanyIndustry-company_industry.read>` | `list_company_industries` |

### <a id="contactAttributes"></a>`contactAttributes`

- Access: `$em->contactAttributes`
- API path: `/contact_attributes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contactAttributes->list($query)` | `GET` | `/contact_attributes` | - | - | `Page<ContactAttribute-contact_attribute.read>` | `list_contact_attributes` |
| `create` | `$em->contactAttributes->create($body)` | `POST` | `/contact_attributes` | - | `ContactAttribute.ContactAttributeCreateInput` | `ContactAttribute-contact_attribute.read` | `create_contact_attribute` |
| `get` | `$em->contactAttributes->get('uuid')` | `GET` | `/contact_attributes/{uuid}` | - | - | `ContactAttribute-contact_attribute.read` | `get_contact_attribute` |
| `update` | `$em->contactAttributes->update('uuid', $body)` | `PUT` | `/contact_attributes/{uuid}` | - | `ContactAttribute.ContactAttributeUpdateInput` | `ContactAttribute-contact_attribute.read` | `update_contact_attribute` |
| `archive` | `$em->contactAttributes->archive('uuid', $body)` | `PUT` | `/contact_attributes/{uuid}/actions/archive` | - | `ContactAttribute.ContactAttributeVersionInput` | `ContactAttribute-contact_attribute.read` | `archive_contact_attribute` |
| `restore` | `$em->contactAttributes->restore('uuid', $body)` | `PUT` | `/contact_attributes/{uuid}/actions/restore` | - | `ContactAttribute.ContactAttributeVersionInput` | `ContactAttribute-contact_attribute.read` | `restore_contact_attribute` |

### <a id="contactFilterFields"></a>`contactFilterFields`

- Access: `$em->contactFilterFields`
- API path: `/contact_filter_fields`
- Child resources: `suggestions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contactFilterFields->list($query)` | `GET` | `/contact_filter_fields` | search?: string, category?: string, usable_in?: string | - | `Page<ContactFilterField-contact_filter_field.read>` | `list_contact_filter_fields` |
| `get` | `$em->contactFilterFields->get('fieldId', usableIn: 'usableIn')` | `GET` | `/contact_filter_fields/{fieldId}` | usable_in?: string | - | `ContactFilterField-contact_filter_field.read` | `get_contact_filter_field` |

### <a id="contactFilterFields.suggestions"></a>`contactFilterFields.suggestions`

- Access: `$em->contactFilterFields('fieldId')->suggestions`
- API path: `/contact_filter_fields/{fieldId}/suggestions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contactFilterFields('fieldId')->suggestions->list($query)` | `GET` | `/contact_filter_fields/{fieldId}/suggestions` | - | - | `Page<ContactFilterFieldSuggestion-contact_filter_field_suggestion.read>` | `list_contact_filter_field_suggestions` |

### <a id="contacts"></a>`contacts`

- Access: `$em->contacts`
- API path: `/contacts`
- Child resources: `audienceMemberships`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contacts->list($query)` | `GET` | `/contacts` | page?: int, itemsPerPage?: int, search?: string, company?: string, exclude_company?: string | - | `Page<Contact-contact.read>` | `list_contacts` |
| `create` | `$em->contacts->create($body)` | `POST` | `/contacts` | - | `Contact.ContactCreateInput` | `Contact-contact.read` | `create_contact` |
| `get` | `$em->contacts->get('uuid')` | `GET` | `/contacts/{uuid}` | - | - | `Contact-contact.read` | `get_contact` |
| `update` | `$em->contacts->update('uuid', $body)` | `PUT` | `/contacts/{uuid}` | - | `Contact.ContactUpdateInput` | `Contact-contact.read` | `update_contact` |
| `delete` | `$em->contacts->delete('uuid')` | `DELETE` | `/contacts/{uuid}` | - | - | `void` | `delete_contact` |
| `count` | `$em->contacts->count($body)` | `POST` | `/contacts/actions/count` | - | `ContactCount.ContactCountInput` | `ContactCount-contact_count.read` | `count_contacts` |
| `search` | `$em->contacts->search($body)` | `POST` | `/contacts/actions/search` | - | `ContactSearch.ContactSearchInput` | `ContactSearch-contact_search.read_contact.read` | `search_contacts` |
| `getEmailOptOut` | `$em->contacts->getEmailOptOut('contactUuid')` | `GET` | `/contacts/{contactUuid}/email_opt_out` | - | - | `ContactEmailOptOut-contact_email_opt_out.read` | `get_contact_email_opt_out` |
| `updateEmailOptOut` | `$em->contacts->updateEmailOptOut('contactUuid')` | `DELETE` | `/contacts/{contactUuid}/email_opt_out` | - | - | `array` | `delete_contact_email_opt_out` |

### <a id="contacts.audienceMemberships"></a>`contacts.audienceMemberships`

- Access: `$em->contacts('contactUuid')->audienceMemberships`
- API path: `/contacts/{contactUuid}/audience_memberships`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contacts('contactUuid')->audienceMemberships->list($query)` | `GET` | `/contacts/{contactUuid}/audience_memberships` | - | - | `Page<ContactAudienceMembership-contact_audience_membership.read>` | `list_contact_audience_memberships` |
| `update` | `$em->contacts('contactUuid')->audienceMemberships->update('audienceUuid', $body, disableDoubleOptIn: true, disableWelcomeEmail: true, disableSmsDoubleOptIn: true)` | `PUT` | `/contacts/{contactUuid}/audience_memberships/{audienceUuid}` | disable_double_opt_in?: bool, disable_welcome_email?: bool, disable_sms_double_opt_in?: bool | `ContactAudienceMembership.ContactMembershipChannelsInput` | `ContactAudienceMembership-contact_audience_membership.read` | `subscribe_contact_to_audience` |
| `delete` | `$em->contacts('contactUuid')->audienceMemberships->delete('audienceUuid')` | `DELETE` | `/contacts/{contactUuid}/audience_memberships/{audienceUuid}` | - | - | `void` | `delete_contact_audience_membership` |
| `unsubscribe` | `$em->contacts('contactUuid')->audienceMemberships->unsubscribe('audienceUuid', $body)` | `PUT` | `/contacts/{contactUuid}/audience_memberships/{audienceUuid}/actions/unsubscribe` | - | `ContactAudienceMembership.ContactMembershipChannelsInput.unsubscribe_contact_from_audience` | `ContactAudienceMembership-contact_audience_membership.read` | `unsubscribe_contact_from_audience` |

### <a id="contactSegments"></a>`contactSegments`

- Access: `$em->contactSegments`
- API path: `/contact_segments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contactSegments->list($query)` | `GET` | `/contact_segments` | page?: int, itemsPerPage?: int | - | `Page<ContactSegment-contact_segment.read>` | `list_contact_segments` |
| `create` | `$em->contactSegments->create($body)` | `POST` | `/contact_segments` | - | `ContactSegment.ContactSegmentCreateInput` | `ContactSegment-contact_segment.read` | `create_contact_segment` |
| `get` | `$em->contactSegments->get('uuid')` | `GET` | `/contact_segments/{uuid}` | - | - | `ContactSegment-contact_segment.read` | `get_contact_segment` |
| `update` | `$em->contactSegments->update('uuid', $body)` | `PUT` | `/contact_segments/{uuid}` | - | `ContactSegment.ContactSegmentUpdateInput` | `ContactSegment-contact_segment.read` | `update_contact_segment` |
| `delete` | `$em->contactSegments->delete('uuid', expectedVersion: 1)` | `DELETE` | `/contact_segments/{uuid}` | expected_version?: int | - | `void` | `delete_contact_segment` |

### <a id="contactTags"></a>`contactTags`

- Access: `$em->contactTags`
- API path: `/contact_tags`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->contactTags->list($query)` | `GET` | `/contact_tags` | search?: string, page?: int, itemsPerPage?: int | - | `Page<ContactTag-contact_tag.read>` | `list_contact_tags` |

### <a id="dataManagers"></a>`dataManagers`

- Access: `$em->dataManagers`
- API path: `/data_managers`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->dataManagers->list($query)` | `GET` | `/data_managers` | page?: int, itemsPerPage?: int | - | `Page<DataManager-data_manager.read>` | `list_data_managers` |
| `create` | `$em->dataManagers->create($body)` | `POST` | `/data_managers` | - | `DataManager-data_manager.write` | `DataManager-data_manager.read` | `create_data_manager` |
| `get` | `$em->dataManagers->get('uuid')` | `GET` | `/data_managers/{uuid}` | - | - | `DataManager-data_manager.read` | `get_data_manager` |
| `update` | `$em->dataManagers->update('uuid', $body)` | `PUT` | `/data_managers/{uuid}` | - | `DataManager-data_manager.write` | `DataManager-data_manager.read` | `update_data_manager` |
| `delete` | `$em->dataManagers->delete('uuid')` | `DELETE` | `/data_managers/{uuid}` | - | - | `void` | `delete_data_manager` |

### <a id="designSettings"></a>`designSettings`

- Access: `$em->designSettings`
- API path: `/design_settings`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->designSettings->list($query)` | `GET` | `/design_settings` | page?: int, itemsPerPage?: int | - | `Page<DesignSetting-design_setting.read>` | `list_design_settings` |
| `create` | `$em->designSettings->create($body)` | `POST` | `/design_settings` | - | `DesignSetting-design_setting.create.create_design_setting` | `DesignSetting-design_setting.read` | `create_design_setting` |
| `get` | `$em->designSettings->get('uuid')` | `GET` | `/design_settings/{uuid}` | - | - | `DesignSetting-design_setting.read` | `get_design_setting` |
| `update` | `$em->designSettings->update('uuid', $body)` | `PUT` | `/design_settings/{uuid}` | - | `DesignSetting-design_setting.write.update_design_setting` | `DesignSetting-design_setting.read` | `update_design_setting` |
| `delete` | `$em->designSettings->delete('uuid')` | `DELETE` | `/design_settings/{uuid}` | - | - | `void` | `delete_design_setting` |
| `createFromUrl` | `$em->designSettings->createFromUrl($body)` | `POST` | `/design_settings/from_url` | - | `DesignSetting.CreateFromUrlInput-design_setting.from_url` | `DesignSetting-design_setting.read` | `create_design_setting_from_url` |

### <a id="emailAccessGrantees"></a>`emailAccessGrantees`

- Access: `$em->emailAccessGrantees`
- API path: `/email_access_grantees`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailAccessGrantees->list($query)` | `GET` | `/email_access_grantees` | - | - | `Page<EmailAccessGrantee-email_access_grantee.read>` | `list_email_access_grantees` |

### <a id="emailAttachments"></a>`emailAttachments`

- Access: `$em->emailAttachments`
- API path: `/email_attachments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `update` | `$em->emailAttachments->update('uuid')` | `PUT` | `/email_attachments/{uuid}` | - | - | `EmailAttachment-email_attachment.read` | `upload_email_attachment` |

### <a id="emailBatches"></a>`emailBatches`

- Access: `$em->emailBatches`
- API path: `/email_batches`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->emailBatches->get('uuid')` | `GET` | `/email_batches/{uuid}` | - | - | `EmailBatch-email_batch.read` | `get_email_batch` |
| `cancel` | `$em->emailBatches->cancel('uuid')` | `PUT` | `/email_batches/{uuid}/actions/cancel` | - | - | `EmailBatch-email_batch.read` | `cancel_email_batch` |
| `schedule` | `$em->emailBatches->schedule($body)` | `POST` | `/email_batches/actions/schedule` | - | `EmailBatch.EmailBatchScheduleInput` | `EmailBatch-email_batch.read` | `schedule_email_batch` |
| `send` | `$em->emailBatches->send($body)` | `POST` | `/email_batches/actions/send` | - | `EmailBatch.EmailBatchSendInput` | `EmailBatch-email_batch.read` | `send_email_batch` |
| `sendNow` | `$em->emailBatches->sendNow('uuid')` | `PUT` | `/email_batches/{uuid}/actions/send_now` | - | - | `EmailBatch-email_batch.read` | `send_queued_email_batch_now` |

### <a id="emailDrafts"></a>`emailDrafts`

- Access: `$em->emailDrafts`
- API path: `/email_drafts`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailDrafts->list($query)` | `GET` | `/email_drafts` | - | - | `Page<EmailDraft-email_draft.list>` | `list_email_drafts` |
| `create` | `$em->emailDrafts->create($body)` | `POST` | `/email_drafts` | - | `EmailDraft.EmailDraftCreateInput` | `EmailDraft-email_draft.list` | `create_email_draft` |
| `get` | `$em->emailDrafts->get('uuid')` | `GET` | `/email_drafts/{uuid}` | - | - | `EmailDraft-email_draft.read` | `get_email_draft` |
| `update` | `$em->emailDrafts->update('uuid', $body)` | `PUT` | `/email_drafts/{uuid}` | - | `EmailDraft.EmailDraftUpdateInput` | `EmailDraft-email_draft.list` | `update_email_draft` |
| `delete` | `$em->emailDrafts->delete('uuid')` | `DELETE` | `/email_drafts/{uuid}` | - | - | `void` | `delete_email_draft` |

### <a id="emailMailboxes"></a>`emailMailboxes`

- Access: `$em->emailMailboxes`
- API path: `/email_mailboxes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailMailboxes->list($query)` | `GET` | `/email_mailboxes` | - | - | `Page<EmailMailbox-email_mailbox.read>` | `list_email_mailboxes` |

### <a id="emailPersonalizationPreviews"></a>`emailPersonalizationPreviews`

- Access: `$em->emailPersonalizationPreviews`
- API path: `/email_personalization_previews`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->emailPersonalizationPreviews->create($body)` | `POST` | `/email_personalization_previews` | - | `EmailPersonalizationPreview.EmailPersonalizationPreviewInput` | `EmailPersonalizationPreview-email_personalization_preview.read` | `preview_email_personalization` |

### <a id="emailPersonalizationTags"></a>`emailPersonalizationTags`

- Access: `$em->emailPersonalizationTags`
- API path: `/email_personalization_tags`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailPersonalizationTags->list($query)` | `GET` | `/email_personalization_tags` | contact?: string, company?: string, opportunity?: string | - | `Page<EmailPersonalizationTag-email_personalization_tag.read>` | `list_email_personalization_tags` |

### <a id="emailRecipientCandidates"></a>`emailRecipientCandidates`

- Access: `$em->emailRecipientCandidates`
- API path: `/email_recipient_candidates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailRecipientCandidates->list($query)` | `GET` | `/email_recipient_candidates` | company?: string, opportunity?: string, search?: string, page?: int, itemsPerPage?: int | - | `Page<EmailRecipientCandidate-email_recipient_candidate.read>` | `list_email_recipient_candidates` |

### <a id="emailRecipientChecks"></a>`emailRecipientChecks`

- Access: `$em->emailRecipientChecks`
- API path: `/email_recipient_checks`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->emailRecipientChecks->create($body)` | `POST` | `/email_recipient_checks` | - | `EmailRecipientCheck.EmailRecipientCheckInput` | `EmailRecipientCheck-email_recipient_check.read` | `check_email_recipients` |

### <a id="emails"></a>`emails`

- Access: `$em->emails`
- API path: `/emails`
- Child resources: `attachments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emails->list($query)` | `GET` | `/emails` | contact?: string, company?: string, opportunity?: string, search?: string, occurred_from?: string, occurred_to?: string, direction?: string, mailbox?: string, itemsPerPage?: int, cursor[gt]?: string | - | `Page<Email-email.list>` | `list_emails` |
| `get` | `$em->emails->get('uuid', contact: 'contact', company: 'company', opportunity: 'opportunity')` | `GET` | `/emails/{uuid}` | contact?: string, company?: string, opportunity?: string | - | `Email-email.read` | `get_email` |
| `getAccessGrants` | `$em->emails->getAccessGrants('uuid', contact: 'contact', company: 'company', opportunity: 'opportunity')` | `GET` | `/emails/{uuid}/access_grants` | contact?: string, company?: string, opportunity?: string | - | `EmailAccessGrants-email_access_grants.read` | `get_email_access_grants` |
| `getInlineImages` | `$em->emails->getInlineImages('uuid', contact: 'contact', company: 'company', opportunity: 'opportunity')` | `GET` | `/emails/{uuid}/inline_images` | contact?: string, company?: string, opportunity?: string | - | `EmailInlineImages-email_inline_images.read` | `get_email_inline_images` |
| `updateAccessGrants` | `$em->emails->updateAccessGrants('uuid', $body, contact: 'contact', company: 'company', opportunity: 'opportunity')` | `PUT` | `/emails/{uuid}/access_grants` | contact?: string, company?: string, opportunity?: string | `EmailAccessGrants.EmailAccessGrantsInput` | `EmailAccessGrants-email_access_grants.read` | `set_email_access_grants` |

### <a id="emails.attachments"></a>`emails.attachments`

- Access: `$em->emails('emailUuid')->attachments`
- API path: `/emails/{emailUuid}/attachments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `getContent` | `$em->emails('emailUuid')->attachments->getContent('uuid', contact: 'contact', company: 'company', opportunity: 'opportunity')` | `GET` | `/emails/{emailUuid}/attachments/{uuid}/content` | contact?: string, company?: string, opportunity?: string | - | `array` | `get_email_attachment_content` |

### <a id="emailSenderLimits"></a>`emailSenderLimits`

- Access: `$em->emailSenderLimits`
- API path: `/email_sender_limits`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSenderLimits->list($query)` | `GET` | `/email_sender_limits` | - | - | `Page<EmailSenderLimit-email_sender_limit.read>` | `list_email_sender_limits` |

### <a id="emailSenders"></a>`emailSenders`

- Access: `$em->emailSenders`
- API path: `/email_senders`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSenders->list($query)` | `GET` | `/email_senders` | - | - | `Page<EmailSender-email_sender.read>` | `list_email_senders` |
| `getSendEstimate` | `$em->emailSenders->getSendEstimate('senderUuid', count: 1, separate: true)` | `GET` | `/email_senders/{senderUuid}/send_estimate` | count: int, separate?: bool | - | `EmailSendEstimate-email_send_estimate.read` | `get_email_send_estimate` |

### <a id="emailSends"></a>`emailSends`

- Access: `$em->emailSends`
- API path: `/email_sends`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSends->list($query)` | `GET` | `/email_sends` | view?: string, contact?: string, company?: string, opportunity?: string | - | `Page<EmailSend-email_send.read>` | `list_email_sends` |
| `get` | `$em->emailSends->get('uuid')` | `GET` | `/email_sends/{uuid}` | - | - | `EmailSend-email_send.read` | `get_email_send` |
| `cancel` | `$em->emailSends->cancel('uuid')` | `PUT` | `/email_sends/{uuid}/actions/cancel` | - | - | `EmailSend-email_send.read` | `cancel_email_send` |
| `cancelAll` | `$em->emailSends->cancelAll()` | `PUT` | `/email_sends/actions/cancel_all` | - | - | `EmailSendCancellation-email_send_cancellation.read` | `cancel_all_email_sends` |
| `discard` | `$em->emailSends->discard('uuid')` | `PUT` | `/email_sends/{uuid}/actions/discard` | - | - | `EmailSend-email_send.read` | `discard_email_send` |
| `reopen` | `$em->emailSends->reopen('uuid')` | `POST` | `/email_sends/{uuid}/actions/reopen` | - | - | `EmailSendReopening-email_send_reopening.read` | `reopen_email_send` |
| `retry` | `$em->emailSends->retry('uuid')` | `PUT` | `/email_sends/{uuid}/actions/retry` | - | - | `EmailSend-email_send.read` | `retry_email_send` |
| `schedule` | `$em->emailSends->schedule($body)` | `POST` | `/email_sends/actions/schedule` | - | `EmailSend.EmailScheduleInput` | `EmailSend-email_send.read` | `schedule_email` |
| `send` | `$em->emailSends->send($body)` | `POST` | `/email_sends/actions/send` | - | `EmailSend.EmailSendInput` | `EmailSend-email_send.read` | `send_email` |
| `sendNow` | `$em->emailSends->sendNow('uuid')` | `PUT` | `/email_sends/{uuid}/actions/send_now` | - | - | `EmailSend-email_send.read` | `send_queued_email_now` |

### <a id="emailSequences"></a>`emailSequences`

- Access: `$em->emailSequences`
- API path: `/email_sequences`
- Child resources: `activity`, `assets`, `enrollments`, `versions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSequences->list($query)` | `GET` | `/email_sequences` | search?: string, status?: string, page?: int, itemsPerPage?: int | - | `Page<EmailSequence-email_sequence.list>` | `list_email_sequences` |
| `listPersonalizationTags` | `$em->emailSequences->listPersonalizationTags($query)` | `GET` | `/email_sequences/personalization_tags` | - | - | `Page<EmailSequencePersonalizationTag-email_sequence_personalization_tag.read>` | `list_email_sequence_personalization_tags` |
| `create` | `$em->emailSequences->create($body)` | `POST` | `/email_sequences` | - | `EmailSequence.EmailSequenceCreateInput` | `EmailSequence-email_sequence.read` | `create_email_sequence` |
| `get` | `$em->emailSequences->get('uuid')` | `GET` | `/email_sequences/{uuid}` | - | - | `EmailSequence-email_sequence.read` | `get_email_sequence` |
| `delete` | `$em->emailSequences->delete('uuid')` | `DELETE` | `/email_sequences/{uuid}` | - | - | `void` | `delete_email_sequence` |
| `archive` | `$em->emailSequences->archive('uuid')` | `PUT` | `/email_sequences/{uuid}/actions/archive` | - | - | `EmailSequence-email_sequence.read` | `archive_email_sequence` |
| `duplicate` | `$em->emailSequences->duplicate('uuid', $body)` | `POST` | `/email_sequences/{uuid}/actions/duplicate` | - | `EmailSequence.EmailSequenceDuplicateInput` | `EmailSequence-email_sequence.read` | `duplicate_email_sequence` |
| `enroll` | `$em->emailSequences->enroll('uuid', $body)` | `POST` | `/email_sequences/{uuid}/actions/enroll` | - | `EmailSequenceEnrollmentRun.EmailSequenceEnrollInput` | `EmailSequenceEnrollmentRun-email_sequence_enrollment_run.read` | `enroll_contacts_in_email_sequence` |
| `pause` | `$em->emailSequences->pause('uuid')` | `PUT` | `/email_sequences/{uuid}/actions/pause` | - | - | `EmailSequence-email_sequence.read` | `pause_email_sequence` |
| `publish` | `$em->emailSequences->publish('uuid', $body)` | `POST` | `/email_sequences/{uuid}/actions/publish` | - | `EmailSequence.EmailSequencePublishInput` | `EmailSequence-email_sequence.read` | `publish_email_sequence` |
| `reactivate` | `$em->emailSequences->reactivate('uuid')` | `PUT` | `/email_sequences/{uuid}/actions/reactivate` | - | - | `EmailSequence-email_sequence.read` | `reactivate_email_sequence` |
| `restore` | `$em->emailSequences->restore('uuid')` | `PUT` | `/email_sequences/{uuid}/actions/restore` | - | - | `EmailSequence-email_sequence.read` | `restore_email_sequence` |
| `resume` | `$em->emailSequences->resume('uuid')` | `PUT` | `/email_sequences/{uuid}/actions/resume` | - | - | `EmailSequence-email_sequence.read` | `resume_email_sequence` |
| `getStatistics` | `$em->emailSequences->getStatistics('uuid', timezone: 'timezone')` | `GET` | `/email_sequences/{uuid}/statistics` | timezone?: string | - | `EmailSequenceStatistics-email_sequence_statistics.read` | `get_email_sequence_statistics` |
| `getValidation` | `$em->emailSequences->getValidation('uuid')` | `GET` | `/email_sequences/{uuid}/validation` | - | - | `EmailSequenceValidation-email_sequence_validation.read` | `get_email_sequence_validation` |
| `updateDraft` | `$em->emailSequences->updateDraft('uuid', $body)` | `PUT` | `/email_sequences/{uuid}/draft` | - | `EmailSequence.EmailSequenceDraftInput` | `EmailSequence-email_sequence.read` | `update_email_sequence_draft` |

### <a id="emailSequences.activity"></a>`emailSequences.activity`

- Access: `$em->emailSequences('uuid')->activity`
- API path: `/email_sequences/{uuid}/activity`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSequences('uuid')->activity->list($query)` | `GET` | `/email_sequences/{uuid}/activity` | type?: string, enrollment?: string, page?: int, itemsPerPage?: int | - | `Page<EmailSequenceActivity-email_sequence_activity.read>` | `list_email_sequence_activity` |

### <a id="emailSequences.assets"></a>`emailSequences.assets`

- Access: `$em->emailSequences('uuid')->assets`
- API path: `/email_sequences/{uuid}/assets`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `update` | `$em->emailSequences('uuid')->assets->update('assetUuid')` | `PUT` | `/email_sequences/{uuid}/assets/{assetUuid}` | - | - | `EmailSequenceAsset-email_sequence_asset.read` | `upload_email_sequence_asset` |

### <a id="emailSequences.enrollments"></a>`emailSequences.enrollments`

- Access: `$em->emailSequences('uuid')->enrollments`
- API path: `/email_sequences/{uuid}/enrollments`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->emailSequences('uuid')->enrollments->list($query)` | `GET` | `/email_sequences/{uuid}/enrollments` | search?: string, page?: int, itemsPerPage?: int | - | `Page<EmailSequenceEnrollment-email_sequence_enrollment.read>` | `list_email_sequence_enrollments` |
| `exclude` | `$em->emailSequences('uuid')->enrollments->exclude('enrollmentUuid')` | `PUT` | `/email_sequences/{uuid}/enrollments/{enrollmentUuid}/actions/exclude` | - | - | `array` | `exclude_email_sequence_enrollment` |
| `pause` | `$em->emailSequences('uuid')->enrollments->pause('enrollmentUuid')` | `PUT` | `/email_sequences/{uuid}/enrollments/{enrollmentUuid}/actions/pause` | - | - | `array` | `pause_email_sequence_enrollment` |
| `resume` | `$em->emailSequences('uuid')->enrollments->resume('enrollmentUuid')` | `PUT` | `/email_sequences/{uuid}/enrollments/{enrollmentUuid}/actions/resume` | - | - | `array` | `resume_email_sequence_enrollment` |
| `retry` | `$em->emailSequences('uuid')->enrollments->retry('enrollmentUuid')` | `PUT` | `/email_sequences/{uuid}/enrollments/{enrollmentUuid}/actions/retry` | - | - | `array` | `retry_email_sequence_enrollment` |

### <a id="emailSequences.versions"></a>`emailSequences.versions`

- Access: `$em->emailSequences('uuid')->versions`
- API path: `/email_sequences/{uuid}/versions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->emailSequences('uuid')->versions->get('revision')` | `GET` | `/email_sequences/{uuid}/versions/{revision}` | - | - | `EmailSequenceVersion-email_sequence_version.read` | `get_email_sequence_version` |

### <a id="externalForms"></a>`externalForms`

- Access: `$em->externalForms`
- API path: `/external_forms`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->externalForms->list($query)` | `GET` | `/external_forms` | title?: string, page?: int, itemsPerPage?: int | - | `Page<ExternalForm-website.list>` | `list_external_forms` |
| `create` | `$em->externalForms->create($body)` | `POST` | `/external_forms` | - | `ExternalForm.ExternalFormCreateInput` | `ExternalForm-website.list_website.detail` | `create_external_form` |
| `get` | `$em->externalForms->get('uuid')` | `GET` | `/external_forms/{uuid}` | - | - | `ExternalForm-website.list_website.detail` | `get_external_form` |
| `update` | `$em->externalForms->update('uuid', $body)` | `PUT` | `/external_forms/{uuid}` | - | `ExternalForm.ExternalFormUpdateInput` | `ExternalForm-website.list_website.detail` | `update_external_form` |
| `delete` | `$em->externalForms->delete('uuid')` | `DELETE` | `/external_forms/{uuid}` | - | - | `void` | `delete_external_form` |
| `activate` | `$em->externalForms->activate('uuid', $body)` | `PUT` | `/external_forms/{uuid}/actions/activate` | - | `ExternalForm.ExternalFormSampleInput` | `ExternalForm-website.list_website.detail_website.key` | `activate_external_form` |
| `pause` | `$em->externalForms->pause('uuid', $body)` | `PUT` | `/external_forms/{uuid}/actions/pause` | - | `ExternalForm.ExternalFormRevisionInput` | `ExternalForm-website.list_website.detail` | `pause_external_form` |
| `validate` | `$em->externalForms->validate('uuid', $body)` | `POST` | `/external_forms/{uuid}/actions/validate` | - | `ExternalForm.ExternalFormSampleInput` | `ExternalForm-website.sample` | `check_external_form` |

### <a id="files"></a>`files`

- Access: `$em->files`
- API path: `/files`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->files->list($query)` | `GET` | `/files` | contact?: string, company?: string, opportunity?: string, created_by?: string, search?: string, itemsPerPage?: int, cursor[gt]?: string | - | `Page<File-file.read>` | `list_files` |
| `create` | `$em->files->create($body)` | `POST` | `/files` | - | `File.FileCreateInput` | `File-file.read` | `create_file` |
| `get` | `$em->files->get('uuid')` | `GET` | `/files/{uuid}` | - | - | `File-file.read` | `get_file` |
| `update` | `$em->files->update('uuid', $body)` | `PUT` | `/files/{uuid}` | - | `File.FileUpdateInput` | `File-file.read` | `update_file` |
| `delete` | `$em->files->delete('uuid', expectedVersion: 1)` | `DELETE` | `/files/{uuid}` | expected_version?: int | - | `void` | `delete_file` |
| `getContent` | `$em->files->getContent('uuid')` | `GET` | `/files/{uuid}/content` | - | - | `array` | `get_file_content` |
| `getStorageUsage` | `$em->files->getStorageUsage()` | `GET` | `/files/storage_usage` | - | - | `FileStorageUsage-file_storage_usage.read` | `get_file_storage_usage` |
| `updateContent` | `$em->files->updateContent('uuid')` | `PUT` | `/files/{uuid}/content` | - | - | `File-file.read` | `set_file_content` |

### <a id="formSubmissions"></a>`formSubmissions`

- Access: `$em->formSubmissions`
- API path: `/form_submissions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->formSubmissions->list($query)` | `GET` | `/form_submissions` | form?: string, contact?: string, source?: string, needs_review?: bool, search?: string, start?: string, end?: string, cursor[gt]?: string, itemsPerPage?: int | - | `Page<FormSubmission-submission.list>` | `list_form_submissions` |
| `create` | `$em->formSubmissions->create($body)` | `POST` | `/form_submissions` | - | `FormSubmission.ExternalFormDeliveryInput` | `FormSubmission-delivery.read` | `create_form_submission` |
| `get` | `$em->formSubmissions->get('uuid')` | `GET` | `/form_submissions/{uuid}` | - | - | `FormSubmission-submission.list_submission.read` | `get_form_submission` |
| `linkContact` | `$em->formSubmissions->linkContact('uuid', $body)` | `POST` | `/form_submissions/{uuid}/actions/link_contact` | - | `FormSubmission.LinkFormSubmissionContactInput` | `FormSubmission-submission.list_submission.read` | `assign_form_submission_contact` |

### <a id="inquiryForms"></a>`inquiryForms`

- Access: `$em->inquiryForms`
- API path: `/inquiry_forms`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->inquiryForms->list($query)` | `GET` | `/inquiry_forms` | title?: string, type?: string, status?: string, page?: int, itemsPerPage?: int | - | `Page<InquiryForm-inquiry.list>` | `list_inquiry_forms` |
| `create` | `$em->inquiryForms->create($body)` | `POST` | `/inquiry_forms` | - | `InquiryForm.InquiryFormCreateInput` | `InquiryForm-inquiry.list_inquiry.read` | `create_inquiry_form` |
| `get` | `$em->inquiryForms->get('uuid')` | `GET` | `/inquiry_forms/{uuid}` | - | - | `InquiryForm-inquiry.list_inquiry.read` | `get_inquiry_form` |
| `update` | `$em->inquiryForms->update('uuid', $body)` | `PUT` | `/inquiry_forms/{uuid}` | - | `InquiryForm.InquiryFormUpdateInput` | `InquiryForm-inquiry.list_inquiry.read` | `update_inquiry_form` |
| `delete` | `$em->inquiryForms->delete('uuid')` | `DELETE` | `/inquiry_forms/{uuid}` | - | - | `void` | `delete_inquiry_form` |
| `duplicate` | `$em->inquiryForms->duplicate('uuid', $body)` | `POST` | `/inquiry_forms/{uuid}/actions/duplicate` | - | `InquiryForm.InquiryFormDuplicateInput` | `InquiryForm-inquiry.list_inquiry.read` | `duplicate_inquiry_form` |
| `pause` | `$em->inquiryForms->pause('uuid')` | `PUT` | `/inquiry_forms/{uuid}/actions/pause` | - | - | `InquiryForm-inquiry.list_inquiry.read` | `pause_inquiry_form` |
| `publish` | `$em->inquiryForms->publish('uuid')` | `PUT` | `/inquiry_forms/{uuid}/actions/publish` | - | - | `InquiryForm-inquiry.list_inquiry.read` | `publish_inquiry_form` |
| `resume` | `$em->inquiryForms->resume('uuid')` | `PUT` | `/inquiry_forms/{uuid}/actions/resume` | - | - | `InquiryForm-inquiry.list_inquiry.read` | `resume_inquiry_form` |
| `getStatistics` | `$em->inquiryForms->getStatistics('uuid', start: 'start', end: 'end')` | `GET` | `/inquiry_forms/{uuid}/statistics` | start: string, end: string | - | `InquiryFormStatistics-inquiry_statistics.read` | `get_inquiry_form_statistics` |
| `updatePopupBehavior` | `$em->inquiryForms->updatePopupBehavior('uuid', $body)` | `PUT` | `/inquiry_forms/{uuid}/popup_behavior` | - | `InquiryForm.SubscriptionFormPopupBehaviorInput` | `InquiryForm-inquiry.list_inquiry.read` | `update_inquiry_form_popup_behavior` |

### <a id="invoices"></a>`invoices`

- Access: `$em->invoices`
- API path: `/invoices`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->invoices->list($query)` | `GET` | `/invoices` | page?: int, itemsPerPage?: int | - | `Page<Invoice-invoice.read>` | `list_invoices` |
| `get` | `$em->invoices->get('uuid')` | `GET` | `/invoices/{uuid}` | - | - | `Invoice-invoice.read` | `get_invoice` |

### <a id="masterTemplates"></a>`masterTemplates`

- Access: `$em->masterTemplates`
- API path: `/master_templates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->masterTemplates->list($query)` | `GET` | `/master_templates` | page?: int, itemsPerPage?: int, title?: string, order[created_at]?: string, order[updated_at]?: string, order[title]?: string | - | `Page<MasterTemplate-master_template.read>` | `list_master_templates` |
| `get` | `$em->masterTemplates->get('uuid')` | `GET` | `/master_templates/{uuid}` | - | - | `MasterTemplate-master_template.read` | `get_master_template` |
| `createTemplate` | `$em->masterTemplates->createTemplate('uuid', $body)` | `POST` | `/master_templates/{uuid}/actions/create_template` | - | `MasterTemplate.CreateTemplateFromMasterInput-master_template.write` | `MasterTemplate.TemplateResource-template.read` | `create_template_from_master` |

### <a id="meetingCalendars"></a>`meetingCalendars`

- Access: `$em->meetingCalendars`
- API path: `/meeting_calendars`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->meetingCalendars->list($query)` | `GET` | `/meeting_calendars` | - | - | `Page<MeetingCalendar-meeting_calendar.read>` | `list_meeting_calendars` |

### <a id="meetings"></a>`meetings`

- Access: `$em->meetings`
- API path: `/meetings`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->meetings->list($query)` | `GET` | `/meetings` | contact?: string, company?: string, opportunity?: string, from?: string, to?: string, itemsPerPage?: int, cursor[gt]?: string | - | `Page<Meeting-meeting.list>` | `list_meetings` |
| `create` | `$em->meetings->create($body)` | `POST` | `/meetings` | - | `MeetingWriteReceipt.MeetingCreateInput` | `MeetingWriteReceipt-meeting_write_receipt.read` | `create_meeting` |
| `get` | `$em->meetings->get('uuid')` | `GET` | `/meetings/{uuid}` | - | - | `Meeting-meeting.read` | `get_meeting` |
| `update` | `$em->meetings->update('uuid', $body)` | `PUT` | `/meetings/{uuid}` | - | `MeetingWriteReceipt.MeetingUpdateInput` | `MeetingWriteReceipt-meeting_write_receipt.read` | `update_meeting` |
| `cancel` | `$em->meetings->cancel('uuid', $body)` | `PUT` | `/meetings/{uuid}/actions/cancel` | - | `MeetingWriteReceipt.MeetingCancelInput` | `MeetingWriteReceipt-meeting_write_receipt.read` | `cancel_meeting` |
| `updateRelations` | `$em->meetings->updateRelations('uuid', $body)` | `PUT` | `/meetings/{uuid}/relations` | - | `Meeting.MeetingRelationsInput` | `Meeting-meeting.read` | `replace_meeting_relations` |

### <a id="meetingWriteReceipts"></a>`meetingWriteReceipts`

- Access: `$em->meetingWriteReceipts`
- API path: `/meeting_write_receipts`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->meetingWriteReceipts->get('uuid')` | `GET` | `/meeting_write_receipts/{uuid}` | - | - | `MeetingWriteReceipt-meeting_write_receipt.read` | `get_meeting_write_receipt` |

### <a id="members"></a>`members`

- Access: `$em->members`
- API path: `/members`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `search` | `$em->members->search(email: 'email', status: 'status', phone: 'phone', smsStatus: 'smsStatus', whatsappStatus: 'whatsappStatus', emailOptInSource: 'emailOptInSource', smsOptInSource: 'smsOptInSource', source: 'source', groups: 'groups', suscriptionForm: 'suscriptionForm')` | `GET` | `/members/search` | email?: string, status?: string, phone?: string, sms_status?: string, whatsapp_status?: string, email_opt_in_source?: string, sms_opt_in_source?: string, source?: string, groups?: string, suscription_form?: string | - | `Page<Member-member.read>` | `search_member` |

### <a id="mySubscription"></a>`mySubscription`

- Access: `$em->mySubscription`
- API path: `/my_suscription`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->mySubscription->get()` | `GET` | `/my_suscription` | - | - | `MySuscription-my_suscription.read` | `get_plan_and_usage` |

### <a id="notes"></a>`notes`

- Access: `$em->notes`
- API path: `/notes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->notes->list($query)` | `GET` | `/notes` | contact?: string, company?: string, opportunity?: string, itemsPerPage?: int, cursor[gt]?: string, cursor[lt]?: string | - | `Page<Note-note.read>` | `list_notes` |
| `create` | `$em->notes->create($body)` | `POST` | `/notes` | - | `Note.NoteCreateInput` | `Note-note.read` | `create_note` |
| `get` | `$em->notes->get('uuid')` | `GET` | `/notes/{uuid}` | - | - | `Note-note.read` | `get_note` |
| `update` | `$em->notes->update('uuid', $body)` | `PUT` | `/notes/{uuid}` | - | `Note.NoteUpdateInput` | `Note-note.read` | `update_note` |
| `delete` | `$em->notes->delete('uuid', expectedVersion: 1)` | `DELETE` | `/notes/{uuid}` | expected_version?: int | - | `void` | `delete_note` |

### <a id="opportunities"></a>`opportunities`

- Access: `$em->opportunities`
- API path: `/opportunities`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->opportunities->list($query)` | `GET` | `/opportunities` | page?: int, itemsPerPage?: int, search?: string, pipeline?: string, stage?: string, status?: string, owner?: string, company?: string, contact?: string, order[updated_at]?: string | - | `Page<Opportunity-opportunity.list>` | `list_opportunities` |
| `create` | `$em->opportunities->create($body)` | `POST` | `/opportunities` | - | `Opportunity.OpportunityCreateInput` | `Opportunity-opportunity.list_opportunity.detail` | `create_opportunity` |
| `get` | `$em->opportunities->get('uuid')` | `GET` | `/opportunities/{uuid}` | - | - | `Opportunity-opportunity.list_opportunity.detail` | `get_opportunity` |
| `update` | `$em->opportunities->update('uuid', $body)` | `PUT` | `/opportunities/{uuid}` | - | `Opportunity.OpportunityUpdateInput` | `Opportunity-opportunity.list_opportunity.detail` | `update_opportunity` |
| `delete` | `$em->opportunities->delete('uuid')` | `DELETE` | `/opportunities/{uuid}` | - | - | `void` | `delete_opportunity` |
| `lose` | `$em->opportunities->lose('uuid', $body)` | `PUT` | `/opportunities/{uuid}/actions/lose` | - | `Opportunity.OpportunityLoseInput` | `Opportunity-opportunity.list_opportunity.detail` | `lose_opportunity` |
| `movePipeline` | `$em->opportunities->movePipeline('uuid', $body)` | `PUT` | `/opportunities/{uuid}/actions/move_pipeline` | - | `Opportunity.OpportunityPipelineMoveInput` | `Opportunity-opportunity.list_opportunity.detail` | `move_opportunity_pipeline` |
| `moveStage` | `$em->opportunities->moveStage('uuid', $body)` | `PUT` | `/opportunities/{uuid}/actions/move_stage` | - | `Opportunity.OpportunityStageMoveInput` | `Opportunity-opportunity.list_opportunity.detail` | `move_opportunity_stage` |
| `reopen` | `$em->opportunities->reopen('uuid', $body)` | `PUT` | `/opportunities/{uuid}/actions/reopen` | - | `Opportunity.OpportunityReopenInput` | `Opportunity-opportunity.list_opportunity.detail` | `reopen_opportunity` |
| `win` | `$em->opportunities->win('uuid', $body)` | `PUT` | `/opportunities/{uuid}/actions/win` | - | `Opportunity.OpportunityWinInput` | `Opportunity-opportunity.list_opportunity.detail` | `win_opportunity` |
| `getPipelineMovePreview` | `$em->opportunities->getPipelineMovePreview('uuid', pipeline: 'pipeline')` | `GET` | `/opportunities/{uuid}/pipeline_move_preview` | pipeline: string | - | `Opportunity.OpportunityMovePreviewOutput-opportunity_move_preview.read` | `preview_opportunity_pipeline_move` |

### <a id="opportunityAttributes"></a>`opportunityAttributes`

- Access: `$em->opportunityAttributes`
- API path: `/opportunity_attributes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->opportunityAttributes->list($query)` | `GET` | `/opportunity_attributes` | - | - | `Page<OpportunityAttribute-opportunity_attribute.read>` | `list_opportunity_attributes` |
| `create` | `$em->opportunityAttributes->create($body)` | `POST` | `/opportunity_attributes` | - | `OpportunityAttribute.OpportunityAttributeCreateInput` | `OpportunityAttribute-opportunity_attribute.read` | `create_opportunity_attribute` |
| `get` | `$em->opportunityAttributes->get('uuid')` | `GET` | `/opportunity_attributes/{uuid}` | - | - | `OpportunityAttribute-opportunity_attribute.read` | `get_opportunity_attribute` |
| `update` | `$em->opportunityAttributes->update('uuid', $body)` | `PUT` | `/opportunity_attributes/{uuid}` | - | `OpportunityAttribute.OpportunityAttributeUpdateInput` | `OpportunityAttribute-opportunity_attribute.read` | `update_opportunity_attribute` |
| `archive` | `$em->opportunityAttributes->archive('uuid', $body)` | `PUT` | `/opportunity_attributes/{uuid}/actions/archive` | - | `OpportunityAttribute.OpportunityAttributeVersionInput` | `OpportunityAttribute-opportunity_attribute.read` | `archive_opportunity_attribute` |
| `restore` | `$em->opportunityAttributes->restore('uuid', $body)` | `PUT` | `/opportunity_attributes/{uuid}/actions/restore` | - | `OpportunityAttribute.OpportunityAttributeVersionInput` | `OpportunityAttribute-opportunity_attribute.read` | `restore_opportunity_attribute` |

### <a id="opportunityFilterFields"></a>`opportunityFilterFields`

- Access: `$em->opportunityFilterFields`
- API path: `/opportunity_filter_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->opportunityFilterFields->list($query)` | `GET` | `/opportunity_filter_fields` | search?: string | - | `Page<OpportunityFilterField-opportunity_filter_field.read>` | `list_opportunity_filter_fields` |
| `get` | `$em->opportunityFilterFields->get('fieldId')` | `GET` | `/opportunity_filter_fields/{fieldId}` | - | - | `OpportunityFilterField-opportunity_filter_field.read` | `get_opportunity_filter_field` |

### <a id="pipelines"></a>`pipelines`

- Access: `$em->pipelines`
- API path: `/pipelines`
- Child resources: `lossReasons`, `stages`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->pipelines->list($query)` | `GET` | `/pipelines` | - | - | `Page<Pipeline-pipeline.list>` | `list_pipelines` |
| `create` | `$em->pipelines->create($body)` | `POST` | `/pipelines` | - | `Pipeline.PipelineCreateInput` | `Pipeline-pipeline.list_pipeline.detail` | `create_pipeline` |
| `get` | `$em->pipelines->get('uuid')` | `GET` | `/pipelines/{uuid}` | - | - | `Pipeline-pipeline.list_pipeline.detail` | `get_pipeline` |
| `update` | `$em->pipelines->update('uuid', $body)` | `PUT` | `/pipelines/{uuid}` | - | `Pipeline.PipelineUpdateInput` | `Pipeline-pipeline.list_pipeline.detail` | `update_pipeline` |
| `delete` | `$em->pipelines->delete('uuid', replacementDefault: 'replacementDefault')` | `DELETE` | `/pipelines/{uuid}` | replacement_default?: string | - | `void` | `delete_pipeline` |
| `fromTemplate` | `$em->pipelines->fromTemplate($body)` | `POST` | `/pipelines/actions/from_template` | - | `Pipeline.PipelineFromTemplateInput` | `Pipeline-pipeline.list_pipeline.detail` | `create_pipeline_from_template` |
| `makeDefault` | `$em->pipelines->makeDefault('uuid')` | `PUT` | `/pipelines/{uuid}/actions/make_default` | - | - | `Pipeline-pipeline.list_pipeline.detail` | `set_default_pipeline` |
| `reorderLossReasons` | `$em->pipelines->reorderLossReasons('uuid', $body)` | `PUT` | `/pipelines/{uuid}/actions/reorder_loss_reasons` | - | `Pipeline.PipelineLossReasonsOrderInput` | `Pipeline-pipeline.list_pipeline.detail` | `reorder_pipeline_loss_reasons` |
| `reorderStages` | `$em->pipelines->reorderStages('uuid', $body)` | `PUT` | `/pipelines/{uuid}/actions/reorder_stages` | - | `Pipeline.PipelineStagesOrderInput` | `Pipeline-pipeline.list_pipeline.detail` | `reorder_pipeline_stages` |
| `setInitialStage` | `$em->pipelines->setInitialStage('uuid', $body)` | `PUT` | `/pipelines/{uuid}/actions/set_initial_stage` | - | `Pipeline.PipelineInitialStageInput` | `Pipeline-pipeline.list_pipeline.detail` | `set_pipeline_initial_stage` |
| `getSummary` | `$em->pipelines->getSummary('uuid')` | `GET` | `/pipelines/{uuid}/summary` | - | - | `PipelineSummary-pipeline_summary.read` | `get_pipeline_summary` |

### <a id="pipelines.lossReasons"></a>`pipelines.lossReasons`

- Access: `$em->pipelines('pipelineUuid')->lossReasons`
- API path: `/pipelines/{pipelineUuid}/loss_reasons`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->pipelines('pipelineUuid')->lossReasons->create($body)` | `POST` | `/pipelines/{pipelineUuid}/loss_reasons` | - | `Pipeline.PipelineLossReasonCreateInput` | `Pipeline-pipeline.list_pipeline.detail` | `create_pipeline_loss_reason` |
| `update` | `$em->pipelines('pipelineUuid')->lossReasons->update('uuid', $body)` | `PUT` | `/pipelines/{pipelineUuid}/loss_reasons/{uuid}` | - | `Pipeline.PipelineLossReasonUpdateInput` | `Pipeline-pipeline.list_pipeline.detail` | `update_pipeline_loss_reason` |
| `archive` | `$em->pipelines('pipelineUuid')->lossReasons->archive('uuid')` | `PUT` | `/pipelines/{pipelineUuid}/loss_reasons/{uuid}/actions/archive` | - | - | `Pipeline-pipeline.list_pipeline.detail` | `archive_pipeline_loss_reason` |
| `restore` | `$em->pipelines('pipelineUuid')->lossReasons->restore('uuid')` | `PUT` | `/pipelines/{pipelineUuid}/loss_reasons/{uuid}/actions/restore` | - | - | `Pipeline-pipeline.list_pipeline.detail` | `restore_pipeline_loss_reason` |

### <a id="pipelines.stages"></a>`pipelines.stages`

- Access: `$em->pipelines('pipelineUuid')->stages`
- API path: `/pipelines/{pipelineUuid}/stages`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->pipelines('pipelineUuid')->stages->create($body)` | `POST` | `/pipelines/{pipelineUuid}/stages` | - | `Pipeline.PipelineStageCreateInput` | `Pipeline-pipeline.list_pipeline.detail` | `create_pipeline_stage` |
| `update` | `$em->pipelines('pipelineUuid')->stages->update('uuid', $body)` | `PUT` | `/pipelines/{pipelineUuid}/stages/{uuid}` | - | `Pipeline.PipelineStageUpdateInput` | `Pipeline-pipeline.list_pipeline.detail` | `update_pipeline_stage` |
| `delete` | `$em->pipelines('pipelineUuid')->stages->delete('uuid')` | `DELETE` | `/pipelines/{pipelineUuid}/stages/{uuid}` | - | - | `void` | `delete_pipeline_stage` |

### <a id="pipelineTemplates"></a>`pipelineTemplates`

- Access: `$em->pipelineTemplates`
- API path: `/pipeline_templates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->pipelineTemplates->list($query)` | `GET` | `/pipeline_templates` | - | - | `Page<PipelineTemplate-pipeline_template.read>` | `list_pipeline_templates` |

### <a id="senderDomains"></a>`senderDomains`

- Access: `$em->senderDomains`
- API path: `/sender_domains`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->senderDomains->list($query)` | `GET` | `/sender_domains` | page?: int, itemsPerPage?: int, order[created_at]?: string, order[updated_at]?: string, order[domain]?: string | - | `Page<SenderDomain-sender_domain.read>` | `list_sender_domains` |
| `create` | `$em->senderDomains->create($body)` | `POST` | `/sender_domains` | - | `SenderDomain-sender_domain.write` | `SenderDomain-sender_domain.read` | `create_sender_domain` |
| `get` | `$em->senderDomains->get('uuid')` | `GET` | `/sender_domains/{uuid}` | - | - | `SenderDomain-sender_domain.read` | `get_sender_domain` |
| `delete` | `$em->senderDomains->delete('uuid')` | `DELETE` | `/sender_domains/{uuid}` | - | - | `void` | `delete_sender_domain` |
| `authenticate` | `$em->senderDomains->authenticate('uuid')` | `PUT` | `/sender_domains/{uuid}/actions/authenticate` | - | - | `SenderDomain.SenderDomainAuthenticateOutput-sender_domain.read` | `authenticate_sender_domain` |
| `resendVerification` | `$em->senderDomains->resendVerification('uuid')` | `POST` | `/sender_domains/{uuid}/actions/resend_verification` | - | - | `array` | `resend_sender_domain_verification` |

### <a id="senders"></a>`senders`

- Access: `$em->senders`
- API path: `/senders`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->senders->list($query)` | `GET` | `/senders` | page?: int, itemsPerPage?: int | - | `Page<Sender-sender.read>` | `list_senders` |
| `create` | `$em->senders->create($body)` | `POST` | `/senders` | - | `Sender-sender.write` | `Sender-sender.read` | `create_sender` |
| `get` | `$em->senders->get('uuid')` | `GET` | `/senders/{uuid}` | - | - | `Sender-sender.read` | `get_sender` |
| `delete` | `$em->senders->delete('uuid')` | `DELETE` | `/senders/{uuid}` | - | - | `void` | `delete_sender` |
| `resendVerification` | `$em->senders->resendVerification('uuid')` | `POST` | `/senders/{uuid}/actions/resend_verification` | - | - | `array` | `resend_sender_verification` |

### <a id="sentEmails"></a>`sentEmails`

- Access: `$em->sentEmails`
- API path: `/sent_emails`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->sentEmails->list($query)` | `GET` | `/sent_emails` | search?: string, page?: int, itemsPerPage?: int | - | `Page<SentEmail-sent_email.read>` | `list_sent_emails` |

### <a id="smsCampaigns"></a>`smsCampaigns`

- Access: `$em->smsCampaigns`
- API path: `/sms_campaigns`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->smsCampaigns->list($query)` | `GET` | `/sms_campaigns` | page?: int, itemsPerPage?: int, title?: string, status?: string, type?: string, hash?: string, audience?: string, order[created_at]?: string, order[updated_at]?: string, order[status]?: string, order[started_at]?: string, order[finished_at]?: string | - | `Page<SmsCampaign-campaign.read>` | `list_sms_campaigns` |
| `create` | `$em->smsCampaigns->create($body)` | `POST` | `/sms_campaigns` | - | `SmsCampaign.CampaignSmsInput-campaign.write.sms` | `SmsCampaign-campaign.read` | `create_sms_campaign` |
| `get` | `$em->smsCampaigns->get('uuid')` | `GET` | `/sms_campaigns/{uuid}` | - | - | `SmsCampaign-campaign.read_campaign.read.detail` | `get_sms_campaign` |
| `update` | `$em->smsCampaigns->update('uuid', $body)` | `PUT` | `/sms_campaigns/{uuid}` | - | `SmsCampaign.CampaignSmsInput-campaign.write.sms` | `SmsCampaign-campaign.read` | `update_sms_campaign` |
| `delete` | `$em->smsCampaigns->delete('uuid')` | `DELETE` | `/sms_campaigns/{uuid}` | - | - | `void` | `delete_sms_campaign` |
| `duplicate` | `$em->smsCampaigns->duplicate('uuid', $body)` | `POST` | `/sms_campaigns/{uuid}/actions/duplicate` | - | `SmsCampaign.CampaignDuplicateInput-campaign.write_duplicate` | `SmsCampaign-campaign.read` | `duplicate_sms_campaign` |
| `schedule` | `$em->smsCampaigns->schedule('uuid', $body)` | `PUT` | `/sms_campaigns/{uuid}/actions/schedule` | - | `SmsCampaign.CampaignSendInput-campaign.write_schedule` | `array` | `schedule_sms_campaign` |
| `sendNow` | `$em->smsCampaigns->sendNow('uuid', $body)` | `PUT` | `/sms_campaigns/{uuid}/actions/send_now` | - | `SmsCampaign.CampaignSendInput-campaign.write_send` | `array` | `send_sms_campaign_now` |
| `sendTest` | `$em->smsCampaigns->sendTest('uuid', $body)` | `PUT` | `/sms_campaigns/{uuid}/actions/send_test` | - | `SmsCampaign.CampaignSendSmsTestInput-campaign.write_send_sms_test` | `array` | `send_sms_campaign_test` |

### <a id="smsSenders"></a>`smsSenders`

- Access: `$em->smsSenders`
- API path: `/sms_senders`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->smsSenders->list($query)` | `GET` | `/sms_senders` | page?: int, itemsPerPage?: int | - | `Page<SmsSender-sms_sender.read>` | `list_sms_senders` |
| `create` | `$em->smsSenders->create($body)` | `POST` | `/sms_senders` | - | `SmsSender-sms_sender.write` | `SmsSender-sms_sender.read` | `create_sms_sender` |
| `get` | `$em->smsSenders->get('id')` | `GET` | `/sms_senders/{id}` | - | - | `SmsSender-sms_sender.read` | `get_sms_sender` |
| `delete` | `$em->smsSenders->delete('id')` | `DELETE` | `/sms_senders/{id}` | - | - | `void` | `delete_sms_sender` |

### <a id="stores"></a>`stores`

- Access: `$em->stores`
- API path: `/stores`
- Child resources: `categories`, `customers`, `orders`, `products`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores->list($query)` | `GET` | `/stores` | page?: int, itemsPerPage?: int, audience?: string | - | `Page<Store-store.read>` | `list_stores` |
| `create` | `$em->stores->create($body)` | `POST` | `/stores` | - | `Store-store.create` | `Store-store.read` | `create_store` |
| `get` | `$em->stores->get('resourceId')` | `GET` | `/stores/{resourceId}` | - | - | `Store-store.read` | `get_store` |
| `update` | `$em->stores->update('resourceId', $body)` | `PUT` | `/stores/{resourceId}` | - | `Store-store.update` | `Store-store.read` | `update_store` |
| `delete` | `$em->stores->delete('resourceId')` | `DELETE` | `/stores/{resourceId}` | - | - | `void` | `delete_store` |

### <a id="stores.categories"></a>`stores.categories`

- Access: `$em->stores('storeResourceId')->categories`
- API path: `/stores/{storeResourceId}/categories`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores('storeResourceId')->categories->list($query)` | `GET` | `/stores/{storeResourceId}/categories` | page?: int, itemsPerPage?: int | - | `Page<Category-category.read>` | `list_store_categories` |
| `create` | `$em->stores('storeResourceId')->categories->create($body)` | `POST` | `/stores/{storeResourceId}/categories` | - | `Category-category.create` | `Category-category.read` | `create_store_category` |
| `get` | `$em->stores('storeResourceId')->categories->get('resourceId')` | `GET` | `/stores/{storeResourceId}/categories/{resourceId}` | - | - | `Category-category.read` | `get_store_category` |
| `update` | `$em->stores('storeResourceId')->categories->update('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/categories/{resourceId}` | - | `Category-category.update` | `Category-category.read` | `update_store_category` |
| `delete` | `$em->stores('storeResourceId')->categories->delete('resourceId')` | `DELETE` | `/stores/{storeResourceId}/categories/{resourceId}` | - | - | `void` | `delete_store_category` |

### <a id="stores.customers"></a>`stores.customers`

- Access: `$em->stores('storeResourceId')->customers`
- API path: `/stores/{storeResourceId}/customers`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores('storeResourceId')->customers->list($query)` | `GET` | `/stores/{storeResourceId}/customers` | page?: int, itemsPerPage?: int, email?: string, company?: string, firstname?: string, lastname?: string, phone?: string, order[created_at]?: string, order[updated_at]?: string, order[email]?: string, order[firstname]?: string, order[lastname]?: string, order[company]?: string | - | `Page<Customer-customer.read>` | `list_store_customers` |
| `create` | `$em->stores('storeResourceId')->customers->create($body, disableDoubleOptIn: true, disableWelcomeEmail: true, disableSmsDoubleOptIn: true)` | `POST` | `/stores/{storeResourceId}/customers` | disable_double_opt_in?: bool, disable_welcome_email?: bool, disable_sms_double_opt_in?: bool | `Customer-customer.create` | `Customer-customer.read` | `create_store_customer` |
| `get` | `$em->stores('storeResourceId')->customers->get('resourceId')` | `GET` | `/stores/{storeResourceId}/customers/{resourceId}` | - | - | `Customer-customer.read` | `get_store_customer` |
| `update` | `$em->stores('storeResourceId')->customers->update('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/customers/{resourceId}` | - | `Customer-customer.update` | `Customer-customer.read` | `update_store_customer` |
| `delete` | `$em->stores('storeResourceId')->customers->delete('resourceId', unsubscribe: true)` | `DELETE` | `/stores/{storeResourceId}/customers/{resourceId}` | unsubscribe?: bool | - | `void` | `delete_store_customer` |

### <a id="stores.orders"></a>`stores.orders`

- Access: `$em->stores('storeResourceId')->orders`
- API path: `/stores/{storeResourceId}/orders`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores('storeResourceId')->orders->list($query)` | `GET` | `/stores/{storeResourceId}/orders` | page?: int, itemsPerPage?: int, order[created_at]?: string, order[updated_at]?: string, order[order_total]?: string, order[status]?: string, order[order_number]?: string | - | `Page<Order-order.read>` | `list_store_orders` |
| `create` | `$em->stores('storeResourceId')->orders->create($body)` | `POST` | `/stores/{storeResourceId}/orders` | - | `Order-order.create` | `Order-order.read` | `create_store_order` |
| `get` | `$em->stores('storeResourceId')->orders->get('resourceId')` | `GET` | `/stores/{storeResourceId}/orders/{resourceId}` | - | - | `Order-order.read` | `get_store_order` |
| `update` | `$em->stores('storeResourceId')->orders->update('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}` | - | `Order-order.update` | `Order-order.read` | `update_store_order` |
| `delete` | `$em->stores('storeResourceId')->orders->delete('resourceId')` | `DELETE` | `/stores/{storeResourceId}/orders/{resourceId}` | - | - | `void` | `delete_store_order` |
| `cancel` | `$em->stores('storeResourceId')->orders->cancel('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}/actions/cancel_order` | - | `OrderResource-order.cancel_order` | `OrderResource-order.read` | `cancel_order` |
| `import` | `$em->stores('storeResourceId')->orders->import($body)` | `POST` | `/stores/{storeResourceId}/orders/import` | - | `Order-order.import` | `Order-order.read` | `import_order` |
| `pay` | `$em->stores('storeResourceId')->orders->pay('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}/actions/pay_order` | - | `OrderResource-order.pay_order` | `OrderResource-order.read` | `pay_order` |
| `process` | `$em->stores('storeResourceId')->orders->process('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}/actions/process_order` | - | `OrderResource-order.process_order` | `OrderResource-order.read` | `process_order` |
| `refund` | `$em->stores('storeResourceId')->orders->refund('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}/actions/refund_order` | - | `OrderResource-order.refund_order` | `OrderResource-order.read` | `refund_order` |
| `ship` | `$em->stores('storeResourceId')->orders->ship('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/orders/{resourceId}/actions/ship_order` | - | `OrderResource-order.ship_order` | `OrderResource-order.read` | `ship_order` |

### <a id="stores.products"></a>`stores.products`

- Access: `$em->stores('storeResourceId')->products`
- API path: `/stores/{storeResourceId}/products`
- Child resources: `variants`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores('storeResourceId')->products->list($query)` | `GET` | `/stores/{storeResourceId}/products` | page?: int, itemsPerPage?: int | - | `Page<Product-product.read>` | `list_store_products` |
| `create` | `$em->stores('storeResourceId')->products->create($body)` | `POST` | `/stores/{storeResourceId}/products` | - | `Product-product.create` | `Product-product.read` | `create_store_product` |
| `get` | `$em->stores('storeResourceId')->products->get('resourceId')` | `GET` | `/stores/{storeResourceId}/products/{resourceId}` | - | - | `Product-product.read` | `get_store_product` |
| `update` | `$em->stores('storeResourceId')->products->update('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/products/{resourceId}` | - | `Product-product.update` | `Product-product.read` | `update_store_product` |
| `delete` | `$em->stores('storeResourceId')->products->delete('resourceId')` | `DELETE` | `/stores/{storeResourceId}/products/{resourceId}` | - | - | `void` | `delete_store_product` |

### <a id="stores.products.variants"></a>`stores.products.variants`

- Access: `$em->stores('storeResourceId')->products('productResourceId')->variants`
- API path: `/stores/{storeResourceId}/products/{productResourceId}/variants`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->stores('storeResourceId')->products('productResourceId')->variants->list($query)` | `GET` | `/stores/{storeResourceId}/products/{productResourceId}/variants` | page?: int, itemsPerPage?: int | - | `Page<Variant-variant.read>` | `list_product_variants` |
| `create` | `$em->stores('storeResourceId')->products('productResourceId')->variants->create($body)` | `POST` | `/stores/{storeResourceId}/products/{productResourceId}/variants` | - | `Variant-variant.create` | `Variant-variant.read` | `create_product_variant` |
| `get` | `$em->stores('storeResourceId')->products('productResourceId')->variants->get('resourceId')` | `GET` | `/stores/{storeResourceId}/products/{productResourceId}/variants/{resourceId}` | - | - | `Variant-variant.read` | `get_product_variant` |
| `update` | `$em->stores('storeResourceId')->products('productResourceId')->variants->update('resourceId', $body)` | `PUT` | `/stores/{storeResourceId}/products/{productResourceId}/variants/{resourceId}` | - | `Variant-variant.update` | `Variant-variant.read` | `update_product_variant` |
| `delete` | `$em->stores('storeResourceId')->products('productResourceId')->variants->delete('resourceId')` | `DELETE` | `/stores/{storeResourceId}/products/{productResourceId}/variants/{resourceId}` | - | - | `void` | `delete_product_variant` |

### <a id="subscriptionForms"></a>`subscriptionForms`

- Access: `$em->subscriptionForms`
- API path: `/subscription_forms`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->subscriptionForms->list($query)` | `GET` | `/subscription_forms` | title?: string, audience?: string, status?: string, type?: string, channel?: string, order[title]?: string, order[type]?: string, order[audience_name]?: string, order[created_at]?: string, order[updated_at]?: string, page?: int, itemsPerPage?: int | - | `Page<SubscriptionForm-subscription_form.list>` | `list_subscription_forms` |
| `create` | `$em->subscriptionForms->create($body)` | `POST` | `/subscription_forms` | - | `SubscriptionForm.SubscriptionFormCreateInput` | `SubscriptionForm-subscription_form.read` | `create_subscription_form` |
| `get` | `$em->subscriptionForms->get('uuid')` | `GET` | `/subscription_forms/{uuid}` | - | - | `SubscriptionForm-subscription_form.read` | `get_subscription_form` |
| `update` | `$em->subscriptionForms->update('uuid', $body)` | `PUT` | `/subscription_forms/{uuid}` | - | `SubscriptionForm.SubscriptionFormUpdateInput` | `SubscriptionForm-subscription_form.read` | `update_subscription_form` |
| `delete` | `$em->subscriptionForms->delete('uuid')` | `DELETE` | `/subscription_forms/{uuid}` | - | - | `void` | `delete_subscription_form` |
| `convert` | `$em->subscriptionForms->convert('uuid')` | `PUT` | `/subscription_forms/{uuid}/actions/convert` | - | - | `SubscriptionForm-subscription_form.read` | `convert_subscription_form` |
| `duplicate` | `$em->subscriptionForms->duplicate('uuid', $body)` | `POST` | `/subscription_forms/{uuid}/actions/duplicate` | - | `SubscriptionForm.SubscriptionFormDuplicateInput` | `SubscriptionForm-subscription_form.read` | `duplicate_subscription_form` |
| `pause` | `$em->subscriptionForms->pause('uuid')` | `PUT` | `/subscription_forms/{uuid}/actions/pause` | - | - | `SubscriptionForm-subscription_form.read` | `pause_subscription_form` |
| `publish` | `$em->subscriptionForms->publish('uuid')` | `PUT` | `/subscription_forms/{uuid}/actions/publish` | - | - | `SubscriptionForm-subscription_form.read` | `publish_subscription_form` |
| `resume` | `$em->subscriptionForms->resume('uuid')` | `PUT` | `/subscription_forms/{uuid}/actions/resume` | - | - | `SubscriptionForm-subscription_form.read` | `resume_subscription_form` |
| `getStatistics` | `$em->subscriptionForms->getStatistics('uuid', start: 'start', end: 'end')` | `GET` | `/subscription_forms/{uuid}/statistics` | start: string, end: string | - | `SubscriptionFormStatistics-subscription_form_statistics.read` | `get_subscription_form_statistics` |
| `updatePopupBehavior` | `$em->subscriptionForms->updatePopupBehavior('uuid', $body)` | `PUT` | `/subscription_forms/{uuid}/popup_behavior` | - | `SubscriptionForm.SubscriptionFormPopupBehaviorInput` | `SubscriptionForm-subscription_form.read` | `update_subscription_form_popup_behavior` |

### <a id="subscriptionFormTemplates"></a>`subscriptionFormTemplates`

- Access: `$em->subscriptionFormTemplates`
- API path: `/subscription_form_templates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->subscriptionFormTemplates->list($query)` | `GET` | `/subscription_form_templates` | audience: string, type: string, channels[]: string[], locale?: string | - | `Page<SubscriptionFormTemplate-subscription_form_template.read>` | `list_subscription_form_templates` |

### <a id="support"></a>`support`

- Access: `$em->support`
- API path: `/support`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `listTickets` | `$em->support->listTickets($query)` | `GET` | `/support/tickets` | page?: int, itemsPerPage?: int | - | `Page<SupportTicket-support_ticket.read>` | `list_support_tickets` |
| `createTickets` | `$em->support->createTickets($body)` | `POST` | `/support/tickets` | - | `SupportTicket.SupportTicketInput` | `SupportTicket-support_ticket.read` | `create_support_ticket` |

### <a id="taskAssignees"></a>`taskAssignees`

- Access: `$em->taskAssignees`
- API path: `/task_assignees`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->taskAssignees->list($query)` | `GET` | `/task_assignees` | - | - | `Page<TaskAssignee-task_assignee.read>` | `list_task_assignees` |

### <a id="tasks"></a>`tasks`

- Access: `$em->tasks`
- API path: `/tasks`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->tasks->list($query)` | `GET` | `/tasks` | itemsPerPage?: int, cursor[gt]?: string, cursor[lt]?: string, assignee?: string, include_completed?: bool, priority?: string, type?: string, due_from?: string, due_to?: string, contact?: string, company?: string, opportunity?: string, sort?: string | - | `Page<Task-task.read>` | `list_tasks` |
| `create` | `$em->tasks->create($body)` | `POST` | `/tasks` | - | `Task.TaskCreateInput` | `Task-task.read` | `create_task` |
| `get` | `$em->tasks->get('uuid')` | `GET` | `/tasks/{uuid}` | - | - | `Task-task.read` | `get_task` |
| `update` | `$em->tasks->update('uuid', $body)` | `PUT` | `/tasks/{uuid}` | - | `Task.TaskUpdateInput` | `Task-task.read` | `update_task` |
| `delete` | `$em->tasks->delete('uuid', expectedVersion: 1)` | `DELETE` | `/tasks/{uuid}` | expected_version?: int | - | `void` | `delete_task` |
| `assign` | `$em->tasks->assign('uuid', $body)` | `PUT` | `/tasks/{uuid}/actions/assign` | - | `Task.TaskAssignInput` | `Task-task.read` | `assign_task` |
| `complete` | `$em->tasks->complete('uuid', $body)` | `PUT` | `/tasks/{uuid}/actions/complete` | - | `Task.TaskVersionInput` | `Task-task.read` | `complete_task` |
| `reopen` | `$em->tasks->reopen('uuid', $body)` | `PUT` | `/tasks/{uuid}/actions/reopen` | - | `Task.TaskReopenInput` | `Task-task.read` | `reopen_task` |

### <a id="templateImages"></a>`templateImages`

- Access: `$em->templateImages`
- API path: `/template_images`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `import` | `$em->templateImages->import($body)` | `POST` | `/template_images/actions/import` | - | `TemplateImage.ImportTemplateImageInput-template_image.import` | `TemplateImage-template_image.read` | `import_template_image` |
| `create` | `$em->templateImages->create($bytes, $filename)` | `POST` | `/template_images` | - | `application/octet-stream` | `TemplateImage-template_image.read` | `upload_template_image` |

### <a id="templateImageUploadLinks"></a>`templateImageUploadLinks`

- Access: `$em->templateImageUploadLinks`
- API path: `/template_image_upload_links`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `create` | `$em->templateImageUploadLinks->create($body)` | `POST` | `/template_image_upload_links` | - | `TemplateImageUploadLink.CreateTemplateImageUploadLinkInput-template_image_upload_link.write` | `TemplateImageUploadLink-template_image_upload_link.read` | `create_template_image_upload_link` |

### <a id="templateImageUploads"></a>`templateImageUploads`

- Access: `$em->templateImageUploads`
- API path: `/template_image_uploads`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `update` | `$em->templateImageUploads->update('token', $bytes)` | `PUT` | `/template_image_uploads/{token}` | - | `application/octet-stream` | `TemplateImage-template_image.read` | `upload_template_image_with_link` |

### <a id="templates"></a>`templates`

- Access: `$em->templates`
- API path: `/templates`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->templates->list($query)` | `GET` | `/templates` | page?: int, itemsPerPage?: int, title?: string, type?: string, order[created_at]?: string, order[updated_at]?: string, order[title]?: string | - | `Page<Template-template.read>` | `list_templates` |
| `create` | `$em->templates->create($body)` | `POST` | `/templates` | - | `Template-template.write` | `Template-template.read` | `create_template` |
| `get` | `$em->templates->get('uuid')` | `GET` | `/templates/{uuid}` | - | - | `Template-template.read_template.read.detail` | `get_template` |
| `update` | `$em->templates->update('uuid', $body)` | `PUT` | `/templates/{uuid}` | - | `Template-template.write.update_template` | `Template-template.read` | `update_template` |
| `delete` | `$em->templates->delete('uuid')` | `DELETE` | `/templates/{uuid}` | - | - | `void` | `delete_template` |
| `fromBeeSession` | `$em->templates->fromBeeSession($body)` | `POST` | `/templates/actions/from_bee_session` | - | `Template.CreateTemplateFromBeeSessionInput-template.write_from_bee_session` | `Template-template.read` | `create_template_from_bee_session` |
| `regenerateSimpleJson` | `$em->templates->regenerateSimpleJson('uuid')` | `POST` | `/templates/{uuid}/actions/regenerate_simple_json` | - | - | `Template-template.read` | `regenerate_template_simple_json` |
| `sendTest` | `$em->templates->sendTest('uuid', $body)` | `PUT` | `/templates/{uuid}/actions/send_test` | - | `Template.TemplateSendTestInput-template.write_send_test` | `array` | `send_template_test` |
| `getPreview` | `$em->templates->getPreview('uuid', device: 'device')` | `GET` | `/templates/{uuid}/preview` | device?: string | - | `TemplatePreview-template_preview.read` | `get_template_preview` |

### <a id="templatesSchema"></a>`templatesSchema`

- Access: `$em->templatesSchema`
- API path: `/templates_schema`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `get` | `$em->templatesSchema->get()` | `GET` | `/templates_schema` | - | - | `TemplateSchema` | `get_template_schema` |

### <a id="themeIndustries"></a>`themeIndustries`

- Access: `$em->themeIndustries`
- API path: `/theme_industries`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->themeIndustries->list($query)` | `GET` | `/theme_industries` | page?: int, itemsPerPage?: int | - | `Page<ThemeIndustry-theme_industry.read>` | `list_theme_industries` |

### <a id="themes"></a>`themes`

- Access: `$em->themes`
- API path: `/themes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->themes->list($query)` | `GET` | `/themes` | page?: int, itemsPerPage?: int, title?: string, types?: string, industries?: string, requires_pro?: bool, is_new?: bool, order[created_at]?: string | - | `Page<Theme-theme.read>` | `list_themes` |
| `get` | `$em->themes->get('uuid')` | `GET` | `/themes/{uuid}` | - | - | `Theme-theme.read` | `get_theme` |
| `createTemplate` | `$em->themes->createTemplate('uuid', $body)` | `POST` | `/themes/{uuid}/actions/create_template` | - | `Theme.CreateTemplateFromThemeInput-theme.write` | `Theme.TemplateResource-template.read` | `create_template_from_theme` |

### <a id="themeTypes"></a>`themeTypes`

- Access: `$em->themeTypes`
- API path: `/theme_types`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->themeTypes->list($query)` | `GET` | `/theme_types` | page?: int, itemsPerPage?: int | - | `Page<ThemeType-theme_type.read>` | `list_theme_types` |

### <a id="treatmentPurposes"></a>`treatmentPurposes`

- Access: `$em->treatmentPurposes`
- API path: `/treatment_purposes`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->treatmentPurposes->list($query)` | `GET` | `/treatment_purposes` | page?: int, itemsPerPage?: int | - | `Page<TreatmentPurpose-treatment_purpose.read>` | `list_treatment_purposes` |
| `create` | `$em->treatmentPurposes->create($body)` | `POST` | `/treatment_purposes` | - | `TreatmentPurpose-treatment_purpose.write` | `TreatmentPurpose-treatment_purpose.read` | `create_treatment_purpose` |
| `get` | `$em->treatmentPurposes->get('uuid')` | `GET` | `/treatment_purposes/{uuid}` | - | - | `TreatmentPurpose-treatment_purpose.read` | `get_treatment_purpose` |
| `update` | `$em->treatmentPurposes->update('uuid', $body)` | `PUT` | `/treatment_purposes/{uuid}` | - | `TreatmentPurpose-treatment_purpose.write` | `TreatmentPurpose-treatment_purpose.read` | `update_treatment_purpose` |
| `delete` | `$em->treatmentPurposes->delete('uuid')` | `DELETE` | `/treatment_purposes/{uuid}` | - | - | `void` | `delete_treatment_purpose` |

### <a id="usableBookingPages"></a>`usableBookingPages`

- Access: `$em->usableBookingPages`
- API path: `/usable_booking_pages`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->usableBookingPages->list($query)` | `GET` | `/usable_booking_pages` | page?: int, itemsPerPage?: int | - | `Page<UsableBookingPage-usable_booking_page.read>` | `list_usable_booking_pages` |
| `get` | `$em->usableBookingPages->get('uuid')` | `GET` | `/usable_booking_pages/{uuid}` | - | - | `UsableBookingPage-usable_booking_page.read` | `get_usable_booking_page` |

### <a id="webhookConfigs"></a>`webhookConfigs`

- Access: `$em->webhookConfigs`
- API path: `/webhooks`
- Child resources: `webhookEvents`, `webhookRequests`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->webhookConfigs->list($query)` | `GET` | `/webhooks` | page?: int, itemsPerPage?: int, audience?: string, order[created_at]?: string, order[updated_at]?: string | - | `Page<Webhook-webhook.read>` | `list_webhooks` |
| `create` | `$em->webhookConfigs->create($body)` | `POST` | `/webhooks` | - | `Webhook-webhook.write.create_webhook` | `Webhook-webhook.read` | `create_webhook` |
| `get` | `$em->webhookConfigs->get('uuid')` | `GET` | `/webhooks/{uuid}` | - | - | `Webhook-webhook.read` | `get_webhook` |
| `update` | `$em->webhookConfigs->update('uuid', $body)` | `PUT` | `/webhooks/{uuid}` | - | `Webhook-webhook.write` | `Webhook-webhook.read` | `update_webhook` |
| `delete` | `$em->webhookConfigs->delete('uuid')` | `DELETE` | `/webhooks/{uuid}` | - | - | `void` | `delete_webhook` |

### <a id="webhookConfigs.webhookEvents"></a>`webhookConfigs.webhookEvents`

- Access: `$em->webhookConfigs('webhookUuid')->webhookEvents`
- API path: `/webhooks/{webhookUuid}/webhook_events`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->webhookConfigs('webhookUuid')->webhookEvents->list($query)` | `GET` | `/webhooks/{webhookUuid}/webhook_events` | page?: int, itemsPerPage?: int, event_type?: string, order[created_at]?: string, order[updated_at]?: string, order[event_type]?: string | - | `Page<WebhookEvent-webhook_event.read>` | `list_webhook_events` |
| `get` | `$em->webhookConfigs('webhookUuid')->webhookEvents->get('uuid')` | `GET` | `/webhooks/{webhookUuid}/webhook_events/{uuid}` | - | - | `WebhookEvent-webhook_event.read` | `get_webhook_event` |

### <a id="webhookConfigs.webhookRequests"></a>`webhookConfigs.webhookRequests`

- Access: `$em->webhookConfigs('webhookUuid')->webhookRequests`
- API path: `/webhooks/{webhookUuid}/webhook_requests`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->webhookConfigs('webhookUuid')->webhookRequests->list($query)` | `GET` | `/webhooks/{webhookUuid}/webhook_requests` | page?: int, itemsPerPage?: int, order[created_at]?: string, order[updated_at]?: string, order[successful]?: string | - | `Page<WebhookRequest-webhook_request.read>` | `list_webhook_requests` |
| `get` | `$em->webhookConfigs('webhookUuid')->webhookRequests->get('uuid')` | `GET` | `/webhooks/{webhookUuid}/webhook_requests/{uuid}` | - | - | `WebhookRequest-webhook_request.read` | `get_webhook_request` |

### <a id="workflowAnswerFields"></a>`workflowAnswerFields`

- Access: `$em->workflowAnswerFields`
- API path: `/workflow_answer_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->workflowAnswerFields->list($query)` | `GET` | `/workflow_answer_fields` | audience: string, form?: string | - | `Page<WorkflowAnswerField-workflow_answer_field.read>` | `list_workflow_answer_fields` |

### <a id="workflowPieces"></a>`workflowPieces`

- Access: `$em->workflowPieces`
- API path: `/workflow_pieces`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->workflowPieces->list($query)` | `GET` | `/workflow_pieces` | - | - | `Page<WorkflowPiece-workflow_piece.read>` | `list_workflow_pieces` |

### <a id="workflowRecordFilterFields"></a>`workflowRecordFilterFields`

- Access: `$em->workflowRecordFilterFields`
- API path: `/workflow_record_filter_fields`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->workflowRecordFilterFields->list($query)` | `GET` | `/workflow_record_filter_fields` | type: string | - | `Page<WorkflowRecordFilterField-workflow_record_filter_field.read>` | `list_workflow_record_filter_fields` |

### <a id="workflows"></a>`workflows`

- Access: `$em->workflows`
- API path: `/workflows`
- Child resources: `executions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->workflows->list($query)` | `GET` | `/workflows` | search?: string, status?: string, display_status?: string, entry_state?: string, execution_state?: string, needs_attention?: bool, page?: int, itemsPerPage?: int | - | `Page<Workflow-workflow.list>` | `list_workflows` |
| `create` | `$em->workflows->create($body)` | `POST` | `/workflows` | - | `Workflow.WorkflowCreateInput` | `Workflow-workflow.read_workflow.validation` | `create_workflow` |
| `get` | `$em->workflows->get('uuid')` | `GET` | `/workflows/{uuid}` | - | - | `Workflow-workflow.read` | `get_workflow` |
| `update` | `$em->workflows->update('uuid', $body)` | `PUT` | `/workflows/{uuid}` | - | `Workflow.WorkflowUpdateInput` | `Workflow-workflow.read_workflow.validation` | `update_workflow` |
| `delete` | `$em->workflows->delete('uuid')` | `DELETE` | `/workflows/{uuid}` | - | - | `void` | `delete_workflow` |
| `pause` | `$em->workflows->pause('uuid')` | `POST` | `/workflows/{uuid}/actions/pause` | - | - | `Workflow-workflow.read` | `pause_workflow` |
| `publish` | `$em->workflows->publish('uuid', $body)` | `POST` | `/workflows/{uuid}/actions/publish` | - | `Workflow.WorkflowPublishInput` | `Workflow-workflow.read` | `publish_workflow` |
| `resume` | `$em->workflows->resume('uuid')` | `POST` | `/workflows/{uuid}/actions/resume` | - | - | `Workflow-workflow.read` | `resume_workflow` |
| `getValidation` | `$em->workflows->getValidation('uuid')` | `GET` | `/workflows/{uuid}/validation` | - | - | `WorkflowValidation-workflow_validation.read` | `get_workflow_validation` |
| `updateEntryState` | `$em->workflows->updateEntryState('uuid', $body)` | `PUT` | `/workflows/{uuid}/entry_state` | - | `Workflow.WorkflowEntryStateInput` | `Workflow-workflow.read` | `set_workflow_entry_state` |

### <a id="workflows.executions"></a>`workflows.executions`

- Access: `$em->workflows('uuid')->executions`
- API path: `/workflows/{uuid}/executions`

| Method | Call | HTTP | Path | Query Params | Body | Returns | Operation ID |
|---|---|---|---|---|---|---|---|
| `list` | `$em->workflows('uuid')->executions->list($query)` | `GET` | `/workflows/{uuid}/executions` | state?: string, revision?: int, subject_type?: string, subject_uuid?: string, search?: string, created_from?: string, created_before?: string, itemsPerPage?: int, cursor[gt]?: string | - | `Page<WorkflowExecution-workflow_execution.list>` | `list_workflow_executions` |
| `get` | `$em->workflows('uuid')->executions->get('executionUuid')` | `GET` | `/workflows/{uuid}/executions/{executionUuid}` | - | - | `WorkflowExecution-workflow_execution.read` | `get_workflow_execution` |

