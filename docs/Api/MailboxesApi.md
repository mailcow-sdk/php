# ZPMLabs\MailcowSdk\MailboxesApi

You can manage mailboxes

All URIs are relative to http://localhost, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createMailbox()**](MailboxesApi.md#createMailbox) | **POST** /api/v1/add/mailbox | Create mailbox |
| [**deleteMailbox()**](MailboxesApi.md#deleteMailbox) | **POST** /api/v1/delete/mailbox | Delete mailbox |
| [**deleteMailboxTags()**](MailboxesApi.md#deleteMailboxTags) | **POST** /api/v1/delete/mailbox/tag/{mailbox} | Delete mailbox tags |
| [**editMailboxSpamFilterScore()**](MailboxesApi.md#editMailboxSpamFilterScore) | **POST** /api/v1/edit/spam-score/ | Edit mailbox spam filter score |
| [**getMailboxOrGlobalSpamFilterScore()**](MailboxesApi.md#getMailboxOrGlobalSpamFilterScore) | **GET** /api/v1/get/spam-score/{mailbox} | Get mailbox or global spam filter score |
| [**getMailboxes()**](MailboxesApi.md#getMailboxes) | **GET** /api/v1/get/mailbox/{id} | Get mailboxes |
| [**getMailboxesOfADomain()**](MailboxesApi.md#getMailboxesOfADomain) | **GET** /api/v1/get/mailbox/all/{domain} | Get mailboxes of a domain |
| [**quarantineNotifications()**](MailboxesApi.md#quarantineNotifications) | **POST** /api/v1/edit/quarantine_notification | Quarantine Notifications |
| [**updateMailbox()**](MailboxesApi.md#updateMailbox) | **POST** /api/v1/edit/mailbox | Update mailbox |
| [**updateMailboxACL()**](MailboxesApi.md#updateMailboxACL) | **POST** /api/v1/edit/user-acl | Update mailbox ACL |
| [**updateMailboxCustomAttributes()**](MailboxesApi.md#updateMailboxCustomAttributes) | **POST** /api/v1/edit/mailbox/custom-attribute | Update mailbox custom attributes |
| [**updatePushoverSettings()**](MailboxesApi.md#updatePushoverSettings) | **POST** /api/v1/edit/pushover | Update Pushover settings |


## `createMailbox()`

```php
createMailbox($create_mailbox_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Create mailbox

You may create your own mailbox using this action. It takes a JSON object containing a domain informations.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_mailbox_request = new \ZPMLabs\MailcowSdk\Model\CreateMailboxRequest(); // \ZPMLabs\MailcowSdk\Model\CreateMailboxRequest

try {
    $result = $apiInstance->createMailbox($create_mailbox_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->createMailbox: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_mailbox_request** | [**\ZPMLabs\MailcowSdk\Model\CreateMailboxRequest**](../Model/CreateMailboxRequest.md)|  | [optional] |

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

## `deleteMailbox()`

```php
deleteMailbox($delete_mailbox_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete mailbox

You can delete one or more mailboxes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$delete_mailbox_request = new \ZPMLabs\MailcowSdk\Model\DeleteMailboxRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteMailboxRequest

try {
    $result = $apiInstance->deleteMailbox($delete_mailbox_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->deleteMailbox: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **delete_mailbox_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteMailboxRequest**](../Model/DeleteMailboxRequest.md)|  | [optional] |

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

## `deleteMailboxTags()`

```php
deleteMailboxTags($mailbox, $delete_mailbox_tags_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Delete mailbox tags

You can delete one or more mailbox tags.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$mailbox = info@domain.tld; // string | name of mailbox
$delete_mailbox_tags_request = new \ZPMLabs\MailcowSdk\Model\DeleteMailboxTagsRequest(); // \ZPMLabs\MailcowSdk\Model\DeleteMailboxTagsRequest

try {
    $result = $apiInstance->deleteMailboxTags($mailbox, $delete_mailbox_tags_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->deleteMailboxTags: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **mailbox** | **string**| name of mailbox | |
| **delete_mailbox_tags_request** | [**\ZPMLabs\MailcowSdk\Model\DeleteMailboxTagsRequest**](../Model/DeleteMailboxTagsRequest.md)|  | [optional] |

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

## `editMailboxSpamFilterScore()`

```php
editMailboxSpamFilterScore($body): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Edit mailbox spam filter score

Using this endpoint you can edit the spam filter score for a certain mailbox.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$body = NULL; // mixed

try {
    $result = $apiInstance->editMailboxSpamFilterScore($body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->editMailboxSpamFilterScore: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **body** | **mixed**|  | [optional] |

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

## `getMailboxOrGlobalSpamFilterScore()`

```php
getMailboxOrGlobalSpamFilterScore($mailbox, $x_api_key)
```

Get mailbox or global spam filter score

Using this endpoint you can get the global spam filter score or the spam filter score of a certain mailbox.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$mailbox = 'mailbox_example'; // string | name of mailbox or empty for current user - admin user will retrieve the global spam filter score
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getMailboxOrGlobalSpamFilterScore($mailbox, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->getMailboxOrGlobalSpamFilterScore: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **mailbox** | **string**| name of mailbox or empty for current user - admin user will retrieve the global spam filter score | |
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

## `getMailboxes()`

```php
getMailboxes($id, $tags, $x_api_key)
```

Get mailboxes

You can list all mailboxes existing in system.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = all; // string | id of entry you want to get
$tags = tag1,tag2; // string | comma seperated list of tags to filter by
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getMailboxes($id, $tags, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->getMailboxes: ', $e->getMessage(), PHP_EOL;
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

## `getMailboxesOfADomain()`

```php
getMailboxesOfADomain($domain, $x_api_key)
```

Get mailboxes of a domain

You can list all mailboxes existing in system for a specific domain.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$domain = 'domain_example'; // string | name of domain
$x_api_key = api-key-string; // string | e.g. api-key-string

try {
    $apiInstance->getMailboxesOfADomain($domain, $x_api_key);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->getMailboxesOfADomain: ', $e->getMessage(), PHP_EOL;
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

## `quarantineNotifications()`

```php
quarantineNotifications($quarantine_notifications_request)
```

Quarantine Notifications

You can update one or more mailboxes per request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$quarantine_notifications_request = new \ZPMLabs\MailcowSdk\Model\QuarantineNotificationsRequest(); // \ZPMLabs\MailcowSdk\Model\QuarantineNotificationsRequest

try {
    $apiInstance->quarantineNotifications($quarantine_notifications_request);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->quarantineNotifications: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **quarantine_notifications_request** | [**\ZPMLabs\MailcowSdk\Model\QuarantineNotificationsRequest**](../Model/QuarantineNotificationsRequest.md)|  | [optional] |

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

## `updateMailbox()`

```php
updateMailbox($update_mailbox_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Update mailbox

You can update one or more mailboxes per request. You can also send just attributes you want to change

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_mailbox_request = new \ZPMLabs\MailcowSdk\Model\UpdateMailboxRequest(); // \ZPMLabs\MailcowSdk\Model\UpdateMailboxRequest

try {
    $result = $apiInstance->updateMailbox($update_mailbox_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->updateMailbox: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_mailbox_request** | [**\ZPMLabs\MailcowSdk\Model\UpdateMailboxRequest**](../Model/UpdateMailboxRequest.md)|  | [optional] |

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

## `updateMailboxACL()`

```php
updateMailboxACL($update_mailbox_acl_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Update mailbox ACL

Using this endpoints its possible to update the ACL's for mailboxes

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_mailbox_acl_request = new \ZPMLabs\MailcowSdk\Model\UpdateMailboxACLRequest(); // \ZPMLabs\MailcowSdk\Model\UpdateMailboxACLRequest

try {
    $result = $apiInstance->updateMailboxACL($update_mailbox_acl_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->updateMailboxACL: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_mailbox_acl_request** | [**\ZPMLabs\MailcowSdk\Model\UpdateMailboxACLRequest**](../Model/UpdateMailboxACLRequest.md)|  | [optional] |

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

## `updateMailboxCustomAttributes()`

```php
updateMailboxCustomAttributes($update_mailbox_custom_attributes_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Update mailbox custom attributes

You can update custom attributes of one or more mailboxes per request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_mailbox_custom_attributes_request = new \ZPMLabs\MailcowSdk\Model\UpdateMailboxCustomAttributesRequest(); // \ZPMLabs\MailcowSdk\Model\UpdateMailboxCustomAttributesRequest

try {
    $result = $apiInstance->updateMailboxCustomAttributes($update_mailbox_custom_attributes_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->updateMailboxCustomAttributes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_mailbox_custom_attributes_request** | [**\ZPMLabs\MailcowSdk\Model\UpdateMailboxCustomAttributesRequest**](../Model/UpdateMailboxCustomAttributesRequest.md)|  | [optional] |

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

## `updatePushoverSettings()`

```php
updatePushoverSettings($update_pushover_settings_request): \ZPMLabs\MailcowSdk\Model\CreateAlias200Response
```

Update Pushover settings

Using this endpoint it is possible to update the pushover settings for mailboxes

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKey('X-API-Key', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ZPMLabs\MailcowSdk\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-Key', 'Bearer');


$apiInstance = new ZPMLabs\MailcowSdk\Api\MailboxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_pushover_settings_request = new \ZPMLabs\MailcowSdk\Model\UpdatePushoverSettingsRequest(); // \ZPMLabs\MailcowSdk\Model\UpdatePushoverSettingsRequest

try {
    $result = $apiInstance->updatePushoverSettings($update_pushover_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MailboxesApi->updatePushoverSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_pushover_settings_request** | [**\ZPMLabs\MailcowSdk\Model\UpdatePushoverSettingsRequest**](../Model/UpdatePushoverSettingsRequest.md)|  | [optional] |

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
