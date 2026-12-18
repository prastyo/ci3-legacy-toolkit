# PHP 5.6 compatibility checklist

Before merging a production utility, verify that its source parses and runs on the oldest supported PHP runtime.

- Avoid scalar and return type declarations.
- Avoid null coalescing, spaceship, and newer syntax.
- Avoid anonymous classes and newer library APIs.
- Check dependencies against the deployed PHP version.
- Run unit tests using the target PHP binary.

Example syntax check:

```bash
find src -name '*.php' -print0 | xargs -0 -n1 php -l
```

A successful lint run does not replace runtime tests on the target PHP version.