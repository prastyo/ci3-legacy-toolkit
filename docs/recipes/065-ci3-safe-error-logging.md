# Log internal errors safely

Record diagnostic information on the server while returning a generic message to the client.

```php
try {
    $this->order_service->save($payload);
} catch (Exception $e) {
    log_message('error', 'Order save failed: ' . $e->getMessage());
    $this->output->set_status_header(500);
    return $this->json_response(FALSE, 'Terjadi kesalahan sistem.', array());
}
```

Do not log passwords, session identifiers, API tokens, or full sensitive payloads. Include a request or correlation ID when tracing multi-step operations.