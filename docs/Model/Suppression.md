# Suppression

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**email** | **string** | Suppressed email address. |
**type** | [**\ElasticEmail\Model\SuppressionType**](SuppressionType.md) |  |
**friendly_error_message** | **string** | Explanation recorded when the address was suppressed, when available. | [optional]
**error_code** | **int** | SMTP error code that caused a bounce, when available. | [optional]
**date_updated** | **\DateTime** | When the suppression was last changed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
