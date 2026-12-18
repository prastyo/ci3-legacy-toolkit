# Abort stale AJAX search requests

When a new search starts, abort the previous request so an older response cannot overwrite newer results.

```javascript
var activeRequest = null;

function loadGrid(keyword) {
    if (activeRequest && activeRequest.readyState !== 4) {
        activeRequest.abort();
    }

    activeRequest = $.ajax({
        url: baseUrl + 'orders/grid_ajax',
        type: 'POST',
        data: { search: keyword },
        dataType: 'json'
    }).done(function (response) {
        renderGrid(response);
    });
}
```

Handle abort errors separately from real server failures and keep server-side authorization on every request.