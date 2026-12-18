# DomainToUpdate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**uses_verp** | **bool** | Whether bounces for this domain are returned to a VERP address rather than the sender. | [optional]
**custom_bounces_domain** | **string** | Domain that bounces are addressed to, e.g. bounces.example.com. Null leaves it unset. | [optional]
**is_custom_bounces_domain_default** | **bool** | Whether the custom bounces domain is used by default. | [optional]
**certificate_status** | [**\ElasticEmail\Model\DomainCertificateStatus**](DomainCertificateStatus.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
