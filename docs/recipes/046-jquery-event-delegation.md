# Use event delegation for dynamic rows

Bind events to a stable parent when table rows are inserted through AJAX.

```javascript
$('#gridContainer').on('click', '.btn-edit', function () {
    var id = $(this).attr('data-id');
    openEditModal(id);
});
```

This avoids rebinding handlers after every grid refresh. Keep selectors specific and remove obsolete handlers when a component is destroyed.