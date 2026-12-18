# Regenerate session identifiers after login

Regenerate the session ID after successful authentication to reduce session fixation risk.

```php
if ($user && $this->verify_password($password, $user->password_hash)) {
    $this->session->sess_regenerate(TRUE);
    $this->session->set_userdata(array(
        'id_user' => (int) $user->id,
        'logged_in' => TRUE
    ));
}
```

Do not regenerate before credentials are verified. Keep session cookies HTTPS-only and configure secure cookie settings in production.