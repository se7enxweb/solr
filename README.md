<!-- 7x fork section -->
# se7enxweb/solr

**7x fork of [ibexa/solr](https://github.com/ibexa/solr) for the Exponential Platform DXP 4.6 line**, maintained by
[7x](https://se7enx.com).

- Composer package `se7enxweb/solr`. It replaces `ibexa/solr`, so every package that requires the upstream name installs
  this fork instead.
- It requires 7x packages (`se7enxweb/*`) only, never the upstream `ibexa/*` names.
- Symfony comes from [7x Synergy](https://github.com/se7enxweb/synergy) `~5.4.61`, the 7x continuation of Symfony.
- PHP >=7.4 <8.8.
- Versions continue upstream's numbering with a fourth position: upstream 4.6.33 is followed by 4.6.33.1,
  4.6.33.2 and so on, so a 7x release always sorts above the upstream release it replaces.
- Searching for a content name on Solr takes accents into account, as PostgreSQL does, while the usual collations of
  MySQL and MariaDB ignore them: `uber*` finds "Über uns" on MariaDB, but not on Solr.

```bash
composer require se7enxweb/solr:^4.6.33.1
```

Issues and pull requests: https://github.com/se7enxweb/solr. The upstream README follows unchanged.

---
<!-- /7x fork section -->

# Ibexa Solr search engine bundle

This package is part of [Ibexa DXP](https://ibexa.co).

To use this package, [install Ibexa DXP](https://doc.ibexa.co/en/latest/install/).

This package contains the Solr search engine implementation for [Ibexa DXP](https://ibexa.co).

### Testing locally

To contribute to this bundle, make sure to run both unit and integration tests (from the `ezplatform-kernel` repository).

1. Set up this repository locally

    ```bash
    git clone git@github.com:ibexa/solr.git solr
    cd solr
    composer install
    ```

    At this point you should be able to run unit tests:
    ```bash
    php vendor/bin/phpunit --bootstrap tests/bootstrap.php
    ```

2. Install and configure Solr

3. Run integration tests

    To run integration tests against Solr, using [default config](https://github.com/ibexa/core/blob/master/phpunit-integration-legacy-solr.xml#L14-L19):
    ```bash
    export CORES_SETUP="single"
    php -d memory_limit=-1 vendor/bin/phpunit --bootstrap tests/bootstrap.php -vc vendor/se7enxweb/exponential-platform-dxp-core/phpunit-integration-legacy-solr.xml
    ```

## COPYRIGHT

Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.

Copyright (C) 1999-2025 Ibexa AS (formerly eZ Systems AS). All rights reserved.

## LICENSE

This source code is available separately under the following licenses:

A - Ibexa Business Use License Agreement (Ibexa BUL),
version 2.4 or later versions (as license terms may be updated from time to time)
Ibexa BUL is granted by having a valid Ibexa DXP (formerly eZ Platform Enterprise) subscription,
as described at: https://www.ibexa.co/product
For the full Ibexa BUL license text, please see:
https://www.ibexa.co/software-information/licenses-and-agreements (latest version applies)

AND

B - GNU General Public License, version 2
Grants an copyleft open source license with ABSOLUTELY NO WARRANTY. For the full GPL license text, please see:
https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
