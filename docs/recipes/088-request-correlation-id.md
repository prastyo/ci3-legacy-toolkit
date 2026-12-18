# Add a request correlation ID

Generate a request identifier at the beginning of each HTTP request and include it in related log messages.

```php
$requestId = sha1(uniqid(mt_rand(), TRUE));
$this->config->set_item('request_id', $requestId);
log_message('debug', 'request_id=' . $requestId . ' request_started');
```

Do not use the identifier as an authentication token. Return it to trusted clients when useful for support diagnostics.