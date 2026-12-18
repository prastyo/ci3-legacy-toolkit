# Restrict state-changing endpoints to POST

Use POST for create, update, delete, approval, and other state-changing actions.

```php
if (strtoupper($this->input->method(TRUE)) !== 'POST') {
    show_error('Method Not Allowed', 405);
}

$payload = $this->input->post(NULL, TRUE);
```

Keep CSRF protection enabled and perform authorization checks before applying the change. GET endpoints should remain safe and read-only.