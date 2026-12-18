# Reset modal forms on close

Clear stale values and validation messages when a Bootstrap 3 modal is hidden.

```javascript
$('#modalEdit').on('hidden.bs.modal', function () {
    var $form = $(this).find('form');
    if ($form.length) {
        $form[0].reset();
        $form.find('.has-error').removeClass('has-error');
        $form.find('.help-block').remove();
    }
});
```

If the modal is reused for editing, populate it only after the selected record has been loaded successfully.