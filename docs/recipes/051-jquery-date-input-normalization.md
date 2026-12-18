# Normalize date input values

Send dates in a stable ISO format rather than localized display text.

```javascript
function toIsoDate(year, month, day) {
    var mm = ('0' + month).slice(-2);
    var dd = ('0' + day).slice(-2);
    return year + '-' + mm + '-' + dd;
}
```

Keep the display format separate from the submitted value. Validate calendar dates on the server and use parameterized SQL predicates.