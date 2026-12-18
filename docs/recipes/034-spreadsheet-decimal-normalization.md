# Normalize spreadsheet decimal values

Convert localized decimal text to a numeric value only after determining the source convention. Do not blindly remove punctuation.

```php
function normalize_decimal_dot($value)
{
    $value = trim((string) $value);
    if ($value === '' || !preg_match('/^-?\d+(\.\d+)?$/', $value)) {
        return NULL;
    }
    return (float) $value;
}
```

For Indonesian-formatted values such as 1.234,56, parse thousands and decimal separators explicitly according to the import template.