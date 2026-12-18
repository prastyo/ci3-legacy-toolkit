# Load large imports into a staging table

Separate raw import data from production tables. Store a batch identifier and source row number to support validation and traceability.

```sql
CREATE TABLE dbo.import_staging (
    batch_id UNIQUEIDENTIFIER NOT NULL,
    row_number INT NOT NULL,
    source_key NVARCHAR(200) NULL,
    payload NVARCHAR(MAX) NOT NULL,
    imported_at DATETIME NOT NULL DEFAULT GETDATE()
);
```

Validate staging rows first, then promote valid rows inside a controlled transaction. Keep failed rows available for correction and reporting.