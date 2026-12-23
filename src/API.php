<?php

/**
 * The DonDominio API Client.
 * @package DonDominioPHP
 * @subpackage API
 */

namespace Dondominio\API;

use Dondominio\API\Exceptions\Error;
use Dondominio\API\Wrappers\Account;
use Dondominio\API\Wrappers\Contact;
use Dondominio\API\Wrappers\Domain;
use Dondominio\API\Wrappers\Tool;
use Dondominio\API\Wrappers\Service;
use Dondominio\API\Wrappers\SSL;
use Dondominio\API\Wrappers\User;
use Dondominio\API\Client\Client;
use Dondominio\API\Response\Response;
use Dondominio\API\Support\TypedOptions;

/**
 * @method Response account_info()
 * @method Response account_zones(array<string, mixed> $args = [])
 * @method Response account_promos()
 *
 * @method Response contact_list(array<string, mixed> $args = [])
 * @method Response contact_getInfo($contactID, $infoType = 'data')
 * @method Response contact_resendVerificationMail($contactId)
 * @method Response contact_create(array<string, mixed> $args)
 *
 * @method Response domain_check($domain)
 * @method Response domain_checkForTransfer($domain)
 * @method Response domain_create($domain, array<string, mixed> $args = [])
 * @method Response domain_transfer($domain, array<string, mixed> $args = [])
 * @method Response domain_transferRestart($domain, array<string, mixed> $args = [])
 * @method Response domain_update($domain, array<string, mixed> $args = [])
 * @method Response domain_updateNameServers($domain, list<string> $nameservers = [])
 * @method Response domain_updateContacts($domain, array<string, mixed> $args = [])
 * @method Response domain_glueRecordCreate($domain, array<string, mixed> $args = [])
 * @method Response domain_glueRecordUpdate($domain, array<string, mixed> $args = [])
 * @method Response domain_glueRecordDelete($domain, array<string, mixed> $args = [])
 * @method Response domain_list(array<string, mixed> $args = [])
 * @method Response domain_getInfo($domain, array<string, mixed> $args = [])
 * @method Response domain_getAuthCode($domain)
 * @method Response domain_getNameServers($domain)
 * @method Response domain_getGlueRecords($domain)
 * @method Response domain_getDnsSec($domain)
 * @method Response domain_dnsSecCreate($domain, array<string, mixed> $args = [])
 * @method Response domain_dnsSecDelete($domain, array<string, mixed> $args = [])
 * @method Response domain_renew($domain, array<string, mixed> $args = [])
 * @method Response domain_whois($domain)
 * @method Response domain_resendVerificationMail($domain)
 * @method Response domain_getHistory($domain, array<string, mixed> $args = [])
 * @method Response domain_listDeleted(array<string, mixed> $args = [])
 *
 * @method Response tool_hello()
 * @method Response tool_idnConverter($query)
 * @method Response tool_domainSuggests(array<string, mixed> $args = [])
 * @method Response tool_getTable($tableType)
 * @method Response tool_csrDecode($csrData)
 * @method Response tool_dig(array<string, mixed> $args = [])
 * @method Response tool_zonecheck($domain, array<string, mixed> $args = [])
 *
 * @method Response service_list(array<string, mixed> $args = [])
 * @method Response service_getInfo($serviceName, array<string, mixed> $args = [])
 * @method Response service_create($serviceName, array<string, mixed> $args = [])
 * @method Response service_renew($serviceName, array<string, mixed> $args = [])
 * @method Response service_upgrade($serviceName, array<string, mixed> $args = [])
 * @method Response service_update($serviceName, array<string, mixed> $args = [])
 * @method Response service_parkingGetInfo($serviceName)
 * @method Response service_parkingUpdate($serviceName, array<string, mixed> $args = [])
 * @method Response service_webConstructorLogin($serviceName, array<string, mixed> $args = [])
 * @method Response service_ftpList($serviceName, array<string, mixed> $args = [])
 * @method Response service_ftpGetInfo($serviceName, $entityID)
 * @method Response service_ftpCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_ftpUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_ftpDelete($serviceName, $entityID)
 * @method Response service_ddbbList($serviceName, array<string, mixed> $args = [])
 * @method Response service_ddbbGetInfo($serviceName, $entityID)
 * @method Response service_ddbbCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_ddbbUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_ddbbDelete($serviceName, $entityID)
 * @method Response service_subdomainList($serviceName, array<string, mixed> $args = [])
 * @method Response service_subdomainGetInfo($serviceName, $entityID)
 * @method Response service_subdomainCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_subdomainUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_subdomainDelete($serviceName, $entityID)
 * @method Response service_redirectList($serviceName, array<string, mixed> $args = [])
 * @method Response service_redirectGetInfo($serviceName, $entityID)
 * @method Response service_redirectCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_redirectUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_redirectDelete($serviceName, $entityID)
 * @method Response service_mailList($serviceName, array<string, mixed> $args = [])
 * @method Response service_mailGetInfo($serviceName, $entityID)
 * @method Response service_mailCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_mailUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_mailDelete($serviceName, $entityID)
 * @method Response service_mailAliasList($serviceName, array<string, mixed> $args = [])
 * @method Response service_mailAliasGetInfo($serviceName, $entityID)
 * @method Response service_mailAliasCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_mailAliasUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_mailAliasDelete($serviceName, $entityID)
 * @method Response service_dnsList($serviceName, array<string, mixed> $args = [])
 * @method Response service_dnsGetInfo($serviceName, $entityID)
 * @method Response service_dnsCreate($serviceName, array<string, mixed> $args = [])
 * @method Response service_dnsUpdate($serviceName, $entityID, array<string, mixed> $args = [])
 * @method Response service_dnsDelete($serviceName, $entityID)
 * @method Response service_dnsRestore($serviceName)
 * @method Response service_dnsSetZone($serviceName, list<array<string, mixed>> $dnsZoneData = [])
 * @method Response service_dnsDeleteAll($serviceName)
 *
 * @method Response ssl_csrDecode($csrData)
 * @method Response ssl_csrCreate(array<string, mixed> $args)
 * @method Response ssl_productList(array<string, mixed> $args = [])
 * @method Response ssl_productGetInfo($productID)
 * @method Response ssl_list(array<string, mixed> $args = [])
 * @method Response ssl_getInfo($certificateID, array<string, mixed> $args = [])
 * @method Response ssl_create($productID, array<string, mixed> $args = [])
 * @method Response ssl_getValidationEmails($commonName, array<string, mixed> $args = [])
 * @method Response ssl_changeValidationMethod(array<string, mixed> $args = [])
 * @method Response ssl_renew($certificateID, array<string, mixed> $args = [])
 * @method Response ssl_resendValidationMail($certificateID, $commonName)
 * @method Response ssl_reissue($certificateID, array<string, mixed> $args)
 * @method Response ssl_multiDomainAddSan($certificateID, $extraSAN)
 *
 * @method Response user_list(array<string, mixed> $args = [])
 * @method Response user_getInfo(string $username)
 * @method Response user_updateStatus(string $username, string $status)
 * @method Response user_updatePassword(string $username, string $password)
 * @method Response user_create(string $username, string $password)
 * @method Response user_delete(string $username)
 * @method Response user_addDomain(string $username, array<string, mixed> $args = [])
 * @method Response user_deleteDomain(string $username, string $domainName)
 * @method Response user_updateDomain(string $username, array<string, mixed> $args = [])
 */
