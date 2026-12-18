# Set JSON content type explicitly

Tell clients that an AJAX response is JSON and avoid relying on browser content sniffing.

```php
$this->output
    ->set_status_header(200)
    ->set_content_type('application/json', 'utf-8')
    ->set_output(json_encode($payload));
```

Return appropriate HTTP status codes for invalid input, missing records, and authorization failures. Keep JSON encoding errors visible in server logs.