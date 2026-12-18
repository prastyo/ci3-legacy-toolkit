# Use data attributes for row identifiers

Keep record IDs attached to the row action element rather than relying on visible cell positions.

```html
<button type="button" class="btn btn-xs btn-primary btn-edit"
        data-id="<?php echo (int) $row->id; ?>">Edit</button>
```

```javascript
$('#gridContainer').on('click', '.btn-edit', function () {
    var id = parseInt($(this).attr('data-id'), 10);
    if (!id || id < 1) {
        return;
    }
    openEditModal(id);
});
```

Always verify the record and the user's permission again on the server.