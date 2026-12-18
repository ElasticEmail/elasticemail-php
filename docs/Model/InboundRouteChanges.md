# InboundRouteChanges

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | New name, at most 255 characters. Left out or null keeps the current one; a blank name is refused. | [optional]
**filter_type** | [**\ElasticEmail\Model\InboundFilterType**](InboundFilterType.md) |  | [optional]
**filter** | **string** | New pattern, as InboundRouteToAdd describes. Left out or null keeps the current one. | [optional]
**action** | [**\ElasticEmail\Model\InboundAction**](InboundAction.md) |  | [optional]
**destination** | **string** | New destination, as InboundRouteToAdd describes. Left out or null keeps the current one where it suits the action: an email address for ForwardToEmail, a URL for NotifyViaHttp and NotifyViaHttpRaw. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
