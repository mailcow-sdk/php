# ZPMLabs\MailcowSdk\FordwardingHostsApi



All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addForwardHost()**](FordwardingHostsApi.md#addForwardHost) | **POST** /api/v1/add/fwdhost | Add Forward Host |
| [**deleteForwardHost()**](FordwardingHostsApi.md#deleteForwardHost) | **POST** /api/v1/delete/fwdhost | Delete Forward Host |
| [**getForwardingHosts()**](FordwardingHostsApi.md#getForwardingHosts) | **GET** /api/v1/get/fwdhost/all | Get Forwarding Hosts |


## `addForwardHost()`

```php
addForwardHost($add_forward_host_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Add Forward Host

Add a new Forwarding host to mailcow. You can chose to enable or disable spam filtering of incoming emails by specifing `filter_spam` 0 = inactive, 1 = active.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\FordwardingHostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$add_forward_host_request = new \ZPMLabs\MailcowSdk\Model\AddForwardHostRequest(); // \ZPMLabs\MailcowSdk\Model\AddForwardHostRequest

try {
    $result = $apiInstance->addForwardHost($add_forward_host_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FordwardingHostsApi->addForwardHost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **add_forward_host_request** | [**\ZPMLabs\MailcowSdk\Model\AddForwardHostRequest**](../Model/AddForwardHostRequest.md)|  | [optional] |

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

## `deleteForwardHost()`

```php
deleteForwardHost($delete_forward_host_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete Forward Host

Using this endpoint you can delete a forwarding host, in order to do so you need to know the IP of the host.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\FordwardingHostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_forward_host_request = new \ZPMLabs\MailcowSdk\Model\DeleteForwardHostRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteForwardHostRequest

try {
    $result = $apiInstance->deleteForwardHost($delete_forward_host_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FordwardingHostsApi->deleteForwardHost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_forward_host_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteForwardHostRequest**](../Model/DeleteForwardHostRequest.md)|  | [optional] |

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

## `getForwardingHosts()`

```php
getForwardingHosts()
```

Get Forwarding Hosts

You can list all Forwarding Hosts in your mailcow.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\FordwardingHostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $apiInstance->getForwardingHosts();
} catch (Exception $e) {
    echo 'Exception when calling FordwardingHostsApi->getForwardingHosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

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
