# ElasticEmail\ContactsApi

Contacts: the account&#39;s email addresses, with their status, consent, custom fields and email activity.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**contactsByEmailDelete()**](ContactsApi.md#contactsByEmailDelete) | **DELETE** /contacts/{email} | Delete Contact |
| [**contactsByEmailGet()**](ContactsApi.md#contactsByEmailGet) | **GET** /contacts/{email} | Get Contact |
| [**contactsByEmailHistoryGet()**](ContactsApi.md#contactsByEmailHistoryGet) | **GET** /contacts/{email}/history | Load Contact History |
| [**contactsByEmailPatch()**](ContactsApi.md#contactsByEmailPatch) | **PATCH** /contacts/{email} | Update Contact |
| [**contactsDeleteByRulePost()**](ContactsApi.md#contactsDeleteByRulePost) | **POST** /contacts/delete/by-rule | Delete Contacts by Rule |
| [**contactsDeletePost()**](ContactsApi.md#contactsDeletePost) | **POST** /contacts/delete | Delete Contacts |
| [**contactsExportAllPost()**](ContactsApi.md#contactsExportAllPost) | **POST** /contacts/export/all | Export All Contacts |
| [**contactsExportByIdStatusGet()**](ContactsApi.md#contactsExportByIdStatusGet) | **GET** /contacts/export/{id}/status | Get Contact Export Status |
| [**contactsExportByRulePost()**](ContactsApi.md#contactsExportByRulePost) | **POST** /contacts/export/by-rule | Export Contacts by Rule |
| [**contactsExportPost()**](ContactsApi.md#contactsExportPost) | **POST** /contacts/export | Export Contacts |
| [**contactsGet()**](ContactsApi.md#contactsGet) | **GET** /contacts | List Contacts |
| [**contactsImportFromUrlPost()**](ContactsApi.md#contactsImportFromUrlPost) | **POST** /contacts/import/from-url | Import Contacts from URL |
| [**contactsImportPost()**](ContactsApi.md#contactsImportPost) | **POST** /contacts/import | Import Contacts |
| [**contactsPost()**](ContactsApi.md#contactsPost) | **POST** /contacts | Add Contacts |


## `contactsByEmailDelete()`

```php
contactsByEmailDelete($email, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDetailsApi5Envelope
```

Delete Contact

Deletes a contact and returns it as it was. The contact leaves its automations, and email still waiting to be sent to it is cancelled. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$email = 'email_example'; // string | The contact's email address.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsByEmailDelete($email, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsByEmailDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **email** | **string**| The contact&#39;s email address. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactDetailsApi5Envelope**](../Model/ContactDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsByEmailGet()`

```php
contactsByEmailGet($email, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDetailsApi5Envelope
```

Get Contact

Returns one contact, with the reasons its status stops marketing or transactional email, if it does. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$email = 'email_example'; // string | The contact's email address.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsByEmailGet($email, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsByEmailGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **email** | **string**| The contact&#39;s email address. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactDetailsApi5Envelope**](../Model/ContactDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsByEmailHistoryGet()`

```php
contactsByEmailHistoryGet($email, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactHistoryEventListApi5Envelope
```

Load Contact History

Returns a contact's history, newest first: opens, clicks, bounces, unsubscribes, status changes and the like. The account keeps it only while its contact history option is on. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$email = 'email_example'; // string | The contact's email address.
$limit = 50; // int | How many events to return.
$offset = 0; // int | How many events to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsByEmailHistoryGet($email, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsByEmailHistoryGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **email** | **string**| The contact&#39;s email address. | |
| **limit** | **int**| How many events to return. | [optional] [default to 50] |
| **offset** | **int**| How many events to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactHistoryEventListApi5Envelope**](../Model/ContactHistoryEventListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsByEmailPatch()`

```php
contactsByEmailPatch($email, $contact_changes, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDetailsApi5Envelope
```

Update Contact

Changes a contact's first name, last name or custom field values. Only the fields given change: a field left out keeps its value, and an empty value clears it. Custom fields the account does not have are ignored, and a note names them. The status and consent do not change here. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$email = 'email_example'; // string | The contact's email address.
$contact_changes = new \ElasticEmail\Model\ContactChanges(); // \ElasticEmail\Model\ContactChanges | The fields to change.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsByEmailPatch($email, $contact_changes, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsByEmailPatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **email** | **string**| The contact&#39;s email address. | |
| **contact_changes** | [**\ElasticEmail\Model\ContactChanges**](../Model/ContactChanges.md)| The fields to change. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactDetailsApi5Envelope**](../Model/ContactDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsDeleteByRulePost()`

```php
contactsDeleteByRulePost($contact_selection_by_rule, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactsDeletedApi5Envelope
```

Delete Contacts by Rule

Deletes the contacts that match a rule, and returns how many it deleted. The rule needs at least one complete condition; no operation deletes every contact. Deleted contacts leave their automations, but email already waiting to be sent to them is still sent; delete contacts by address to cancel it. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contact_selection_by_rule = new \ElasticEmail\Model\ContactSelectionByRule(); // \ElasticEmail\Model\ContactSelectionByRule | The rule that selects the contacts to delete.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsDeleteByRulePost($contact_selection_by_rule, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsDeleteByRulePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contact_selection_by_rule** | [**\ElasticEmail\Model\ContactSelectionByRule**](../Model/ContactSelectionByRule.md)| The rule that selects the contacts to delete. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactsDeletedApi5Envelope**](../Model/ContactsDeletedApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsDeletePost()`

```php
contactsDeletePost($contact_selection_by_emails, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDeletionsApi5Envelope
```

Delete Contacts

Deletes contacts by address, up to 1,000. The response says, for each address, whether its contact was deleted or does not exist. Deleted contacts leave their automations. Email still waiting to be sent to every address given is cancelled, whether or not the account has a contact with it. No operation deletes every contact. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contact_selection_by_emails = new \ElasticEmail\Model\ContactSelectionByEmails(); // \ElasticEmail\Model\ContactSelectionByEmails | Addresses of the contacts to delete.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsDeletePost($contact_selection_by_emails, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsDeletePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contact_selection_by_emails** | [**\ElasticEmail\Model\ContactSelectionByEmails**](../Model/ContactSelectionByEmails.md)| Addresses of the contacts to delete. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactDeletionsApi5Envelope**](../Model/ContactDeletionsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsExportAllPost()`

```php
contactsExportAllPost($file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactExportApi5Envelope
```

Export All Contacts

Starts an export of every contact on the account to a file. Poll the export's status until it is Ready, then download the file. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$file_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportFileFormat(); // \ElasticEmailModelContactExportFileFormat | The file's format.
$compression_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportCompressionFormat(); // \ElasticEmailModelContactExportCompressionFormat | The file's compression.
$file_name = 'file_name_example'; // string | The file's name; the format's extension is added when missing. contacts.csv, for example, when left out.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsExportAllPost($file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsExportAllPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file_format** | [**\ElasticEmailModelContactExportFileFormat**](../Model/.md)| The file&#39;s format. | [optional] [default to &#39;Csv&#39;] |
| **compression_format** | [**\ElasticEmailModelContactExportCompressionFormat**](../Model/.md)| The file&#39;s compression. | [optional] [default to &#39;None&#39;] |
| **file_name** | **string**| The file&#39;s name; the format&#39;s extension is added when missing. contacts.csv, for example, when left out. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactExportApi5Envelope**](../Model/ContactExportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsExportByIdStatusGet()`

```php
contactsExportByIdStatusGet($id, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactExportStatusApi5Envelope
```

Get Contact Export Status

Returns where a contact export is. Its file can be downloaded once it is Ready. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The export's id, as the export operation returned it.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsExportByIdStatusGet($id, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsExportByIdStatusGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The export&#39;s id, as the export operation returned it. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactExportStatusApi5Envelope**](../Model/ContactExportStatusApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsExportByRulePost()`

```php
contactsExportByRulePost($contact_selection_by_rule, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactExportApi5Envelope
```

Export Contacts by Rule

Starts an export of the contacts that match a rule to a file. The rule needs at least one complete condition; to export every contact, use the operation for all contacts. Poll the export's status until it is Ready, then download the file. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contact_selection_by_rule = new \ElasticEmail\Model\ContactSelectionByRule(); // \ElasticEmail\Model\ContactSelectionByRule | The rule that selects the contacts to export.
$file_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportFileFormat(); // \ElasticEmailModelContactExportFileFormat | The file's format.
$compression_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportCompressionFormat(); // \ElasticEmailModelContactExportCompressionFormat | The file's compression.
$file_name = 'file_name_example'; // string | The file's name; the format's extension is added when missing. contacts.csv, for example, when left out.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsExportByRulePost($contact_selection_by_rule, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsExportByRulePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contact_selection_by_rule** | [**\ElasticEmail\Model\ContactSelectionByRule**](../Model/ContactSelectionByRule.md)| The rule that selects the contacts to export. | |
| **file_format** | [**\ElasticEmailModelContactExportFileFormat**](../Model/.md)| The file&#39;s format. | [optional] [default to &#39;Csv&#39;] |
| **compression_format** | [**\ElasticEmailModelContactExportCompressionFormat**](../Model/.md)| The file&#39;s compression. | [optional] [default to &#39;None&#39;] |
| **file_name** | **string**| The file&#39;s name; the format&#39;s extension is added when missing. contacts.csv, for example, when left out. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactExportApi5Envelope**](../Model/ContactExportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsExportPost()`

```php
contactsExportPost($contact_selection_by_emails, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactExportApi5Envelope
```

Export Contacts

Starts an export of contacts given by address, up to 1,000, to a file. Poll the export's status until it is Ready, then download the file. Required Access Level: Export

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contact_selection_by_emails = new \ElasticEmail\Model\ContactSelectionByEmails(); // \ElasticEmail\Model\ContactSelectionByEmails | Addresses of the contacts to export.
$file_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportFileFormat(); // \ElasticEmailModelContactExportFileFormat | The file's format.
$compression_format = new \ElasticEmail\Model\\ElasticEmailModelContactExportCompressionFormat(); // \ElasticEmailModelContactExportCompressionFormat | The file's compression.
$file_name = 'file_name_example'; // string | The file's name; the format's extension is added when missing. contacts.csv, for example, when left out.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsExportPost($contact_selection_by_emails, $file_format, $compression_format, $file_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsExportPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contact_selection_by_emails** | [**\ElasticEmail\Model\ContactSelectionByEmails**](../Model/ContactSelectionByEmails.md)| Addresses of the contacts to export. | |
| **file_format** | [**\ElasticEmailModelContactExportFileFormat**](../Model/.md)| The file&#39;s format. | [optional] [default to &#39;Csv&#39;] |
| **compression_format** | [**\ElasticEmailModelContactExportCompressionFormat**](../Model/.md)| The file&#39;s compression. | [optional] [default to &#39;None&#39;] |
| **file_name** | **string**| The file&#39;s name; the format&#39;s extension is added when missing. contacts.csv, for example, when left out. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactExportApi5Envelope**](../Model/ContactExportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsGet()`

```php
contactsGet($limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDetailsListApi5Envelope
```

List Contacts

Returns the account's contacts, newest first. Each contact says why its status stops marketing or transactional email, if it does. Pages reach 100,000 contacts deep (offset + limit); export the contacts to read further. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int | How many contacts to return.
$offset = 0; // int | How many contacts to skip. offset + limit can be at most 100,000.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsGet($limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| How many contacts to return. | [optional] [default to 50] |
| **offset** | **int**| How many contacts to skip. offset + limit can be at most 100,000. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactDetailsListApi5Envelope**](../Model/ContactDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsImportFromUrlPost()`

```php
contactsImportFromUrlPost($contact_import_from_url, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactImportApi5Envelope
```

Import Contacts from URL

Imports contacts from a CSV file, or from a ZIP archive holding one, that the service downloads from a public http or https URL, in the background. The file needs an Email column; its other columns that match contact fields are saved too. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contact_import_from_url = new \ElasticEmail\Model\ContactImportFromUrl(); // \ElasticEmail\Model\ContactImportFromUrl | Where to download the file from, and the list to add its contacts to.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsImportFromUrlPost($contact_import_from_url, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsImportFromUrlPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contact_import_from_url** | [**\ElasticEmail\Model\ContactImportFromUrl**](../Model/ContactImportFromUrl.md)| Where to download the file from, and the list to add its contacts to. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactImportApi5Envelope**](../Model/ContactImportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsImportPost()`

```php
contactsImportPost($body, $content_disposition, $list_name, $encoding_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactImportApi5Envelope
```

Import Contacts

Imports contacts from a CSV file, or from a ZIP archive holding one, sent as the raw request body with its name in Content-Disposition, such as attachment; filename=\"contacts.csv\". The file needs an Email column; its other columns that match contact fields are saved too. The contacts are saved before the response. Send the file's raw bytes as the whole body, not JSON or multipart, with the file's own Content-Type (such as application/pdf, or application/octet-stream) and its name in a Content-Disposition header; give the operation's other values as query parameters. A file that is itself JSON goes as application/octet-stream, since a JSON body is taken for a mistake, such as base64 in JSON. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$body = '/path/to/file.txt'; // \SplFileObject | Send the file's raw bytes as the whole body, not JSON or multipart, with the file's own Content-Type (such as application/pdf, or application/octet-stream) and its name in a Content-Disposition header; give the operation's other values as query parameters. A file that is itself JSON goes as application/octet-stream, since a JSON body is taken for a mistake, such as base64 in JSON. The file to import, sent as the whole body.
$content_disposition = 'content_disposition_example'; // string | The file's name, as attachment; filename=\"name.ext\" (or filename*= for a non-ASCII name).
$list_name = 'list_name_example'; // string | The exact name of an existing list to add the contacts to. Leave out to add them to no list.
$encoding_name = 'encoding_name_example'; // string | The file's text encoding, such as utf-8 or iso-8859-1; utf-8 when left out.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsImportPost($body, $content_disposition, $list_name, $encoding_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsImportPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **body** | **\SplFileObject****\SplFileObject**| Send the file&#39;s raw bytes as the whole body, not JSON or multipart, with the file&#39;s own Content-Type (such as application/pdf, or application/octet-stream) and its name in a Content-Disposition header; give the operation&#39;s other values as query parameters. A file that is itself JSON goes as application/octet-stream, since a JSON body is taken for a mistake, such as base64 in JSON. The file to import, sent as the whole body. | |
| **content_disposition** | **string**| The file&#39;s name, as attachment; filename&#x3D;\&quot;name.ext\&quot; (or filename*&#x3D; for a non-ASCII name). | [optional] |
| **list_name** | **string**| The exact name of an existing list to add the contacts to. Leave out to add them to no list. | [optional] |
| **encoding_name** | **string**| The file&#39;s text encoding, such as utf-8 or iso-8859-1; utf-8 when left out. | [optional] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactImportApi5Envelope**](../Model/ContactImportApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/octet-stream`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `contactsPost()`

```php
contactsPost($contacts_to_add, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactAdditionsApi5Envelope
```

Add Contacts

Adds up to 1,000 contacts, or updates the account's contacts that already have these addresses, and returns once they are saved. The response gives each contact as stored, and says whether it was created, updated, or kept the status it had: an existing contact's status changes only from Active, Engaged or Transactional to a status that stops some email, and a deleted contact comes back under the same rule. As in v4, an existing contact is replaced with the values given: its names, custom fields and consent that the request leaves out are cleared. To change only some fields of a contact, update it instead. Engaged, Bounced and NotConfirmed are refused for every contact, and so is an address the contact database would take for a stored contact's address with other accents. Custom fields the account does not have are ignored, and a note names them. A custom-field value its field cannot hold (one of the wrong type, or one too long) is refused when one contact is sent; when more are sent it is stored blank, or cut to the field's length, as in v4, and the response gives the contact as stored. Contacts that join a list start its on-add campaigns and automations. On an account that sells paid newsletters, an existing contact left with the status Transactional, Inactive, Unsubscribed or Abuse, given or kept, has its paid subscriptions cancelled. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$contacts_to_add = new \ElasticEmail\Model\ContactsToAdd(); // \ElasticEmail\Model\ContactsToAdd | The contacts to add, and the lists to add them to.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->contactsPost($contacts_to_add, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ContactsApi->contactsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **contacts_to_add** | [**\ElasticEmail\Model\ContactsToAdd**](../Model/ContactsToAdd.md)| The contacts to add, and the lists to add them to. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ContactAdditionsApi5Envelope**](../Model/ContactAdditionsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
