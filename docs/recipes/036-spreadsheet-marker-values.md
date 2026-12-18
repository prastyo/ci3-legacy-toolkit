# Preserve spreadsheet marker values

Do not cast arbitrary spreadsheet cells to numbers. Markers such as TBA, N/A, and dash may have business meaning.

```php
function parse_optional_quantity($value)
{
    $value = trim((string) $value);
    if ($value === '' || strtoupper($value) === 'TBA' || $value === '-') {
        return NULL;
    }
    if (!is_numeric($value)) {
        return FALSE;
    }
    return (float) $value;
}
```

Use NULL for intentionally missing values and FALSE for invalid input so the import process can distinguish them.