# ZPMLabs\MailcowSdk\AddressRewritingApi



All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createBCCMap()**](AddressRewritingApi.md#createBCCMap) | **POST** /api/v1/add/bcc | Create BCC Map |
| [**createRecipientMap()**](AddressRewritingApi.md#createRecipientMap) | **POST** /api/v1/add/recipient_map | Create Recipient Map |
| [**deleteBCCMap()**](AddressRewritingApi.md#deleteBCCMap) | **POST** /api/v1/delete/bcc | Delete BCC Map |
| [**deleteRecipientMap()**](AddressRewritingApi.md#deleteRecipientMap) | **POST** /api/v1/delete/recipient_map | Delete Recipient Map |
| [**getBCCMap()**](AddressRewritingApi.md#getBCCMap) | **GET** /api/v1/get/bcc/{id} | Get BCC Map |
| [**getRecipientMap()**](AddressRewritingApi.md#getRecipientMap) | **GET** /api/v1/get/recipient_map/{id} | Get Recipient Map |


## `createBCCMap()`

```php
createBCCMap($create_bcc_map_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Create BCC Map

Using this endpoint you can create a BCC map to forward all mails via a bcc for a given domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_bcc_map_request = new \ZPMLabs\MailcowSdk\Model\CreateBCCMapRequest(); // \ZPMLabs\MailcowSdk\Model\CreateBCCMapRequest

try {
    $result = $apiInstance->createBCCMap($create_bcc_map_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->createBCCMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_bcc_map_request** | [**\ZPMLabs\MailcowSdk\Model\CreateBCCMapRequest**](../Model/CreateBCCMapRequest.md)|  | [optional] |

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

## `createRecipientMap()`

```php
createRecipientMap($create_recipient_map_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Create Recipient Map

Using this endpoint you can create a recipient map to forward all mails from one email address to another.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_recipient_map_request = new \ZPMLabs\MailcowSdk\Model\CreateRecipientMapRequest(); // \ZPMLabs\MailcowSdk\Model\CreateRecipientMapRequest

try {
    $result = $apiInstance->createRecipientMap($create_recipient_map_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->createRecipientMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_recipient_map_request** | [**\ZPMLabs\MailcowSdk\Model\CreateRecipientMapRequest**](../Model/CreateRecipientMapRequest.md)|  | [optional] |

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

## `deleteBCCMap()`

```php
deleteBCCMap($delete_bcc_map_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete BCC Map

Using this endpoint you can delete a BCC map, for this you have to know its ID. You can get the ID using the GET method.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_bcc_map_request = new \ZPMLabs\MailcowSdk\Model\DeleteBCCMapRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteBCCMapRequest

try {
    $result = $apiInstance->deleteBCCMap($delete_bcc_map_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->deleteBCCMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_bcc_map_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteBCCMapRequest**](../Model/DeleteBCCMapRequest.md)|  | [optional] |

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

## `deleteRecipientMap()`

```php
deleteRecipientMap($delete_recipient_map_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete Recipient Map

Using this endpoint you can delete a recipient map, for this you have to know its ID. You can get the ID using the GET method.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_recipient_map_request = new \ZPMLabs\MailcowSdk\Model\DeleteRecipientMapRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteRecipientMapRequest

try {
    $result = $apiInstance->deleteRecipientMap($delete_recipient_map_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->deleteRecipientMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_recipient_map_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteRecipientMapRequest**](../Model/DeleteRecipientMapRequest.md)|  | [optional] |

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

## `getBCCMap()`

```php
getBCCMap($id, $x_api_key)
```

Get BCC Map

Using this endpoint you can get all BCC maps.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getBCCMap($id, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->getBCCMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| id of entry you want to get | |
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

## `getRecipientMap()`

```php
getRecipientMap($id, $x_api_key)
```

Get Recipient Map

Using this endpoint you can get all recipient maps.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\AddressRewritingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getRecipientMap($id, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling AddressRewritingApi->getRecipientMap: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| id of entry you want to get | |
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
