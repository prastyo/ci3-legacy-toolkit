# Normalize whitespace in imported text

Trim leading and trailing whitespace and collapse repeated spaces, tabs, and line breaks before matching master data.

```php
function normalize_import_text($value)
{
    $value = trim((string) $value);
    $value = preg_replace('/\s+/u', ' ', $value);
    return $value;
}
```

Keep the original source value in an import log when normalization affects matching or auditability. Do not remove meaningful punctuation from style or color descriptions.