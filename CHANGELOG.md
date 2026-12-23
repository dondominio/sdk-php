# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]
### Changed
- **Breaking change**: PHP 8.4 or higher is now required.
- Declare required PHP extensions in `composer.json`: `ext-curl`, `ext-filter`, `ext-json`.
- Suggest `ext-simplexml` and `ext-dom` for XML output (`OutputFilterXML`).
- Calling an undefined module or method through `API` (e.g. `$api->foo_bar()`) now
  throws `\BadMethodCallException` instead of triggering a fatal `E_USER_ERROR`
  (deprecated in PHP 8.4).
- `Response::output()` now throws `\InvalidArgumentException` for an unknown format
  instead of triggering a fatal `E_USER_ERROR`.
- **Breaking change**: Added native types to public and protected members:
  return types (`void`, `string`, `string|false`, `array`, `Client`, `Exceptions\Error`)
  in `API`, `Client`, `Response`, `AbstractWrapper` and the output filters, and typed
  properties in `API` (`$api_version_major`, `$api_version_minor`, `$client`, module
  wrappers), `Client::$userAgent` and `AbstractWrapper::$master`. Subclasses overriding
  or redeclaring these members must use compatible types.
- **Breaking change**: `API::setOption()`, `OutputFilter::setOption()` and
  `Client::addUserAgent()` now require a `string` key/name; passing `null` or other
  non-scalar values throws a `TypeError`.
- `Response` built without a response now stores an empty string as raw response:
  `getRawResponse()` returns `''` instead of `null`, and `null` is no longer passed
  to `json_decode()` (deprecated since PHP 8.1).
- `Client` now checks the type of its options: `endpoint` and `debugOutput` must be
  strings or numbers, and `port` and `timeout` integers or numeric strings; otherwise
  an `\InvalidArgumentException` is thrown. `userAgent` entries without a string name
  or with a non-scalar value are ignored.
- `API` now only dispatches calls to its wrapper modules (`account`, `contact`, `domain`,
  `service`, `ssl`, `tool`, `user`): any other prefix (e.g. `$api->client_foo()`) throws
  `\BadMethodCallException`. Calling a wrapper method that does not return a `Response`
  (internal helpers such as `$api->domain_validate()`) also throws `\BadMethodCallException`.

### Removed
- Removed the `public/` web demo.

## [2.0.13] - 2025-01-13
### Fixed
- Remove Contact OrgType.
- Remove SSL Contact fax.
- Remove Domain Contact fax.
- Remove es_juridic from Tool getTable.

## [2.0.12] - 2024-10-17
### Added
- renewalMode filter in domain list

## [2.0.11] - 2022-07-13
### Fixed
- \Dondominio\API\Exceptions\User\NotExists not found

## [2.0.10] - 2022-12-12
### Removed
- Remove domain_resendFOAMail & domain_resetFOA

## [2.0.9] - 2022-12-12
### Fixed
- Fixed Dev Docs URLs
- Fixed FTP create/update parameters

## [2.0.7] - 2021-07-26
### Fixed
- Fixed autoloader require in `config-check.php`

## [2.0.6] - 2021-07-23
### Added
- Add code example in README
- Fix SSL ValidationMethod type

## [2.0.5] - 2021-07-14
### Added
- Add infoTypes `pfx`, `der`, `p7b`, `zip`, `pem` to `ssl_getInfo()`
- Add `pfxpass` for generate PFX/PKCS#12 (`infoType` = `pfx`) to `ssl_getInfo()`

### Fixed
- Remove `sanMaxDomains` from `ssl_getInfo()` and `ssl_list()`

## [2.0.4] - 2021-06-30
### Added
- Added  `user_list()` function for api endpoint `/user/list/`
- Added  `user_updateStatus()` function for api endpoint `/user/updatestatus/`
- Added  `user_updatePassowrd()` function for api endpoint `/user/updatepassword/`
- Added  `user_create()` function for api endpoint `/user/create/`
- Added  `user_delete()` function for api endpoint `/user/delete/`
- Added  `user_addDomain()` function for api endpoint `/user/adddomain/`
- Added  `user_updateDomain()` function for api endpoint `/user/updatedomain/`
- Added  `user_deleteDomain()` function for api endpoint `/user/deletedomain/`
- Added  `account_promos()` function for api endpoint `/account/promos/`
- Add `logerror` infoType to `account_promos()`

## [2.0.3] - 2021-06-28
### Added
- Add php infoType in `service_getInfo()`
- Add php updateType & phpversion in `service_update()`
- Add SSL Params to `service_subdomainUpdate()` and `service_subdomainCreate()`
- Added  `contact_create()` function for api endpoint `/contact/create/`

## [2.0.2] - 2021-06-24
### Added
- Added  `ssl_productList()` function for api endpoint `/ssl/productlist/`
- Added  `ssl_productGetInfo()` function for api endpoint `/ssl/productgetinfo/`
- Added  `ssl_list()` function for api endpoint `/ssl/list/`
- Added  `ssl_getInfo()` function for api endpoint `/ssl/getinfo/`
- Added  `ssl_create()` function for api endpoint `/ssl/create/`
- Added  `ssl_getValidationEmails()` function for api endpoint `/ssl/getvalidationemails/`
- Added  `ssl_changeValidationMethod()` function for api endpoint `/ssl/changevalidationmethod/`
- Added  `ssl_renew()` function for api endpoint `/ssl/renew/`
- Added  `ssl_resendValidationMail()` function for api endpoint `/ssl/resendvalidationmail/`
- Added  `ssl_reissue()` function for api endpoint `/ssl/reissue/`
- Added  `ssl_multiDomainAddSan()` function for api endpoint `/ssl/multidomainaddsan/`

## [2.0.1] - 2021-06-15
### Added
- Added  `ssl_csrCreate()` function for api endpoint `/ssl/csrcreate/`
- Added  `ssl_csrDecode()` function for api endpoint `/ssl/csrdecode/`

## [2.0.0] - 2021-01-29
This major release **is not intended to be compatible with version <2.0.0**. Please, check, be sure and test your code if you are upgrading to this version.

### Added
- Added namespaces following PSR-4 conventions.
- Added autoloader.


### Changed
- Examples remade.
- Clean code and better performance in general: innecesary evaluations removed, lazy instantation when needed... etc
- API Info enhanced: now works with throwExceptions = false
- **Breaking change**: \Dondominio\API\Response\Response::success() is now getSuccess();

### Fixed
- Fixed bug when curl failed and exception mode was set to false. cURL behaviour improved in general.
- Output Filters some bugs fixed and improved in general.
- Fixed some evaluations
