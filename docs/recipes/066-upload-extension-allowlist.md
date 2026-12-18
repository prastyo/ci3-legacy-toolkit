# Use a strict extension allowlist

Reject unexpected extensions instead of trying to block a growing list of dangerous ones.

```php
$allowedExtensions = array('csv', 'xlsx', 'pdf', 'jpg', 'png');
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions, TRUE)) {
    return FALSE;
}
```

Combine the extension check with MIME detection, file-size limits, generated storage names, and authorization checks.