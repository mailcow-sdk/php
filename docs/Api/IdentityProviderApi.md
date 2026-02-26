# ZPMLabs\MailcowSdk\IdentityProviderApi



All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**editExternalIdentityProviderSettings()**](IdentityProviderApi.md#editExternalIdentityProviderSettings) | **POST** /api/v1/edit/identity-provider | Edit external Identity Provider |


## `editExternalIdentityProviderSettings()`

```php
editExternalIdentityProviderSettings($edit_external_identity_provider_settings_request)
```

Edit external Identity Provider

Configure an external Identity Provider to use as user authentication

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\IdentityProviderApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_external_identity_provider_settings_request = {"items":["identity-provider"],"attr":{"authsource":"keycloak","server_url":"https://auth.mailcow.tld","realm":"mailcow","client_id":"mailcow_client","client_secret":"Xy7GdPqvJ9m3R8sT2LkVZ5W1oNbCaYQf","redirect_url":"https://mail.mailcow.tld","redirect_url_extra":["https://extramail.mailcow.tld"],"version":"26.1.3","default_template":"Default","mappers":["small_mbox","medium_mbox"],"templates":["small","medium"],"ignore_ssl_error":true,"mailpassword_flow":true,"periodic_sync":true,"import_users":true,"sync_interval":30}}; // \ZPMLabs\MailcowSdk\Model\EditExternalIdentityProviderSettingsRequest

try {
    $apiInstance->editExternalIdentityProviderSettings($edit_external_identity_provider_settings_request);
} catch (Exception $e) {
    echo 'Exception when calling IdentityProviderApi->editExternalIdentityProviderSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_external_identity_provider_settings_request** | [**\ZPMLabs\MailcowSdk\Model\EditExternalIdentityProviderSettingsRequest**](../Model/EditExternalIdentityProviderSettingsRequest.md)|  | [optional] |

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
