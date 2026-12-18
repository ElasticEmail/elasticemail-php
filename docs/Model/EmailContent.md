# EmailContent

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **string** | The sender, with an optional name, e.g. John Doe &lt;john@example.com&gt;. Its domain must be verified on the account. May be left out when TemplateName names a template that has a sender. | [optional]
**reply_to** | **string** | Where replies go, with an optional name, e.g. Support &lt;support@example.com&gt;. | [optional]
**subject** | **string** | The subject line. | [optional]
**template_name** | **string** | Name of a template on the account to send. Body parts given as well replace the template&#39;s own. | [optional]
**body** | [**\ElasticEmail\Model\EmailBodyPart[]**](EmailBodyPart.md) | The body, at most one part of each type. | [optional]
**merge** | [**\ElasticEmail\Model\EmailMergeField[]**](EmailMergeField.md) | Merge fields shared by every recipient, used in the content as {name}. | [optional]
**headers** | [**\ElasticEmail\Model\EmailHeader[]**](EmailHeader.md) | Custom email headers. | [optional]
**postback** | **string** | Value returned in the email&#39;s delivery notifications, to tie them to this send. | [optional]
**envelope_from** | **string** | The envelope (return-path) sender, with an optional name, when it should differ from From. | [optional]
**attach_files** | **string[]** | Names of files already uploaded to the account, to attach. Files sent with the request itself go as parts of the operation that takes attachments, never here. | [optional]
**utm** | [**\ElasticEmail\Model\EmailUtm**](EmailUtm.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
