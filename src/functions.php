<?php

namespace Callismart\Http;if ( ! function_exists( 'Callismart\Http\callismart_http_client' ) ) {
    /**
     * Helper to instantiate the client without 'new'.
     */
    function callismart_http_client( ?HttpAdapterInterface $adapter = null ): HttpClient {
        return new HttpClient( $adapter );
    }
}