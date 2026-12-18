# Define NULL ordering explicitly

SQL Server does not support the NULLS FIRST or NULLS LAST syntax. Use a CASE expression to make the intended ordering clear.

```sql
SELECT id, required_date
FROM dbo.material_order
ORDER BY
    CASE WHEN required_date IS NULL THEN 1 ELSE 0 END,
    required_date ASC,
    id ASC;
```

Include a stable unique tie-breaker such as the primary key so paginated results do not shift unpredictably between requests.