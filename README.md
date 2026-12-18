# CI3 Legacy Toolkit

A collection of small, reusable utilities for legacy PHP applications built with CodeIgniter 3.

The project prioritizes backward compatibility, predictable behavior, minimal dependencies, and practical integration with existing applications.

## Compatibility

- PHP 5.6+
- CodeIgniter 3.x
- Microsoft SQL Server 2014+
- Composer versions that support the target PHP runtime

> The toolkit source is kept compatible with PHP 5.6. The Composer version used to install dependencies must also support the PHP version on the target machine.

## Installation

Install the package in an existing application with Composer:

```bash
composer require prastyo/ci3-legacy-toolkit
```

If the package is not yet published to Packagist, add this repository to the application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/prastyo/ci3-legacy-toolkit"
        }
    ],
    "require": {
        "prastyo/ci3-legacy-toolkit": "dev-main"
    }
}
```

Then run `composer install` or `composer update`.

## First utility: SQL Server pagination

SQL Server requires an `ORDER BY` clause when using `OFFSET ... FETCH NEXT ...`. The helper builds the pagination suffix and normalizes invalid page values.

```php
use Ci3LegacyToolkit\Database\SqlServerPagination;

$pagination = SqlServerPagination::build($page, $perPage);

// The query must include a deterministic ORDER BY clause.
$sql = "SELECT id, name FROM dbo.users ORDER BY id DESC "
     . $pagination['sql'];

$query = $this->db->query($sql);
$rows = $query->result();
```

The returned array contains:

- `page`: normalized page number.
- `per_page`: normalized page size, capped by the configured maximum.
- `offset`: zero-based SQL Server offset.
- `limit`: normalized page size.
- `sql`: the `OFFSET ... ROWS FETCH NEXT ... ROWS ONLY` suffix.

All pagination values are converted to integers before being included in the SQL suffix. Never concatenate user-provided sort column names or directions into SQL without a separate whitelist.

## Development

Install development dependencies and run the tests:

```bash
composer install
composer test
```

## Project structure

```text
src/
  Database/
    SqlServerPagination.php
tests/
  bootstrap.php
  SqlServerPaginationTest.php
```

## Scope

Utilities are added incrementally. Each component should solve a focused problem, include tests where practical, and document compatibility requirements.
