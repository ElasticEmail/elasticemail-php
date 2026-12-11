<?php
/*
* API Docs
* https://elasticemail.com/developers/api-documentation/rest-api#operation/statisticsGet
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

$config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKey('X-ElasticEmail-ApiKey', $apiKey);
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ElasticEmail\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-ElasticEmail-ApiKey', 'Bearer');

$apiInstance = new ElasticEmail\Api\StatisticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

$from = "2026-11-01T00:00:00"; // \DateTime | Starting date for search in YYYY-MM-DDThh:mm:ss format.
$to = "2026-11-30T00:00:00"; // \DateTime | Ending date for search in YYYY-MM-DDThh:mm:ss format. Optional.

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
