# Validate UTF-8 before storing imported text

CSV and spreadsheet exports can contain mixed encodings. Validate input and convert only when the source encoding is known.

```php
function normalize_utf8_text($value, $sourceEncoding)
{
    $value = (string) $value;
    if ($sourceEncoding === 'UTF-8') {
        return mb_check_encoding($value, 'UTF-8') ? $value : FALSE;
    }
    return mb_convert_encoding($value, 'UTF-8', $sourceEncoding);
}
```

Avoid guessing the source encoding. Record invalid rows for correction instead of silently replacing characters that distinguish material codes or styles.