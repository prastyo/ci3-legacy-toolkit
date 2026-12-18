# Avoid N+1 database queries

Do not query a related record inside a loop. Fetch the required related rows in one query and index them in PHP.

```php
$orderIds = array_map('intval', array_column($orders, 'id'));
$details = $this->order_model->get_details_by_order_ids($orderIds);

$detailsByOrder = array();
foreach ($details as $detail) {
    $detailsByOrder[$detail['order_id']][] = $detail;
}
```

Keep the IN list bounded or use a temporary/staging table for very large key sets. Ensure the related query selects only needed columns.