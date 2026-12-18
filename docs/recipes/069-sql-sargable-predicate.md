# Keep SQL Server predicates SARGable

Avoid wrapping indexed columns in functions inside WHERE clauses when a range predicate can express the same logic.

```sql
-- Prefer this:
WHERE created_at >= @start
  AND created_at < @end_exclusive

-- Avoid this pattern for large tables:
WHERE CONVERT(date, created_at) = @target_date
```

Check the actual execution plan and existing indexes before changing production queries. SARGability improves the chance of an index seek but does not guarantee one.