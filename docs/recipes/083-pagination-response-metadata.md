# Return consistent pagination metadata

Return page, page size, total rows, and total filtered rows with grid data so the client can render navigation accurately.

```php
$response = array(
    'data' => $rows,
    'meta' => array(
        'page' => (int) $page,
        'per_page' => (int) $perPage,
        'total' => (int) $total,
        'filtered' => (int) $filtered
    )
);
```

Normalize all values before encoding. Ensure the data query and filtered count share the same filter conditions.