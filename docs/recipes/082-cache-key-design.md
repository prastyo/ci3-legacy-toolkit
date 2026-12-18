# Build cache keys from normalized filters

A cache key must include every input that changes the result, including tenant, user scope, filters, and data version where applicable.

```php
$filters = array(
    'department' => strtoupper(trim($department)),
    'status' => strtoupper(trim($status)),
    'page' => max(1, (int) $page)
);
ksort($filters);
$cacheKey = 'order_grid_' . sha1(json_encode($filters));
```

Do not cache permission-sensitive results under a shared key. Define invalidation when source data changes.