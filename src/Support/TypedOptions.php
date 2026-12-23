<?php

/**
 * Typed access to an `$options` array.
 * @package DonDominioPHP
 * @subpackage Support
 */

namespace Dondominio\API\Support;

/**
 * Read options from the `$options` property of the using class with a known type.
 */
trait TypedOptions
{
    /**
     * Get an option as a string.
     * @param string $key Name of the option
     * @param string $default Value returned when the option is missing or null
     * @throws \InvalidArgumentException if the option is not a string or a number
     */
    protected function getStringOption(string $key, string $default = ''): string
    {
        $value = $this->options[$key] ?? null;

        return match (true) {
            $value === null => $default,
            is_string($value) => $value,
            is_int($value) || is_float($value) => (string) $value,
            default => throw new \InvalidArgumentException(sprintf('Option "%s" must be a string', $key)),
        };
    }

    /**
     * Get an option as an integer. Numeric strings are accepted.
     * @param string $key Name of the option
     * @param int $default Value returned when the option is missing or null
     * @throws \InvalidArgumentException if the option is not an integer or a numeric string
     */
    protected function getIntOption(string $key, int $default = 0): int
    {
        $value = $this->options[$key] ?? null;

        return match (true) {
            $value === null => $default,
            is_int($value) => $value,
            is_string($value) && is_numeric($value) => (int) $value,
            default => throw new \InvalidArgumentException(sprintf('Option "%s" must be an integer', $key)),
        };
    }

    /**
     * Get an option as a boolean, using PHP truthiness.
     * @param string $key Name of the option
     */
    protected function getBoolOption(string $key): bool
    {
        return (bool) ($this->options[$key] ?? false);
    }
}
