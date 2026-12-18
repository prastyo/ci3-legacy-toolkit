# Count rows in the database

Do not fetch a large result set into PHP just to count it. Ask SQL Server to calculate the count.

```php
$sql = 'SELECT COUNT_BIG(1) AS total
        FROM dbo.schedule_produksi
        WHERE start_sewing >= ?
          AND start_sewing < ?';
$row = $this->db->query($sql, array($start, $endExclusive))->row_array();
$total = (int) $row['total'];
```

Use COUNT_BIG when counts may exceed the range of a 32-bit integer. Match the aggregate to the expected result size and PHP runtime.