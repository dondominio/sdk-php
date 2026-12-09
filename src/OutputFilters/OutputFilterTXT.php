<?php

/**
 * TXT output filter for DonDominio API responses.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */

namespace Dondominio\API\OutputFilters;

class OutputFilterTXT extends OutputFilter
    implements
        OutputFilterInterface
{
    /** @var array<string, mixed> */
    protected $options = [
        'indentation' => ' '
    ];

    /**
     * Render a provided resultset as indented plain text.
     * @param array<mixed>|null $result Array containing the response returned by the API
     * @return string|false Plain text, or false if $result is not an array
     */
    public function render($result): string|false
    {
        if (!is_array($result)) {
            return false;
        }

        return $this->toTXT($result);
    }

    /**
     * Recursively render an array as indented "key: value" lines.
     * @param array<mixed> $item Data to render
     * @param int $indentation Current indentation level
     */
    protected function toTXT(array $item, int $indentation = 0): string {
        $txt = '';

        foreach ($item as $key => $value) {
            if (is_array($value)) {
                $txt .= str_repeat($this->getOption('indentation'), $indentation) . "[$key]" . PHP_EOL . $this->toTXT($value, $indentation + 1);
            } else {
                $txt .= str_repeat($this->getOption('indentation'), $indentation) . str_pad($key, 12) . ': ' . $value . PHP_EOL;
            }
        }

        return $txt;
    }
}