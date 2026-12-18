# Store API credentials in deployment configuration

Load API credentials from environment or protected server configuration rather than hardcoding them in controllers.

```php
$apiKey = getenv('WAREHOUSE_API_KEY');
if (!$apiKey) {
    log_message('error', 'Missing WAREHOUSE_API_KEY configuration');
    return FALSE;
}

$headers = array('Authorization: Bearer ' . $apiKey);
```

Restrict access to environment files and rotate credentials when exposed. Never include credentials in URLs or application logs.