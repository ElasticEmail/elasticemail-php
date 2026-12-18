# CampaignToSave

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Campaign name. It is required when creating; on an update it must be omitted or equal the path name, because v5 does not rename campaigns. | [optional]
**status** | [**\ElasticEmail\Model\CampaignStatus**](CampaignStatus.md) |  |
**recipients** | [**\ElasticEmail\Model\CampaignRecipients**](CampaignRecipients.md) |  |
**excluded_recipients** | [**\ElasticEmail\Model\CampaignRecipients**](CampaignRecipients.md) |  | [optional]
**options** | [**\ElasticEmail\Model\CampaignOptions**](CampaignOptions.md) |  | [optional]
**content** | [**\ElasticEmail\Model\CampaignContent[]**](CampaignContent.md) | Email content variants. At least one item is required. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
