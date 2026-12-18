# Implement insert-or-update with a transaction

For SQL Server 2014, a transaction with an update followed by a conditional insert is a straightforward pattern. Protect the key with a unique index.

```sql
BEGIN TRANSACTION;

UPDATE dbo.master_material WITH (UPDLOCK, SERIALIZABLE)
SET material_name = @material_name
WHERE material_code = @material_code;

IF @@ROWCOUNT = 0
BEGIN
    INSERT INTO dbo.master_material (material_code, material_name)
    VALUES (@material_code, @material_name);
END

COMMIT TRANSACTION;
```

Execute through a parameterized command and handle rollback on errors. The unique index remains the final integrity guarantee.