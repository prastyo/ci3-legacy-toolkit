# Contributing

Contributions are welcome. Keep changes focused and compatible with the legacy environments this project targets.

## Requirements

- Keep production source compatible with PHP 5.6.
- Keep CodeIgniter integration compatible with CodeIgniter 3.
- When a database feature is involved, test against SQL Server 2014-compatible syntax.
- Avoid adding runtime dependencies unless they are necessary and documented.
- Do not introduce PHP 7+ syntax, scalar type declarations, return type declarations, anonymous classes, or newer language features into production source.

## Pull requests

1. Open an issue or describe the problem the change solves.
2. Keep each pull request focused on one feature or fix.
3. Include tests for new behavior and bug fixes when practical.
4. Update the README when installation or public usage changes.
5. Run `composer test` before submitting.
6. Explain any compatibility impact in the pull request description.

## Code style

- Use PSR-4 namespaces for classes under `src/`.
- Use descriptive class and method names.
- Validate and normalize external input at public method boundaries.
- Prefer small methods and explicit behavior over clever abstractions.
- Do not silently change existing public behavior.

## Commit messages

Use short, descriptive messages, for example:

- `feat: add SQL Server pagination helper`
- `fix: normalize invalid page size`
- `test: cover pagination boundaries`
- `docs: clarify CodeIgniter 3 installation`
