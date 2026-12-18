# Prevent duplicate form submissions

Disable the submit button while the request is in progress and restore it after completion.

```javascript
$('#formOrder').on('submit', function (e) {
    e.preventDefault();

    var $form = $(this);
    var $button = $form.find(':submit');

    if ($button.prop('disabled')) {
        return;
    }

    $button.prop('disabled', true);
    $.ajax({
        url: $form.attr('action'),
        type: 'POST',
        data: $form.serialize()
    }).always(function () {
        $button.prop('disabled', false);
    });
});
```

For critical create operations, also use a server-side idempotency key or unique business constraint.