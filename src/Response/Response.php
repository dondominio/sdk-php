<?php

/**
 * DonDominio API response object.
 * @package DonDominioPHP
 * @subpackage Response
 */

namespace Dondominio\API\Response;

use Dondominio\API\Exceptions\ValidationError;
use Dondominio\API\Exceptions\UndefinedError;
use Dondominio\API\Exceptions\Syntax\Error as SyntaxError;
use Dondominio\API\Exceptions\Syntax\ParameterFault;
use Dondominio\API\Exceptions\ObjectOrAction_NotValid;
use Dondominio\API\Exceptions\ObjectOrAction_NotAllowed;
use Dondominio\API\Exceptions\ObjectOrAction_NotImplemented;
use Dondominio\API\Exceptions\Syntax\InvalidParameter;
use Dondominio\API\Exceptions\Authentication\Login_Required;
use Dondominio\API\Exceptions\Authentication\Login_Invalid;
use Dondominio\API\Exceptions\Authentication\Session_Invalid;
use Dondominio\API\Exceptions\Action_NotAllowed;
use Dondominio\API\Exceptions\Account\Blocked;
use Dondominio\API\Exceptions\Account\Deleted;
use Dondominio\API\Exceptions\Account\Inactive;
use Dondominio\API\Exceptions\Account\NotExists as AccountNotExists;
use Dondominio\API\Exceptions\Account\InvalidPass;
use Dondominio\API\Exceptions\Account\Filtered;
use Dondominio\API\Exceptions\Account\Banned;
use Dondominio\API\Exceptions\Account\InsufficientBalance;
use Dondominio\API\Exceptions\Domain\InvalidDomainName;
use Dondominio\API\Exceptions\Domain\TLD_NotSupported;
use Dondominio\API\Exceptions\Domain\TLD_UnderMaintenance;
use Dondominio\API\Exceptions\Domain\CheckError;
use Dondominio\API\Exceptions\Domain\TransferNotAllowed;
use Dondominio\API\Exceptions\Domain\WhoisNotAllowed;
use Dondominio\API\Exceptions\Domain\WhoisError;
use Dondominio\API\Exceptions\Domain\NotFound as DomainNotFound;
use Dondominio\API\Exceptions\Domain\Create\Taken;
use Dondominio\API\Exceptions\Domain\Create\PremiumDomain;
use Dondominio\API\Exceptions\Domain\TransferError;
use Dondominio\API\Exceptions\Domain\RenewError as DomainRenewError;
use Dondominio\API\Exceptions\Domain\RenewNotAllowed;
use Dondominio\API\Exceptions\Domain\RenewBlocked;
use Dondominio\API\Exceptions\Domain\UpdateError as DomainUpdateError;
use Dondominio\API\Exceptions\Domain\UpdateNotAllowed;
use Dondominio\API\Exceptions\Domain\UpdateBlocked;
use Dondominio\API\Exceptions\Domain\VerificationStatus as DomainVerificationStatus;
use Dondominio\API\Exceptions\Contact\DataError;
use Dondominio\API\Exceptions\User\CreateError as UserCreateError;
use Dondominio\API\Exceptions\Service\EntityNotFound;
use Dondominio\API\Exceptions\Service\EntityLimitReached;
use Dondominio\API\Exceptions\Service\EntityCreateError;
use Dondominio\API\Exceptions\Service\EntityUpdateError;
use Dondominio\API\Exceptions\Service\EntityDeleteError;
use Dondominio\API\Exceptions\Service\UpgradeError;
use Dondominio\API\Exceptions\Service\ParkingUpdateError;
use Dondominio\API\Exceptions\Webconstructor_Error;
use Dondominio\API\OutputFilters\OutputFilter;

class Response
{
    /**
     * Response in array format.
     * @var array<string, mixed>
     */
    protected $response = [
        'success' => null,
        'errorCode' => null,
        'errorCodeMsg' => null,
        'action' => null,
        'version' => null,
        'responseData' => null
    ];

    /**
     * Response in RAW format (JSON string).
     * @var string
     */
    protected $rawResponse;

