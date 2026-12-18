# Return inserted values with OUTPUT INSERTED

SQL Server's OUTPUT clause can return generated values directly from the insert statement.

```php
$sql = 'INSERT INTO dbo.material_order (material_code, qty)
        OUTPUT INSERTED.id, INSERTED.created_at
        VALUES (?, ?)';
$query = $this->db->query($sql, array($materialCode, $qty));
$created = $query->row_array();
```

Use query bindings for all values. If triggers or the driver change the expected result behavior, verify it with an integration test against the target SQL Server version.