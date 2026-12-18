# Track SQL migrations with a version ledger

Store each applied migration identifier so deployment scripts can safely determine which scripts remain.

```sql
CREATE TABLE dbo.schema_migrations (
    migration_id VARCHAR(100) NOT NULL PRIMARY KEY,
    applied_at DATETIME NOT NULL DEFAULT GETDATE()
);
```

Make migration scripts repeat-safe where practical and back up production data before schema changes. Apply migrations through a controlled deployment account.