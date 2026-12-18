# Hash passwords with password_hash

Never store plaintext passwords or reversible encryption. Use password_hash with the default algorithm supported by the deployed PHP runtime.

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$this->db->insert('dbo.users', array(
    'username' => $username,
    'password_hash' => $passwordHash
));
```

Store the full hash string in a sufficiently wide column. Verify with password_verify during login. Confirm the exact PHP 5.6 patch level and algorithm support in production.