<?php
/**
 * HTTP Request Exception.
 *
 * Thrown when a connection-level failure occurs during an HTTP request,
 * such as a DNS resolution failure, refused connection, or socket error.
 *
 * @package Callismart\Http\Exceptions
 * @since 1.0.0
 */

declare( strict_types = 1 );

namespace Callismart\Http\Exceptions;

use RuntimeException;

class HttpRequestException extends RuntimeException {}