<?php
/**
 * HTTP Timeout Exception.
 *
 * Thrown when a request exceeds the configured timeout duration.
 * Extends HttpRequestException so callers can catch either specifically
 * or together.
 *
 * @package Callismart\Http\Exceptions
 * @since 0.2.0
 */

declare( strict_types = 1 );

namespace Callismart\Http\Exceptions;

class HttpTimeoutException extends HttpRequestException {}