# ZPMLabs\MailcowSdk\RoutingApi

Define your own email routes

All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createSenderDependentTransports()**](RoutingApi.md#createSenderDependentTransports) | **POST** /api/v1/add/relayhost | Create Sender-Dependent Transports |
| [**createTransportMaps()**](RoutingApi.md#createTransportMaps) | **POST** /api/v1/add/transport | Create Transport Maps |
| [**deleteSenderDependentTransports()**](RoutingApi.md#deleteSenderDependentTransports) | **POST** /api/v1/delete/relayhost | Delete Sender-Dependent Transports |
| [**deleteTransportMaps()**](RoutingApi.md#deleteTransportMaps) | **POST** /api/v1/delete/transport | Delete Transport Maps |
| [**getSenderDependentTransports()**](RoutingApi.md#getSenderDependentTransports) | **GET** /api/v1/get/relayhost/{id} | Get Sender-Dependent Transports |
| [**getTransportMaps()**](RoutingApi.md#getTransportMaps) | **GET** /api/v1/get/transport/{id} | Get Transport Maps |


## `createSenderDependentTransports()`

```php
createSenderDependentTransports($create_sender_dependent_transports_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Create Sender-Dependent Transports

Using this endpoint you can create Sender-Dependent Transports.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_sender_dependent_transports_request = new \ZPMLabs\MailcowSdk\Model\CreateSenderDependentTransportsRequest(); // \ZPMLabs\MailcowSdk\Model\CreateSenderDependentTransportsRequest

try {
    $result = $apiInstance->createSenderDependentTransports($create_sender_dependent_transports_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->createSenderDependentTransports: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_sender_dependent_transports_request** | [**\ZPMLabs\MailcowSdk\Model\CreateSenderDependentTransportsRequest**](../Model/CreateSenderDependentTransportsRequest.md)|  | [optional] |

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

## `createTransportMaps()`

```php
createTransportMaps($create_transport_maps_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Create Transport Maps

Using this endpoint you can create Sender-Dependent Transports.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_transport_maps_request = new \ZPMLabs\MailcowSdk\Model\CreateTransportMapsRequest(); // \ZPMLabs\MailcowSdk\Model\CreateTransportMapsRequest

try {
    $result = $apiInstance->createTransportMaps($create_transport_maps_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->createTransportMaps: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_transport_maps_request** | [**\ZPMLabs\MailcowSdk\Model\CreateTransportMapsRequest**](../Model/CreateTransportMapsRequest.md)|  | [optional] |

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

## `deleteSenderDependentTransports()`

```php
deleteSenderDependentTransports($delete_sender_dependent_transports_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete Sender-Dependent Transports

Using this endpoint you can delete a Sender-Dependent Transport, for this you have to know its ID. You can get the ID using the GET method.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_sender_dependent_transports_request = new \ZPMLabs\MailcowSdk\Model\DeleteSenderDependentTransportsRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteSenderDependentTransportsRequest

try {
    $result = $apiInstance->deleteSenderDependentTransports($delete_sender_dependent_transports_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->deleteSenderDependentTransports: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_sender_dependent_transports_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteSenderDependentTransportsRequest**](../Model/DeleteSenderDependentTransportsRequest.md)|  | [optional] |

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

## `deleteTransportMaps()`

```php
deleteTransportMaps($delete_transport_maps_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete Transport Maps

Using this endpoint you can delete a Transport Maps, for this you have to know its ID. You can get the ID using the GET method.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_transport_maps_request = new \ZPMLabs\MailcowSdk\Model\DeleteTransportMapsRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteTransportMapsRequest

try {
    $result = $apiInstance->deleteTransportMaps($delete_transport_maps_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->deleteTransportMaps: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_transport_maps_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteTransportMapsRequest**](../Model/DeleteTransportMapsRequest.md)|  | [optional] |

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

## `getSenderDependentTransports()`

```php
getSenderDependentTransports($id, $x_api_key)
```

Get Sender-Dependent Transports

Using this endpoint you can get all Sender-Dependent Transports.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getSenderDependentTransports($id, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->getSenderDependentTransports: ', $e->getMessage(), PHP_EOL;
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

## `getTransportMaps()`

```php
getTransportMaps($id, $x_api_key)
```

Get Transport Maps

Using this endpoint you can get all Transport Maps.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RoutingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getTransportMaps($id, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling RoutingApi->getTransportMaps: ', $e->getMessage(), PHP_EOL;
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
