# Verify passwords with password_verify

Use password_verify rather than hashing the submitted password and comparing strings.

```php
if (!password_verify($submittedPassword, $user->password_hash)) {
    return FALSE;
}

if (password_needs_rehash($user->password_hash, PASSWORD_DEFAULT)) {
    $newHash = password_hash($submittedPassword, PASSWORD_DEFAULT);
    $this->user_model->update_password_hash($user->id, $newHash);
}
```

Keep authentication error messages generic and apply rate limiting to repeated failures.