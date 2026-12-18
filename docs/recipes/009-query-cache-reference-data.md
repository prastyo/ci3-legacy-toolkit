# Cache stable reference queries

CodeIgniter query caching can reduce repeated reads for relatively stable lookup tables. Keep cache invalidation explicit when the underlying data changes.

```php
$this->db->cache_on();
$query = $this->db->query(
    'SELECT department_code, department_name
     FROM dbo.master_department
     WHERE is_active = 1
     ORDER BY department_name'
);
$this->db->cache_off();

return $query->result_array();
```

Do not cache user-specific, permission-sensitive, or frequently changing operational data without a deliberate invalidation strategy.