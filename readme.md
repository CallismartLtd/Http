# Callismart HTTP Client

A lightweight, multi-adapter HTTP client for PHP 8.1+ designed for maximum reliability across diverse hosting environments. It provides a clean API with native support for AWS Signature V4 and automatic adapter fallbacks.

## Why Callismart HTTP?

Most modern PHP HTTP clients rely heavily on the cURL extension. However, in many shared hosting environments, cURL may be disabled or outdated. 

**Callismart HTTP** solves this by providing:
- **Adapter Fallbacks:** If `ext-curl` isn't available, it automatically fails over to `Fopen` or `Socket` communication.
- **Zero Hard Dependencies:** Keep your project footprint small—ideal for WordPress plugins and CLI tools.
- **AWS SigV4:** Native support for signing requests to AWS services without the full AWS SDK.
- **Immutable Objects:** Predictable request and response handling.

## Installation

Install via Composer:

```bash
composer require callismart/http

```

## Quick Start

### Basic GET Request

```php
use Callismart\Http\HttpClient;

$client = new HttpClient();
$response = $client->get('[https://api.example.com/v1/resource](https://api.example.com/v1/resource)');

if ($response->ok()) {
    $data = $response->json();
    print_r($data);
}

```

### POST Request with JSON

```php
$response = $client->post('[https://api.example.com/v1/users](https://api.example.com/v1/users)', [
    'json' => [
        'name' => 'Callistus',
        'role' => 'Developer'
    ]
]);

```

### Downloading Files (Streaming)

```php
$response = $client->get('[https://example.com/file.zip](https://example.com/file.zip)', [
    'sink' => __DIR__ . '/file.zip'
]);

if ($response->is_download()) {
    echo "File saved to: " . $response->sink_path;
}

```

## AWS Signature V4

```php
$client = new HttpClient();
$response = $client->get('[https://my-bucket.s3.amazonaws.com/config.json](https://my-bucket.s3.amazonaws.com/config.json)', [
    'aws_sigv4' => [
        'key'     => 'YOUR_AWS_KEY',
        'secret'  => 'YOUR_AWS_SECRET',
        'region'  => 'us-east-1',
        'service' => 's3'
    ]
]);

```

## Requirements

* **PHP:** 8.1 or higher.
* **ext-openssl:** Recommended for HTTPS connections.

## License

This project is licensed under the MIT License.

## Author

**Callistus Nwachukwu**

```

```