# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-05-12

### Added
- Initial stable release of Callismart HTTP Client
- Multi-adapter architecture: CurlAdapter, FopenAdapter, SocketAdapter
- Automatic adapter fallback chain (cURL → fopen → socket)
- Immutable request and response value objects
- Fluent request building API with withers
- Full HTTP method support: GET, POST, PUT, PATCH, DELETE
- JSON encoding/decoding support with automatic header management
- File streaming to disk with `with_sink()` and `download()` methods
- AWS Signature Version 4 support via `AwsSignatureV4` class
- Cookie management and automatic cookie header building
- Redirect tracking and history
- Performance metrics (latency) for every request
- Comprehensive error handling with exception hierarchy
- Default headers support on HttpClient
- Convenience methods: `post_json()`, `download()`, etc.
- Full support for SSL verification control
- Support for request timeouts and max redirects configuration
- Response helpers for status, headers, body, and cookies
- Save buffered responses to disk via `save_to()`

### Features
- Zero hard dependencies (PHP 8.1+ only)
- Framework-agnostic design
- Compatible with shared hosting environments
- Memory-efficient streaming for large downloads
- Immutable objects for thread-safety and predictability
- WordPress PHP Coding Standards compliance
- Comprehensive API documentation via PHPDoc

## Future Versions

### [0.3.0] - Planned
- Request logging and debugging middleware
- Response caching layer
- Retry logic with exponential backoff
- Request/response interceptors
- Batch request processing
- Connection pooling optimization
- Proxy support for Socket adapter