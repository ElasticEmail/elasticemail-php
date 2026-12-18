# ElasticEmail\EventsApi

Delivery and engagement history for one sent message.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**eventsByTransactionidGet()**](EventsApi.md#eventsByTransactionidGet) | **GET** /events/{transactionId} | List Transaction Events |
| [**eventsChannelsByNameExportPost()**](EventsApi.md#eventsChannelsByNameExportPost) | **POST** /events/channels/{name}/export | Export Channel Events |
| [**eventsChannelsByNameGet()**](EventsApi.md#eventsChannelsByNameGet) | **GET** /events/channels/{name} | List Channel Events |
| [**eventsChannelsExportByIdStatusGet()**](EventsApi.md#eventsChannelsExportByIdStatusGet) | **GET** /events/channels/export/{id}/status | Get Channel Event Export Status |
| [**eventsExportByIdStatusGet()**](EventsApi.md#eventsExportByIdStatusGet) | **GET** /events/export/{id}/status | Get Event Export Status |
| [**eventsExportPost()**](EventsApi.md#eventsExportPost) | **POST** /events/export | Export Events |
| [**eventsGet()**](EventsApi.md#eventsGet) | **GET** /events | List Events |
| [**eventsMessagesByMsgidGet()**](EventsApi.md#eventsMessagesByMsgidGet) | **GET** /events/messages/{msgid} | Load Message Event History |


## `eventsByTransactionidGet()`

```php
eventsByTransactionidGet($transaction_id, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventDetailsListApi5Envelope
```

List Transaction Events

Returns a page of delivery and engagement events for one transaction. Follow the page.next operation when page.has_more is true. Required Access Level: ViewReports

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$transaction_id = 'transaction_id_example'; // string | Transaction identifier returned when the email was sent.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range.
$order_by = new \ElasticEmail\Model\\ElasticEmailModelEventOrderBy(); // \ElasticEmailModelEventOrderBy | Ordering for event timestamps.
$limit = 50; // int | How many events to return.
$offset = 0; // int | How many matching events to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsByTransactionidGet($transaction_id, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsByTransactionidGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **transaction_id** | **string**| Transaction identifier returned when the email was sent. | |
| **from** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range. | [optional] |
| **to** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range. | [optional] |
| **order_by** | [**\ElasticEmailModelEventOrderBy**](../Model/.md)| Ordering for event timestamps. | [optional] [default to &#39;DateDescending&#39;] |
| **limit** | **int**| How many events to return. | [optional] [default to 50] |
| **offset** | **int**| How many matching events to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventDetailsListApi5Envelope**](../Model/EventDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsChannelsByNameExportPost()`

```php
eventsChannelsByNameExportPost($name, $event_types, $from, $to, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventExportApi5Envelope
```

Export Channel Events

Starts an asynchronous export of delivery and engagement events for one channel. Poll the returned status operation until the export is Ready. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$name = 'name_example'; // string | Name of the channel whose events are exported.
$event_types = array(new \ElasticEmail\Model\\ElasticEmail\Model\EventType()); // \ElasticEmail\Model\EventType[] | Event types to include. Omit to include every public event type.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range.
$file_format = new \ElasticEmail\Model\\ElasticEmailModelEventExportFileFormat(); // \ElasticEmailModelEventExportFileFormat | Format of the generated export file.
$compression_format = new \ElasticEmail\Model\\ElasticEmailModelEventExportCompressionFormat(); // \ElasticEmailModelEventExportCompressionFormat | Compression applied to the generated export file.
$file_name = 'file_name_example'; // string | Optional name for the generated export file.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsChannelsByNameExportPost($name, $event_types, $from, $to, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsChannelsByNameExportPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| Name of the channel whose events are exported. | |
| **event_types** | [**\ElasticEmail\Model\EventType[]**](../Model/\ElasticEmail\Model\EventType.md)| Event types to include. Omit to include every public event type. | [optional] |
| **from** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range. | [optional] |
| **to** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range. | [optional] |
| **file_format** | [**\ElasticEmailModelEventExportFileFormat**](../Model/.md)| Format of the generated export file. | [optional] [default to &#39;Csv&#39;] |
| **compression_format** | [**\ElasticEmailModelEventExportCompressionFormat**](../Model/.md)| Compression applied to the generated export file. | [optional] [default to &#39;None&#39;] |
| **file_name** | **string**| Optional name for the generated export file. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventExportApi5Envelope**](../Model/EventExportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsChannelsByNameGet()`

```php
eventsChannelsByNameGet($name, $event_types, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventDetailsListApi5Envelope
```

List Channel Events

Returns a page of delivery and engagement events for one channel. Follow the page.next operation when page.has_more is true. Required Access Level: ViewReports

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$name = 'name_example'; // string | Name of the channel whose events are returned.
$event_types = array(new \ElasticEmail\Model\\ElasticEmail\Model\EventType()); // \ElasticEmail\Model\EventType[] | Event types to include. Omit to include every public event type.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range.
$order_by = new \ElasticEmail\Model\\ElasticEmailModelEventOrderBy(); // \ElasticEmailModelEventOrderBy | Ordering for event timestamps.
$limit = 50; // int | How many events to return.
$offset = 0; // int | How many matching events to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsChannelsByNameGet($name, $event_types, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsChannelsByNameGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **name** | **string**| Name of the channel whose events are returned. | |
| **event_types** | [**\ElasticEmail\Model\EventType[]**](../Model/\ElasticEmail\Model\EventType.md)| Event types to include. Omit to include every public event type. | [optional] |
| **from** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range. | [optional] |
| **to** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range. | [optional] |
| **order_by** | [**\ElasticEmailModelEventOrderBy**](../Model/.md)| Ordering for event timestamps. | [optional] [default to &#39;DateDescending&#39;] |
| **limit** | **int**| How many events to return. | [optional] [default to 50] |
| **offset** | **int**| How many matching events to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventDetailsListApi5Envelope**](../Model/EventDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsChannelsExportByIdStatusGet()`

```php
eventsChannelsExportByIdStatusGet($id, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventExportStatusApi5Envelope
```

Get Channel Event Export Status

Returns the current status of a channel event export. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Export identifier returned when the export was started.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsChannelsExportByIdStatusGet($id, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsChannelsExportByIdStatusGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Export identifier returned when the export was started. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventExportStatusApi5Envelope**](../Model/EventExportStatusApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsExportByIdStatusGet()`

```php
eventsExportByIdStatusGet($id, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventExportStatusApi5Envelope
```

Get Event Export Status

Returns the current status of an account event export. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Export identifier returned when the export was started.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsExportByIdStatusGet($id, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsExportByIdStatusGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Export identifier returned when the export was started. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventExportStatusApi5Envelope**](../Model/EventExportStatusApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsExportPost()`

```php
eventsExportPost($event_types, $from, $to, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventExportApi5Envelope
```

Export Events

Starts an asynchronous export of account delivery and engagement events. Poll the returned status operation until the export is Ready. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$event_types = array(new \ElasticEmail\Model\\ElasticEmail\Model\EventType()); // \ElasticEmail\Model\EventType[] | Event types to include. Omit to include every public event type.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range.
$file_format = new \ElasticEmail\Model\\ElasticEmailModelEventExportFileFormat(); // \ElasticEmailModelEventExportFileFormat | Format of the generated export file.
$compression_format = new \ElasticEmail\Model\\ElasticEmailModelEventExportCompressionFormat(); // \ElasticEmailModelEventExportCompressionFormat | Compression applied to the generated export file.
$file_name = 'file_name_example'; // string | Optional name for the generated export file.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsExportPost($event_types, $from, $to, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsExportPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **event_types** | [**\ElasticEmail\Model\EventType[]**](../Model/\ElasticEmail\Model\EventType.md)| Event types to include. Omit to include every public event type. | [optional] |
| **from** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range. | [optional] |
| **to** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range. | [optional] |
| **file_format** | [**\ElasticEmailModelEventExportFileFormat**](../Model/.md)| Format of the generated export file. | [optional] [default to &#39;Csv&#39;] |
| **compression_format** | [**\ElasticEmailModelEventExportCompressionFormat**](../Model/.md)| Compression applied to the generated export file. | [optional] [default to &#39;None&#39;] |
| **file_name** | **string**| Optional name for the generated export file. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventExportApi5Envelope**](../Model/EventExportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsGet()`

```php
eventsGet($event_types, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\EventDetailsListApi5Envelope
```

List Events

Returns a page of delivery and engagement events for the account. Follow the page.next operation when page.has_more is true. Required Access Level: ViewReports

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$event_types = array(new \ElasticEmail\Model\\ElasticEmail\Model\EventType()); // \ElasticEmail\Model\EventType[] | Event types to include. Omit to include every public event type.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range.
$order_by = new \ElasticEmail\Model\\ElasticEmailModelEventOrderBy(); // \ElasticEmailModelEventOrderBy | Ordering for event timestamps.
$limit = 50; // int | How many events to return.
$offset = 0; // int | How many matching events to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsGet($event_types, $from, $to, $order_by, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **event_types** | [**\ElasticEmail\Model\EventType[]**](../Model/\ElasticEmail\Model\EventType.md)| Event types to include. Omit to include every public event type. | [optional] |
| **from** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to start the range. | [optional] |
| **to** | **\DateTime**| Inclusive RFC 3339 UTC timestamp ending in Z at which to end the range. | [optional] |
| **order_by** | [**\ElasticEmailModelEventOrderBy**](../Model/.md)| Ordering for event timestamps. | [optional] [default to &#39;DateDescending&#39;] |
| **limit** | **int**| How many events to return. | [optional] [default to 50] |
| **offset** | **int**| How many matching events to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\EventDetailsListApi5Envelope**](../Model/EventDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `eventsMessagesByMsgidGet()`

```php
eventsMessagesByMsgidGet($msgid, $x_elastic_email_impersonate_as): \ElasticEmail\Model\MessageEventHistoryApi5Envelope
```

Load Message Event History

Returns the complete retained event history for one message ID. When the retained partition exists but no event has arrived yet, the response is Pending and its poll tells the caller how to wait. A false EventHorizon.HistoryComplete means delivery is still pending or the message's log partition has expired; inspect EventHorizon.Detail to distinguish them. Required Access Level: ViewReports

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\EventsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$msgid = 'msgid_example'; // string | Message identifier returned when the email was sent.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->eventsMessagesByMsgidGet($msgid, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EventsApi->eventsMessagesByMsgidGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **msgid** | **string**| Message identifier returned when the email was sent. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\MessageEventHistoryApi5Envelope**](../Model/MessageEventHistoryApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
