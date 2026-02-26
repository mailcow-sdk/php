# ZPMLabs\MailcowSdk\DomainsApi

You can create antispam whitelist and blacklist policies

All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createDomain()**](DomainsApi.md#createDomain) | **POST** /api/v1/add/domain | Create domain |
| [**deleteDomain()**](DomainsApi.md#deleteDomain) | **POST** /api/v1/delete/domain | Delete domain |
| [**deleteDomainTags()**](DomainsApi.md#deleteDomainTags) | **POST** /api/v1/delete/domain/tag/{domain} | Delete domain tags |
| [**getDomains()**](DomainsApi.md#getDomains) | **GET** /api/v1/get/domain/{id} | Get domains |
| [**updateDomain()**](DomainsApi.md#updateDomain) | **POST** /api/v1/edit/domain | Update domain |
| [**updateDomainWideFooter()**](DomainsApi.md#updateDomainWideFooter) | **POST** /api/v1/edit/domain/footer | Update domain wide footer |


## `createDomain()`

```php
createDomain($create_domain_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]
```

Create domain

You may create your own domain using this action. It takes a JSON object containing a domain informations.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_domain_request = new \ZPMLabs\MailcowSdk\Model\CreateDomainRequest(); // \ZPMLabs\MailcowSdk\Model\CreateDomainRequest

try {
    $result = $apiInstance->createDomain($create_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->createDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_domain_request** | [**\ZPMLabs\MailcowSdk\Model\CreateDomainRequest**](../Model/CreateDomainRequest.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDomain()`

```php
deleteDomain($delete_domain_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]
```

Delete domain

You can delete one or more domains.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_domain_request = new \ZPMLabs\MailcowSdk\Model\DeleteDomainRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteDomainRequest

try {
    $result = $apiInstance->deleteDomain($delete_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->deleteDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_domain_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteDomainRequest**](../Model/DeleteDomainRequest.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDomainTags()`

```php
deleteDomainTags($domain, $delete_domain_tags_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete domain tags

You can delete one or more domain tags.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = domain.tld; // string | name of domain
$delete_domain_tags_request = new \ZPMLabs\MailcowSdk\Model\DeleteDomainTagsRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteDomainTagsRequest

try {
    $result = $apiInstance->deleteDomainTags($domain, $delete_domain_tags_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->deleteDomainTags: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **domain** | **string**| name of domain | |
| **delete_domain_tags_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteDomainTagsRequest**](../Model/DeleteDomainTagsRequest.md)|  | [optional] |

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

## `getDomains()`

```php
getDomains($id, $tags, $x_api_key)
```

Get domains

You can list all domains existing in system.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$tags = tag1,tag2; // string | comma seperated list of tags to filter by
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getDomains($id, $tags, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->getDomains: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| id of entry you want to get | |
| **tags** | **string**| comma seperated list of tags to filter by | [optional] |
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

## `updateDomain()`

```php
updateDomain($update_domain_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]
```

Update domain

You can update one or more domains per request. You can also send just attributes you want to change. Example: You can add domain names to items list and in attr object just include `\"active\": \"0\"` to deactivate domains.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_request = new \ZPMLabs\MailcowSdk\Model\UpdateDomainRequest(); // \ZPMLabs\MailcowSdk\Model\UpdateDomainRequest

try {
    $result = $apiInstance->updateDomain($update_domain_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomain: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_request** | [**\ZPMLabs\MailcowSdk\Model\UpdateDomainRequest**](../Model/UpdateDomainRequest.md)|  | [optional] |

### Return type

[**\ZPMLabs\MailcowSdk\Model\CreateAlias200Response[]**](../Model/CreateAlias200Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDomainWideFooter()`

```php
updateDomainWideFooter($update_domain_wide_footer_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Update domain wide footer

You can update the footer of one or more domains per request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\DomainsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_domain_wide_footer_request = new \ZPMLabs\MailcowSdk\Model\UpdateDomainWideFooterRequest(); // \ZPMLabs\MailcowSdk\Model\UpdateDomainWideFooterRequest

try {
    $result = $apiInstance->updateDomainWideFooter($update_domain_wide_footer_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DomainsApi->updateDomainWideFooter: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_domain_wide_footer_request** | [**\ZPMLabs\MailcowSdk\Model\UpdateDomainWideFooterRequest**](../Model/UpdateDomainWideFooterRequest.md)|  | [optional] |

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
