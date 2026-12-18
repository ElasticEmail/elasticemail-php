# ElasticEmail\StatisticsApi

Delivery, engagement, and recipient totals for the account, channels, and campaigns.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**statisticsCampaignsByNameGet()**](StatisticsApi.md#statisticsCampaignsByNameGet) | **GET** /statistics/campaigns/{name} | Load Campaign Statistics |
| [**statisticsCampaignsGet()**](StatisticsApi.md#statisticsCampaignsGet) | **GET** /statistics/campaigns | List Campaign Statistics |
| [**statisticsChannelsByNameGet()**](StatisticsApi.md#statisticsChannelsByNameGet) | **GET** /statistics/channels/{name} | Load Channel Statistics |
| [**statisticsChannelsGet()**](StatisticsApi.md#statisticsChannelsGet) | **GET** /statistics/channels | List Channel Statistics |
| [**statisticsGet()**](StatisticsApi.md#statisticsGet) | **GET** /statistics | Load Account Statistics |


## `statisticsCampaignsByNameGet()`

```php
statisticsCampaignsByNameGet($name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ChannelStatisticsSummaryApi5Envelope
```

Load Campaign Statistics

Returns delivery and engagement totals for one campaign. Required Access Level: ViewChannels

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$name = 'name_example'; // string | Name of the campaign to retrieve.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->statisticsCampaignsByNameGet($name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsCampaignsByNameGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| Name of the campaign to retrieve. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ChannelStatisticsSummaryApi5Envelope**](../Model/ChannelStatisticsSummaryApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `statisticsCampaignsGet()`

```php
statisticsCampaignsGet($limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ChannelStatisticsSummaryListApi5Envelope
```

List Campaign Statistics

Returns statistics for the account's campaigns. Follow the page.next operation when page.has_more is true. Required Access Level: ViewChannels

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int | How many campaign statistics to return.
$offset = 0; // int | How many campaign statistics to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->statisticsCampaignsGet($limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsCampaignsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| How many campaign statistics to return. | [optional] [default to 50] |
| **offset** | **int**| How many campaign statistics to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ChannelStatisticsSummaryListApi5Envelope**](../Model/ChannelStatisticsSummaryListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `statisticsChannelsByNameGet()`

```php
statisticsChannelsByNameGet($name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ChannelStatisticsSummaryApi5Envelope
```

Load Channel Statistics

Returns delivery and engagement totals for one named channel. Required Access Level: ViewChannels

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$name = 'name_example'; // string | Name of the channel to retrieve.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->statisticsChannelsByNameGet($name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsChannelsByNameGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| Name of the channel to retrieve. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ChannelStatisticsSummaryApi5Envelope**](../Model/ChannelStatisticsSummaryApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `statisticsChannelsGet()`

```php
statisticsChannelsGet($limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ChannelStatisticsSummaryListApi5Envelope
```

List Channel Statistics

Returns statistics for the account's active non-campaign channels. Follow the page.next operation when page.has_more is true. Required Access Level: ViewChannels

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int | How many channel statistics to return.
$offset = 0; // int | How many channel statistics to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->statisticsChannelsGet($limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsChannelsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| How many channel statistics to return. | [optional] [default to 50] |
| **offset** | **int**| How many channel statistics to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ChannelStatisticsSummaryListApi5Envelope**](../Model/ChannelStatisticsSummaryListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `statisticsGet()`

```php
statisticsGet($from, $to, $x_elastic_email_impersonate_as): \ElasticEmail\Model\StatisticsSummaryApi5Envelope
```

Load Account Statistics

Returns aggregate account statistics for whole UTC calendar days from from through to, inclusive. When to is omitted, the range ends on the current UTC day. Required Access Level: ViewReports

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | UTC date and time. Its UTC calendar day is included as the first day in the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Optional UTC date and time. Its UTC calendar day is included as the last day in the range; it must be later than from.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->statisticsGet($from, $to, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **\DateTime**| UTC date and time. Its UTC calendar day is included as the first day in the range. | |
| **to** | **\DateTime**| Optional UTC date and time. Its UTC calendar day is included as the last day in the range; it must be later than from. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\StatisticsSummaryApi5Envelope**](../Model/StatisticsSummaryApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
