# Send CodeIgniter CSRF token with jQuery AJAX

When CSRF protection is enabled, include the current token in AJAX requests. Render the token name and value from the server into the page.

```javascript
$.ajaxSetup({
    data: {
        '<?php echo $this->security->get_csrf_token_name(); ?>':
            '<?php echo $this->security->get_csrf_hash(); ?>'
    }
});
```

For long-lived pages, refresh the token after successful requests if the application rotates CSRF hashes. Do not disable CSRF protection to make AJAX work.