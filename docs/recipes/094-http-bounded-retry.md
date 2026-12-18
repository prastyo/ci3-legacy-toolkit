# Retry idempotent HTTP requests carefully

Retry transient network failures for idempotent operations using a small attempt limit and increasing delay.

```php
$attempt = 0;
$maxAttempts = 3;

while ($attempt < $maxAttempts) {
    $attempt++;
    $result = $this->http_client->get($url);

    if ($result !== FALSE) {
        break;
    }

    if ($attempt < $maxAttempts) {
        usleep(250000 * $attempt);
    }
}
```

Do not retry validation errors or permanent 4xx responses. For POST operations, require an idempotency mechanism before retrying.