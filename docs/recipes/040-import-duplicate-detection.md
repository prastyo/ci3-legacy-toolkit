# Detect duplicate import rows by business key

Build a deterministic key from the fields that uniquely identify a row in the source data.

```php
$key = implode('|', array(
    strtoupper(trim($row['order_no'])),
    strtoupper(trim($row['style'])),
    strtoupper(trim($row['color'])),
    strtoupper(trim($row['destination']))
));

if (isset($seen[$key])) {
    $errors[] = 'Duplicate source row: ' . $rowNumber;
    continue;
}
$seen[$key] = TRUE;
```

Define the key with business owners. Do not use a display field as a unique key unless the business rules guarantee uniqueness.