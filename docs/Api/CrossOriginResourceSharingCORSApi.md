# ZPMLabs\MailcowSdk\CrossOriginResourceSharingCORSApi



All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**editCrossOriginResourceSharingCORSSettings()**](CrossOriginResourceSharingCORSApi.md#editCrossOriginResourceSharingCORSSettings) | **POST** /api/v1/edit/cors | Edit Cross-Origin Resource Sharing (CORS) settings |


## `editCrossOriginResourceSharingCORSSettings()`

```php
editCrossOriginResourceSharingCORSSettings($edit_cross_origin_resource_sharing_cors_settings_request)
```

Edit Cross-Origin Resource Sharing (CORS) settings

This endpoint allows you to manage Cross-Origin Resource Sharing (CORS) settings for the API. CORS is a security feature implemented by web browsers to prevent unauthorized cross-origin requests. By editing the CORS settings, you can specify which domains and which methods are permitted to access the API resources from outside the mailcow domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\CrossOriginResourceSharingCORSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_cross_origin_resource_sharing_cors_settings_request = new \ZPMLabs\MailcowSdk\Model\EditCrossOriginResourceSharingCORSSettingsRequest(); // \ZPMLabs\MailcowSdk\Model\EditCrossOriginResourceSharingCORSSettingsRequest

try {
    $apiInstance->editCrossOriginResourceSharingCORSSettings($edit_cross_origin_resource_sharing_cors_settings_request);
} catch (Exception $e) {
    echo 'Exception when calling CrossOriginResourceSharingCORSApi->editCrossOriginResourceSharingCORSSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_cross_origin_resource_sharing_cors_settings_request** | [**\ZPMLabs\MailcowSdk\Model\EditCrossOriginResourceSharingCORSSettingsRequest**](../Model/EditCrossOriginResourceSharingCORSSettingsRequest.md)|  | [optional] |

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
