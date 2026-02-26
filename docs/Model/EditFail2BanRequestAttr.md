# # EditFail2BanRequestAttr

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**backlist** | **string** | the backlisted ips or hostnames separated by comma | [optional]
**ban_time** | **float** | the time an ip should be banned | [optional]
**ban_time_increment** | **bool** | if the time of the ban should increase each time | [optional]
**max_attempts** | **float** | the maximum numbe of wrong logins before a ip is banned | [optional]
**max_ban_time** | **float** | the maximum time an ip should be banned | [optional]
**netban_ipv4** | **float** | the networks mask to ban for ipv4 | [optional]
**netban_ipv6** | **float** | the networks mask to ban for ipv6 | [optional]
**retry_window** | **float** | the maximum time in which a ip as to login with false credentials to be banned | [optional]
**whitelist** | **string** | whitelisted ips or hostnames sepereated by comma | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
