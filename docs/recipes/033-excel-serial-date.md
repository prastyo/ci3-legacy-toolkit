# Convert Excel serial dates

Excel commonly stores dates as serial day numbers. Convert only numeric serials and keep text markers such as TBA separate.

```php
function excel_serial_to_date($serial)
{
    if (!is_numeric($serial)) {
        return NULL;
    }

    $days = (int) $serial;
    $timestamp = mktime(0, 0, 0, 12, 30, 1899) + ($days * 86400);
    return date('Y-m-d', $timestamp);
}
```

The example uses Excel's Windows 1900 date system. Confirm the workbook date system and handle fractional serials if time-of-day values are required.