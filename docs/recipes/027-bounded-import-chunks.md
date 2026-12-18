# Process imports in bounded chunks

Avoid building one enormous array for an entire workbook or CSV. Process a fixed number of rows at a time.

```php
$chunkSize = 500;
$batch = array();

foreach ($reader as $row) {
    $batch[] = $this->normalize_import_row($row);
    if (count($batch) >= $chunkSize) {
        $this->save_import_batch($batch);
        $batch = array();
    }
}
if (!empty($batch)) {
    $this->save_import_batch($batch);
}
```

Track row numbers and validation errors per chunk so a failed batch can be diagnosed without retaining the entire source file in memory.