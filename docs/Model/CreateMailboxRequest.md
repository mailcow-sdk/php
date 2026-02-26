# # CreateMailboxRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**active** | **bool** | is mailbox active or not | [optional]
**domain** | **string** | domain name | [optional]
**local_part** | **string** | left part of email address | [optional]
**name** | **string** | Full name of the mailbox user | [optional]
**authsource** | **string** | Specifies the authentication source for the mailbox. | [optional] [default to 'mailcow']
**password2** | **string** | mailbox password for confirmation | [optional]
**password** | **string** | mailbox password when using &#x60;mailcow&#x60; as the authentication source. | [optional]
**quota** | **float** | mailbox quota | [optional]
**force_pw_update** | **bool** | forces the user to update its password on first login | [optional]
**tls_enforce_in** | **bool** | force inbound email tls encryption | [optional]
**tls_enforce_out** | **bool** | force oubound tmail tls encryption | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
