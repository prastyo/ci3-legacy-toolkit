# Avoid NOLOCK for operational inventory data

NOLOCK can return dirty, duplicated, or missing rows. That is unsafe for stock, production balance, and approval decisions.

```sql
SELECT material_code, SUM(qty) AS total_qty
FROM dbo.stock_transaction
WHERE transaction_date < ?
GROUP BY material_code;
```

Prefer correct isolation and suitable indexes. If blocking is a concern, evaluate READ COMMITTED SNAPSHOT at the database level with the DBA rather than adding NOLOCK hints to application queries.