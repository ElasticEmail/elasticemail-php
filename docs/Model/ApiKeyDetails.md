# ApiKeyDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Name of the key, unique on the account, used in its path. |
**access_levels** | [**\ElasticEmail\Model\AccessLevel[]**](AccessLevel.md) | Access levels the key holds. An operation the key calls is refused with forbidden unless the key holds the access level the operation names in x-access-level. |
**created_at** | **\DateTime** | When the key was created. |
**last_used_at** | **\DateTime** | When the key was last used, when it has been. | [optional]
**expires_at** | **\DateTime** | When the key stops working, when it was given an expiry. A key without one works until it is deleted. | [optional]
**allowed_ip_ranges** | **string[]** | IP addresses and ranges (single address, CIDR or a-b range) the key can be used from. Empty when it can be used from any address. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
