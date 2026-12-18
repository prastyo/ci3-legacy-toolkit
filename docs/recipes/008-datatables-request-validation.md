# Validate DataTables paging parameters

Treat DataTables request values as untrusted input. Normalize start and length and cap the maximum page size.

```php
$start = isset($_POST['start']) ? (int) $_POST['start'] : 0;
$length = isset($_POST['length']) ? (int) $_POST['length'] : 25;
$start = max(0, $start);
$length = $length < 1 ? 25 : min($length, 100);
```

Map order column indexes to a server-side whitelist. Never use a client-supplied column name directly in ORDER BY.