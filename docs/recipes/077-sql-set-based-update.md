# Prefer set-based updates

Use one set-based UPDATE when the same change applies to many rows instead of looping over individual updates.

```php
$sql = 'UPDATE dbo.order_detail
        SET status = ?
        WHERE order_id = ?
          AND status = ?';
$this->db->query($sql, array('CLOSED', $orderId, 'OPEN'));
```

Check affected rows and ensure the WHERE clause precisely describes the intended set. Use a transaction when the update is part of a larger business operation.