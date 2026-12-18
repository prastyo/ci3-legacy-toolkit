# Prevent overlapping cron executions

Acquire an exclusive lock before starting a long-running CLI job.

```php
$lockPath = APPPATH . 'cache/schedule_sync.lock';
$lock = fopen($lockPath, 'c');

if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    exit(0);
}

try {
    $this->run_schedule_sync();
} finally {
    flock($lock, LOCK_UN);
    fclose($lock);
}
```

Ensure the lock directory is writable by the CLI user. For multiple application servers, use a shared database or distributed lock instead of a local file.