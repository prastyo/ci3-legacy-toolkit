# Debounce text filters before AJAX

Wait briefly after the last keystroke before sending a search request. This reduces duplicate server work while the user is typing.

```javascript
var searchTimer = null;

$('#filterSearch').on('keyup', function () {
    var keyword = $.trim($(this).val());
    clearTimeout(searchTimer);

    searchTimer = setTimeout(function () {
        loadGrid(keyword);
    }, 300);
});
```

Keep the server-side minimum search length and input validation. Debouncing is a performance improvement, not a security control.