<?php
/*
* API Docs
* https://docs.elasticemail.com/docs/api-reference/v5/campaigns/update-campaign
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

$name = "My Campaign 1"; // string | Name of Campaign to update
$campaign = new \ElasticEmail\Model\CampaignToSave([
    "status" => "Draft",
    "recipients" => new \ElasticEmail\Model\CampaignRecipients([
            "list_names" => ["My Contacts 1"]
    ]),
    "content" => [
        new \ElasticEmail\Model\CampaignContent([
            "pool_name" => "My Custom Pool",
            "from" => "email@domain.com",
            "reply_to" => "email@domain.com",
            "subject" => "New Subject",
            "template_name" => "Template-name"
        ])
    ],
]); // \ElasticEmail\Model\CampaignToSave | JSON representation of a campaign

try {
    $response = $apiInstance->campaignsByCampaignnamePut($name, $campaign);
    print('<pre>' . print_r( $response->getData(), true) . '</pre>');
} catch (ElasticEmail\ApiException $e) {
    echo 'Exception when calling CampaignsApi->campaignsByCampaignnamePut: ', $e->getCode(), ' ', $e->getResponseObject()?->getCode() ?? $e->getMessage(), PHP_EOL;
}