class API
{
    use TypedOptions;

    /**
     * Target API version of this library.
     * Use $options['versionCheck'] to disable version checking.
     */
    public string $api_version_major = '1';
    public string $api_version_minor = '1';

    protected ?Client $client = null;

    /**
     * Wrappers for each module in the API.
     */
    protected Account $account;
    protected Contact $contact;
    protected Domain $domain;
    protected Tool $tool;
    protected Service $service;
    protected SSL $ssl;
    protected User $user;

    /**
     * Array of options for the ch.
     * @var array<string, mixed>
     */
    protected $options = [
        'endpoint' => 'https://simple-api.dondominio.net',
        'port' => 443,
        'apiuser' => '',
        'apipasswd' => '',
        'autoValidate' => true,
        'versionCheck' => true,
        'debug' => false,
        'timeout' => 15,
        'debugOutput' => null,
        'verifySSL' => false,
        'response' => [
            'throwExceptions' => true
        ],
        'userAgent' => []
    ];

    /**
     * Initializing the client.
     * @param array<string, mixed> $options Array containing options for the client
     * @throws Error if no user or password is present
     */
    public function __construct(array $options = [])
    {
        //Merging default & defined options
        $this->options = array_merge($this->options, $options);

        //Checking that we have an username & a password
        if (empty($this->options['apiuser']) || empty($this->options['apipasswd'])) {
            throw new Error('You must provide an user and a password for the API');
        }

        //Modules
        $this->account = new Account($this);
        $this->contact = new Contact($this);
        $this->domain = new Domain($this);
        $this->tool = new Tool($this);
        $this->service = new Service($this);
        $this->ssl = new SSL($this);
        $this->user = new User($this);
    }

