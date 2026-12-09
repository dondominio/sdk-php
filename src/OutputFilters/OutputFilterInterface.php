<?php

declare(strict_types=1);

/**
 * Interface for output filters.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */
namespace Dondominio\API\OutputFilters;

interface OutputFilterInterface
{
    /**
     * Output the provided information in the corresponding format.
     * @param array<mixed>|null $result Array containing the information returned by the API
     * @return mixed Equivalent version in the corresponding format of the provided information
     */
    public function render($result);
}
