# Stream CSV imports row by row

Use fgetcsv to avoid loading the entire file into memory.

```php
$handle = fopen($filePath, 'r');
if ($handle === FALSE) {
    return FALSE;
}
$header = fgetcsv($handle);
while (($row = fgetcsv($handle, 0, ',')) !== FALSE) {
    $record = array_combine($header, $row);
    $this->process_import_row($record);
}
fclose($handle);
```

Validate header count and duplicate header names before array_combine. For large files, write normalized rows in bounded database batches.