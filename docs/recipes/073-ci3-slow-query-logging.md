# Log slow queries during development

Measure query duration around known expensive operations and log slow calls with a safe query label.

```php
$startedAt = microtime(TRUE);
$query = $this->db->query($sql, $params);
$elapsed = microtime(TRUE) - $startedAt;

if ($elapsed >= 1.0) {
    log_message('debug', 'Slow query label=order_grid duration=' . round($elapsed, 3));
}
```

Avoid logging bound values that may contain sensitive data. Use database monitoring and execution plans for deeper diagnosis.