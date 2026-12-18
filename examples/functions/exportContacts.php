<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/contacts/export-contacts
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

$contact_selection_by_emails = new \ElasticEmail\Model\ContactSelectionByEmails([
    "emails" => ['mail@contact.com', 'mail1@contact.com', 'mail2@contact.com']
]); // The contacts to export. To export by a rule, use contactsExportByRulePost; for all contacts, contactsExportAllPost.
$file_format = 'Csv'; // \ElasticEmail\Model\ContactExportFileFormat | Format of the exported file
$compression_format = 'None'; // \ElasticEmail\Model\ContactExportCompressionFormat | FileResponse compression format. None or Zip.
$file_name = "my-export.csv"; // string | Name of your file including extension.

try {
    $response = $apiInstance->contactsExportPost($contact_selection_by_emails, $file_format, $compression_format, $file_name);
    print('<pre>' . print_r( $response->getData(), true) . '</pre>');
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling ContactsApi->contactsExportPost: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
