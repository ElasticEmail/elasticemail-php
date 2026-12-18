<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/contacts/add-contacts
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

$contacts_to_add = new \ElasticEmail\Model\ContactsToAdd([
    "contacts" => [
        new \ElasticEmail\Model\ContactToAdd([
            "email" => "johnsmith@domain.com",
            "first_name" => "John",
            "last_name" => "Doe",
            "status" => 'Active'
        ])
    ],
    "list_names" => ["My Contacts 1"] // Names of lists to add the contacts to
]); // \ElasticEmail\Model\ContactsToAdd

try {
    $response = $apiInstance->contactsPost($contacts_to_add);
    print('<pre>' . print_r( $response->getData(), true) . '</pre>');
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling ContactsApi->contactsPost: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
