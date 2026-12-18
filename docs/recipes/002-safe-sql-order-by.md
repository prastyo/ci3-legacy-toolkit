# Safe SQL Server ORDER BY from a whitelist

Never concatenate a request parameter directly into an ORDER BY clause. SQL parameters protect values, not identifiers or keywords.

```php
$allowedColumns = array(
    'created_at' => 'created_at',
    'buyer' => 'buyer_name',
    'qty' => 'order_qty'
);

$requestedSort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$column = isset($allowedColumns[$requestedSort])
    ? $allowedColumns[$requestedSort]
    : 'created_at';

$direction = isset($_GET['dir']) && strtoupper($_GET['dir']) === 'ASC'
    ? 'ASC'
    : 'DESC';

$sql = 'SELECT id, buyer_name, order_qty, created_at
        FROM dbo.orders
        ORDER BY ' . $column . ' ' . $direction;
```

The column and direction are selected from fixed application-owned values. Continue binding all user-supplied filter values through CodeIgniter's query bindings.

Compatible with PHP 5.6, CodeIgniter 3, and SQL Server 2014.
