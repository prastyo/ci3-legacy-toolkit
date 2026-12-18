# Build parameterized IN clauses

Generate one placeholder per value and bind the values separately. Handle an empty list before constructing SQL.

```php
$ids = array_values(array_unique(array_map('intval', $ids)));
if (empty($ids)) {
    return array();
}
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$sql = 'SELECT id, order_no FROM dbo.order_header WHERE id IN (' . $placeholders . ')';
$query = $this->db->query($sql, $ids);
return $query->result_array();
```

Only the placeholder punctuation is generated. All actual values remain bound parameters.