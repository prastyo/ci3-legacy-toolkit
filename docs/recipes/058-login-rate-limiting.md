# Throttle repeated login attempts

Track failed attempts by account and a secondary network signal, then apply a bounded cooldown. Do not reveal whether the username exists.

```php
$attempts = $this->login_attempt_model->count_recent(
    strtolower(trim($username)),
    date('Y-m-d H:i:s', strtotime('-15 minutes'))
);

if ($attempts >= 5) {
    show_error('Login sementara dibatasi. Coba kembali nanti.', 429);
}
```

Use server-side storage with expiration and monitor abuse. Avoid permanent lockouts that let attackers deny service to legitimate users.