    /**
     * Options.
     * @var array<string, mixed>
     */
    protected $options = [
        'throwExceptions' => false
    ];

    /**
     * Exception mapping.
     * @var array<int, class-string<\Dondominio\API\Exceptions\Error>>
     */
    protected static $errorMap = [
        '-1' => ValidationError::class,

        '1' => UndefinedError::class,

        '100' => SyntaxError::class,
        '101' => ParameterFault::class,
        '102' => ObjectOrAction_NotValid::class,
        '103' => ObjectOrAction_NotAllowed::class,
        '104' => ObjectOrAction_NotImplemented::class,
        '105' => InvalidParameter::class,

        '200' => Login_Required::class,
        '201' => Login_Invalid::class,
        '210' => Session_Invalid::class,

        '300' => Action_NotAllowed::class,

        '1000' => Blocked::class,
        '1001' => Deleted::class,
        '1002' => Inactive::class,
        '1003' => AccountNotExists::class,
        '1004' => InvalidPass::class,
        '1005' => InvalidPass::class,
        '1006' => Blocked::class,
        '1007' => Filtered::class,
        '1009' => InvalidPass::class,
        '1010' => Blocked::class,
        '1011' => Blocked::class,
        '1012' => Blocked::class,
        '1013' => Blocked::class,
        '1014' => Filtered::class,
        '1030' => Banned::class,

        '1100' => InsufficientBalance::class,

        '2001' => InvalidDomainName::class,
        '2002' => TLD_NotSupported::class,
        '2003' => TLD_UnderMaintenance::class,
        '2004' => CheckError::class,
        '2005' => TransferNotAllowed::class,
        '2006' => WhoisNotAllowed::class,
        '2007' => WhoisError::class,
        '2008' => DomainNotFound::class,
        '2009' => \Dondominio\API\Exceptions\Domain\Create\Error::class,
        '2010' => Taken::class,
        '2011' => PremiumDomain::class,
        '2012' => TransferError::class,

        '2100' => DomainRenewError::class,
        '2101' => RenewNotAllowed::class,
        '2102' => RenewBlocked::class,

        '2200' => DomainUpdateError::class,
        '2201' => UpdateNotAllowed::class,
        '2202' => UpdateBlocked::class,

        '2210' => DomainVerificationStatus::class,

        '3001' => \Dondominio\API\Exceptions\Contact\NotExists::class,
        '3002' => DataError::class,
        '3003' => \Dondominio\API\Exceptions\Contact\VerificationStatus::class,

        '3500' => \Dondominio\API\Exceptions\User\NotExists::class,
        '3501' => UserCreateError::class,
        '3502' => \Dondominio\API\Exceptions\User\UpdateError::class,

        '4001' => \Dondominio\API\Exceptions\Service\NotFound::class,
        '4002' => EntityNotFound::class,
        '4003' => EntityLimitReached::class,
        '4004' => EntityCreateError::class,
        '4005' => EntityUpdateError::class,
        '4006' => EntityDeleteError::class,
        '4007' => \Dondominio\API\Exceptions\Service\CreateError::class,
        '4008' => UpgradeError::class,
        '4009' => \Dondominio\API\Exceptions\Service\RenewError::class,
        '4010' => ParkingUpdateError::class,

        '5000' => \Dondominio\API\Exceptions\SSL\Error::class,
        '5001' => \Dondominio\API\Exceptions\SSL\NotFound::class,

        '10001' => Webconstructor_Error::class,
    ];

    /**
     * Take a response string in JSON format and an array of options to initialize the class.
     * @param string|null $response Response in JSON format
     * @param array<string, mixed> $options Options passed to the class
     */
    public function __construct($response = null, array $options = [])
    {
        $this->rawResponse = $response ?? '';

        $responseJson = @json_decode($this->rawResponse, true);

        if (is_array($responseJson)) {
            $this->response = array_merge(
                $this->response,
                array_filter($responseJson, is_string(...), ARRAY_FILTER_USE_KEY)
            );
        }

        $this->options = array_merge($this->options, $options);

        $this->readResponse();
    }

