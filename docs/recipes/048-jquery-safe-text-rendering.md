# Render AJAX text safely

Use jQuery text() for untrusted text values instead of concatenating them into HTML strings.

```javascript
var $cell = $('<td></td>');
$cell.text(row.buyer_name || '');
$('#gridBody').append($cell);
```

If markup is required, construct trusted elements and assign untrusted values through text() or val(). Do not pass server-provided strings to html() without sanitization.