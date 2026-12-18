# EventDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**transaction_id** | **string** | Transaction identifier of the send that produced this event. |
**message_id** | **string** | Message identifier for the recipient that produced this event. |
**from** | **string** | Sender email address, when retained in the delivery log. |
**to** | **string** | Recipient email address, when retained in the delivery log. |
**subject** | **string** | Email subject, when retained in the delivery log. |
**type** | [**\ElasticEmail\Model\EventType**](EventType.md) |  |
**date** | **\DateTime** | UTC timestamp at which the event was recorded. |
**channel_name** | **string** | Name of the channel that sent the message, when one was recorded. |
**message_category** | [**\ElasticEmail\Model\EventMessageCategory**](EventMessageCategory.md) |  | [optional]
**next_try_on** | **\DateTime** | UTC timestamp at which a temporarily failed delivery will be retried. | [optional]
**message** | **string** | Error or bounce detail, when the event includes one. |
**ip_address** | **string** | Sending IP address, when the event records one. |
**pool_name** | **string** | Name of the sending IP pool, when the event records one. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
