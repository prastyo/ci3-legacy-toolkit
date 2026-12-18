# Production deployment verification checklist

Use a repeatable checklist for each release.

- Confirm the target branch and reviewed commit.
- Back up the database before schema changes.
- Apply migrations in the documented order.
- Verify PHP extensions and ODBC driver availability.
- Confirm writable cache, session, and upload directories.
- Check database connectivity and application logs.
- Test login, authorization, critical write workflows, and exports.
- Record the deployed commit and rollback procedure.

Do not mark a release complete until critical smoke tests pass in the target environment.