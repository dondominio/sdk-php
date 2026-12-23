<?php

/**
 * POST cURL client for the DonDominio API (using SIMPLE-POST).
 * @package DonDominioPHP
 * @subpackage Client
 */

namespace Dondominio\API\Client;

use Dondominio\API\Exceptions\HttpError;
use Dondominio\API\Exceptions\Error;
use Dondominio\API\Support\TypedOptions;

class Client implements Client_Interface
{
    use TypedOptions;

    /**
     * cURL instance used by the client.
     * @var \CurlHandle|null
     */
    protected $ch;

    /** @var array<string, string> */
    protected array $userAgent = [
        'ClientPlatform' => 'PHP',
        'ClientVersion' => '',
        'PHPVersion' => PHP_VERSION,
        'OperatingSystem' => '',
        'OperatingSystemVersion' => ''
    ];

    /**
     * Array of options for the client.
     * @var array<string, mixed>
     */
    protected $options = [
        'endpoint' => 'https://simple-api.dondominio.net',
        'port' => 443,
        'timeout' => 15,
        'debug' => false,
        'debugOutput' => null,
        'verifySSL' => false,
        'format' => 'json',
        'pretty' => false,
        'throwExceptions' => false
    ];

    /**
     * Merge options passed and initialize the client.
     * @param array<string, mixed> $options Client options
     */
    public function __construct(array $options = [])
    {
        //Merging default & defined options
        $this->options = array_merge($this->options, $options);

        $this->userAgent['OperatingSystem'] = php_uname('s');
        $this->userAgent['OperatingSystemVersion'] = php_uname('r');

        $composerFile = @file_get_contents(implode(DIRECTORY_SEPARATOR, [dirname(__FILE__, 2), 'version.json']));
        $composer = is_string($composerFile) ? json_decode($composerFile, true) : null;
        $version = is_array($composer) ? ($composer['version'] ?? null) : null;
        $this->userAgent['ClientVersion'] = is_string($version) ? $version : '';

        $userAgent = $options['userAgent'] ?? [];

        if (is_array($userAgent)) {
            foreach ($userAgent as $name => $version) {
                if (is_string($name) && is_scalar($version)) {
                    $this->userAgent[$name] = (string) $version;
                }
            }
        }

        $this->init();
    }

    /**
     * Call an API endpoint.
     * @param string $url URL to be requested
     * @param array<string, mixed> $args Parameters to be submitted along the request
     * @throws HttpError on connection error
     * @throws Error on
     * @return string JSON response (a JSON error response if the request failed and exceptions are disabled)
     */
    public function execute($url, array $args = []): string
    {
        if ($this->ch === null) {
            $this->init();
        }

        $ch = $this->ch;

        if ($ch === null) {
            throw new HttpError('Unable to initialize cURL');
        }

        $extraOptions = [
            'output-format' => $this->options['format'],
            'output-pretty' => $this->options['pretty']
        ];
        $params = array_merge($extraOptions, $args);

        $endpoint = $this->getStringOption('endpoint');

        curl_setopt($ch, CURLOPT_URL, trim($endpoint) . '/' . trim($url));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

        $start = microtime(true);

        $this->log('Calling: ' . $endpoint . '/' . $url);
        $this->log('Parameters: ' . json_encode($params));

        //Saving cURL output to memory for later
        $curl_buffer = $this->options['debug'] ? fopen('php://memory', 'w+') : false;

        if ($curl_buffer !== false) {
            curl_setopt($ch, CURLOPT_STDERR, $curl_buffer);
        }

        $response = curl_exec($ch);

        $curl_errno = curl_errno($ch);
        $curl_error = curl_error($ch);

        $time = microtime(true) - $start;

        if ($curl_buffer !== false) {
            //Reading cURL buffer contents
            rewind($curl_buffer);
            $this->log(stream_get_contents($curl_buffer));
            fclose($curl_buffer);
        }

        $this->log('Completed in ' . number_format( $time * 1000, 2 ) . 'ms');
        $this->log('Response: ' . $response);

        //Checking for errors in cURL
        if ($curl_errno !== 0 || !is_string($response)) {
            $curl_error = $curl_error !== '' ? $curl_error : 'Empty response from cURL';

            if ($this->options['throwExceptions']) {
                throw new HttpError('cURL error (' . $curl_errno . '): ' . $curl_error);
            }

            return json_encode([
                'success' => false,
                'action' => rtrim($url, "/"),
                'errorCode' => $curl_errno,
                'errorCodeMsg' => $curl_error
            ], JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
        }

        return $response;
    }

    /**
     * Add an user agent to the array.
     *
     * @param string $value Name of the User Agent
     * @param string $version Version
     */
    public function addUserAgent(string $value, $version): void
    {
        $this->userAgent[$value] = $version;
    }

    /**
     * Build the user agent string from the array.
     */
    protected function buildUserAgent(): string
    {
        $userAgentString = '';

        foreach ($this->userAgent as $key => $value) {
            $userAgentString .= $key . '/' . $value . ';';
        }

        return $userAgentString;
    }

    /**
     * Initialize the cURL client.
     */
    protected function init(): void
    {
        if (!extension_loaded('curl')) {
            throw new \Exception('Curl Extension not found.');
        }

        $ch = curl_init();

        if ($ch === false) {
            throw new HttpError('Unable to initialize cURL');
        }

        $this->ch = $ch;

        $userAgent = $this->buildUserAgent();

        if ($userAgent !== '') {
            curl_setopt($this->ch, CURLOPT_USERAGENT, $userAgent);
        }

        curl_setopt($this->ch, CURLOPT_POST, true);
        curl_setopt($this->ch, CURLOPT_HEADER, false);
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);

        if (!$this->options['verifySSL']) {
            curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($this->ch, CURLOPT_SSL_VERIFYHOST, 0);
        }

        curl_setopt($this->ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($this->ch, CURLOPT_PORT, $this->getIntOption('port'));
        curl_setopt($this->ch, CURLOPT_TIMEOUT, $this->getIntOption('timeout'));
        curl_setopt($this->ch, CURLOPT_VERBOSE, $this->getBoolOption('debug'));
    }

    /**
     * Log a message to the selected logging system, if logging is enabled.
     * The logging system can be controlled using the "debugOutput" option.
     *
     * Use $output = 'error_log' to output to the default PHP error_log.
     * Use $output = 'php://stdout' to output to the default stdout.
     * Use $output with a filename to write the log to that file.
     *
     * @param string $message Message to be logged
     */
    protected function log($message): void
    {
        if ($this->options['debug']) {
            $output = $this->getStringOption('debugOutput') ?: 'php://stdout';

            if ($output == 'error_log') {
                //Log to default logging system
                error_log($message);
                return;
            }

            //Otherwise, log to file
            file_put_contents($output, '[' . date('m/d/Y H:i:s') . '] ' . $message . PHP_EOL, FILE_APPEND);
        }
    }

    public function close(): void
    {
        $this->ch = null;
    }

    public function __destruct()
    {
        $this->close();
    }
}
