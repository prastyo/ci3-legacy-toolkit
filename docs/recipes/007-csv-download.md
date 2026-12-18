# Stream a CSV download

Set download headers before writing output and use a file handle so fields are escaped by fputcsv.

```php
$filename = 'orders_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, array('ORDER', 'BUYER', 'QTY'));

foreach ($rows as $row) {
    fputcsv($output, array(
        $row['order_no'],
        $row['buyer_name'],
        $row['qty']
    ));
}

fclose($output);
exit;
```

For spreadsheet-facing exports, consider neutralizing values beginning with =, +, -, or @ to reduce CSV formula injection risk.