# Indicate in-flight button actions

Disable the action button while a save or approval request is being processed.

```javascript
function setButtonLoading($button, loading) {
    $button.prop('disabled', loading);
    $button.toggleClass('disabled', loading);
    $button.text(loading ? 'Memproses...' : $button.attr('data-label'));
}
```

Restore the original label in the completion path, including errors. Do not use animation that obscures whether an action has been accepted.