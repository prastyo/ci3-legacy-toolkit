# Design composite indexes around access patterns

A composite index should reflect common equality filters, join keys, and range predicates in the workload.

```sql
CREATE NONCLUSTERED INDEX IX_material_order_status_date
ON dbo.material_order (status, created_at)
INCLUDE (material_code, qty);
```

Do not add indexes speculatively. Review query plans, write overhead, storage, selectivity, and existing overlapping indexes before deployment.