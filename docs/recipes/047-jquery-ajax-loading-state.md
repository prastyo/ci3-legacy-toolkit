# Manage AJAX loading state consistently

Use beforeSend and complete to keep loading indicators in sync with request lifecycle.

```javascript
$.ajax({
    url: url,
    type: 'POST',
    data: payload,
    beforeSend: function () {
        $('#gridLoading').removeClass('hidden');
    },
    complete: function () {
        $('#gridLoading').addClass('hidden');
    },
    success: function (response) {
        renderGrid(response);
    }
});
```

If multiple concurrent requests share one indicator, use a request counter rather than hiding the indicator when the first request completes.