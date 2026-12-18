# Prevent CSV formula injection

Spreadsheet applications may interpret cells beginning with formula characters as executable formulas. Prefix risky text cells with an apostrophe before exporting.

```php
function csv_safe_text($value)
{
    $value = (string) $value;
    if (preg_match('/^[\s]*[=+\-@]/', $value)) {
        return "'" . $value;
    }
    return $value;
}
```

Apply this to untrusted text columns, not numeric fields that are intentionally exported as numbers. Keep raw values unchanged in the database.