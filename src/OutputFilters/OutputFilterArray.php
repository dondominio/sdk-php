<?php

declare(strict_types=1);

/**
 * JSON output filter for DonDominio API responses.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */
namespace Dondominio\API\OutputFilters;

class OutputFilterArray extends OutputFilter
    implements
        OutputFilterInterface
{
    /** @var array<string, mixed> */
    protected $options = [];

    /**
     * Render a provided resultset inside an Array.
     * This filter effectively does nothing : )
     * @param array<mixed>|null $result Array containing the response returned by the API
     * @return array<mixed>|null Array containing the response returned by the API
     */
    public function render($result)
    {
        //Leave it unchanged for now
        return $result;
    }
}
