# Include structured context in application logs

Use consistent key-value fields so production logs can be searched and correlated.

```php
log_message(
    'error',
    'event=material_sync_failed'
    . ' batch_id=' . (int) $batchId
    . ' request_id=' . $requestId
    . ' reason=' . preg_replace('/[^A-Za-z0-9 _.-]/', '', $reason)
);
```

Keep secrets and personal data out of log context. Prefer stable event names over free-form messages for recurring operational failures.