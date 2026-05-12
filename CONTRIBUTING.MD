# Contributing to Callismart HTTP

Thank you for your interest in contributing to Callismart HTTP! This document provides guidelines and instructions for contributing.

## Code of Conduct

Be respectful, professional, and collaborative. We are committed to providing a welcoming and inclusive environment for all contributors.

## Getting Started

1. **Fork the repository** on GitHub
2. **Clone your fork** locally
3. **Create a feature branch** from `main`
4. **Make your changes** with clear commit messages
5. **Push to your fork** and submit a pull request

## Code Standards

### PHP Coding Standards

This project follows **WordPress PHP Coding Standards**:

- **Braces**: K&R style (opening brace on same line)
  ```php
  if ( $condition ) {
      // code
  } else {
      // code
  }
  ```

- **Spaces Inside Parentheses**: Always use spaces
  ```php
  if ( $foo === $bar ) {
      // code
  }
  
  function my_function( $param1, $param2 ) {
      // code
  }
  ```

- **Indentation**: Use tabs (not spaces)

- **Line Length**: Keep lines under 100 characters when practical

- **Naming Conventions**:
  - Functions: `snake_case`
  - Classes: `PascalCase`
  - Constants: `CONSTANT_CASE`
  - Properties: `snake_case`

### Examples

**Good:**
```php
class HttpClient {
    protected HttpAdapterInterface $adapter;
    
    public function send( HttpRequest $request ): HttpResponse {
        return $this->adapter->send( $request );
    }
}
```

**Bad:**
```php
class httpClient {
    protected $adapter;
    
    public function send($request){
        return $this->adapter->send($request);
    }
}
```

## Commit Messages

Use clear, descriptive commit messages:

- Start with a verb (Add, Fix, Update, Remove, Refactor)
- Use present tense ("Add feature" not "Added feature")
- Be specific about what changed
- Reference issue numbers when applicable

**Examples:**
- `Add AWS Signature V4 signing support`
- `Fix socket adapter redirect handling`
- `Update README with examples`
- `Refactor header parsing logic (fixes #42)`

## Documentation

### PHPDoc Comments

All public methods and classes must have PHPDoc blocks:

```php
/**
 * Send an HTTP request using the resolved adapter.
 *
 * Default headers are merged in before dispatch, with per-request
 * headers taking precedence over defaults.
 *
 * @param HttpRequest $request
 * @return HttpResponse
 *
 * @throws HttpRequestException
 * @throws HttpTimeoutException
 */
public function send( HttpRequest $request ): HttpResponse {
    // ...
}
```

### Types

Always use full type hints (scalar types, class names, union types):

```php
public function get_header( string $name, ?string $default = null ): ?string {
    return $this->headers[ strtolower( $name ) ] ?? $default;
}
```

## Testing

When contributing:

1. Write tests for new features
2. Ensure existing tests still pass
3. Aim for high code coverage
4. Test edge cases and error conditions

## Pull Request Process

1. **Update documentation** if your changes affect user-facing behavior
2. **Update CHANGELOG.md** under an "Unreleased" section
3. **Provide a clear description** of what you changed and why
4. **Reference any related issues** (e.g., "Fixes #123")
5. **Request review** from maintainers

## Reporting Issues

### Bugs

When reporting a bug, include:

- PHP version (`php -v`)
- Operating system
- Steps to reproduce
- Expected behavior
- Actual behavior
- Error messages or logs
- Which adapter is being used (cURL, fopen, socket)

**Example:**
```
**Environment:**
- PHP 8.3.0
- Ubuntu 22.04
- Using SocketAdapter

**Steps to reproduce:**
1. Create a request to https://example.com
2. Set timeout to 5 seconds
3. Send request

**Expected:** Request completes within 5 seconds or throws HttpTimeoutException
**Actual:** Request hangs for 30+ seconds
```

### Feature Requests

When suggesting a feature:

- Clearly describe the use case
- Explain why it's needed
- Provide examples if possible
- Consider performance implications

## Development Setup

### Clone and Install

```bash
git clone https://github.com/callismart/http.git
cd http
composer install
```

### Run Tests

```bash
composer test
# or
./vendor/bin/phpunit
```

### Code Quality

```bash
# Fix coding standards
composer run phpcs:fix

# Check coding standards
composer run phpcs:check
```

## Areas for Contribution

- **Bug fixes** — Review open issues for known bugs
- **Documentation** — Improve README, examples, or PHPDoc comments
- **Tests** — Add tests for existing features or new edge cases
- **Performance** — Optimize adapter implementations
- **Error handling** — Improve error messages and exception handling

## Questions?

- Open a discussion in the repository
- Check existing issues and pull requests
- Review the README and documentation

Thank you for contributing!