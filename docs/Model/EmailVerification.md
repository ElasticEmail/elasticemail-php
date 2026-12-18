# EmailVerification

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account** | **string** | Local part of the verified address. |
**domain** | **string** | Domain part of the verified address. |
**email** | **string** | Full address that was verified. |
**suggested_spelling** | **string** | Suggested correction when the address may contain a spelling mistake. | [optional]
**disposable** | **bool** | Whether the address has a temporary domain. |
**role** | **bool** | Whether the address is a role address, such as info@. |
**reason** | **string** | Reasons contributing to the verification result. |
**date_added** | **\DateTime** | UTC time at which the verification was recorded. |
**result** | [**\ElasticEmail\Model\EmailVerificationStatus**](EmailVerificationStatus.md) |  |
**predicted_score** | **float** | Predicted deliverability score. |
**predicted_status** | [**\ElasticEmail\Model\EmailPredictedVerificationStatus**](EmailPredictedVerificationStatus.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
