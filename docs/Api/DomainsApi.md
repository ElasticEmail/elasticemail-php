# ElasticEmail\DomainsApi

Sending domains configured for the account.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**domainsByDomainDelete()**](DomainsApi.md#domainsByDomainDelete) | **DELETE** /domains/{domain} | Delete Domain |
| [**domainsByDomainDkimPost()**](DomainsApi.md#domainsByDomainDkimPost) | **POST** /domains/{domain}/dkim | Generate DKIM Keys |
| [**domainsByDomainGet()**](DomainsApi.md#domainsByDomainGet) | **GET** /domains/{domain} | Load Domain |
| [**domainsByDomainPut()**](DomainsApi.md#domainsByDomainPut) | **PUT** /domains/{domain} | Update Domain |
| [**domainsByDomainRestrictedGet()**](DomainsApi.md#domainsByDomainRestrictedGet) | **GET** /domains/{domain}/restricted | Check Domain Restriction |
| [**domainsByDomainVerificationPut()**](DomainsApi.md#domainsByDomainVerificationPut) | **PUT** /domains/{domain}/verification | Verify Domain |
| [**domainsByEmailDefaultPatch()**](DomainsApi.md#domainsByEmailDefaultPatch) | **PATCH** /domains/{email}/default | Set Default Sender |
| [**domainsGet()**](DomainsApi.md#domainsGet) | **GET** /domains | List Domains |
| [**domainsPost()**](DomainsApi.md#domainsPost) | **POST** /domains | Add Domain |


## `domainsByDomainDelete()`

```php
domainsByDomainDelete($domain, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Delete Domain

Removes the domain from the account, along with any tracking certificate it holds. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainDelete($domain, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByDomainDkimPost()`

```php
domainsByDomainDkimPost($domain, $selector, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDkimRecordApi5Envelope
```

Generate DKIM Keys

Generates a DKIM key pair for the domain and returns the record to publish. A domain added without one needs this before it can be DKIM signed. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$selector = 'api'; // string | DKIM selector the record is published under. Defaults to \"api\".
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainDkimPost($domain, $selector, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainDkimPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **selector** | **string**| DKIM selector the record is published under. Defaults to \&quot;api\&quot;. | [optional] [default to &#39;api&#39;] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDkimRecordApi5Envelope**](../Model/DomainDkimRecordApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByDomainGet()`

```php
domainsByDomainGet($domain, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Load Domain

Returns a domain configured for the account, including which DNS records still need fixing. Required Access Level: ViewSettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainGet($domain, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByDomainPut()`

```php
domainsByDomainPut($domain, $domain_to_update, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Update Domain

Updates the domain's bounce handling and tracking certificate. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$domain_to_update = new \ElasticEmail\Model\DomainToUpdate(); // \ElasticEmail\Model\DomainToUpdate | Values to apply
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainPut($domain, $domain_to_update, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **domain_to_update** | [**\ElasticEmail\Model\DomainToUpdate**](../Model/DomainToUpdate.md)| Values to apply | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByDomainRestrictedGet()`

```php
domainsByDomainRestrictedGet($domain, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainRestrictionApi5Envelope
```

Check Domain Restriction

Says whether a domain may be used as a sending domain at all, before trying to add it. Free providers such as gmail.com are restricted. Required Access Level: ViewSettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainRestrictedGet($domain, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainRestrictedGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainRestrictionApi5Envelope**](../Model/DomainRestrictionApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByDomainVerificationPut()`

```php
domainsByDomainVerificationPut($domain, $tracking_type, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Verify Domain

Re-checks the domain's DNS records and returns what is still missing. Call it after publishing the records; verification is not automatic. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | Domain name, e.g. example.com
$tracking_type = new \ElasticEmail\Model\\ElasticEmailModelDomainTrackingType(); // \ElasticEmailModelDomainTrackingType | Tracking set-up to verify against
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByDomainVerificationPut($domain, $tracking_type, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByDomainVerificationPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| Domain name, e.g. example.com | |
| **tracking_type** | [**\ElasticEmailModelDomainTrackingType**](../Model/.md)| Tracking set-up to verify against | [optional] [default to &#39;Http&#39;] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsByEmailDefaultPatch()`

```php
domainsByEmailDefaultPatch($email, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Set Default Sender

Makes this address the account's default sender. Its domain must already be verified on the account. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$email = 'email_example'; // string | Address to send from by default, e.g. mail@example.com
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsByEmailDefaultPatch($email, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsByEmailDefaultPatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **email** | **string**| Address to send from by default, e.g. mail@example.com | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsGet()`

```php
domainsGet($limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsListApi5Envelope
```

List Domains

Returns every domain configured for the account, each with the state of its DNS records. Required Access Level: ViewSettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int | How many domains to return.
$offset = 0; // int | How many domains to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsGet($limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| How many domains to return. | [optional] [default to 50] |
| **offset** | **int**| How many domains to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsListApi5Envelope**](../Model/DomainDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `domainsPost()`

```php
domainsPost($domain_to_add, $x_elastic_email_impersonate_as): \ElasticEmail\Model\DomainDetailsApi5Envelope
```

Add Domain

Adds a sending domain to the account. The domain cannot send until its DNS records are published and verified, which the response's blockers and next steps describe. Required Access Level: ModifySettings

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain_to_add = new \ElasticEmail\Model\DomainToAdd(); // \ElasticEmail\Model\DomainToAdd | Domain to add
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->domainsPost($domain_to_add, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->domainsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain_to_add** | [**\ElasticEmail\Model\DomainToAdd**](../Model/DomainToAdd.md)| Domain to add | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\DomainDetailsApi5Envelope**](../Model/DomainDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