    public function close(): void
    {
        if (is_object($this->client)) {
            $this->client->close();
        }
    }

    /**
     * Set an option.
     *
     * @param string $key Name of the option
     * @param mixed $value New value for the option
     */
    public function setOption(string $key, $value): void
    {
        $this->options[$key] = $value;
    }

    /**
     * Get an option.
     *
     * @param string $key Name of the option
     * @return mixed or null if not found
     */
    public function getOption($key)
    {
        if (!array_key_exists($key, $this->options)) {
            return null;
        }

        return $this->options[$key];
    }

    public function getClient(): Client
    {
        $this->client ??= new Client([
            'endpoint' => $this->options['endpoint'],
            'port' => $this->options['port'],
            'timeout' => $this->options['timeout'],
            'debug' => $this->options['debug'],
            'debugOutput' => $this->options['debugOutput'],
            'verifySSL' => $this->options['verifySSL'],
            'format' => 'json',
            'pretty' => false,
            'userAgent' => $this->options['userAgent'],
            'throwExceptions' => $this->throwsExceptions()
        ]);

        return $this->client;
    }

    /**
     * Whether the "response.throwExceptions" option is enabled.
     */
    private function throwsExceptions(): bool
    {
        $response = $this->options['response'] ?? null;

        return is_array($response) && !empty($response['throwExceptions']);
    }

    /**
     * Automatically call a method inside a module wrapper from within the client.
     * @param string $method Method called
     * @param list<mixed> $args Arguments passed to the method
     * @return Response
     */
    public function __call(string $method, array $args = [])
    {
        if (!str_contains($method, '_')) {
            throw new \BadMethodCallException('Invalid call: ' . $method);
        }

        [$class, $method] = explode('_', $method);

        $module = match ($class) {
            'account' => $this->account,
            'contact' => $this->contact,
            'domain' => $this->domain,
            'tool' => $this->tool,
            'service' => $this->service,
            'ssl' => $this->ssl,
            'user' => $this->user,
            default => throw new \BadMethodCallException('Undefined module: ' . $class),
        };

        return $module->proxy($method, $args);
    }

    /**
     * Execute an API call through the client.
     * @param string $url API endpoint
     * @param array<string, mixed> $args Arguments passed to the call
     */
    public function call($url, array $args = []): string
    {
        if (!extension_loaded('curl')) {
            die('cURL library no available. Use "info" for more information.');
        }

        $params = array_merge([
            'apiuser' => $this->options['apiuser'],
            'apipasswd' => $this->options['apipasswd']
        ],$args);

        return $this->getClient()->execute($url, $params);
    }

