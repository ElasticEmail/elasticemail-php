<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/contacts/delete-contacts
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

$emails_payload = new \ElasticEmail\Model\ContactSelectionByEmails([
    "emails" => ["johnsmith@domain.com", "johndoe@domain.com"]
]); // To delete the contacts that match a rule instead, use contactsDeleteByRulePost.

try {
    $apiInstance->contactsDeletePost($emails_payload);
    echo 'Contacts deleted', PHP_EOL;
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling ContactsApi->contactsDeletePost: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
