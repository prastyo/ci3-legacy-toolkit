# Update rows through a SQL Server JOIN

Use UPDATE with FROM when a change depends on a related table. Bind values and keep join keys indexed.

```php
$sql = 'UPDATE d
        SET d.status = ?
        FROM dbo.order_detail AS d
        INNER JOIN dbo.order_header AS h
            ON h.id = d.order_id
        WHERE h.order_no = ?';
$this->db->query($sql, array('CLOSED', $orderNo));
```

Review the affected row count and ensure the join cannot multiply target rows unexpectedly.