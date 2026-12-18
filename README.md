<!-- BEGIN GENERATED:logo -->
<div align="center">

<img src=".github/ee-logo.png" alt="Elastic Email" width="96" />
<!-- END GENERATED:logo -->

# Elastic Email PHP SDK

<!-- BEGIN GENERATED:header -->
The official PHP client library for the [Elastic Email](https://elasticemail.com) REST API v5.

[![Packagist](https://img.shields.io/packagist/v/elasticemail/elasticemail-php?logo=packagist&logoColor=white&label=Packagist&color=F28D1A)](https://packagist.org/packages/elasticemail/elasticemail-php)
[![Packagist downloads](https://img.shields.io/packagist/dt/elasticemail/elasticemail-php?logo=packagist&logoColor=white&label=downloads&color=F28D1A)](https://packagist.org/packages/elasticemail/elasticemail-php/stats)
[![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?logo=php&logoColor=white)](https://www.php.net/supported-versions.php)
[![API](https://img.shields.io/badge/API-v5-0A7BBB)](https://docs.elasticemail.com/docs/api-reference/v5)
[![OpenAPI Generator](https://img.shields.io/badge/generated%20by-OpenAPI%20Generator-6BA539?logo=openapiinitiative&logoColor=white)](https://openapi-generator.tech)
[![MCP](https://img.shields.io/badge/MCP-compatible-5A45FF)](#use-with-ai-agents)
[![License: MIT](https://img.shields.io/github/license/ElasticEmail/elasticemail-php?color=yellow)](LICENSE)

[![Latest release](https://img.shields.io/github/v/release/ElasticEmail/elasticemail-php?logo=github&label=release)](https://github.com/ElasticEmail/elasticemail-php/releases)
[![Last commit](https://img.shields.io/github/last-commit/ElasticEmail/elasticemail-php?logo=github)](https://github.com/ElasticEmail/elasticemail-php/commits/master)
[![Open issues](https://img.shields.io/github/issues/ElasticEmail/elasticemail-php?logo=github)](https://github.com/ElasticEmail/elasticemail-php/issues)
[![GitHub stars](https://img.shields.io/github/stars/ElasticEmail/elasticemail-php?style=flat&logo=github)](https://github.com/ElasticEmail/elasticemail-php/stargazers)

[What it does](#what-it-does) •
[Installation](#installation) •
[Quick start](#quick-start) •
[Examples](#more-examples) •
[API reference](#api-reference) •
[Models](#models) •
[Contributing](#contributing)

</div>

---
<!-- END GENERATED:header -->

<p align="center">
  <img src=".github/quickstart.gif" alt="Sending a transactional email and loading delivery statistics with the Elastic Email PHP SDK" width="820" />
</p>

## What it does

Elastic Email sends email for businesses: the receipts, password resets and other messages an app sends one at a time, and the newsletters and campaigns that go out to a whole contact list.

This library lets your own software use Elastic Email without anyone opening the Elastic Email app. It could send an order confirmation the moment someone buys, add every new sign-up to a mailing list, pause a campaign when a product sells out, or put last week's open and click numbers on your company dashboard.

You'll need an Elastic Email account with an API key, and someone comfortable writing PHP. If you'd rather have an AI assistant such as Claude do this work, see [Use with AI agents](#use-with-ai-agents). That route needs no programming.

## What you can do

You can send one email or thousands, with your own content or a saved template, and attach files. Every send gets a transaction ID that you can use later to see what happened to it.

Contacts can be added, updated, imported from a CSV file and exported. You can group them into lists, or into segments that follow a rule, such as everyone who opened an email in the last 30 days. Campaigns go out to those lists and segments, and you can schedule them, pause them or split-test versions against each other.

Statistics show how many emails were delivered, opened, clicked or bounced, for the whole account or for one campaign, and the event log has the same detail for each message. Addresses that bounced or unsubscribed go on a suppression list, so you don't email them again by mistake. You can also check that addresses are valid before you send to them.

Elastic Email can tell your software when something happens to a message, such as a delivery, an open or a bounce, by posting it to a web address you choose (a webhook). Email that arrives at your domain can be forwarded or passed to your server too.

Setup is covered as well: verifying your sending domains, managing API keys, and running sub-accounts for clients or teams.

### For PHP developers

- **Transactional and bulk email.** Send single messages, bulk campaigns or CSV merge-file sends.
- **Safe retries.** Pass an `Idempotency-Key` to the send methods so a retried send is delivered and charged only once.
- **Contacts, lists and segments.** Add, update, import, export and bulk-delete contacts.
- **Campaigns and automations.** Create, update, pause and trigger automations for a contact.
- **Templates, files and attachments.** Manage templates and uploaded files.
- **Domains.** Verify sending domains and check SPF, DKIM, tracking and certificate status.
- **Webhooks and inbound routes.** Receive delivery events, optionally signed with HMAC-SHA256 and sent as JSON, and route incoming mail.
- **Statistics, events and suppressions.** Track delivery, bounces, complaints and unsubscribes.
- **Subaccounts and security.** Manage subaccounts and API keys.
- **Sync and async.** Every endpoint has a blocking method and an `…Async` method that returns a Guzzle promise.

## How it works

<p align="center">
  <img src=".github/how-it-works.svg" alt="Your app calls the Elastic Email REST API through this SDK, AI agents use the hosted MCP server, and Elastic Email posts message events to your webhook endpoint" width="900" />
</p>

Your program talks to Elastic Email through this library, using an API key. AI assistants such as Claude can do many of the same things through the Elastic Email MCP server. When something happens to a message you sent, Elastic Email can post the news straight to your server as a webhook, or your program can read it from the event log later. Webhooks can be signed, so your server can check they really came from Elastic Email.

## Requirements

| Requirement | Version |
| --- | --- |
| PHP | 7.4 or later (PHP 8.x supported) |
| Extensions | `curl`, `json`, `mbstring` |
| HTTP client | [Guzzle](https://github.com/guzzle/guzzle) 7.3 or later |

You'll also need an Elastic Email **API key**. You can create one in your [API settings](https://app.elasticemail.com/marketing/settings/new/manage-api). Each endpoint's documentation lists the access level it needs.

## Installation

Install the [`elasticemail/elasticemail-php`](https://packagist.org/packages/elasticemail/elasticemail-php) package from Packagist with [Composer](https://getcomposer.org/):

```bash
composer require elasticemail/elasticemail-php
```

Or add it to your `composer.json`:

<!-- BEGIN GENERATED:install -->
```json
{
  "require": {
    "elasticemail/elasticemail-php": "^5.0"
  }
}
```
<!-- END GENERATED:install -->

Composer installs the dependencies ([guzzlehttp/guzzle](https://packagist.org/packages/guzzlehttp/guzzle) and [guzzlehttp/psr7](https://packagist.org/packages/guzzlehttp/psr7)) for you. Then load Composer's autoloader:

```php
require_once __DIR__ . '/vendor/autoload.php';
```

## Quick start

> [!IMPORTANT]
> Elastic Email only sends from verified domains. Before your first send, [verify your sending domain](https://docs.elasticemail.com/docs/verify-domain) and use an address on that domain as the sender.

### Configure the client

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use ElasticEmail\Api\EmailsApi;
use ElasticEmail\ApiException;
use ElasticEmail\Configuration;
use ElasticEmail\Model;

$config = Configuration::getDefaultConfiguration()
    ->setApiKey('X-Auth-Token', getenv('ELASTICEMAIL_API_KEY'));
```

> [!TIP]
> Keep your API key out of source code. Load it from an environment variable, a `.env` file kept out of version control or a secrets manager.

### Send a transactional email

```php
$emails = new EmailsApi(new GuzzleHttp\Client(), $config);

$message = new Model\TransactionalEmail([
    'recipients' => new Model\TransactionalEmailRecipients([
        'to' => ['john.doe@example.com'],
    ]),
    'content' => new Model\EmailContent([
        'from' => 'My App <no-reply@yourdomain.com>',
        'subject' => 'Welcome aboard!',
        'body' => [
            new Model\EmailBodyPart([
                'content_type' => Model\EmailBodyType::HTML,
                'content' => '<h1>Hello!</h1><p>Thanks for signing up.</p>',
            ]),
            new Model\EmailBodyPart([
                'content_type' => Model\EmailBodyType::PLAIN_TEXT,
                'content' => 'Hello! Thanks for signing up.',
            ]),
        ],
    ]),
]);

try {
    $result = $emails->emailsTransactionalPost($message)->getData();
    echo "Sent. TransactionId: {$result->getTransactionId()}, MessageId: {$result->getMessageId()}", PHP_EOL;
} catch (ApiException $e) {
    // Errors are application/problem+json: getResponseObject() is a Model\Api5Problem with a stable code.
    $problem = $e->getResponseObject();
    echo "Elastic Email API error {$e->getCode()}: ", $problem?->getCode() ?? $e->getMessage(), PHP_EOL;
}
```

The `from` address must use a domain you've [verified in your Elastic Email account](https://docs.elasticemail.com/docs/verify-domain).

Every successful call returns an envelope: the result is in `getData()` (an array, plus `getPage()`, for lists), next to `getState()`, `getBlockers()` and `getNextSteps()`. A failed call throws an `ApiException` whose `getResponseObject()` is the `application/problem+json` body as a `Model\Api5Problem`: `getCode()` (such as `unauthenticated`, `validation_failed` or `domain_not_found`), `getTitle()`, `getDetail()`, `getStatus()` and `getBlockers()`.

### Retry a send safely (Idempotency-Key)

Pass an `Idempotency-Key` to `emailsPost`, `emailsTransactionalPost`, `emailsMergeFilePost` or the `…WithAttachmentsPost` sends so a retry after a timeout or a dropped connection can't send the same email twice. If Elastic Email already processed the key, it returns the stored response (same `TransactionId` and `MessageId`) and sends nothing again.

```php
// One key per logical send (a UUID v4); reuse it only to retry that same send.
$bytes = random_bytes(16);
$bytes[6] = chr(ord($bytes[6]) & 0x0f | 0x40);
$bytes[8] = chr(ord($bytes[8]) & 0x3f | 0x80);
$idempotencyKey = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));

for ($attempt = 1; ; $attempt++) {
    try {
        $result = $emails->emailsTransactionalPost($message, $idempotencyKey);
        break;
    } catch (ApiException $e) {
        // Retry network errors (code 0), 409 and 5xx with the same key and the same $message.
        $retryable = $e->getCode() === 0 || $e->getCode() === 409 || $e->getCode() >= 500;
        if (!$retryable || $attempt === 3) {
            throw $e;
        }
        sleep($e->getResponseObject()?->getPoll()?->getAfterSeconds() ?? 2);
    }
}
```

Keys are kept for 24 hours per account, and a retry must send the same body: reusing a key with a different request returns `422` (`idempotency_key_reused`). A `409` (`idempotency_key_in_progress`) means the first request with that key is still running, and a `503` (`idempotency_key_unconfirmed`) means the key couldn't be checked, so wait for the problem's `poll` seconds and retry with the same key. The header is optional, and sends without it work as before.

### Send from a template with merge fields

```php
$message = new Model\TransactionalEmail([
    'recipients' => new Model\TransactionalEmailRecipients([
        'to' => ['john.doe@example.com'],
    ]),
    'content' => new Model\EmailContent([
        'from' => 'My App <no-reply@yourdomain.com>',
        'template_name' => 'welcome-template',
        'merge' => [new Model\EmailMergeField(['name' => 'firstname', 'value' => 'John'])],
    ]),
]);

$emails->emailsTransactionalPost($message);
```

### Using a proxy

Pass any Guzzle options, such as a proxy or timeouts, to the HTTP client:

```php
$client = new GuzzleHttp\Client([
    'proxy' => 'http://myProxyUrl:80/',
    'timeout' => 600,
]);

$emails = new EmailsApi($client, $config);
```

### Create a signed webhook

Webhooks can sign every request with HMAC-SHA256 and send events as a `POST` with a JSON body. Both options are set when you create the webhook and can't be changed later. Webhooks created without them keep working as unsigned `GET` requests.

```php
use ElasticEmail\Api\WebhooksApi;
use ElasticEmail\Model\WebhookDelivery;
use ElasticEmail\Model\WebhookEventsToAdd;
use ElasticEmail\Model\WebhookToAdd;

$webhooksApi = new WebhooksApi(new GuzzleHttp\Client(), $config);

$webhook = $webhooksApi->webhooksPost(new WebhookToAdd([
    'name' => 'my-webhook',
    'url' => 'https://your-app.example.com/webhook',
    'events' => new WebhookEventsToAdd(['sent' => true, 'opened' => true, 'clicked' => true]),
    'signing_enabled' => true,
    'delivery_method' => WebhookDelivery::POST_JSON,
]))->getData();

// Returned only now: store it, e.g. as ELASTICEMAIL_WEBHOOK_SECRET.
echo $webhook->getSigningSecret();
```

`SigningSecret` is returned only when the webhook is created and when you rotate it with `webhooksByWebhookidSecretRotatePost`, so store it right away. Each signed request carries `X-ElasticEmail-Timestamp` and `X-ElasticEmail-Signature: v1=<hex>`, where the signature is `hex(HMAC-SHA256(secret, "{timestamp}\n{METHOD}\n{path and query}\n{raw body}"))`. Verify it against the raw body before you parse the JSON, reject timestamps more than 5 minutes old, and compare in constant time. The [webhooks guide](https://github.com/ElasticEmail/elasticemail-examples/blob/main/docs/webhooks.md) and the [examples repository](https://github.com/ElasticEmail/elasticemail-examples) have ready-made handlers.

## More examples

More complete, runnable samples are in the **[Elastic Email examples repository](https://github.com/ElasticEmail/elasticemail-examples)**. It covers transactional email, SMTP, webhooks, inbound email, contacts and serverless platforms across 20+ languages and frameworks.

- 🐘 [PHP examples](https://github.com/ElasticEmail/elasticemail-examples/tree/main/php-elasticemail-examples)
- 📂 [All examples](https://github.com/ElasticEmail/elasticemail-examples)

This repository also includes short snippets for common tasks in [`examples/functions`](examples/functions):

<details>
<summary><strong>Show snippets</strong></summary>

| Snippet | Description |
| --- | --- |
| [addBulkContacts](examples/functions/addBulkContacts.php) | [readme](examples/functions/addBulkContacts.md) |
| [addCampaign](examples/functions/addCampaign.php) | [readme](examples/functions/addCampaign.md) |
| [addList](examples/functions/addList.php) | [readme](examples/functions/addList.md) |
| [addSingleContact](examples/functions/addSingleContact.php) | [readme](examples/functions/addSingleContact.md) |
| [addTemplate](examples/functions/addTemplate.php) | [readme](examples/functions/addTemplate.md) |
| [deleteCampaign](examples/functions/deleteCampaign.php) | [readme](examples/functions/deleteCampaign.md) |
| [deleteContact](examples/functions/deleteContact.php) | [readme](examples/functions/deleteContact.md) |
| [deleteContacts](examples/functions/deleteContacts.php) | [readme](examples/functions/deleteContacts.md) |
| [deleteList](examples/functions/deleteList.php) | [readme](examples/functions/deleteList.md) |
| [deleteTemplate](examples/functions/deleteTemplate.php) | [readme](examples/functions/deleteTemplate.md) |
| [exportContacts](examples/functions/exportContacts.php) | [readme](examples/functions/exportContacts.md) |
| [loadCampaign](examples/functions/loadCampaign.php) | [readme](examples/functions/loadCampaign.md) |
| [loadCampaigns](examples/functions/loadCampaigns.php) | [readme](examples/functions/loadCampaigns.md) |
| [loadCampaignsStats](examples/functions/loadCampaignsStats.php) | [readme](examples/functions/loadCampaignsStats.md) |
| [loadChannelsStats](examples/functions/loadChannelsStats.php) | [readme](examples/functions/loadChannelsStats.md) |
| [loadList](examples/functions/loadList.php) | [readme](examples/functions/loadList.md) |
| [loadStatistics](examples/functions/loadStatistics.php) | [readme](examples/functions/loadStatistics.md) |
| [loadTemplate](examples/functions/loadTemplate.php) | [readme](examples/functions/loadTemplate.md) |
| [sendBulkEmails](examples/functions/sendBulkEmails.php) | [readme](examples/functions/sendBulkEmails.md) |
| [sendTransactionalEmails](examples/functions/sendTransactionalEmails.php) | [readme](examples/functions/sendTransactionalEmails.md) |
| [updateCampaign](examples/functions/updateCampaign.php) | [readme](examples/functions/updateCampaign.md) |
| [uploadContacts](examples/functions/uploadContacts.php) | [readme](examples/functions/uploadContacts.md) |

</details>

## Authentication

| Scheme | Header | Used for |
| --- | --- | --- |
| `apikey` | `X-Auth-Token` | All API calls |

## Use with AI agents

Elastic Email hosts an MCP server at `https://mcp.elasticemail.com`. Connect Claude, Cursor, VS Code or another MCP client to it and sign in with your Elastic Email account, or send an API key in the `X-Auth-Token` header. The assistant can then send email, manage contacts, lists, segments and campaigns, and read campaign statistics for you. Setup for each client is in [elasticemail-mcp-server](https://github.com/ElasticEmail/elasticemail-mcp-server).

Things to ask an agent once it's connected:

- "How did my campaigns do this month? Rank them by click rate."
- "Add jane@example.com and tom@example.com to the Newsletter list."
- "Send a test of the Spring Sale template to me at me@example.com."
- "Pause the Black Friday campaign and tell me how many people it has reached so far."

## API limits

<!-- BEGIN GENERATED:api-limits -->
- Up to **20 concurrent connections** per account. Past the rate limit the API returns `429` with the code `rate_limited`: wait the `poll.after_seconds` it gives and retry
- A request with no response for about **50 seconds** fails with a gateway error (`5xx`)
- Up to **50 recipients** per `POST /emails/transactional` and **1000 contacts or suppressions** per upload (`413` above that). For more recipients, send one bulk `POST /emails`
<!-- END GENERATED:api-limits -->

## API reference

<!-- BEGIN GENERATED:api-reference -->
All URIs are relative to `https://api.elasticemail.com/v5`. The SDK covers **130 endpoints** across 16 API classes: `CampaignsApi`, `ContactsApi`, `DomainsApi`, `EmailsApi`, `EventsApi`, `FilesApi`, `InboundRoutesApi`, `ListsApi`, `SecurityApi`, `SegmentsApi`, `StatisticsApi`, `SubAccountsApi`, `SuppressionsApi`, `TemplatesApi`, `VerificationsApi` and `WebhooksApi`.

<details>
<summary><strong>Show all endpoints</strong></summary>

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*CampaignsApi* | [**campaignsAutomationByAutomationnameTriggerPost**](docs/Api/CampaignsApi.md#campaignsautomationbyautomationnametriggerpost) | **POST** /campaigns/automation/{automationName}/trigger | Trigger Automation for Contact
*CampaignsApi* | [**campaignsByCampaignnameDelete**](docs/Api/CampaignsApi.md#campaignsbycampaignnamedelete) | **DELETE** /campaigns/{campaignName} | Delete Campaign
*CampaignsApi* | [**campaignsByCampaignnameGet**](docs/Api/CampaignsApi.md#campaignsbycampaignnameget) | **GET** /campaigns/{campaignName} | Load Campaign
*CampaignsApi* | [**campaignsByCampaignnamePausePut**](docs/Api/CampaignsApi.md#campaignsbycampaignnamepauseput) | **PUT** /campaigns/{campaignName}/pause | Pause Campaign
*CampaignsApi* | [**campaignsByCampaignnamePut**](docs/Api/CampaignsApi.md#campaignsbycampaignnameput) | **PUT** /campaigns/{campaignName} | Update Campaign
*CampaignsApi* | [**campaignsGet**](docs/Api/CampaignsApi.md#campaignsget) | **GET** /campaigns | List Campaigns
*CampaignsApi* | [**campaignsPost**](docs/Api/CampaignsApi.md#campaignspost) | **POST** /campaigns | Add Campaign
*ContactsApi* | [**contactsByEmailDelete**](docs/Api/ContactsApi.md#contactsbyemaildelete) | **DELETE** /contacts/{email} | Delete Contact
*ContactsApi* | [**contactsByEmailGet**](docs/Api/ContactsApi.md#contactsbyemailget) | **GET** /contacts/{email} | Get Contact
*ContactsApi* | [**contactsByEmailHistoryGet**](docs/Api/ContactsApi.md#contactsbyemailhistoryget) | **GET** /contacts/{email}/history | Load Contact History
*ContactsApi* | [**contactsByEmailPatch**](docs/Api/ContactsApi.md#contactsbyemailpatch) | **PATCH** /contacts/{email} | Update Contact
*ContactsApi* | [**contactsDeleteBy-rulePost**](docs/Api/ContactsApi.md#contactsdeleteby-rulepost) | **POST** /contacts/delete/by-rule | Delete Contacts by Rule
*ContactsApi* | [**contactsDeletePost**](docs/Api/ContactsApi.md#contactsdeletepost) | **POST** /contacts/delete | Delete Contacts
*ContactsApi* | [**contactsExportAllPost**](docs/Api/ContactsApi.md#contactsexportallpost) | **POST** /contacts/export/all | Export All Contacts
*ContactsApi* | [**contactsExportBy-rulePost**](docs/Api/ContactsApi.md#contactsexportby-rulepost) | **POST** /contacts/export/by-rule | Export Contacts by Rule
*ContactsApi* | [**contactsExportByIdStatusGet**](docs/Api/ContactsApi.md#contactsexportbyidstatusget) | **GET** /contacts/export/{id}/status | Get Contact Export Status
*ContactsApi* | [**contactsExportPost**](docs/Api/ContactsApi.md#contactsexportpost) | **POST** /contacts/export | Export Contacts
*ContactsApi* | [**contactsGet**](docs/Api/ContactsApi.md#contactsget) | **GET** /contacts | List Contacts
*ContactsApi* | [**contactsImportFrom-urlPost**](docs/Api/ContactsApi.md#contactsimportfrom-urlpost) | **POST** /contacts/import/from-url | Import Contacts from URL
*ContactsApi* | [**contactsImportPost**](docs/Api/ContactsApi.md#contactsimportpost) | **POST** /contacts/import | Import Contacts
*ContactsApi* | [**contactsPost**](docs/Api/ContactsApi.md#contactspost) | **POST** /contacts | Add Contacts
*DomainsApi* | [**domainsByDomainDelete**](docs/Api/DomainsApi.md#domainsbydomaindelete) | **DELETE** /domains/{domain} | Delete Domain
*DomainsApi* | [**domainsByDomainDkimPost**](docs/Api/DomainsApi.md#domainsbydomaindkimpost) | **POST** /domains/{domain}/dkim | Generate DKIM Keys
*DomainsApi* | [**domainsByDomainGet**](docs/Api/DomainsApi.md#domainsbydomainget) | **GET** /domains/{domain} | Load Domain
*DomainsApi* | [**domainsByDomainPut**](docs/Api/DomainsApi.md#domainsbydomainput) | **PUT** /domains/{domain} | Update Domain
*DomainsApi* | [**domainsByDomainRestrictedGet**](docs/Api/DomainsApi.md#domainsbydomainrestrictedget) | **GET** /domains/{domain}/restricted | Check Domain Restriction
*DomainsApi* | [**domainsByDomainVerificationPut**](docs/Api/DomainsApi.md#domainsbydomainverificationput) | **PUT** /domains/{domain}/verification | Verify Domain
*DomainsApi* | [**domainsByEmailDefaultPatch**](docs/Api/DomainsApi.md#domainsbyemaildefaultpatch) | **PATCH** /domains/{email}/default | Set Default Sender
*DomainsApi* | [**domainsGet**](docs/Api/DomainsApi.md#domainsget) | **GET** /domains | List Domains
*DomainsApi* | [**domainsPost**](docs/Api/DomainsApi.md#domainspost) | **POST** /domains | Add Domain
*EmailsApi* | [**emailsByMessageidViewGet**](docs/Api/EmailsApi.md#emailsbymessageidviewget) | **GET** /emails/{messageId}/view | View Email
*EmailsApi* | [**emailsByTransactionidStatusGet**](docs/Api/EmailsApi.md#emailsbytransactionidstatusget) | **GET** /emails/{transactionId}/status | Get Send Status
*EmailsApi* | [**emailsMerge-filePost**](docs/Api/EmailsApi.md#emailsmerge-filepost) | **POST** /emails/merge-file | Send Email To A CSV File
*EmailsApi* | [**emailsPost**](docs/Api/EmailsApi.md#emailspost) | **POST** /emails | Send Bulk Email
*EmailsApi* | [**emailsTransactionalPost**](docs/Api/EmailsApi.md#emailstransactionalpost) | **POST** /emails/transactional | Send Transactional Email
*EmailsApi* | [**emailsTransactionalWith-attachmentsPost**](docs/Api/EmailsApi.md#emailstransactionalwith-attachmentspost) | **POST** /emails/transactional/with-attachments | Send Transactional Email With Attachments
*EmailsApi* | [**emailsWith-attachmentsPost**](docs/Api/EmailsApi.md#emailswith-attachmentspost) | **POST** /emails/with-attachments | Send Bulk Email With Attachments
*EventsApi* | [**eventsByTransactionidGet**](docs/Api/EventsApi.md#eventsbytransactionidget) | **GET** /events/{transactionId} | List Transaction Events
*EventsApi* | [**eventsChannelsByNameExportPost**](docs/Api/EventsApi.md#eventschannelsbynameexportpost) | **POST** /events/channels/{name}/export | Export Channel Events
*EventsApi* | [**eventsChannelsByNameGet**](docs/Api/EventsApi.md#eventschannelsbynameget) | **GET** /events/channels/{name} | List Channel Events
*EventsApi* | [**eventsChannelsExportByIdStatusGet**](docs/Api/EventsApi.md#eventschannelsexportbyidstatusget) | **GET** /events/channels/export/{id}/status | Get Channel Event Export Status
*EventsApi* | [**eventsExportByIdStatusGet**](docs/Api/EventsApi.md#eventsexportbyidstatusget) | **GET** /events/export/{id}/status | Get Event Export Status
*EventsApi* | [**eventsExportPost**](docs/Api/EventsApi.md#eventsexportpost) | **POST** /events/export | Export Events
*EventsApi* | [**eventsGet**](docs/Api/EventsApi.md#eventsget) | **GET** /events | List Events
*EventsApi* | [**eventsMessagesByMsgidGet**](docs/Api/EventsApi.md#eventsmessagesbymsgidget) | **GET** /events/messages/{msgid} | Load Message Event History
*FilesApi* | [**filesByNameDelete**](docs/Api/FilesApi.md#filesbynamedelete) | **DELETE** /files/{name} | Delete File
*FilesApi* | [**filesByNameGet**](docs/Api/FilesApi.md#filesbynameget) | **GET** /files/{name} | Download File
*FilesApi* | [**filesByNameInfoGet**](docs/Api/FilesApi.md#filesbynameinfoget) | **GET** /files/{name}/info | Load File Details
*FilesApi* | [**filesGet**](docs/Api/FilesApi.md#filesget) | **GET** /files | List Files
*FilesApi* | [**filesPost**](docs/Api/FilesApi.md#filespost) | **POST** /files | Upload File
*InboundRoutesApi* | [**inboundroutesByRouteidDelete**](docs/Api/InboundRoutesApi.md#inboundroutesbyrouteiddelete) | **DELETE** /inbound-routes/{routeId} | Delete Inbound Route
*InboundRoutesApi* | [**inboundroutesByRouteidGet**](docs/Api/InboundRoutesApi.md#inboundroutesbyrouteidget) | **GET** /inbound-routes/{routeId} | Load Inbound Route
*InboundRoutesApi* | [**inboundroutesByRouteidPatch**](docs/Api/InboundRoutesApi.md#inboundroutesbyrouteidpatch) | **PATCH** /inbound-routes/{routeId} | Update Inbound Route
*InboundRoutesApi* | [**inboundroutesGet**](docs/Api/InboundRoutesApi.md#inboundroutesget) | **GET** /inbound-routes | List Inbound Routes
*InboundRoutesApi* | [**inboundroutesOrderPut**](docs/Api/InboundRoutesApi.md#inboundroutesorderput) | **PUT** /inbound-routes/order | Change Inbound Route Order
*InboundRoutesApi* | [**inboundroutesPost**](docs/Api/InboundRoutesApi.md#inboundroutespost) | **POST** /inbound-routes | Add Inbound Route
*ListsApi* | [**listsByListnameContactsAllPost**](docs/Api/ListsApi.md#listsbylistnamecontactsallpost) | **POST** /lists/{listName}/contacts/all | Add All Contacts to List
*ListsApi* | [**listsByListnameContactsBy-rulePost**](docs/Api/ListsApi.md#listsbylistnamecontactsby-rulepost) | **POST** /lists/{listName}/contacts/by-rule | Add Contacts to List by Rule
*ListsApi* | [**listsByListnameContactsGet**](docs/Api/ListsApi.md#listsbylistnamecontactsget) | **GET** /lists/{listName}/contacts | List Contacts in List
*ListsApi* | [**listsByListnameContactsPost**](docs/Api/ListsApi.md#listsbylistnamecontactspost) | **POST** /lists/{listName}/contacts | Add Contacts to List
*ListsApi* | [**listsByListnameContactsRemoveAllPost**](docs/Api/ListsApi.md#listsbylistnamecontactsremoveallpost) | **POST** /lists/{listName}/contacts/remove/all | Remove All Contacts from List
*ListsApi* | [**listsByListnameContactsRemoveBy-rulePost**](docs/Api/ListsApi.md#listsbylistnamecontactsremoveby-rulepost) | **POST** /lists/{listName}/contacts/remove/by-rule | Remove Contacts from List by Rule
*ListsApi* | [**listsByListnameContactsRemovePost**](docs/Api/ListsApi.md#listsbylistnamecontactsremovepost) | **POST** /lists/{listName}/contacts/remove | Remove Contacts from List
*ListsApi* | [**listsByListnameDelete**](docs/Api/ListsApi.md#listsbylistnamedelete) | **DELETE** /lists/{listName} | Delete List
*ListsApi* | [**listsByListnameGet**](docs/Api/ListsApi.md#listsbylistnameget) | **GET** /lists/{listName} | Get List
*ListsApi* | [**listsByListnamePatch**](docs/Api/ListsApi.md#listsbylistnamepatch) | **PATCH** /lists/{listName} | Update List
*ListsApi* | [**listsGet**](docs/Api/ListsApi.md#listsget) | **GET** /lists | List Lists
*ListsApi* | [**listsPost**](docs/Api/ListsApi.md#listspost) | **POST** /lists | Add List
*SecurityApi* | [**securityApikeysByNameDelete**](docs/Api/SecurityApi.md#securityapikeysbynamedelete) | **DELETE** /security/apikeys/{name} | Delete API Key
*SecurityApi* | [**securityApikeysByNameGet**](docs/Api/SecurityApi.md#securityapikeysbynameget) | **GET** /security/apikeys/{name} | Load API Key
*SecurityApi* | [**securityApikeysByNamePatch**](docs/Api/SecurityApi.md#securityapikeysbynamepatch) | **PATCH** /security/apikeys/{name} | Update API Key
*SecurityApi* | [**securityApikeysGet**](docs/Api/SecurityApi.md#securityapikeysget) | **GET** /security/apikeys | List API Keys
*SecurityApi* | [**securityApikeysPost**](docs/Api/SecurityApi.md#securityapikeyspost) | **POST** /security/apikeys | Add API Key
*SecurityApi* | [**securitySmtpByNameDelete**](docs/Api/SecurityApi.md#securitysmtpbynamedelete) | **DELETE** /security/smtp/{name} | Delete SMTP Credential
*SecurityApi* | [**securitySmtpByNameGet**](docs/Api/SecurityApi.md#securitysmtpbynameget) | **GET** /security/smtp/{name} | Load SMTP Credential
*SecurityApi* | [**securitySmtpByNamePatch**](docs/Api/SecurityApi.md#securitysmtpbynamepatch) | **PATCH** /security/smtp/{name} | Update SMTP Credential
*SecurityApi* | [**securitySmtpGet**](docs/Api/SecurityApi.md#securitysmtpget) | **GET** /security/smtp | List SMTP Credentials
*SecurityApi* | [**securitySmtpPost**](docs/Api/SecurityApi.md#securitysmtppost) | **POST** /security/smtp | Add SMTP Credential
*SegmentsApi* | [**segmentsBySegmentnameDelete**](docs/Api/SegmentsApi.md#segmentsbysegmentnamedelete) | **DELETE** /segments/{segmentName} | Delete Segment
*SegmentsApi* | [**segmentsBySegmentnameGet**](docs/Api/SegmentsApi.md#segmentsbysegmentnameget) | **GET** /segments/{segmentName} | Get Segment
*SegmentsApi* | [**segmentsBySegmentnamePatch**](docs/Api/SegmentsApi.md#segmentsbysegmentnamepatch) | **PATCH** /segments/{segmentName} | Update Segment
*SegmentsApi* | [**segmentsGet**](docs/Api/SegmentsApi.md#segmentsget) | **GET** /segments | List Segments
*SegmentsApi* | [**segmentsPost**](docs/Api/SegmentsApi.md#segmentspost) | **POST** /segments | Add Segment
*StatisticsApi* | [**statisticsCampaignsByNameGet**](docs/Api/StatisticsApi.md#statisticscampaignsbynameget) | **GET** /statistics/campaigns/{name} | Load Campaign Statistics
*StatisticsApi* | [**statisticsCampaignsGet**](docs/Api/StatisticsApi.md#statisticscampaignsget) | **GET** /statistics/campaigns | List Campaign Statistics
*StatisticsApi* | [**statisticsChannelsByNameGet**](docs/Api/StatisticsApi.md#statisticschannelsbynameget) | **GET** /statistics/channels/{name} | Load Channel Statistics
*StatisticsApi* | [**statisticsChannelsGet**](docs/Api/StatisticsApi.md#statisticschannelsget) | **GET** /statistics/channels | List Channel Statistics
*StatisticsApi* | [**statisticsGet**](docs/Api/StatisticsApi.md#statisticsget) | **GET** /statistics | Load Account Statistics
*SubAccountsApi* | [**subaccountsByEmailCreditsPatch**](docs/Api/SubAccountsApi.md#subaccountsbyemailcreditspatch) | **PATCH** /subaccounts/{email}/credits | Change Subaccount Credits
*SubAccountsApi* | [**subaccountsByEmailDelete**](docs/Api/SubAccountsApi.md#subaccountsbyemaildelete) | **DELETE** /subaccounts/{email} | Request Subaccount Deletion
*SubAccountsApi* | [**subaccountsByEmailGet**](docs/Api/SubAccountsApi.md#subaccountsbyemailget) | **GET** /subaccounts/{email} | Load Subaccount
*SubAccountsApi* | [**subaccountsByEmailSettingsEmailPatch**](docs/Api/SubAccountsApi.md#subaccountsbyemailsettingsemailpatch) | **PATCH** /subaccounts/{email}/settings/email | Update Subaccount Email Settings
*SubAccountsApi* | [**subaccountsGet**](docs/Api/SubAccountsApi.md#subaccountsget) | **GET** /subaccounts | List Subaccounts
*SubAccountsApi* | [**subaccountsPost**](docs/Api/SubAccountsApi.md#subaccountspost) | **POST** /subaccounts | Add Subaccount
*SuppressionsApi* | [**suppressionsBouncesGet**](docs/Api/SuppressionsApi.md#suppressionsbouncesget) | **GET** /suppressions/bounces | List Bounced Suppressions
*SuppressionsApi* | [**suppressionsBouncesImportPost**](docs/Api/SuppressionsApi.md#suppressionsbouncesimportpost) | **POST** /suppressions/bounces/import | Import Bounced Suppressions
*SuppressionsApi* | [**suppressionsBouncesPost**](docs/Api/SuppressionsApi.md#suppressionsbouncespost) | **POST** /suppressions/bounces | Add Bounced Suppressions
*SuppressionsApi* | [**suppressionsByEmailDelete**](docs/Api/SuppressionsApi.md#suppressionsbyemaildelete) | **DELETE** /suppressions/{email} | Delete Suppression
*SuppressionsApi* | [**suppressionsByEmailGet**](docs/Api/SuppressionsApi.md#suppressionsbyemailget) | **GET** /suppressions/{email} | Get Suppression
*SuppressionsApi* | [**suppressionsComplaintsGet**](docs/Api/SuppressionsApi.md#suppressionscomplaintsget) | **GET** /suppressions/complaints | List Complaint Suppressions
*SuppressionsApi* | [**suppressionsComplaintsImportPost**](docs/Api/SuppressionsApi.md#suppressionscomplaintsimportpost) | **POST** /suppressions/complaints/import | Import Complaint Suppressions
*SuppressionsApi* | [**suppressionsComplaintsPost**](docs/Api/SuppressionsApi.md#suppressionscomplaintspost) | **POST** /suppressions/complaints | Add Complaint Suppressions
*SuppressionsApi* | [**suppressionsGet**](docs/Api/SuppressionsApi.md#suppressionsget) | **GET** /suppressions | List Suppressions
*SuppressionsApi* | [**suppressionsPost**](docs/Api/SuppressionsApi.md#suppressionspost) | **POST** /suppressions | Add Suppressions
*SuppressionsApi* | [**suppressionsUnsubscribesGet**](docs/Api/SuppressionsApi.md#suppressionsunsubscribesget) | **GET** /suppressions/unsubscribes | List Unsubscribed Suppressions
*SuppressionsApi* | [**suppressionsUnsubscribesImportPost**](docs/Api/SuppressionsApi.md#suppressionsunsubscribesimportpost) | **POST** /suppressions/unsubscribes/import | Import Unsubscribed Suppressions
*SuppressionsApi* | [**suppressionsUnsubscribesPost**](docs/Api/SuppressionsApi.md#suppressionsunsubscribespost) | **POST** /suppressions/unsubscribes | Add Unsubscribed Suppressions
*TemplatesApi* | [**templatesByTemplatenameDelete**](docs/Api/TemplatesApi.md#templatesbytemplatenamedelete) | **DELETE** /templates/{templateName} | Delete Template
*TemplatesApi* | [**templatesByTemplatenameGet**](docs/Api/TemplatesApi.md#templatesbytemplatenameget) | **GET** /templates/{templateName} | Get Template
*TemplatesApi* | [**templatesByTemplatenamePut**](docs/Api/TemplatesApi.md#templatesbytemplatenameput) | **PUT** /templates/{templateName} | Update Template
*TemplatesApi* | [**templatesCategoriesListGet**](docs/Api/TemplatesApi.md#templatescategorieslistget) | **GET** /templates/categories/list | List Templates by Category
*TemplatesApi* | [**templatesGet**](docs/Api/TemplatesApi.md#templatesget) | **GET** /templates | List Templates
*TemplatesApi* | [**templatesPost**](docs/Api/TemplatesApi.md#templatespost) | **POST** /templates | Add Template
*VerificationsApi* | [**verificationsByEmailDelete**](docs/Api/VerificationsApi.md#verificationsbyemaildelete) | **DELETE** /verifications/{email} | Delete Email Verification
*VerificationsApi* | [**verificationsByEmailGet**](docs/Api/VerificationsApi.md#verificationsbyemailget) | **GET** /verifications/{email} | Get Email Verification
*VerificationsApi* | [**verificationsByEmailPost**](docs/Api/VerificationsApi.md#verificationsbyemailpost) | **POST** /verifications/{email} | Verify Email
*VerificationsApi* | [**verificationsFilesByIdDelete**](docs/Api/VerificationsApi.md#verificationsfilesbyiddelete) | **DELETE** /verifications/files/{id} | Delete Verification File
*VerificationsApi* | [**verificationsFilesByIdDownloadGet**](docs/Api/VerificationsApi.md#verificationsfilesbyiddownloadget) | **GET** /verifications/files/{id}/download | Get Verification File Download
*VerificationsApi* | [**verificationsFilesByIdGet**](docs/Api/VerificationsApi.md#verificationsfilesbyidget) | **GET** /verifications/files/{id} | Get Verification File
*VerificationsApi* | [**verificationsFilesByIdResultsGet**](docs/Api/VerificationsApi.md#verificationsfilesbyidresultsget) | **GET** /verifications/files/{id}/results | List Verification File Results
*VerificationsApi* | [**verificationsFilesByIdStartPost**](docs/Api/VerificationsApi.md#verificationsfilesbyidstartpost) | **POST** /verifications/files/{id}/start | Start Verification File
*VerificationsApi* | [**verificationsFilesGet**](docs/Api/VerificationsApi.md#verificationsfilesget) | **GET** /verifications/files | List Verification Files
*VerificationsApi* | [**verificationsFilesPost**](docs/Api/VerificationsApi.md#verificationsfilespost) | **POST** /verifications/files | Upload Verification File
*VerificationsApi* | [**verificationsGet**](docs/Api/VerificationsApi.md#verificationsget) | **GET** /verifications | List Email Verifications
*WebhooksApi* | [**webhooksByWebhookidDelete**](docs/Api/WebhooksApi.md#webhooksbywebhookiddelete) | **DELETE** /webhooks/{webhookId} | Delete Webhook
*WebhooksApi* | [**webhooksByWebhookidGet**](docs/Api/WebhooksApi.md#webhooksbywebhookidget) | **GET** /webhooks/{webhookId} | Load Webhook
*WebhooksApi* | [**webhooksByWebhookidPatch**](docs/Api/WebhooksApi.md#webhooksbywebhookidpatch) | **PATCH** /webhooks/{webhookId} | Update Webhook
*WebhooksApi* | [**webhooksByWebhookidSecretRotatePost**](docs/Api/WebhooksApi.md#webhooksbywebhookidsecretrotatepost) | **POST** /webhooks/{webhookId}/secret/rotate | Rotate Webhook Signing Secret
*WebhooksApi* | [**webhooksGet**](docs/Api/WebhooksApi.md#webhooksget) | **GET** /webhooks | List Webhooks
*WebhooksApi* | [**webhooksPost**](docs/Api/WebhooksApi.md#webhookspost) | **POST** /webhooks | Add Webhook

</details>
<!-- END GENERATED:api-reference -->

## Models

<!-- BEGIN GENERATED:models -->
<details>
<summary><strong>Show all 221 models</strong></summary>

- [AccessLevel](docs/Model/AccessLevel.md)
- [Api5Actor](docs/Model/Api5Actor.md)
- [Api5AgentNote](docs/Model/Api5AgentNote.md)
- [Api5Blocker](docs/Model/Api5Blocker.md)
- [Api5DnsRecord](docs/Model/Api5DnsRecord.md)
- [Api5Envelope](docs/Model/Api5Envelope.md)
- [Api5Meta](docs/Model/Api5Meta.md)
- [Api5NextStep](docs/Model/Api5NextStep.md)
- [Api5Operation](docs/Model/Api5Operation.md)
- [Api5Page](docs/Model/Api5Page.md)
- [Api5Poll](docs/Model/Api5Poll.md)
- [Api5Problem](docs/Model/Api5Problem.md)
- [Api5RequestBody](docs/Model/Api5RequestBody.md)
- [Api5RequestPart](docs/Model/Api5RequestPart.md)
- [Api5State](docs/Model/Api5State.md)
- [ApiKeyChanges](docs/Model/ApiKeyChanges.md)
- [ApiKeyDetails](docs/Model/ApiKeyDetails.md)
- [ApiKeyDetailsApi5Envelope](docs/Model/ApiKeyDetailsApi5Envelope.md)
- [ApiKeyDetailsListApi5Envelope](docs/Model/ApiKeyDetailsListApi5Envelope.md)
- [ApiKeyPreset](docs/Model/ApiKeyPreset.md)
- [ApiKeyToAdd](docs/Model/ApiKeyToAdd.md)
- [BulkEmail](docs/Model/BulkEmail.md)
- [BulkEmailRecipient](docs/Model/BulkEmailRecipient.md)
- [CampaignContent](docs/Model/CampaignContent.md)
- [CampaignDeliveryOptimization](docs/Model/CampaignDeliveryOptimization.md)
- [CampaignDetails](docs/Model/CampaignDetails.md)
- [CampaignDetailsApi5Envelope](docs/Model/CampaignDetailsApi5Envelope.md)
- [CampaignDetailsListApi5Envelope](docs/Model/CampaignDetailsListApi5Envelope.md)
- [CampaignOptions](docs/Model/CampaignOptions.md)
- [CampaignRecipients](docs/Model/CampaignRecipients.md)
- [CampaignSplitOptimization](docs/Model/CampaignSplitOptimization.md)
- [CampaignSplitOptions](docs/Model/CampaignSplitOptions.md)
- [CampaignStatus](docs/Model/CampaignStatus.md)
- [CampaignToSave](docs/Model/CampaignToSave.md)
- [CampaignUtm](docs/Model/CampaignUtm.md)
- [ChannelStatisticsSummary](docs/Model/ChannelStatisticsSummary.md)
- [ChannelStatisticsSummaryApi5Envelope](docs/Model/ChannelStatisticsSummaryApi5Envelope.md)
- [ChannelStatisticsSummaryListApi5Envelope](docs/Model/ChannelStatisticsSummaryListApi5Envelope.md)
- [ConsentTracking](docs/Model/ConsentTracking.md)
- [ContactActivity](docs/Model/ContactActivity.md)
- [ContactAddOutcome](docs/Model/ContactAddOutcome.md)
- [ContactAddition](docs/Model/ContactAddition.md)
- [ContactAdditions](docs/Model/ContactAdditions.md)
- [ContactAdditionsApi5Envelope](docs/Model/ContactAdditionsApi5Envelope.md)
- [ContactChanges](docs/Model/ContactChanges.md)
- [ContactConsent](docs/Model/ContactConsent.md)
- [ContactCustomField](docs/Model/ContactCustomField.md)
- [ContactDeleteOutcome](docs/Model/ContactDeleteOutcome.md)
- [ContactDeletion](docs/Model/ContactDeletion.md)
- [ContactDeletions](docs/Model/ContactDeletions.md)
- [ContactDeletionsApi5Envelope](docs/Model/ContactDeletionsApi5Envelope.md)
- [ContactDetails](docs/Model/ContactDetails.md)
- [ContactDetailsApi5Envelope](docs/Model/ContactDetailsApi5Envelope.md)
- [ContactDetailsListApi5Envelope](docs/Model/ContactDetailsListApi5Envelope.md)
- [ContactExport](docs/Model/ContactExport.md)
- [ContactExportApi5Envelope](docs/Model/ContactExportApi5Envelope.md)
- [ContactExportCompressionFormat](docs/Model/ContactExportCompressionFormat.md)
- [ContactExportFileFormat](docs/Model/ContactExportFileFormat.md)
- [ContactExportStatus](docs/Model/ContactExportStatus.md)
- [ContactExportStatusApi5Envelope](docs/Model/ContactExportStatusApi5Envelope.md)
- [ContactHistoryEvent](docs/Model/ContactHistoryEvent.md)
- [ContactHistoryEventListApi5Envelope](docs/Model/ContactHistoryEventListApi5Envelope.md)
- [ContactHistoryEventType](docs/Model/ContactHistoryEventType.md)
- [ContactImport](docs/Model/ContactImport.md)
- [ContactImportApi5Envelope](docs/Model/ContactImportApi5Envelope.md)
- [ContactImportFromUrl](docs/Model/ContactImportFromUrl.md)
- [ContactSelectionByEmails](docs/Model/ContactSelectionByEmails.md)
- [ContactSelectionByRule](docs/Model/ContactSelectionByRule.md)
- [ContactSource](docs/Model/ContactSource.md)
- [ContactStatus](docs/Model/ContactStatus.md)
- [ContactToAdd](docs/Model/ContactToAdd.md)
- [ContactsDeleted](docs/Model/ContactsDeleted.md)
- [ContactsDeletedApi5Envelope](docs/Model/ContactsDeletedApi5Envelope.md)
- [ContactsToAdd](docs/Model/ContactsToAdd.md)
- [CreditChange](docs/Model/CreditChange.md)
- [DomainBounces](docs/Model/DomainBounces.md)
- [DomainCertificate](docs/Model/DomainCertificate.md)
- [DomainCertificateStatus](docs/Model/DomainCertificateStatus.md)
- [DomainDetails](docs/Model/DomainDetails.md)
- [DomainDetailsApi5Envelope](docs/Model/DomainDetailsApi5Envelope.md)
- [DomainDetailsListApi5Envelope](docs/Model/DomainDetailsListApi5Envelope.md)
- [DomainDkimRecord](docs/Model/DomainDkimRecord.md)
- [DomainDkimRecordApi5Envelope](docs/Model/DomainDkimRecordApi5Envelope.md)
- [DomainDnsChecks](docs/Model/DomainDnsChecks.md)
- [DomainRestriction](docs/Model/DomainRestriction.md)
- [DomainRestrictionApi5Envelope](docs/Model/DomainRestrictionApi5Envelope.md)
- [DomainToAdd](docs/Model/DomainToAdd.md)
- [DomainToUpdate](docs/Model/DomainToUpdate.md)
- [DomainTracking](docs/Model/DomainTracking.md)
- [DomainTrackingStatus](docs/Model/DomainTrackingStatus.md)
- [DomainTrackingType](docs/Model/DomainTrackingType.md)
- [EmailBodyPart](docs/Model/EmailBodyPart.md)
- [EmailBodyType](docs/Model/EmailBodyType.md)
- [EmailContent](docs/Model/EmailContent.md)
- [EmailEncoding](docs/Model/EmailEncoding.md)
- [EmailFailureReason](docs/Model/EmailFailureReason.md)
- [EmailHeader](docs/Model/EmailHeader.md)
- [EmailMergeField](docs/Model/EmailMergeField.md)
- [EmailMessage](docs/Model/EmailMessage.md)
- [EmailMessageApi5Envelope](docs/Model/EmailMessageApi5Envelope.md)
- [EmailMessageAttachment](docs/Model/EmailMessageAttachment.md)
- [EmailMessageStatus](docs/Model/EmailMessageStatus.md)
- [EmailOptions](docs/Model/EmailOptions.md)
- [EmailPredictedVerificationStatus](docs/Model/EmailPredictedVerificationStatus.md)
- [EmailRecipientFailure](docs/Model/EmailRecipientFailure.md)
- [EmailSendResult](docs/Model/EmailSendResult.md)
- [EmailSendResultApi5Envelope](docs/Model/EmailSendResultApi5Envelope.md)
- [EmailSettings](docs/Model/EmailSettings.md)
- [EmailSettingsChanges](docs/Model/EmailSettingsChanges.md)
- [EmailTransactionProgress](docs/Model/EmailTransactionProgress.md)
- [EmailTransactionRecipients](docs/Model/EmailTransactionRecipients.md)
- [EmailTransactionStatus](docs/Model/EmailTransactionStatus.md)
- [EmailTransactionStatusApi5Envelope](docs/Model/EmailTransactionStatusApi5Envelope.md)
- [EmailUtm](docs/Model/EmailUtm.md)
- [EmailVerification](docs/Model/EmailVerification.md)
- [EmailVerificationApi5Envelope](docs/Model/EmailVerificationApi5Envelope.md)
- [EmailVerificationListApi5Envelope](docs/Model/EmailVerificationListApi5Envelope.md)
- [EmailVerificationStatus](docs/Model/EmailVerificationStatus.md)
- [EmailsToSuppress](docs/Model/EmailsToSuppress.md)
- [EventDetails](docs/Model/EventDetails.md)
- [EventDetailsListApi5Envelope](docs/Model/EventDetailsListApi5Envelope.md)
- [EventExport](docs/Model/EventExport.md)
- [EventExportApi5Envelope](docs/Model/EventExportApi5Envelope.md)
- [EventExportCompressionFormat](docs/Model/EventExportCompressionFormat.md)
- [EventExportFileFormat](docs/Model/EventExportFileFormat.md)
- [EventExportStatus](docs/Model/EventExportStatus.md)
- [EventExportStatusApi5Envelope](docs/Model/EventExportStatusApi5Envelope.md)
- [EventHorizon](docs/Model/EventHorizon.md)
- [EventMessageCategory](docs/Model/EventMessageCategory.md)
- [EventOrderBy](docs/Model/EventOrderBy.md)
- [EventType](docs/Model/EventType.md)
- [InboundAction](docs/Model/InboundAction.md)
- [InboundFilterType](docs/Model/InboundFilterType.md)
- [InboundRouteChanges](docs/Model/InboundRouteChanges.md)
- [InboundRouteDetails](docs/Model/InboundRouteDetails.md)
- [InboundRouteDetailsApi5Envelope](docs/Model/InboundRouteDetailsApi5Envelope.md)
- [InboundRouteDetailsListApi5Envelope](docs/Model/InboundRouteDetailsListApi5Envelope.md)
- [InboundRouteOrder](docs/Model/InboundRouteOrder.md)
- [InboundRouteToAdd](docs/Model/InboundRouteToAdd.md)
- [ListChanges](docs/Model/ListChanges.md)
- [ListContactChange](docs/Model/ListContactChange.md)
- [ListContactChanges](docs/Model/ListContactChanges.md)
- [ListContactChangesApi5Envelope](docs/Model/ListContactChangesApi5Envelope.md)
- [ListContactEmails](docs/Model/ListContactEmails.md)
- [ListContactOutcome](docs/Model/ListContactOutcome.md)
- [ListContactRule](docs/Model/ListContactRule.md)
- [ListDetails](docs/Model/ListDetails.md)
- [ListDetailsApi5Envelope](docs/Model/ListDetailsApi5Envelope.md)
- [ListDetailsListApi5Envelope](docs/Model/ListDetailsListApi5Envelope.md)
- [ListToAdd](docs/Model/ListToAdd.md)
- [ListedTemplateScope](docs/Model/ListedTemplateScope.md)
- [MergeFileEmail](docs/Model/MergeFileEmail.md)
- [MessageEvent](docs/Model/MessageEvent.md)
- [MessageEventHistory](docs/Model/MessageEventHistory.md)
- [MessageEventHistoryApi5Envelope](docs/Model/MessageEventHistoryApi5Envelope.md)
- [NewApiKey](docs/Model/NewApiKey.md)
- [NewApiKeyApi5Envelope](docs/Model/NewApiKeyApi5Envelope.md)
- [NewSmtpCredential](docs/Model/NewSmtpCredential.md)
- [NewSmtpCredentialApi5Envelope](docs/Model/NewSmtpCredentialApi5Envelope.md)
- [SegmentChanges](docs/Model/SegmentChanges.md)
- [SegmentDetails](docs/Model/SegmentDetails.md)
- [SegmentDetailsApi5Envelope](docs/Model/SegmentDetailsApi5Envelope.md)
- [SegmentDetailsListApi5Envelope](docs/Model/SegmentDetailsListApi5Envelope.md)
- [SegmentToAdd](docs/Model/SegmentToAdd.md)
- [SmtpCredentialChanges](docs/Model/SmtpCredentialChanges.md)
- [SmtpCredentialDetails](docs/Model/SmtpCredentialDetails.md)
- [SmtpCredentialDetailsApi5Envelope](docs/Model/SmtpCredentialDetailsApi5Envelope.md)
- [SmtpCredentialDetailsListApi5Envelope](docs/Model/SmtpCredentialDetailsListApi5Envelope.md)
- [SmtpCredentialToAdd](docs/Model/SmtpCredentialToAdd.md)
- [StatisticsSummary](docs/Model/StatisticsSummary.md)
- [StatisticsSummaryApi5Envelope](docs/Model/StatisticsSummaryApi5Envelope.md)
- [StoredFile](docs/Model/StoredFile.md)
- [StoredFileApi5Envelope](docs/Model/StoredFileApi5Envelope.md)
- [StoredFileListApi5Envelope](docs/Model/StoredFileListApi5Envelope.md)
- [SubaccountCreated](docs/Model/SubaccountCreated.md)
- [SubaccountCreatedApi5Envelope](docs/Model/SubaccountCreatedApi5Envelope.md)
- [SubaccountDetails](docs/Model/SubaccountDetails.md)
- [SubaccountDetailsApi5Envelope](docs/Model/SubaccountDetailsApi5Envelope.md)
- [SubaccountDetailsListApi5Envelope](docs/Model/SubaccountDetailsListApi5Envelope.md)
- [SubaccountStatus](docs/Model/SubaccountStatus.md)
- [SubaccountToAdd](docs/Model/SubaccountToAdd.md)
- [Suppression](docs/Model/Suppression.md)
- [SuppressionApi5Envelope](docs/Model/SuppressionApi5Envelope.md)
- [SuppressionImport](docs/Model/SuppressionImport.md)
- [SuppressionImportApi5Envelope](docs/Model/SuppressionImportApi5Envelope.md)
- [SuppressionListApi5Envelope](docs/Model/SuppressionListApi5Envelope.md)
- [SuppressionType](docs/Model/SuppressionType.md)
- [SuppressionsAdded](docs/Model/SuppressionsAdded.md)
- [SuppressionsAddedApi5Envelope](docs/Model/SuppressionsAddedApi5Envelope.md)
- [SuppressionsToAdd](docs/Model/SuppressionsToAdd.md)
- [TemplateBodyPart](docs/Model/TemplateBodyPart.md)
- [TemplateBodyType](docs/Model/TemplateBodyType.md)
- [TemplateCategoryItem](docs/Model/TemplateCategoryItem.md)
- [TemplateCategoryItemListApi5Envelope](docs/Model/TemplateCategoryItemListApi5Envelope.md)
- [TemplateDetails](docs/Model/TemplateDetails.md)
- [TemplateDetailsApi5Envelope](docs/Model/TemplateDetailsApi5Envelope.md)
- [TemplateDetailsListApi5Envelope](docs/Model/TemplateDetailsListApi5Envelope.md)
- [TemplateListCategory](docs/Model/TemplateListCategory.md)
- [TemplateScope](docs/Model/TemplateScope.md)
- [TemplateToSave](docs/Model/TemplateToSave.md)
- [TemplateType](docs/Model/TemplateType.md)
- [TransactionalEmail](docs/Model/TransactionalEmail.md)
- [TransactionalEmailRecipients](docs/Model/TransactionalEmailRecipients.md)
- [VerificationFile](docs/Model/VerificationFile.md)
- [VerificationFileApi5Envelope](docs/Model/VerificationFileApi5Envelope.md)
- [VerificationFileDownload](docs/Model/VerificationFileDownload.md)
- [VerificationFileDownloadApi5Envelope](docs/Model/VerificationFileDownloadApi5Envelope.md)
- [VerificationFileListApi5Envelope](docs/Model/VerificationFileListApi5Envelope.md)
- [VerificationFileStart](docs/Model/VerificationFileStart.md)
- [VerificationFileStartApi5Envelope](docs/Model/VerificationFileStartApi5Envelope.md)
- [VerificationFileState](docs/Model/VerificationFileState.md)
- [VerificationFileUpload](docs/Model/VerificationFileUpload.md)
- [WebhookChanges](docs/Model/WebhookChanges.md)
- [WebhookDelivery](docs/Model/WebhookDelivery.md)
- [WebhookDetails](docs/Model/WebhookDetails.md)
- [WebhookDetailsApi5Envelope](docs/Model/WebhookDetailsApi5Envelope.md)
- [WebhookDetailsListApi5Envelope](docs/Model/WebhookDetailsListApi5Envelope.md)
- [WebhookEventChanges](docs/Model/WebhookEventChanges.md)
- [WebhookEvents](docs/Model/WebhookEvents.md)
- [WebhookEventsToAdd](docs/Model/WebhookEventsToAdd.md)
- [WebhookToAdd](docs/Model/WebhookToAdd.md)

</details>
<!-- END GENERATED:models -->

## Tests

```bash
composer install
vendor/bin/phpunit
```

## Versioning

<!-- BEGIN GENERATED:versioning -->
The SDK follows the Elastic Email API v5. Package versions and release notes are listed on [Packagist](https://packagist.org/packages/elasticemail/elasticemail-php) and in [GitHub Releases](https://github.com/ElasticEmail/elasticemail-php/releases).

<details>
<summary>Build details</summary>

- API version: 5.0.0
- SDK version: 5.0.0
- Generator version: 7.27.0
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`

</details>
<!-- END GENERATED:versioning -->

## Contributing

<!-- BEGIN GENERATED:contributing -->
Contributions are welcome! Most of this SDK is generated from the Elastic Email OpenAPI specification, so please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

- 🐛 [Report a bug](https://github.com/ElasticEmail/elasticemail-php/issues/new?template=bug_report.md)
- 💡 [Request a feature](https://github.com/ElasticEmail/elasticemail-php/issues/new?template=feature_request.md)
- 🔒 [Report a security issue](SECURITY.md)

This project follows the [Contributor Covenant Code of Conduct](CODE_OF_CONDUCT.md).
<!-- END GENERATED:contributing -->

## Support

<!-- BEGIN GENERATED:support -->
> [!IMPORTANT]
> The fastest way to get help is the **chat widget on [elasticemail.com](https://elasticemail.com)**. Our support team can help with your account, sending, deliverability and API questions.

- 💬 [Chat with support on elasticemail.com](https://elasticemail.com) (preferred)
- 📚 [API documentation](https://docs.elasticemail.com/docs/api-reference/v5)
- 🧪 [Examples repository](https://github.com/ElasticEmail/elasticemail-examples)
- 🐛 [GitHub issues](https://github.com/ElasticEmail/elasticemail-php/issues), for bugs in this SDK only
<!-- END GENERATED:support -->

## License

<!-- BEGIN GENERATED:license -->
Released under the [MIT License](LICENSE). Copyright © 2021–2026 Elastic Email.
<!-- END GENERATED:license -->
