# ZPMLabs\MailcowSdk\DKIMApi

Manage DKIM keys

All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteDKIMKey()**](DKIMApi.md#deleteDKIMKey) | **POST** /api/v1/delete/dkim | Delete DKIM Key |
| [**duplicateDKIMKey()**](DKIMApi.md#duplicateDKIMKey) | **POST** /api/v1/add/dkim_duplicate | Duplicate DKIM Key |
| [**generateDKIMKey()**](DKIMApi.md#generateDKIMKey) | **POST** /api/v1/add/dkim | Generate DKIM Key |
| [**getDKIMKey()**](DKIMApi.md#getDKIMKey) | **GET** /api/v1/get/dkim/{domain} | Get DKIM Key |


## `deleteDKIMKey()`

```php
deleteDKIMKey($request_body): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete DKIM Key

Using this endpoint a existing DKIM Key can be deleted

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DKIMApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$request_body = array('request_body_example'); // string[]

try {
    $result = $apiInstance->deleteDKIMKey($request_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DKIMApi->deleteDKIMKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **request_body** | [**string[]**](../Model/string.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `duplicateDKIMKey()`

```php
duplicateDKIMKey($duplicate_dkim_key_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Duplicate DKIM Key

Using this endpoint you can duplicate the DKIM Key of one domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DKIMApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$duplicate_dkim_key_request = new \ZPMLabs\MailcowSdk\Model\DuplicateDKIMKeyRequest(); // \ZPMLabs\MailcowSdk\Model\DuplicateDKIMKeyRequest

try {
    $result = $apiInstance->duplicateDKIMKey($duplicate_dkim_key_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DKIMApi->duplicateDKIMKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **duplicate_dkim_key_request** | [**\ZPMLabs\MailcowSdk\Model\DuplicateDKIMKeyRequest**](../Model/DuplicateDKIMKeyRequest.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `generateDKIMKey()`

```php
generateDKIMKey($generate_dkim_key_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Generate DKIM Key

Using this endpoint you can generate new DKIM keys.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DKIMApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$generate_dkim_key_request = new \ZPMLabs\MailcowSdk\Model\GenerateDKIMKeyRequest(); // \ZPMLabs\MailcowSdk\Model\GenerateDKIMKeyRequest

try {
    $result = $apiInstance->generateDKIMKey($generate_dkim_key_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DKIMApi->generateDKIMKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **generate_dkim_key_request** | [**\ZPMLabs\MailcowSdk\Model\GenerateDKIMKeyRequest**](../Model/GenerateDKIMKeyRequest.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDKIMKey()`

```php
getDKIMKey($domain, $x_api_key)
```

Get DKIM Key

Using this endpoint you can get the DKIM public key for a specific domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DKIMApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | name of domain
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getDKIMKey($domain, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling DKIMApi->getDKIMKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| name of domain | |
| **x_api_key** | **string**| e.g. api-key-string | [optional] |

### Return type

void (empty response body)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
