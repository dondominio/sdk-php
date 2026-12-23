<?php

/**
 * XML output filter for DonDominio API responses.
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */

namespace Dondominio\API\OutputFilters;

class OutputFilterXML extends OutputFilter
    implements
        OutputFilterInterface
{
    /** @var array<string, mixed> */
    protected $options = [
        'pretty' => false
    ];

    /**
     * Render a provided resultset in XML.
     * @param array<mixed>|null $result Array containing the response returned by the API
     * @return string|false Valid XML string, or false if $result is not an array
     */
    public function render($result): string|false
    {
        if (!is_array($result)) {
            return false;
        }

        $xml = new \SimpleXMLElement('<data/>');

        $this->toXML($xml, $result);

        if (!$this->getOption('pretty')) {
            return $xml->asXML();
        }

        $dom = dom_import_simplexml($xml)->ownerDocument;

        if ($dom === null) {
            return $xml->asXML();
        }

        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = true;

        return $dom->saveXML();
    }

    /**
     * Recursively convert an Array to a valid XML object.
     * @param \SimpleXMLElement $object XML object that will receive the data
     * @param array<mixed> $data Array containing data to be converted
     */
    protected function toXML(\SimpleXMLElement $object, array $data): void
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $new_object = $object->addChild($key);
                $this->toXML($new_object, $value);
            } else {
                $object->addChild($key, is_scalar($value) ? (string) $value : null);
            }
        }
    }
}