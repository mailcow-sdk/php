# ZPMLabs\MailcowSdk\RatelimitsApi

Edit domain ratelimits

All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**editDomainRatelimits()**](RatelimitsApi.md#editDomainRatelimits) | **POST** /api/v1/edit/rl-domain/ | Edit domain ratelimits |
| [**editMailboxRatelimits()**](RatelimitsApi.md#editMailboxRatelimits) | **POST** /api/v1/edit/rl-mbox/ | Edit mailbox ratelimits |
| [**getDomainRatelimits()**](RatelimitsApi.md#getDomainRatelimits) | **GET** /api/v1/get/rl-domain/{domain} | Get domain ratelimits |
| [**getMailboxRatelimits()**](RatelimitsApi.md#getMailboxRatelimits) | **GET** /api/v1/get/rl-mbox/{mailbox} | Get mailbox ratelimits |


## `editDomainRatelimits()`

```php
editDomainRatelimits($edit_domain_ratelimits_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Edit domain ratelimits

Using this endpoint you can edit the ratelimits for a certain domains.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RatelimitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_domain_ratelimits_request = new \ZPMLabs\MailcowSdk\Model\EditDomainRatelimitsRequest(); // \ZPMLabs\MailcowSdk\Model\EditDomainRatelimitsRequest

try {
    $result = $apiInstance->editDomainRatelimits($edit_domain_ratelimits_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RatelimitsApi->editDomainRatelimits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_domain_ratelimits_request** | [**\ZPMLabs\MailcowSdk\Model\EditDomainRatelimitsRequest**](../Model/EditDomainRatelimitsRequest.md)|  | [optional] |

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

## `editMailboxRatelimits()`

```php
editMailboxRatelimits($edit_mailbox_ratelimits_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Edit mailbox ratelimits

Using this endpoint you can edit the ratelimits for a certain mailbox.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RatelimitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$edit_mailbox_ratelimits_request = new \ZPMLabs\MailcowSdk\Model\EditMailboxRatelimitsRequest(); // \ZPMLabs\MailcowSdk\Model\EditMailboxRatelimitsRequest

try {
    $result = $apiInstance->editMailboxRatelimits($edit_mailbox_ratelimits_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RatelimitsApi->editMailboxRatelimits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **edit_mailbox_ratelimits_request** | [**\ZPMLabs\MailcowSdk\Model\EditMailboxRatelimitsRequest**](../Model/EditMailboxRatelimitsRequest.md)|  | [optional] |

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

## `getDomainRatelimits()`

```php
getDomainRatelimits($domain, $x_api_key)
```

Get domain ratelimits

Using this endpoint you can get the ratelimits for a certain domains. You can use all for all domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RatelimitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | name of domain or all
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getDomainRatelimits($domain, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling RatelimitsApi->getDomainRatelimits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| name of domain or all | |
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

## `getMailboxRatelimits()`

```php
getMailboxRatelimits($mailbox, $x_api_key)
```

Get mailbox ratelimits

Using this endpoint you can get the ratelimits for a certain mailbox. You can use all for all mailboxes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\RatelimitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$mailbox = 'mailbox_example'; // string | name of mailbox or all
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getMailboxRatelimits($mailbox, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling RatelimitsApi->getMailboxRatelimits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **mailbox** | **string**| name of mailbox or all | |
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
