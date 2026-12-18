# ElasticEmail\ListsApi

Lists: contacts the account puts together by hand, by address or by rule. A list keeps its contacts until they are removed, unlike a segment, which selects contacts by its rule each time it is used.

All URIs are relative to https://api.elasticemail.com/v5, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**listsByListnameContactsAllPost()**](ListsApi.md#listsByListnameContactsAllPost) | **POST** /lists/{listName}/contacts/all | Add All Contacts to List |
| [**listsByListnameContactsByRulePost()**](ListsApi.md#listsByListnameContactsByRulePost) | **POST** /lists/{listName}/contacts/by-rule | Add Contacts to List by Rule |
| [**listsByListnameContactsGet()**](ListsApi.md#listsByListnameContactsGet) | **GET** /lists/{listName}/contacts | List Contacts in List |
| [**listsByListnameContactsPost()**](ListsApi.md#listsByListnameContactsPost) | **POST** /lists/{listName}/contacts | Add Contacts to List |
| [**listsByListnameContactsRemoveAllPost()**](ListsApi.md#listsByListnameContactsRemoveAllPost) | **POST** /lists/{listName}/contacts/remove/all | Remove All Contacts from List |
| [**listsByListnameContactsRemoveByRulePost()**](ListsApi.md#listsByListnameContactsRemoveByRulePost) | **POST** /lists/{listName}/contacts/remove/by-rule | Remove Contacts from List by Rule |
| [**listsByListnameContactsRemovePost()**](ListsApi.md#listsByListnameContactsRemovePost) | **POST** /lists/{listName}/contacts/remove | Remove Contacts from List |
| [**listsByListnameDelete()**](ListsApi.md#listsByListnameDelete) | **DELETE** /lists/{listName} | Delete List |
| [**listsByListnameGet()**](ListsApi.md#listsByListnameGet) | **GET** /lists/{listName} | Get List |
| [**listsByListnamePatch()**](ListsApi.md#listsByListnamePatch) | **PATCH** /lists/{listName} | Update List |
| [**listsGet()**](ListsApi.md#listsGet) | **GET** /lists | List Lists |
| [**listsPost()**](ListsApi.md#listsPost) | **POST** /lists | Add List |


## `listsByListnameContactsAllPost()`

```php
listsByListnameContactsAllPost($list_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Add All Contacts to List

Adds every contact on the account to the list, in the background. Contacts that join start the list's on-add campaigns and automations. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsAllPost($list_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsAllPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameContactsByRulePost()`

```php
listsByListnameContactsByRulePost($list_name, $list_contact_rule, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Add Contacts to List by Rule

Adds the contacts that match a rule to the list, in the background. The rule needs at least one complete condition; to add every contact, use the operation for all contacts. Contacts that join start the list's on-add campaigns and automations. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$list_contact_rule = new \ElasticEmail\Model\ListContactRule(); // \ElasticEmail\Model\ListContactRule | The rule that selects the contacts to add.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsByRulePost($list_name, $list_contact_rule, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsByRulePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **list_contact_rule** | [**\ElasticEmail\Model\ListContactRule**](../Model/ListContactRule.md)| The rule that selects the contacts to add. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameContactsGet()`

```php
listsByListnameContactsGet($list_name, $limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ContactDetailsListApi5Envelope
```

List Contacts in List

Returns the list's contacts, newest first. Pages reach 100,000 contacts deep (offset + limit); export the contacts to read further. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$limit = 50; // int | How many contacts to return.
$offset = 0; // int | How many contacts to skip. offset + limit can be at most 100,000.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsGet($list_name, $limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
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

## `listsByListnameContactsPost()`

```php
listsByListnameContactsPost($list_name, $list_contact_emails, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListContactChangesApi5Envelope
```

Add Contacts to List

Adds existing contacts to the list by address, up to 1,000, and returns once they are on it. The response says, for each address, whether its contact was added, was already on the list, or does not exist. Contacts that join start the list's on-add campaigns and automations, which run in the background. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$list_contact_emails = new \ElasticEmail\Model\ListContactEmails(); // \ElasticEmail\Model\ListContactEmails | Addresses of the contacts to add.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsPost($list_name, $list_contact_emails, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **list_contact_emails** | [**\ElasticEmail\Model\ListContactEmails**](../Model/ListContactEmails.md)| Addresses of the contacts to add. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListContactChangesApi5Envelope**](../Model/ListContactChangesApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameContactsRemoveAllPost()`

```php
listsByListnameContactsRemoveAllPost($list_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Remove All Contacts from List

Removes every contact from the list, in the background, and keeps the list. The contacts are not deleted. A removed contact comes back only when it is added again. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsRemoveAllPost($list_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsRemoveAllPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameContactsRemoveByRulePost()`

```php
listsByListnameContactsRemoveByRulePost($list_name, $list_contact_rule, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Remove Contacts from List by Rule

Removes the list's contacts that match a rule, in the background. The contacts are not deleted. The rule needs at least one complete condition; to empty the list, use the operation that removes all contacts. A removed contact comes back only when it is added again. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$list_contact_rule = new \ElasticEmail\Model\ListContactRule(); // \ElasticEmail\Model\ListContactRule | The rule that selects the contacts to remove.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsRemoveByRulePost($list_name, $list_contact_rule, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsRemoveByRulePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **list_contact_rule** | [**\ElasticEmail\Model\ListContactRule**](../Model/ListContactRule.md)| The rule that selects the contacts to remove. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameContactsRemovePost()`

```php
listsByListnameContactsRemovePost($list_name, $list_contact_emails, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListContactChangesApi5Envelope
```

Remove Contacts from List

Removes contacts from the list by address, up to 1,000, and returns once they are off it. The contacts are not deleted. The response says, for each address, whether its contact was removed, was not on the list, or does not exist. A removed contact comes back only when it is added again. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$list_contact_emails = new \ElasticEmail\Model\ListContactEmails(); // \ElasticEmail\Model\ListContactEmails | Addresses of the contacts to remove.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameContactsRemovePost($list_name, $list_contact_emails, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameContactsRemovePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **list_contact_emails** | [**\ElasticEmail\Model\ListContactEmails**](../Model/ListContactEmails.md)| Addresses of the contacts to remove. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListContactChangesApi5Envelope**](../Model/ListContactChangesApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnameDelete()`

```php
listsByListnameDelete($list_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\Api5Envelope
```

Delete List

Permanently deletes a list. Its contacts are not deleted. A list that a campaign, segment, sign-up form, landing page or paid product uses is not deleted; the refusal names what uses it. Automations that use the list are marked invalid, so they stop, even when the delete is then refused or fails. An API key without access to automations cannot delete a list that one uses. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameDelete($list_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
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

## `listsByListnameGet()`

```php
listsByListnameGet($list_name, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Get List

Returns one list. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact list name.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnameGet($list_name, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnameGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact list name. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsByListnamePatch()`

```php
listsByListnamePatch($list_name, $list_changes, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsApi5Envelope
```

Update List

Renames a list or changes whether its recipients can leave only this list. Only the fields in the body change: a field left out, or sent as null, keeps its current value. Campaigns and automations that use the list follow a rename. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_name = 'list_name_example'; // string | Exact current list name.
$list_changes = new \ElasticEmail\Model\ListChanges(); // \ElasticEmail\Model\ListChanges | Values to change.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsByListnamePatch($list_name, $list_changes, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsByListnamePatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_name** | **string**| Exact current list name. | |
| **list_changes** | [**\ElasticEmail\Model\ListChanges**](../Model/ListChanges.md)| Values to change. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsApi5Envelope**](../Model/ListDetailsApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsGet()`

```php
listsGet($limit, $offset, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListDetailsListApi5Envelope
```

List Lists

Returns the account's lists, oldest first. An account without marketing features lists none. Required Access Level: ViewContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int | How many lists to return.
$offset = 0; // int | How many lists to skip.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsGet($limit, $offset, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**| How many lists to return. | [optional] [default to 50] |
| **offset** | **int**| How many lists to skip. | [optional] [default to 0] |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListDetailsListApi5Envelope**](../Model/ListDetailsListApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listsPost()`

```php
listsPost($list_to_add, $x_elastic_email_impersonate_as): \ElasticEmail\Model\ListContactChangesApi5Envelope
```

Add List

Creates a list, empty or with existing contacts given by address. The response says, for each address given, whether its contact was added or the account has no contact with it. Required Access Level: ModifyContacts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: apikey
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');


$apiInstance = new ElasticEmail\Api\ListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$list_to_add = new \ElasticEmail\Model\ListToAdd(); // \ElasticEmail\Model\ListToAdd | The list to create.
$x_elastic_email_impersonate_as = 'x_elastic_email_impersonate_as_example'; // string | Email of a sub-account of the API key's account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key's own account.

try {
    $result = $apiInstance->listsPost($list_to_add, $x_elastic_email_impersonate_as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ListsApi->listsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **list_to_add** | [**\ElasticEmail\Model\ListToAdd**](../Model/ListToAdd.md)| The list to create. | |
| **x_elastic_email_impersonate_as** | **string**| Email of a sub-account of the API key&#39;s account. The call then acts on that sub-account, as if made with its own key: for example, an email is sent from the sub-account. Leave it out to act on the key&#39;s own account. | [optional] |

### Return type

[**\ElasticEmail\Model\ListContactChangesApi5Envelope**](../Model/ListContactChangesApi5Envelope.md)

### Authorization

[apikey](../../README.md#apikey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
