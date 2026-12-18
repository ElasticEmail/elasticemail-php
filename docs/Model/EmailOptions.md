# EmailOptions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**delay_minutes** | **int** | How many minutes to hold the email before sending it, at most 50400 (35 days). Leave it out to send now. | [optional]
**pool_name** | **string** | Name of the account&#39;s IP pool to send through. | [optional]
**channel_name** | **string** | Name of the channel the send is reported under. | [optional]
**encoding** | [**\ElasticEmail\Model\EmailEncoding**](EmailEncoding.md) |  | [optional]
**track_opens** | **bool** | Whether opens are tracked. Leave it out for the account&#39;s setting; only some accounts may turn it off. | [optional]
**track_clicks** | **bool** | Whether clicks are tracked. Leave it out for the account&#39;s setting; only some accounts may turn it off. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
