# ElasticEmail\AccountsApi

Accounts available to the authenticated account.

All URIs are relative to https://api.elasticemail.com/v4, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**accountsGet()**](AccountsApi.md#accountsGet) | **GET** /accounts | Load Available Accounts |


## `accountsGet()`

```php
accountsGet($limit, $offset): \ElasticEmail\Model\AccountSummary[]
```

Load Available Accounts

Returns the authenticated account and, when permitted, its direct subaccounts. Required Access Level: ViewAccount

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-ElasticEmail-ApiKey', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-ElasticEmail-ApiKey', 'Bearer');


$apiInstance = new ElasticEmail\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 56; // int | Maximum number of accounts to return. Use 0 to return all accounts. Must not be negative.
$offset = 56; // int | Number of accounts to skip. Must not be negative.

try {
    $result = $apiInstance->accountsGet($limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->accountsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| Maximum number of accounts to return. Use 0 to return all accounts. Must not be negative. | [optional] |
| **offset** | **int**| Number of accounts to skip. Must not be negative. | [optional] |

### Return type

[**\ElasticEmail\Model\AccountSummary[]**](../Model/AccountSummary.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
