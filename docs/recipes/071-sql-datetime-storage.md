# Store operational timestamps consistently

Use a consistent server-side timestamp convention for audit fields and comparisons.

```php
$now = date('Y-m-d H:i:s');
$data['created_at'] = $now;
$data['updated_at'] = $now;
```

Document the application timezone and database timezone. For multi-timezone systems, store UTC and convert only at presentation boundaries. Do not mix local and UTC timestamps in the same column.