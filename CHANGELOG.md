
# Changelog

Module: `owebia/magento2-module-advanced-shipping`

### 6.2.0 (Dec 2, 2026)
- ⚠️ breaking: requires PHP 8.2 or later (Magento 2.4.7+)
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.2.0`:
    - ⚠️ breaking: requires PHP 8.2 or later (Magento 2.4.7+)
    - chore: remove unused code

### 6.1.7 (Nov 27, 2026)
- doc (admin help): `_country()`, `_postcode()`, `_customerGroup()` take a list too (Functions add-on)
- chore: replace deprecated Magento calls
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.8`: chore: replace deprecated Magento calls

### 6.1.6 (Nov 26, 2026)
- 🔒 security (admin): `getMethods()` takes only an anonymous function as filter
- 👉 upgrade: a callback must be an anonymous function or an allowed function name, check `getMethods()` filters and `array_map()`/`array_filter()` callbacks
- add support of the carriers kept in the configuration by Unlimited Carriers 6.2.0
- doc (admin help): `_sum()`, `_min()`, `_max()` take a callback or an attribute name, not values
- doc (admin help): custom attributes of `$customer` read as `$customer->my_custom_attribute`
- doc (admin help): description of `_table()`, it was the one of `_allCat()`
- doc (admin help): errors in the configuration, carrier hidden without « Show Method if Not Applicable »
- doc (admin help): remove known issue #6 (`$quote->subtotal_with_discount`), fixed in SharedPhpConfig
- fix carrier code of the tracking information of a carrier made by Unlimited Carriers
- fix fatal error in `getTitle()`, `getEnabled()`, `getPrice()`, `getDescription()` of a result method
- chore: remove the unused package info of the « About » field (deprecated dynamic property)
- chore: replace deprecated Magento calls
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.7`:
    - ✨ strings with variables in the configuration (`"price: $a"`, `"{$item->sku}"`)
    - improve log and debug messages: in English whatever the locale of the admin
  - `owebia/magento2-module-shared-php-config:6.1.6`:
    - 🔒 security (admin): a callback of the configuration can no longer be any PHP function
    - 🔒 security (admin): only getters on Magento objects (`get*`, `is*`, `has*`), no database access (`save()`…)
    - 🔒 security (admin): the debug log viewer requires the shipping methods permission
    - 🔒 security (storefront): a failing statement no longer shows its stack trace at the checkout (logged instead)
    - fix `$quote->subtotal` and `subtotal_with_discount` one collect late (and summed in multishipping)
    - fix `isBackendOrder()` of wrappers: it read a property that does not exist
    - fix a PHP error in a statement (`max([])`, division by zero) removing every shipping method
    - fix array key with a null value seen as undefined (« Undefined index »)
    - fix custom attributes of a data object (`$customer->my_custom_attribute`) always null
    - fix null array key failing even behind `??` or `isset()` with PHP 8.5
    - fix property access on an object cast from an array: `((object)$array)->key` returned null
    - chore: fix unit tests for PHPUnit 10+
    - chore: replace deprecated Magento calls

### 6.1.5 (Jul 22, 2026)
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.5`:
    - add support for PHP 8.5
    - update compatibility with magento 2.4.9

### 6.1.4 (Aug 20, 2025)
- fix `MethodCollection` usage in `foreach`
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.4`: fix `ArrayWrapper` class should implement `IteratorAggregate` to allow usage in `foreach` (thanks to Yonn T.)

### 6.1.3 (Jul 21, 2025)
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.3`: fix NOT LOGGED IN customer group retrieval

### 6.1.2 (May 2, 2025)
- fix unexpected totals recalculation on quote retrieval
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.2`:
    - fix Declaration of Owebia\SharedPhpConfig\Logger\Handler::write(array $record): void must be compatible with Magento\Framework\Logger\Handler\Base::write(Monolog\LogRecord $record): void
    - fix unexpected totals recalculation on quote retrieval

### 6.1.1 (Feb 7, 2025)
- add `How to start?` section in the documentation
- fix Magento2 coding standard error: Avoid using self-closing tag with non-void html element
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.1.1`: fix display help icon on configuration field only when available
  - `owebia/magento2-module-shared-php-config:6.1.0`:
    - fix compatibility with magento 2.4.7-p1
    - add support for nikic/php-parser ^5.0.0
    - drop support for nikic/php-parser <4.18

### 6.0.3 (Apr 24, 2024)
- remove PHP version dependency from composer.json, rely on owebia/magento2-module-shared-php-config
- fix TypeError: str_replace(): Argument #3 ($subject) must be of type array|string, null given (thanks to @Tomasz-Silpion)
- fix PHP 8.4 compatibility warnings: Implicitly marking a parameter as nullable is deprecated since PHP 8.4
- fix Magento2 coding standard warnings: Comment block is missing
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.0.3`:
    - add support for PHP 8.3 & PHP 8.4
    - fix PHP 8.4 compatibility warnings: Implicitly marking a parameter as nullable is deprecated since PHP 8.4
    - fix Magento2 coding standard warnings: Comment block is missing

### 6.0.2 (Aug 2, 2023)
- fix TypeError: Owebia\SharedPhpConfig\Model\Parser::parse(): Argument #2 ($configuration) must be of type string, null given
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.0.2`: fix TypeError: Owebia\SharedPhpConfig\Model\Wrapper\ArrayWrapper::loadData(): Argument #1 ($key) must be of type string, int given

