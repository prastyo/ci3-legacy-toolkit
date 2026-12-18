# Date range filters with an exclusive end date

For timestamp columns, use a half-open interval. It includes every time on the final selected day without relying on 23:59:59 precision.

```php
$start = '2026-12-01';
$endExclusive = date('Y-m-d', strtotime('2026-12-31 +1 day'));

$sql = 'SELECT id, created_at
        FROM dbo.orders
        WHERE created_at >= ?
          AND created_at < ?';

$query = $this->db->query($sql, array($start, $endExclusive));
```

Keep the column unwrapped in functions so SQL Server can use an index seek when the plan and index support it. Validate the input dates before building the range.