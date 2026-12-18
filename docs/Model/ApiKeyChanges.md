# ApiKeyChanges

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | New name, unique among the account&#39;s keys. Left out or null keeps the current one. | [optional]
**access_levels** | [**\ElasticEmail\Model\AccessLevel[]**](AccessLevel.md) | Access levels the key holds from now on, replacing the current ones. Left out or null keeps the current ones. Give either AccessLevels or Preset, not both. | [optional]
**preset** | [**\ElasticEmail\Model\ApiKeyPreset**](ApiKeyPreset.md) |  | [optional]
**expires_at** | **\DateTime** | New expiry, in UTC, in the future. Left out or null keeps the current one; use RemoveExpiry to remove it. | [optional]
**remove_expiry** | **bool** | True to remove the expiry, so the key works until it is deleted. Cannot be combined with ExpiresAt. | [optional]
**allowed_ip_ranges** | **string[]** | IP addresses and ranges the key can be used from from now on, replacing the current ones. An empty list lets the key be used from any address; left out or null keeps the current ones. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
