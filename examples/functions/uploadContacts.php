<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/contacts/import-contacts
*
* Snippets
* https://github.com/ElasticEmail/elasticemail-php
*/
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization: apikey
$apiKey = getenv('ELASTICEMAIL_API_KEY');
if (!$apiKey) {
    throw new RuntimeException('Set the ELASTICEMAIL_API_KEY environment variable');
}

$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', $apiKey);
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-Auth-Token', 'Bearer');

$apiInstance = new ElasticEmail\Api\ContactsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

$list_name = "My New List"; // string | Name of an existing list to add these contacts to (optional)
$encoding_name = "utf-8"; // string | In what encoding the file is uploaded
$file = fopen(__DIR__ . '/files/contacts.csv', 'r'); // resource | The CSV file, sent as the whole request body

try {
    $apiInstance->contactsImportPost($file, null, $list_name, $encoding_name);
    echo 'Contacts uploaded', PHP_EOL;
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling ContactsApi->contactsImportPost: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
