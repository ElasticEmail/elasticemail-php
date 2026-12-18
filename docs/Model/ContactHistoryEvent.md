# ContactHistoryEvent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**event_type** | [**\ElasticEmail\Model\ContactHistoryEventType**](ContactHistoryEventType.md) |  |
**event_date** | **\DateTime** | When it happened. |
**channel_name** | **string** | The name of the channel or campaign of the email the event concerns, when there is one. | [optional]
**template_name** | **string** | The name of the template of the email the event concerns, when it is known. | [optional]
**ip_address** | **string** | The IP address the event came from, when recorded. | [optional]
**country** | **string** | The country the event came from, when known. | [optional]
**data** | **string** | More about the event, when recorded. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
