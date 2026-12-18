# Make webhook processing idempotent

Persist the provider's event ID under a unique constraint before applying business changes. Duplicate deliveries should return success without repeating the operation.

```php
$eventId = trim($payload['event_id']);
if ($this->webhook_model->already_processed($eventId)) {
    return $this->json_response(TRUE, 'Already processed', array());
}

$this->db->trans_begin();
$this->webhook_model->record_event($eventId);
$this->apply_webhook_event($payload);
if ($this->db->trans_status() === FALSE) {
    $this->db->trans_rollback();
    return FALSE;
}
$this->db->trans_commit();
```

Enforce uniqueness in the database to handle concurrent deliveries safely.