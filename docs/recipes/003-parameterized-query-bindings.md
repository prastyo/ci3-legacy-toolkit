# Parameterized SQL bindings

Use query bindings for values instead of interpolating request data into SQL.

```php
$sql = 'SELECT id, buyer_name
        FROM dbo.orders
        WHERE buyer_code = ?
          AND created_at >= ?';

$query = $this->db->query($sql, array($buyerCode, $startDate));
$rows = $query->result_array();
```

Bindings keep values separate from SQL text and let the database driver handle quoting. They do not parameterize table names, column names, or sort directions; whitelist those separately.

Target: PHP 5.6, CodeIgniter 3, SQL Server 2014.