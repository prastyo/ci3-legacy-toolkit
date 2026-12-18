# SQL Server 2014 compatibility checklist

Review database changes against the actual production engine version.

- Use OFFSET/FETCH only with ORDER BY.
- Do not use STRING_AGG, JSON functions, or newer syntax unavailable in SQL Server 2014.
- Avoid assuming CREATE OR ALTER is supported.
- Validate data types and index key-length limits.
- Review execution plans on representative data volumes.
- Test transaction and locking behavior under concurrent writes.

Run integration tests against SQL Server 2014 rather than relying only on a newer developer database.