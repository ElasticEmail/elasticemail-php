<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/campaigns/load-campaign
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

$apiInstance = new ElasticEmail\Api\CampaignsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

$name = 'My Campaign 1'; // string | Name of Campaign to get.

try {
    $response = $apiInstance->campaignsByCampaignnameGet($name);
    print('<pre>' . print_r( $response->getData(), true) . '</pre>');
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnameGet: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
