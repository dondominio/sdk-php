<?php

declare(strict_types=1);

/**
 * Interface for DonDominio API clients.
 * @package DonDominioPHP
 * @subpackage Client
 */
namespace Dondominio\API\Client;

interface Client_Interface
{	
    /**
     * Call an API endpoint.
     * @param string $url URL to be requested
     * @param array<string, mixed> $args Arguments to be passed along the request
     * @return string JSON response (a JSON error response if the request failed and exceptions are disabled)
     */
    public function execute($url, array $args = []);
}
