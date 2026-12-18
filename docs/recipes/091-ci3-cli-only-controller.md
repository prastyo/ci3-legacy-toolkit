# Restrict scheduled controllers to CLI

Prevent a maintenance controller from being triggered through a public HTTP request.

```php
if (!$this->input->is_cli_request()) {
    show_404();
}
```

Use a dedicated deployment or service account to run cron jobs. Keep job output in logs and return a non-zero exit code when a scheduled task fails.