    /**
     * Check for errors in the response, and throw appropriate exceptions.
     * @throws \Dondominio\API\Exceptions\Error on invalid responses and errors
     */
    protected function readResponse(): void
    {
        if ($this->options['throwExceptions']) {
            if (is_null($this->getSuccess())) {
                throw new \Dondominio\API\Exceptions\Error('Invalid response: ' . $this->rawResponse);
            }

            if (!$this->getSuccess()) {
                throw $this->castError($this->response);
            }
        }
    }

    /**
     * Get the "success" parameter from the response.
     * @return bool|null
     */
    public function getSuccess()
    {
        $success = $this->response['success'];

        return is_bool($success) ? $success : null;
    }

    /**
     * Get the "errorCode" parameter from the response.
     * @return int|string|null
     */
    public function getErrorCode()
    {
        $errorCode = $this->response['errorCode'];

        return is_int($errorCode) || is_string($errorCode) ? $errorCode : null;
    }

    /**
     * Get the "errorCodeMsg" parameter from the response.
     * @return string|null
     */
    public function getErrorCodeMsg()
    {
        $errorCodeMsg = $this->response['errorCodeMsg'];

        return is_string($errorCodeMsg) ? $errorCodeMsg : null;
    }

    /**
     * Get the "action" parameter from the response.
     * @return string|null
     */
    public function getAction()
    {
        $action = $this->response['action'];

        return is_string($action) ? $action : null;
    }

    /**
     * Get the "version" parameter from the response.
     * @return string|null
     */
    public function getVersion()
    {
        $version = $this->response['version'];

        return is_string($version) ? $version : null;
    }

    /**
     * Get all of the values in the "responseData" field in array format.
     * @return array<mixed>|null
     */
    public function getResponseData()
    {
        $responseData = $this->response['responseData'];

        return is_array($responseData) ? $responseData : null;
    }

    /**
     * Get a parameter from the "responseData" array.
     * @param string $key Key of the parameter
     * @return mixed or false if $key not found
     */
    public function get($key)
    {
        if (is_array($this->response['responseData'])
            && array_key_exists($key, $this->response['responseData'])) {
            return $this->response['responseData'][$key];
        }

        return false;
    }

    /**
     * Get the response in raw JSON string format.
     * @return string
     */
    public function getRawResponse()
    {
        return $this->rawResponse;
    }

    /**
     * Get the response in array format.
     * @return array<string, mixed>
     */
    public function getArray()
    {
        return $this->response;
    }

    /**
     * Output the response in the specified format.
     * @param string $format Output format (JSON, XML, TXT, Array)
     * @param array<string, mixed> $args Optional arguments for the call
     * @return mixed
     */
    public function output($format, array $args = [])
    {
        $filters = OutputFilter::getOutputFilters();

        if (!array_key_exists($format, $filters)) {
            throw new \InvalidArgumentException('Not a valid Output Format: ' . $format);
        }

        $class = $filters[$format];

        if (!class_exists($class)) {
            throw new \LogicException('Not a valid Output Class: ' . $class);
        }

        $outputFilter = new $class($args);

        return $outputFilter->render($this->getResponseData());
    }

    /**
     * Build the appropriate exception for the error received.
     * @param array<string, mixed> $result Response from the API; an error response is expected
     * @throws \Dondominio\API\Exceptions\Error if the response has no error code
     */
    public function castError(array $result): \Dondominio\API\Exceptions\Error
    {
        if (!$result['errorCode']) {
            throw new \Dondominio\API\Exceptions\Error('Got an unexpected error: ' . @json_encode($result));
        }

        $code = is_numeric($result['errorCode']) ? (int) $result['errorCode'] : 0;
        $class = self::$errorMap[$code] ?? \Dondominio\API\Exceptions\Error::class;

        $messages = is_array($result['messages'] ?? null) ? array_filter($result['messages'], is_string(...)) : [];

        if ($messages === []) {
            $messages = is_string($result['errorCodeMsg'] ?? null) ? $result['errorCodeMsg'] : '';
        }

        return new $class($messages, $code);
    }
}