# Prefer EXISTS for existence checks

When the application only needs to know whether a matching row exists, use EXISTS rather than fetching every matching row.

```php
$sql = 'SELECT CASE WHEN EXISTS (
            SELECT 1
            FROM dbo.material_order
            WHERE order_no = ?
        ) THEN 1 ELSE 0 END AS is_exists';
$row = $this->db->query($sql, array($orderNo))->row_array();
return (int) $row['is_exists'] === 1;
```

Add an index on the searched key when the access pattern is frequent. Keep the predicate selective.