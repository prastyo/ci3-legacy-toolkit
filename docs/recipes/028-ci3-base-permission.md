# Centralize authorization in a base controller

Keep permission checks in a shared controller method so each module applies the same rule.

```php
protected function require_permission($permission)
{
    $userId = (int) $this->session->userdata('id_user');
    if (!$userId || !$this->permission_model->has_permission($userId, $permission)) {
        show_error('Anda tidak memiliki akses.', 403);
    }
}
```

Call the method before loading or mutating protected resources. Hiding a menu item is not an authorization check.