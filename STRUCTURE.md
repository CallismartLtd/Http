# Source File Structure

```
src/
├── Adapters/
│   ├── CurlAdapter.php          # cURL transport adapter
│   ├── FopenAdapter.php         # fopen/stream transport adapter
│   └── SocketAdapter.php        # Raw socket transport adapter
├── Exceptions/
│   ├── HttpRequestException.php # Base HTTP exception
│   └── HttpTimeoutException.php # Timeout-specific exception
├── AwsSignatureV4.php           # AWS Signature Version 4 signing
├── HttpAdapterInterface.php     # Adapter contract
├── HttpClient.php               # Main HTTP client class
├── HttpRequest.php              # Immutable request value object
├── HttpResponse.php             # Immutable response value object
├── HttpStatusAwareTrait.php     # HTTP status code utilities
└── functions.php                # Helper functions
```

## File Purposes

### Adapters/

Transport layer implementations. Each adapter handles the mechanics of sending HTTP requests via a different method.

- **CurlAdapter.php**: Uses PHP's cURL extension. Preferred adapter with highest performance.
- **FopenAdapter.php**: Uses PHP's stream context and `file_get_contents()`. Fallback for shared hosting.
- **SocketAdapter.php**: Raw `fsockopen()` socket communication. Last resort, always available.

### Exceptions/

Custom exception classes for error handling.

- **HttpRequestException.php**: Base exception for connection-level failures.
- **HttpTimeoutException.php**: Extends HttpRequestException for timeout-specific errors.

### Core Classes

- **HttpAdapterInterface.php**: Contract that all adapters must implement.
- **HttpClient.php**: Main entry point. Auto-detects adapters, sends requests, manages default headers.
- **HttpRequest.php**: Immutable request value object. Built with fluent withers.
- **HttpResponse.php**: Immutable response value object. Provides helpers for status, body, headers, cookies, redirects.
- **HttpStatusAwareTrait.php**: Shared utility trait providing HTTP status code lookups and status helpers.

### Helper Layer

- **functions.php**: Simple factory function `callismart_http_client()` for convenience instantiation.