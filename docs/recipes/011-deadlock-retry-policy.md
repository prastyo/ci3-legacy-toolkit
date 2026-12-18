# Handle transient SQL Server deadlocks

Retry only a known transient deadlock failure, and keep the retry count small. Do not blindly retry every database error.

```php
$maxAttempts = 3;
$attempt = 0;
do {
    $attempt++;
    $this->db->trans_begin();
    $this->db->query($sql, $params);
    if ($this->db->trans_status() !== FALSE) {
        $this->db->trans_commit();
        break;
    }
    $this->db->trans_rollback();
    $isDeadlock = $this->is_sql_server_deadlock();
    if (!$isDeadlock || $attempt >= $maxAttempts) {
        return FALSE;
    }
} while ($attempt < $maxAttempts);
return TRUE;
```

The transaction body must be safe to repeat and must not perform non-idempotent external side effects.