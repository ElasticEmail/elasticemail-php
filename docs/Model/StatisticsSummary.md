# StatisticsSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**recipients** | **int** | Total recipients across email and SMS sends. |
**email_total** | **int** | Total email recipients. |
**sms_total** | **int** | Total SMS recipients. |
**delivered** | **int** | Recipients whose messages were delivered. |
**bounced** | **int** | Recipients whose messages bounced, excluding messages not delivered or manually cancelled. |
**in_progress** | **int** | Recipients with messages still being processed. |
**opened** | **int** | Messages opened by their recipients. |
**clicked** | **int** | Messages with at least one tracked link click. |
**unsubscribed** | **int** | Recipients who unsubscribed. |
**complaints** | **int** | Messages reported as spam or abuse. |
**inbound** | **int** | Inbound messages received by the account. |
**manual_cancel** | **int** | Messages manually cancelled before delivery. |
**not_delivered** | **int** | Messages not delivered for reasons other than a bounce. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
