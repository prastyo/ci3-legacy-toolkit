# Enforce business invariants with database constraints

Application validation improves usability, but database constraints protect integrity when multiple processes write concurrently.

```sql
ALTER TABLE dbo.material_order
ADD CONSTRAINT CK_material_order_qty_nonnegative
CHECK (qty >= 0);
```

Review existing data before adding a constraint. Add unique indexes for true business keys and handle constraint violations with a controlled application response.