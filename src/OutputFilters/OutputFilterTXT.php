<?php

/**
 * TXT output filter for DonDominio API responses.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */

namespace Dondominio\API\OutputFilters;

class OutputFilterTXT extends \Dondominio\API\OutputFilters\OutputFilter
    implements
        \Dondominio\API\OutputFilters\OutputFilterInterface
{
    protected $options = [
        'indentation' => ' '
    ];

    /**
     * Render a provided resultset as indented plain text.
     * @param array|null $result Array containing the response returned by the API
     * @return string|false Plain text, or false if $result is not an array
     */
    public function render($result)
    {
        if (!is_array($result)) {
            return false;
        }

        return $this->toTXT($result);
    }

    /**
     * This is a custom method created for this example.
     */
    protected function toTXT($item, $indentation = 0) {
        $txt = '';

        if (is_array($item)) {
            foreach ($item as $key => $value) {
                if (is_array($value)) {
                    $txt .= str_repeat($this->getOption('indentation'), $indentation) . "[$key]" . PHP_EOL . $this->toTXT($value, $indentation + 1);
                } else {
                    $txt .= str_repeat($this->getOption('indentation'), $indentation) . str_pad($key, 12) . ': ' . $value . PHP_EOL;
                }
            }
        }

        return $txt;
    }
}