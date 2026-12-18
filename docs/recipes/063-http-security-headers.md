# Add baseline HTTP security headers

Set security headers centrally so every controller response receives the same baseline policy.

```php
$this->output
    ->set_header('X-Content-Type-Options: nosniff')
    ->set_header('X-Frame-Options: SAMEORIGIN')
    ->set_header('Referrer-Policy: strict-origin-when-cross-origin');
```

Deploy Content-Security-Policy after inventorying scripts and styles used by the application. Test integrations before enforcing a restrictive policy.