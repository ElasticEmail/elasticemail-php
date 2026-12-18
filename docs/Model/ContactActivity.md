# ContactActivity

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**total_sent** | **int** | How many emails were sent to the contact. |
**total_failed** | **int** | How many emails to the contact failed. |
**total_opened** | **int** | How many times the contact opened an email. |
**total_clicked** | **int** | How many times the contact clicked a link in an email. |
**last_sent** | **\DateTime** | When an email was last sent to the contact. | [optional]
**last_opened** | **\DateTime** | When the contact last opened an email. | [optional]
**last_clicked** | **\DateTime** | When the contact last clicked a link in an email. | [optional]
**last_failed** | **\DateTime** | When an email to the contact last failed. | [optional]
**last_ip** | **string** | The IP address of the contact&#39;s last open or click. | [optional]
**error_code** | **int** | The error code of the last failed email, when recorded. | [optional]
**friendly_error_message** | **string** | A readable description of the last failure, when recorded. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
