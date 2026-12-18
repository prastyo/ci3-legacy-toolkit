# Add a lightweight database health check

Use a minimal query to verify the database connection without loading application tables.

```php
public function database_health()
{
    $query = $this->db->query('SELECT 1 AS is_alive');
    return $query !== FALSE && (int) $query->row()->is_alive === 1;
}
```

Protect health endpoints from public access or expose only a minimal status. Do not return connection strings, database names, or exception details to unauthenticated callers.