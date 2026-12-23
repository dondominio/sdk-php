<?php

/**
 * OutputFilter base for DonDominio PHP Client.
 *
 * @package DonDominioPHP
 * @subpackage OutputFilters
 */

namespace Dondominio\API\OutputFilters;

use Dondominio\API\Support\TypedOptions;

abstract class OutputFilter
{
    use TypedOptions;

    const TYPE_JSON = 'JSON';
    const TYPE_XML = 'XML';
    const TYPE_TXT = 'TXT';
    const TYPE_ARRAY = 'Array';

    /**
     * Options.
     * @var array<string, mixed>
     */
    protected $options = [];

    /**
     * Initialize the output filter.
     * @param array<string, mixed> $options Options
     */
    public function __construct(array $options = [])
    {
        $this->options = array_merge($this->options, $options);
    }

    /**
     * Return the value of an option.
     * @param string $key Option name
     * @return mixed or null if $key not found
     */
    public function getOption($key)
    {
        if (!array_key_exists($key, $this->options)) {
            return null;
        }

        return $this->options[$key];
    }

    /**
     * Set an option.
     * @param string $key Option name
     * @param mixed $value Option value
     */
    public function setOption(string $key, $value): void
    {
        $this->options[$key] = $value;
    }

    /**
     * Get a list of possible output filters
     * @return array<string, class-string<OutputFilterInterface>> List of possible output filters
     */
    public static function getOutputFilters()
    {
        return [
            static::TYPE_JSON => OutputFilterJSON::class,
            static::TYPE_XML => OutputFilterXML::class,
            static::TYPE_TXT => OutputFilterTXT::class,
            static::TYPE_ARRAY => OutputFilterArray::class
        ];
    }
}