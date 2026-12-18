# Record audit events

Store the actor, action, target, and timestamp in a dedicated audit table. Keep the audit write in the same transaction as the business change when atomicity is required.

```php
$audit = array(
    'user_id' => (int) $this->session->userdata('id_user'),
    'action' => 'UPDATE',
    'entity_name' => 'material_order',
    'entity_id' => (string) $orderId,
    'description' => 'Updated material order quantity',
    'created_at' => date('Y-m-d H:i:s')
);
$this->db->insert('dbo.audit_log', $audit);
```

Avoid storing passwords, tokens, or unnecessary personal data in audit descriptions. Prefer structured before/after values for fields that need traceability.