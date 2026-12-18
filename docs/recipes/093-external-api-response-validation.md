# Validate external API responses

Treat every external response as untrusted. Check transport status, HTTP status, JSON decoding, and required fields before using the payload.

```php
if ($response === FALSE || $status < 200 || $status >= 300) {
    return FALSE;
}

$data = json_decode($response, TRUE);
if (!is_array($data) || !isset($data['result'])) {
    return FALSE;
}
```

Log a safe diagnostic identifier and status code. Do not assume a successful HTTP response contains valid business data.