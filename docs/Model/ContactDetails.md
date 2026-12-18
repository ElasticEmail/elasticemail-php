# ContactDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**email** | **string** | The contact&#39;s email address. |
**status** | [**\ElasticEmail\Model\ContactStatus**](ContactStatus.md) |  |
**marketing_blocked_reason** | **string** | Why the contact&#39;s status stops marketing email, such as campaigns and automations; null when it does not. Only the status is considered here. When an email is sent, it can also be stopped by the account&#39;s block list, its plan, a remediation or the contact&#39;s score. | [optional]
**transactional_blocked_reason** | **string** | Why the contact&#39;s status stops transactional email; null when it does not. Only the status is considered here, as for marketing email. | [optional]
**first_name** | **string** | The contact&#39;s first name. | [optional]
**last_name** | **string** | The contact&#39;s last name. | [optional]
**custom_fields** | [**\ElasticEmail\Model\ContactCustomField[]**](ContactCustomField.md) | The contact&#39;s values for the account&#39;s custom contact fields. | [optional]
**consent** | [**\ElasticEmail\Model\ContactConsent**](ContactConsent.md) |  | [optional]
**source** | [**\ElasticEmail\Model\ContactSource**](ContactSource.md) |  |
**source_info** | **string** | More about where the contact was added from, when recorded. | [optional]
**date_added** | **\DateTime** | When the contact was added. | [optional]
**date_updated** | **\DateTime** | When the contact was last changed. | [optional]
**status_change_date** | **\DateTime** | When the contact&#39;s status last changed. | [optional]
**activity** | [**\ElasticEmail\Model\ContactActivity**](ContactActivity.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
