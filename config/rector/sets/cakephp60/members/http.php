<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Http\CorsBuilder' => ['_response', '_origin', '_isSsl', '_headers'],
        'Cake\Http\Client' => ['_cookies', '_mockAdapter', '_adapter', '_defaultConfig'],
        'Cake\Http\FlashMessage' => ['_defaultConfig'],
        'Cake\Http\Middleware\CspMiddleware' => ['_defaultConfig'],
        'Cake\Http\Response\AbstractStreamResponse' => ['_defaultConfig'],
        'Cake\Http\Response\JsonStreamResponse' => ['_defaultConfig'],
        'Cake\Http\Client\Adapter\Stream' => [
            '_context', '_contextOptions', '_sslContextOptions', '_stream', '_connectionErrors',
        ],
        'Cake\Http\Client\FormData' => ['_boundary', '_hasFile', '_hasComplexPart', '_parts'],
        'Cake\Http\Client\Auth\Digest' => ['_client'],
        'Cake\Http\Client\Response' => ['_xml', '_json'],
        'Cake\Http\Middleware\CsrfProtectionMiddleware' => ['_config'],
        'Cake\Http\Middleware\SessionCsrfProtectionMiddleware' => ['_config'],
        'Cake\Http\Response' => [
            '_statusCodes', '_status', '_file', '_fileRange', '_charset', '_cacheDirectives',
            '_cookies', '_reasonPhrase', '_streamMode', '_streamTarget',
        ],
        'Cake\Http\ServerRequest' => ['_environment', '_detectors', '_detectorCache'],
        'Cake\Http\Session' => ['_engine', '_started', '_lifetime', '_isCLI'],
        'Cake\Http\Session\DatabaseSession' => ['_table', '_timeout'],
        'Cake\Http\Session\CacheSession' => ['_options'],
    ],
    'methods' => [
        'Cake\Http\CorsBuilder' => ['_normalizeDomains'],
        'Cake\Http\Session' => ['_defaultConfig', '_overwrite', '_hasSession', '_timedOut'],
        'Cake\Http\Client' => [
            '_doRequest', '_mergeOptions', '_createRequest', '_typeHeaders',
            '_addAuthentication', '_addProxy', '_createAuth',
        ],

        'Cake\Http\ServerRequest' => [
            '_setConfig', '_acceptHeaderDetector', '_headerDetector',
            '_paramDetector', '_environmentDetector',
        ],

        'Cake\Http\Response' => [
            '_createStream', '_setContentType', '_setHeader', '_clearHeader',
            '_setStatus', '_setCacheControl', '_getUTCDate', '_fileRange',
        ],

        'Cake\Http\Cookie\Cookie' => ['_setValue', '_flatten', '_expand'],

        // Can't rename _getHeaders as it conflicts with the MessageTrait::getHeaders() method
        // Can't rename _getBody as it conflicts with the MessageTrait::getBody() method
        // Can't rename _getCookies as it conflicts with the Response::getCookies() method
        // Can't rename _getJson as it conflicts with the Response::getJson() method
        // Can't rename _getXml as it conflicts with the Response::getXml() method
        'Cake\Http\Client\Response' => [
            '_decodeGzipBody', '_parseHeaders',
        ],

        'Cake\Http\Client\FormDataPart' => ['_headerParameterToString'],
        'Cake\Http\Client\Auth\Basic' => ['_generateHeader'],
        'Cake\Http\Client\Auth\Digest' => ['_generateHeader', '_getServerInfo'],
        'Cake\Http\Client\Auth\Oauth' => [
            '_plaintext', '_hmacSha1', '_rsaSha1', '_normalizedUrl',
            '_normalizedParams', '_normalizeData', '_buildAuth',
            '_encode',
        ],

        'Cake\Http\Client\Adapter\Stream' => [
            '_buildContext', '_buildHeaders', '_buildContent', '_buildOptions',
            '_buildSslContext', '_buildResponse', '_open',
        ],

        'Cake\Http\Middleware\CsrfProtectionMiddleware' => [
            '_unsetTokenField', '_verifyToken', '_addTokenCookie',
            '_validateToken', '_createCookie',
        ],
    ],
    'renames' => [
        'Cake\Http\Client' => [
            '_sendRequest' => 'processRequest',
        ],
        'Cake\Http\ServerRequest' => [
            '_is' => 'isType',
        ],
        'Cake\Http\Client\Adapter\Stream' => [
            '_send' => 'processRequest',
        ],
    ],
];
