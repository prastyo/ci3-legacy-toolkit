# Keep environment-specific settings out of source code

Store connection details and environment-specific endpoints in deployment configuration, not committed application files.

```php
// application/config/database.php
$db['default']['hostname'] = getenv('DB_HOST');
$db['default']['username'] = getenv('DB_USER');
$db['default']['password'] = getenv('DB_PASSWORD');
$db['default']['database'] = getenv('DB_NAME');
```

Do not commit secrets or print them in diagnostics. Confirm the web server process receives the required environment variables.