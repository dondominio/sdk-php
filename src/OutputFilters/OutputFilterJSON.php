<?php

declare(strict_types=1);

/**
 * JSON output filter for DonDominio API responses.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */
namespace Dondominio\API\OutputFilters;

class OutputFilterJSON extends OutputFilter
    implements
        OutputFilterInterface
{
    /** @var array<string, mixed> */
    protected $options = [
        'pretty' => false
    ];

    /**
     * Render a provided resultset in JSON.
     * @param array<mixed>|null $result Array containing the response returned by the API
     * @return string|false JSON string, or false if $result is not an array
     */
    public function render($result): string|false
    {
        if (!is_array($result)) {
            return false;
        }

        $json_options = 0;

        if ($this->options['pretty']) {
            $json_options = JSON_PRETTY_PRINT;
        }

        return json_encode($result, $json_options);
    }
}
