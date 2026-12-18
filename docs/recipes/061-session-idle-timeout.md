# Enforce an idle session timeout

Track the last activity timestamp and end the session after a configured period of inactivity.

```php
$lastActivity = (int) $this->session->userdata('last_activity');
$idleLimit = 30 * 60;

if ($lastActivity && (time() - $lastActivity) > $idleLimit) {
    $this->session->sess_destroy();
    redirect('auth/login');
}

$this->session->set_userdata('last_activity', time());
```

Apply the check centrally in a base controller and keep absolute session lifetime and cookie expiry configured separately.