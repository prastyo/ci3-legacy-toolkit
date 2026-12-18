# Set explicit cURL timeouts

Prevent a slow external service from occupying PHP workers indefinitely.

```php
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, FALSE);

$response = curl_exec($ch);
$error = curl_error($ch);
$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
```

Check transport errors and HTTP status separately. Do not automatically retry non-idempotent requests unless the remote API supports idempotency keys.