    /**
     * Check for requirements and valid settings.
     */
    public function info(): void
    {
        $phpMinVersion = "8.4.0";
        $phpVersionCheck = version_compare(PHP_VERSION, $phpMinVersion, ">=");
        $osName = php_uname('s') ?: PHP_OS;
        $osVersion = php_uname('v');
        $curlCheck = extension_loaded('curl');
        $jsonCheck = extension_loaded('json');

        $ip = file_get_contents('https://api.ipify.org');

        print(PHP_EOL);

        printf(" Local IP address is %s" . PHP_EOL, $ip);

        print( PHP_EOL );

        print(" Requirements" . PHP_EOL);
        print(" ============" . PHP_EOL);

        printf(" PHP Version:\t\t\t%s\t%s" . PHP_EOL, ($phpVersionCheck ? "OK" : "X"), PHP_VERSION);
        printf(" Operating system:\t\t\t%s" . PHP_EOL, $osName);
        printf(" OS Version:\t\t\t\t%s" . PHP_EOL, $osVersion);
        printf(" cURL Enabled:\t\t\t%s" . PHP_EOL, ($curlCheck ? "OK" : "X"));
        printf(" JSON Enabled:\t\t\t%s" . PHP_EOL, ($jsonCheck ? "OK" : "X"));

        print( PHP_EOL );

        /*
         * Checking settings.
         */
        $uri = $this->getStringOption('endpoint');
        $uriCheck = !empty($uri);
        $port = $this->getIntOption('port');
        $portCheck = !empty($port);
        $user = $this->getStringOption('apiuser');
        $userCheck = !empty($user);
        $pass = preg_replace("/[^.]/i", "*", trim($this->getStringOption('apipasswd')));
        $passCheck = !empty($pass);

        print(" Settings" . PHP_EOL);
        print(" ========" . PHP_EOL);

        printf(" URI:\t\t\t\t\t%s\t%s" . PHP_EOL, ($uriCheck ? "OK" : "X"), $uri);
        printf(" Port:\t\t\t\t\t%s\t%s" . PHP_EOL, ($portCheck ? "OK" : "X"), $port);
        printf(" Username:\t\t\t\t%s\t%s" . PHP_EOL, ($userCheck ? "OK" : "X"), $user);
        printf(" Password:\t\t\t\t%s\t%s" . PHP_EOL, ($passCheck ? "OK" : "X"), $pass);
        printf(" Validate params:\t\t%s" . PHP_EOL, ($this->options['autoValidate'] ? 'Yes' : 'No'));
        printf(" Check new releases:\t%s" . PHP_EOL, ($this->options['versionCheck'] ? 'Yes' : 'No'));
        printf(" Debug mode:\t\t\t%s" . PHP_EOL, ($this->options['debug'] ? 'Yes' : 'No'));
        printf(" Debug output:\t\t\t%s" . PHP_EOL, ($this->options['debugOutput'] ? 'Yes' : 'No'));
        printf(" Request timeout:\t\t%d seconds" . PHP_EOL,	$this->getIntOption('timeout'));
        printf(" Verify SSL certs:\t\t%s" . PHP_EOL, ($this->options['verifySSL'] ? 'Yes' : 'No'));
        printf(" Throw exceptions:\t\t%s" . PHP_EOL, ($this->throwsExceptions() ? 'Yes' : 'No'));

        print(PHP_EOL);

        $errors = [];

        try {
            if (!$phpVersionCheck) {
                $errors[] = sprintf('PHP Version %s or higher required. Your version is %s', $phpMinVersion, PHP_VERSION);
            }

            if (!$curlCheck) {
                $errors[] = "cURL extension is required. More info: https://www.php.net/manual/en/book.curl.php";
            }

            if (!$jsonCheck) {
                $errors[] = "JSON extension is required. More info: https://www.php.net/manual/en/book.json.php";
            }

            if (!$uriCheck) {
                $errors[] = "API URI cannot be blank. Check your API URI on https://www.dondominio.com/admin/account/api/";
            }

            if (!$portCheck) {
                $errors[] = "API Port cannot be blank. Check your API Port on https://www.dondominio.com/admin/account/api/";
            }

            if (!$userCheck) {
                $errors[] = "API Username cannot be blank. Check your API Username on https://www.dondominio.com/admin/account/api/";
            }

            if (!$passCheck) {
                $errors[] = "API Password cannot be blank. Set your API Password on https://www.dondominio.com/admin/account/api";
            }

            if (count($errors) > 0) {
                foreach ($errors as $error) {
                    print(' [!!] ' . $error . PHP_EOL);
                }

                throw new \Exception('Please, fix the indicated errors before using DonDominioAPI.');
            }

            print(" Connection test" . PHP_EOL);
            print(" ===============" . PHP_EOL);

            print(" Executing `tool_hello`..." . PHP_EOL);
            print(PHP_EOL);

            $response = $this->tool_hello();

            if (!$response->getSuccess()) {
                throw new \Exception(
                    sprintf("Connection failed with error (%s): %s ", $response->getErrorCode(), $response->getErrorCodeMsg())
                );
            }

            print(" [OK] Success!" . PHP_EOL);

            print(PHP_EOL);

            printf(" Local IP:\t\t\t%s" . PHP_EOL, self::printable($response->get('ip')));
            printf(" Language:\t\t\t%s" . PHP_EOL, self::printable($response->get('lang')));
            printf(" API Version:\t\t\t%s" . PHP_EOL, self::printable($response->get('version')));

            print(PHP_EOL);
        } catch (\Throwable $throwable) {
            print(PHP_EOL);
            print(' [ERROR] ' . $throwable->getMessage() . PHP_EOL);
            print(PHP_EOL);
        }
    }

    /**
     * Convert a value to a string for printing; non-scalar values become an empty string.
     */
    private static function printable(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }
}