### 6.0.1 (May 26, 2023)
- add support for PHP 8.2
- ⚠️ breaking changes: internal classes refactored
- ✨ new api:
  - `Api\MethodCollectionInterface`
  - `Api\MethodInterface`
- improve code quality
- use `\Owebia\SharedPhpConfig\Api\FunctionProviderInterface`
- update documentation
- update dependencies
  - `owebia/magento2-module-shared-php-config:6.0.1`:
    - add support for PHP 8.2
    - ⚠️ breaking changes:
      - drop support for PHP < 7.4
      - drop support for Magento < 2.2
      - internal classes refactored
    - ✨ new api:
      - `Api\FunctionProviderInterface`
      - `Api\FunctionProviderPoolInterface`
      - `Api\ParserContextInterface`
      - `Api\ParserInterface`
      - `Api\RegistryInterface`
      - `Api\RequiresParserContextInterface`
    - improve code quality:
      - add php doc
      - type enforced
      - use modern syntax
      - reduce class dependencies

### 2.8.14 (Apr 28, 2023)
- add support for PHP 8.2
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.8`: add support for PHP 8.2

### 2.8.13 (Nov 30, 2022)
- fix custom data retrieval issue
- improve handling of custom data in `\Magento\Framework\Reflection\DataObjectProcessor` to avoid errors with unsupported types
- improve code quality

### 2.8.12 (May 13, 2022)
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.7`: apply Magento2 coding standard

### 2.8.11 (Apr 15, 2022)
- apply PSR-12 coding standard
- apply Magento2 coding standard
- use `bool` instead of `boolean` in PHPDoc
- fix constant declaration
- drop support for PHP versions 5.5, 5.6 & 7.0
- add support for PHP versions 8.0 & 8.1
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.6`:
    - apply PSR-12 coding standard
    - use `bool` instead of `boolean` in PHPDoc
    - fix constant declaration and usage
    - fix signature mismatch errors while keeping backward compatibility
    - drop support for PHP versions 5.5, 5.6 & 7.0
    - add support for PHP versions 8.0 & 8.1
    - fix phpunit compatibility

### 2.8.10 (Sep 17, 2021)
- use `present` as copyright ending year
- update documentation
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.5`: use `present` as copyright ending year

### 2.8.9 (May 14, 2021)
- add changelog
- remove promotional links in `etc/adminhtml/system.xml`
- update documentation
- update copyright year
- update translations
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.4`: add changelog

### 2.8.8 (Oct 21, 2020)
- fix config scope

### 2.8.7 (Oct 13, 2020)
- fix issue when `\Magento\Framework\DataObject` is overriden

### 2.8.6 (Oct 2, 2020)
- fix JS trailing comma issue with IE 11

### 2.8.5 (Sep 9, 2020)
- update dependencies
  - `owebia/magento2-module-shared-php-config:3.0.3`: fix misspelled variables
  - `owebia/magento2-module-shared-php-config:3.0.2`: fix [#84](https://github.com/owebia/magento2-module-advanced-shipping/issues/84): category name retrieval issue
  - `owebia/magento2-module-shared-php-config:3.0.1`: add Magento 2.4.0 & PHP 7.4 support

### 2.8.4 (Jun 10, 2020)
- fix refresh on shipping address change

### 2.8.3 (May 29, 2020)
- add sequence in `etc/module.xml`

### 2.8.2 (May 28, 2020)
- fix mandatory steps in production in README.md and the documentation

### 2.8.1 (May 22, 2020)
- add `etc/csp_whitelist.xml`
- update license section in `etc/adminhtml/system.xml`
- remove the copyright year from file headers
- improve translations
- improve code quality
- update README.md
- update documentation
- update dependencies
  - add support for PHP 7.4
  - remove `magento2-module-advanced-setting-core:^2.8.0`
  - `owebia/magento2-module-shared-php-config:3.0.0`:
    - add experimental subtotal incl and excl tax calculation
    - remove the copyright year from file headers
    - improve translations
    - improve code quality
    - fix [#78](https://github.com/owebia/magento2-module-advanced-shipping/issues/78): can't access to `$app` methods
    - rename module from `Owebia_AdvancedSettingCore` to `Owebia_SharedPhpConfig`

### 2.8.0 (Mar 20, 2020)
- update documentation
- update dependencies
  - `owebia/magento2-module-advanced-setting-core:2.8.0`:
    - update copyright year on modified files
    - improve code quality
    - use `\Magento\Framework\Escaper` in Model wrappers instead of `htmlspecialchars`
    - add unit tests
    - refactor `\Owebia\AdvancedSettingCore\Helper\Evaluator` class
    - fix class checking in `\Owebia\AdvancedSettingCore\Helper\Evaluator`
    - parse configuration as PHP7
    - add support for array item assignment
    - add support for assignment operators and incrementing/decrementing operators
    - add support for the `use` language construct in anonymous functions
    - add support for `array_key_exists`, `json_decode` and `json_encode` functions

### 2.7.0 (Feb 5, 2020)
- update documentation
- update dependencies
  - `owebia/magento2-module-advanced-setting-core:2.7.0`: no change

### 2.6.5 (Feb 5, 2020)
- update copyright year
- update documentation
- update dependencies
  - `owebia/magento2-module-advanced-setting-core:2.6.3`:
    - update copyright year
    - add support for Inventory Management (Magento >= 2.3)

### 2.6.4 (Oct 10, 2019)
- ...
