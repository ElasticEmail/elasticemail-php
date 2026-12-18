# WebhookDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Identifier of the webhook, a UUID, used in its path and sent with every signed notification as X-ElasticEmail-Webhook-Id. |
**name** | **string** | Name the webhook is listed under, when it was given one. | [optional]
**url** | **string** | Endpoint the notifications are sent to. |
**is_enabled** | **bool** | Whether notifications are sent. A disabled webhook keeps its settings and sends nothing. |
**events** | [**\ElasticEmail\Model\WebhookEvents**](WebhookEvents.md) |  |
**notify_once_per_email** | **bool** | Whether only the first occurrence of each event is sent for an email, rather than every occurrence. |
**signing_enabled** | **bool** | Whether every request carries an HMAC-SHA256 signature made with the webhook&#39;s signing secret. Chosen when the webhook is added and cannot be changed. |
**delivery_method** | [**\ElasticEmail\Model\WebhookDelivery**](WebhookDelivery.md) |  |
**signing_secret** | **string** | Secret the signatures are made with. Present only in the response that adds a signed webhook and in the one that rotates its secret, and never returned again: store it when it is returned. | [optional]
**created_at** | **\DateTime** | When the webhook was added, when known. | [optional]
**updated_at** | **\DateTime** | When the webhook was last changed, when it has been. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
