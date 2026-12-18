# Use deterministic ordering for pagination

Always include a unique tie-breaker in the ORDER BY clause. Sorting by a non-unique field alone can move rows between pages.

```sql
SELECT id, buyer_name, created_at
FROM dbo.orders
ORDER BY created_at DESC, id DESC
OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
```

The sort columns should match the intended user experience and be supported by suitable indexes where practical.