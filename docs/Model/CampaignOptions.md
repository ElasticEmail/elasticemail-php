# CampaignOptions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**delivery_optimization** | [**\ElasticEmail\Model\CampaignDeliveryOptimization**](CampaignDeliveryOptimization.md) |  | [optional]
**track_opens** | **bool** | Whether open tracking is enabled. Null uses the account default. | [optional]
**track_clicks** | **bool** | Whether click tracking is enabled. Null uses the account default. | [optional]
**schedule_for** | **\DateTime** | UTC date and time to send this campaign, when scheduled. | [optional]
**trigger_frequency** | **float** | Minutes between recurring sends. Defaults to 0 when omitted. | [optional]
**trigger_count** | **int** | Number of recurring sends. Defaults to 1 when omitted. | [optional]
**split_options** | [**\ElasticEmail\Model\CampaignSplitOptions**](CampaignSplitOptions.md) |  | [optional]
**send_at_local_time** | **bool** | Whether each recipient receives the email at its local time. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
