# # UpdateMailboxRequestAttr

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**active** | **bool** | is mailbox active or not | [optional]
**force_pw_update** | **bool** | force user to change password on next login | [optional]
**name** | **string** | Full name of the mailbox user | [optional]
**authsource** | **string** | Specifies the authentication source for the mailbox. | [optional]
**password2** | **string** | new mailbox password for confirmation | [optional]
**password** | **string** | new mailbox password when using &#x60;mailcow&#x60; as the authentication source. | [optional]
**quota** | **float** | mailbox quota | [optional]
**sender_acl** | **object** | list of allowed send from addresses | [optional]
**sogo_access** | **bool** | is access to SOGo webmail active or not | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
