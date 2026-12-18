# EmailSettingsChanges

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**requires_email_credits** | **bool** | Whether the subaccount requires email credits to send. | [optional]
**monthly_refill_credits** | **int** | Credits refilled each month. | [optional]
**daily_send_limit** | **int** | Maximum messages sent per day. | [optional]
**email_size_limit** | **int** | Maximum email size in megabytes, from 1 to the parent&#39;s limit; an existing value may be retained. | [optional]
**max_contacts** | **int** | Maximum contacts, or zero to use the parent&#39;s limit. | [optional]
**enable_private_ip_purchase** | **bool** | Whether the subaccount may purchase a private IP. | [optional]
**pool_name** | **string** | The sending pool name. | [optional]
**valid_sender_domain_only** | **bool** | Whether sending requires a verified sender domain. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
