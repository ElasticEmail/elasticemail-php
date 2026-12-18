# InboundRouteDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Identifier of the route, a UUID, used in its path. |
**name** | **string** | Name the route is listed under, unique on the account. |
**filter_type** | [**\ElasticEmail\Model\InboundFilterType**](InboundFilterType.md) |  |
**filter** | **string** | Pattern the recipient address or subject is matched against, ignoring case. See FilterType for the patterns. |
**action** | [**\ElasticEmail\Model\InboundAction**](InboundAction.md) |  |
**destination** | **string** | Email address mail is forwarded to (ForwardToEmail) or URL it is posted to (NotifyViaHttp, NotifyViaHttpRaw). Absent for Stop. | [optional]
**position** | **int** | Where the route runs among the account&#39;s routes, 1 being first. Every route whose filter matches runs, in this order, until a matching Stop route ends the run. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
