# Select only required columns

Avoid SELECT * in application queries. Explicit columns reduce transferred data and protect code from accidental schema expansion.

```sql
SELECT id, material_code, qty, updated_at
FROM dbo.material_order
WHERE status = @status;
```

Keep DTOs and views aligned with the selected fields. This also makes query review and index coverage easier.