# DomainDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The domain name, e.g. example.com. |
**is_default** | **bool** | Whether the account&#39;s default sender uses this domain. |
**requires_verification** | **bool** | True while SPF, DKIM or the tracking domain still fail verification; emails from the domain may be delivered poorly until fixed. |
**has_ever_been_verified** | **bool** | Whether the domain passed verification at least once. |
**dns** | [**\ElasticEmail\Model\DomainDnsChecks**](DomainDnsChecks.md) |  |
**dkim_record** | [**\ElasticEmail\Model\DomainDkimRecord**](DomainDkimRecord.md) |  | [optional]
**tracking** | [**\ElasticEmail\Model\DomainTracking**](DomainTracking.md) |  |
**bounces** | [**\ElasticEmail\Model\DomainBounces**](DomainBounces.md) |  |
**is_marked_for_deletion** | **bool** | Whether the domain&#39;s HTTPS tracking is scheduled for removal. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
