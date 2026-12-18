# Standardize JSON controller responses

Use one response shape for AJAX success and failure paths.

```php
private function json_response($success, $message, $data)
{
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(array(
            'success' => (bool) $success,
            'message' => (string) $message,
            'data' => $data
        )));
}
```

Set suitable HTTP status codes for validation errors, missing resources, and authorization failures. Avoid returning raw exception traces to the browser.