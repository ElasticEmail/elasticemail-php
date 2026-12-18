# EmailTransactionStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**transaction_id** | **string** | The send&#39;s transaction id. |
**progress** | [**\ElasticEmail\Model\EmailTransactionProgress**](EmailTransactionProgress.md) |  |
**recipient_count** | **int** | How many recipients the send has. |
**pending_count** | **int** | How many emails are still waiting to be sent or retried. |
**delivered_count** | **int** | How many emails were delivered. |
**failed_count** | **int** | How many emails were not delivered; Failed says which and why. |
**opened_count** | **int** | How many delivered emails were opened. |
**clicked_count** | **int** | How many delivered emails had a link clicked. |
**unsubscribed_count** | **int** | How many recipients unsubscribed. |
**abuse_report_count** | **int** | How many recipients reported the email as spam. |
**failed** | [**\ElasticEmail\Model\EmailRecipientFailure[]**](EmailRecipientFailure.md) | Every recipient that was not delivered, and why. Empty when there is none. |
**recipients** | [**\ElasticEmail\Model\EmailTransactionRecipients**](EmailTransactionRecipients.md) |  | [optional]
**message_ids** | **string[]** | The message id of every email in the send, when includeMessageIds was asked for. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
