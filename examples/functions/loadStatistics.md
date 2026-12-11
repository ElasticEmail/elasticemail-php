# Load Statistics

This guide will walk you through steps of loading basic delivery statistics from your account using the PHP library. 

*Required Access Level: ViewReports*

## What statistics are returned?
When using Elastic Email you send emails to your contacts from that we create some statistics reports for you eg. number of emails sent, number of delivered messages, number of bounced messages, number of unsubscribed messages etc.

## Let's dig into the code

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
$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-ElasticEmail-ApiKey', $apiKey);
```

Get client instance:

```php
$apiInstance = new ElasticEmail\Api\StatisticsApi(
    new GuzzleHttp\Client(),
    $config
);
```

First you need to specify a date range:
- from date
- to date – optional

> Find out more by checking our API's documentation: https://elasticemail.com/developers/api-documentation/rest-api#operation/statisticsGet

```php
$from = "2026-11-01T00:00:00";
$to = "2026-11-30T00:00:00"; // optional
```

Call `statisticsGet` to load the statistics for that range and print the main counters:

```php
$response = $apiInstance->statisticsGet($from, $to);
echo 'Statistics from 2026-11-01 to 2026-11-30', PHP_EOL;
echo 'Recipients: ', $response->getRecipients(), PHP_EOL;
echo 'Delivered: ', $response->getDelivered(), PHP_EOL;
echo 'Opened: ', $response->getOpened(), PHP_EOL;
echo 'Clicked: ', $response->getClicked(), PHP_EOL;
echo 'Bounced: ', $response->getBounced(), PHP_EOL;
echo 'Unsubscribed: ', $response->getUnsubscribed(), PHP_EOL;
```

## The whole code to copy and paste:

```php
require_once(__DIR__ . '/vendor/autoload.php');

$apiKey = getenv('ELASTICEMAIL_API_KEY');
if (!$apiKey) {
    throw new RuntimeException('Set the ELASTICEMAIL_API_KEY environment variable');
}

$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-ElasticEmail-ApiKey', $apiKey);

$apiInstance = new ElasticEmail\Api\StatisticsApi(
    new GuzzleHttp\Client(),
    $config
);

$from = "2026-11-01T00:00:00";
$to = "2026-11-30T00:00:00"; // optional

try {
    $response = $apiInstance->statisticsGet($from, $to);
    echo 'Statistics from 2026-11-01 to 2026-11-30', PHP_EOL;
    echo 'Recipients: ', $response->getRecipients(), PHP_EOL;
    echo 'Delivered: ', $response->getDelivered(), PHP_EOL;
    echo 'Opened: ', $response->getOpened(), PHP_EOL;
    echo 'Clicked: ', $response->getClicked(), PHP_EOL;
    echo 'Bounced: ', $response->getBounced(), PHP_EOL;
    echo 'Unsubscribed: ', $response->getUnsubscribed(), PHP_EOL;
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
}

```
