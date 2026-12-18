# MessageEventHistory

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message_id** | **string** | The message identifier that was read. |
**transaction_id** | **string** | The transaction that sent this message, when retained event records identify it. | [optional]
**events** | [**\ElasticEmail\Model\MessageEvent[]**](MessageEvent.md) | Every retained public event for this recipient, in chronological order. |
**event_horizon** | [**\ElasticEmail\Model\EventHorizon**](EventHorizon.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
