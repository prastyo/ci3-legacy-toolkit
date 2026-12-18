# Use keyset pagination for deep sequential browsing

For feeds sorted by an increasing key, keyset pagination avoids large OFFSET scans.

```sql
SELECT TOP (50) id, created_at, description
FROM dbo.audit_log
WHERE id < @last_seen_id
ORDER BY id DESC;
```

Return the last key from the current page as the next cursor. This pattern is ideal for sequential browsing, but it does not directly support jumping to an arbitrary page number.