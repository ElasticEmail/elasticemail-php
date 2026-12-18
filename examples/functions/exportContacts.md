# Export Contacts

This guide will walk you through the process of exporting selected contacts to downloadable file using the PHP library.

*Required Access Level: Export*

## What's a contact?
When using Elastic Email, you send emails to contacts – recipients who receive your emails. Contacts can be grouped by created segments or lists.

### Let's dig into the code

Put the below code to your file.

Load library using below line:

```php
require_once(__DIR__ . '/vendor/autoload.php');
```

Read your API key from the `ELASTICEMAIL_API_KEY` environment variable (remember to check a required access level). Set it with `export ELASTICEMAIL_API_KEY=your-api-key` before you run the script; the script stops with an error if it is not set:

```php
$apiKey = getenv('ELASTICEMAIL_API_KEY');
if (!$apiKey) {
    throw new RuntimeException('Set the ELASTICEMAIL_API_KEY environment variable');
}
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', $apiKey);
```

In this example we will export contacts to a CSV file.
Create an instance of ContactsApi that will be used to export contacts.

```php
$apiInstance = new ElasticEmail\Api\ContactsApi(
    new GuzzleHttp\Client(),
    $config
);
```

Create an options object:

emails - select contacts to export by providing array of emails
fileFormat - specify format in which file should be created, options are: "Csv" "Xml" "Json".
fileName - you can specify file name of your choice

Other options:

compressionFormat - "None" "Zip"
To export the contacts that match a rule (eg. `Status = Engaged`), use `contactsExportByRulePost`; to export all contacts, use `contactsExportAllPost`.

> Find out more by checking our API's documentation: https://docs.elasticemail.com/docs/api-reference/v5/contacts/export-contacts

```php
$contact_selection_by_emails = new \ElasticEmail\Model\ContactSelectionByEmails([
    "emails" => ['mail@contact.com', 'mail1@contact.com', 'mail2@contact.com']
]);
$file_format = 'Csv';
$compression_format = 'None';
$file_name = "my-export.csv";

$response = $apiInstance->contactsExportPost($contact_selection_by_emails, $file_format, $compression_format, $file_name)
```

## The whole code to copy and paste:

```php
require_once(__DIR__ . '/vendor/autoload.php');

$apiKey = getenv('ELASTICEMAIL_API_KEY');
if (!$apiKey) {
    throw new RuntimeException('Set the ELASTICEMAIL_API_KEY environment variable');
}

$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-Auth-Token', $apiKey);

$apiInstance = new ElasticEmail\Api\ContactsApi(
    new GuzzleHttp\Client(),
    $config
);

$contact_selection_by_emails = new \ElasticEmail\Model\ContactSelectionByEmails([
    "emails" => ['mail@contact.com', 'mail1@contact.com', 'mail2@contact.com']
]);
$file_format = 'Csv';
$compression_format = 'None';
$file_name = "my-export.csv";

try {
    $response = $apiInstance->contactsExportPost($contact_selection_by_emails, $file_format, $compression_format, $file_name);
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling ContactsApi->contactsExportPost: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
```
