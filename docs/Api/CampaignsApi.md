# ElasticEmail\CampaignsApi

Campaign definitions, their recipients, content and delivery state.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**campaignsAutomationByAutomationnameTriggerPost()**](CampaignsApi.md#campaignsAutomationByAutomationnameTriggerPost) | **POST** /campaigns/automation/{automationName}/trigger | Trigger Automation for Contact |
| [**campaignsByCampaignnameDelete()**](CampaignsApi.md#campaignsByCampaignnameDelete) | **DELETE** /campaigns/{campaignName} | Delete Campaign |
| [**campaignsByCampaignnameGet()**](CampaignsApi.md#campaignsByCampaignnameGet) | **GET** /campaigns/{campaignName} | Load Campaign |
| [**campaignsByCampaignnamePausePut()**](CampaignsApi.md#campaignsByCampaignnamePausePut) | **PUT** /campaigns/{campaignName}/pause | Pause Campaign |
| [**campaignsByCampaignnamePut()**](CampaignsApi.md#campaignsByCampaignnamePut) | **PUT** /campaigns/{campaignName} | Update Campaign |
| [**campaignsGet()**](CampaignsApi.md#campaignsGet) | **GET** /campaigns | List Campaigns |
| [**campaignsPost()**](CampaignsApi.md#campaignsPost) | **POST** /campaigns | Add Campaign |


## `campaignsAutomationByAutomationnameTriggerPost()`

```php
campaignsAutomationByAutomationnameTriggerPost($automation_name, $contact_email, $x_elastic_email_impersonate_as): \ElasticEmail\Model\Api5Envelope
```

Trigger Automation for Contact

Manually starts an automation for one contact. Required Access Level: ModifyAutomations

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$automation_name = 'automation_name_example'; // string | Name of the automation to start.
$contact_email = 'contact_email_example'; // string | Email address of the contact to enter into the automation.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsAutomationByAutomationnameTriggerPost($automation_name, $contact_email, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsAutomationByAutomationnameTriggerPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **automation_name** | **string**| Name of the automation to start. | |
| **contact_email** | **string**| Email address of the contact to enter into the automation. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\Api5Envelope**](../Model/Api5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsByCampaignnameDelete()`

```php
campaignsByCampaignnameDelete($campaign_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\Api5Envelope
```

Delete Campaign

Deletes a campaign. It does not cancel email already in progress. Required Access Level: ModifyCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$campaign_name = 'campaign_name_example'; // string | Name of the campaign to delete.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsByCampaignnameDelete($campaign_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnameDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **campaign_name** | **string**| Name of the campaign to delete. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\Api5Envelope**](../Model/Api5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsByCampaignnameGet()`

```php
campaignsByCampaignnameGet($campaign_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\CampaignDetailsApi5Envelope
```

Load Campaign

Returns a campaign definition by name. Required Access Level: ViewCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$campaign_name = 'campaign_name_example'; // string | Name of the campaign to return.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsByCampaignnameGet($campaign_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnameGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **campaign_name** | **string**| Name of the campaign to return. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\CampaignDetailsApi5Envelope**](../Model/CampaignDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsByCampaignnamePausePut()`

```php
campaignsByCampaignnamePausePut($campaign_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\CampaignDetailsApi5Envelope
```

Pause Campaign

Stops an Active, Processing or Sending campaign. When cancellation changes the campaign, it and its pending content become Cancelled. A future scheduled or recurring campaign remains Active and the response instructs the caller to update it to Paused instead. Required Access Level: ModifyCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$campaign_name = 'campaign_name_example'; // string | Name of the campaign to pause.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsByCampaignnamePausePut($campaign_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnamePausePut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **campaign_name** | **string**| Name of the campaign to pause. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\CampaignDetailsApi5Envelope**](../Model/CampaignDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsByCampaignnamePut()`

```php
campaignsByCampaignnamePut($campaign_name, $campaign_to_save, $x_elastic_email_impersonate_as): \ElasticEmail\Model\CampaignDetailsApi5Envelope
```

Update Campaign

Replaces a Draft, Active or Paused campaign's definition. The name in the path identifies it and cannot be changed. Required Access Level: ModifyCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$campaign_name = 'campaign_name_example'; // string | Name of the campaign to replace.
$campaign_to_save = new \ElasticEmail\Model\CampaignToSave(); // \ElasticEmail\Model\CampaignToSave | Complete replacement definition.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsByCampaignnamePut($campaign_name, $campaign_to_save, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnamePut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **campaign_name** | **string**| Name of the campaign to replace. | |
| **campaign_to_save** | [**\ElasticEmail\Model\CampaignToSave**](../Model/CampaignToSave.md)| Complete replacement definition. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\CampaignDetailsApi5Envelope**](../Model/CampaignDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsGet()`

```php
campaignsGet($search, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\CampaignDetailsListApi5Envelope
```

List Campaigns

Returns campaigns matching an optional name fragment. Follow page.next until has_more is false; unlike v4, this endpoint never silently cuts a list at one thousand records. Required Access Level: ViewCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$search = 'search_example'; // string | Optional text fragment matched against campaign names.
$limit = 50; // int | How many campaigns to return.
$offset = 0; // int | How many campaigns to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsGet($search, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **search** | **string**| Optional text fragment matched against campaign names. | [optional] |
| **limit** | **int**| How many campaigns to return. | [optional] [default to 50] |
| **offset** | **int**| How many campaigns to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\CampaignDetailsListApi5Envelope**](../Model/CampaignDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `campaignsPost()`

```php
campaignsPost($campaign_to_save, $x_elastic_email_impersonate_as): \ElasticEmail\Model\CampaignDetailsApi5Envelope
```

Add Campaign

Creates a campaign. An Active campaign can begin delivery immediately; create it as Draft or Paused when it needs review first. Required Access Level: ModifyCampaigns

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$campaign_to_save = new \ElasticEmail\Model\CampaignToSave(); // \ElasticEmail\Model\CampaignToSave | Complete campaign definition.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->campaignsPost($campaign_to_save, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CampaignsApi->campaignsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **campaign_to_save** | [**\ElasticEmail\Model\CampaignToSave**](../Model/CampaignToSave.md)| Complete campaign definition. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\CampaignDetailsApi5Envelope**](../Model/CampaignDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
