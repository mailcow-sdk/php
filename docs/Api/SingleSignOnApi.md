# ZPMLabs\MailcowSdk\SingleSignOnApi



All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**issueDomainAdminSSOToken()**](SingleSignOnApi.md#issueDomainAdminSSOToken) | **POST** /api/v1/add/sso/domain-admin | Issue Domain Admin SSO token |


## `issueDomainAdminSSOToken()`

```php
issueDomainAdminSSOToken($issue_domain_admin_sso_token_request)
```

Issue Domain Admin SSO token

Using this endpoint you can issue a token for Domain Admin user. This token can be used for autologin Domain Admin user by using query_string var sso_token={token}. Token expiration time is 30s

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\SingleSignOnApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$issue_domain_admin_sso_token_request = new \ZPMLabs\MailcowSdk\Model\IssueDomainAdminSSOTokenRequest(); // \ZPMLabs\MailcowSdk\Model\IssueDomainAdminSSOTokenRequest

try {
    $apiInstance->issueDomainAdminSSOToken($issue_domain_admin_sso_token_request);
} catch (Exception $e) {
    echo 'Exception when calling SingleSignOnApi->issueDomainAdminSSOToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **issue_domain_admin_sso_token_request** | [**\ZPMLabs\MailcowSdk\Model\IssueDomainAdminSSOTokenRequest**](../Model/IssueDomainAdminSSOTokenRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
