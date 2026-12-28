# CakePHP Upgrade tool

[![CI](https://github.com/cakephp/upgrade/actions/workflows/ci.yml/badge.svg)](https://github.com/cakephp/upgrade/actions/workflows/ci.yml)
[![Minimum PHP Version](https://img.shields.io/badge/php-%3E%3D%208.2-8892BF.svg)](https://php.net/)
[![License](https://poser.pugx.org/cakephp/upgrade/license.svg)](LICENSE)

Upgrade tools for CakePHP meant to facilitate migrating from CakePHP 3.x to 4.x,
between CakePHP 4.x versions, from CakePHP 4.x to CakePHP 5.x, between CakePHP
5.x versions and from CakePHP 5.x to CakePHP 6.x.
This repository should be used as a standalone application and *not* as a plugin.

> [!NOTE]
> Always use the latest release, no matter which CakePHP version you are
> upgrading from or to. It ships the rulesets for **every** supported CakePHP
> version, not only those of the newest major version. You don't need an older
> release of the upgrade tool to upgrade an older application.

## Table of Contents

- [Installation](#installation)
- [Usage](#usage)
- [Upgrading between CakePHP 4.x versions](#upgrading-between-cakephp-4x-versions)
- [Upgrading from CakePHP 4.x to CakePHP 5.0](#upgrading-from-cakephp-4x-to-cakephp-50)
- [Upgrading between CakePHP 5.x versions](#upgrading-between-cakephp-5x-versions)
- [Additional Rulesets](#additional-rulesets)
- [Upgrading from CakePHP 3.x to CakePHP 4.x](#upgrading-from-cakephp-3x-to-cakephp-4x)
- [Development](#development)

## Installation

### Phar (recommended)

Download `cakephp-upgrade.phar` from the
[latest release](https://github.com/cakephp/upgrade/releases/latest) and run it
with PHP. It already bundles all dependencies and every ruleset, so the same
phar handles any upgrade path, e.g. 4.x to 5.0 as well as 5.x to 6.0:

```bash
curl -LO https://github.com/cakephp/upgrade/releases/latest/download/cakephp-upgrade.phar
php cakephp-upgrade.phar upgrade rector --rules cakephp54 /path/to/your/app/src
```

`php cakephp-upgrade.phar` takes the same commands as `bin/cake` in the examples
below. On first run the phar unpacks itself into
`<system temp dir>/cakephp-upgrade/<build>`, because rector cannot run from
inside a phar. Set `CAKE_UPGRADE_CACHE_DIR` to unpack it somewhere else.

#### Updating the phar

```bash
php cakephp-upgrade.phar self-update            # update to the latest release
php cakephp-upgrade.phar self-update --check    # only check for a newer release
php cakephp-upgrade.phar self-update 6.0.1      # install a specific release
php cakephp-upgrade.phar self-update --rollback # restore the previous phar
```

`self-update` verifies the download against the release's SHA-256 checksum and
keeps the previous phar next to it as `cakephp-upgrade.phar.old`. When the phar
lives in a directory you can't write to (e.g. `/usr/local/bin`), run it with
`sudo`.

The phar also checks for a newer release at most once a day and prints a notice
when one is available. It never updates itself without being asked. Set
`CAKE_UPGRADE_NO_UPDATE_CHECK=1` to turn the check off. It is also off when the
`CI` environment variable is set. If you hit GitHub API rate limits, set
`GITHUB_TOKEN`.

### From source

First clone this repository or download a zipball:

```bash
git clone git://github.com/cakephp/upgrade
```

Then to install dependencies with `composer`

```bash
php composer.phar install --no-dev
```

## Usage

Run `bin/cake upgrade rector --list` to see all available rulesets without supplying an application path.

The upgrade tool provides a standalone application that can be used to upgrade
other applications or cakephp plugins. Each of the subcommands accepts a path
that points to the application you want to upgrade.

Note: Don't point the tool directly to your ROOT, as this will most likely cause memory fails.
Instead, always point it to the respective sub-directories, e.g. `src`, `tests` and `config`.

The `bin/cake upgrade rector` command exits with `0` on success or `1` on
failure. With `--dry-run`, it exits with `2` when Rector proposes changes and
`0` when there are no changes. Use `--no-diffs` to hide the diff output.

## Applying a sequence of framework rules

Run the following from the upgrade tool directory with your application's current dependencies installed.

~~~bash
bin/cake upgrade --from 5.2 --to 6.0 --dry-run /path/to/app
~~~

This runs `cakephp53`, `cakephp54` and `cakephp60` in order on the application's
`src`, `tests`, `config` and `templates` directories. A dry run previews each step
against the original files. Remove `--dry-run` to apply changes cumulatively.
Review the diff, update dependencies and run the application's tests before
moving on to another major version.

Supply both versions as major.minor numbers with matching numbered rulesets.
The plan excludes plugin and optional rules. Omitting both options retains
the existing 5.0 and 5.1 sequence.

## Upgrading between CakePHP 4.x versions

When upgrading between CakePHP 4.x versions the `rector` command can automate
updates for many deprecation warnings. To get the most value from the `rector`
command you should be sure to add as many typehints or parameter docblock
annotations as you can. Without these annotations or typehints rector will not
be able to be as effective as it cannot infer types.

```bash
cd /path/to/upgrade

# To apply upgrade rules from 4.3 to 4.4
bin/cake upgrade rector --rules cakephp44 /path/to/your/app/src
```

There are rules included for:

- cakephp40
- cakephp41
- cakephp42
- cakephp43
- cakephp44
- cakephp45

## Upgrading from CakePHP 4.x to CakePHP 5.0

When upgrading from CakePHP 4.x to CakePHP 5.0, use the `cakephp50` ruleset to
automate many of the required changes:

```bash
cd /path/to/upgrade

# Apply upgrade rules from 4.x to 5.0
bin/cake upgrade rector --rules cakephp50 /path/to/your/app/src
bin/cake upgrade rector --rules cakephp50 /path/to/your/app/tests
bin/cake upgrade rector --rules cakephp50 /path/to/your/app/config
```

## Upgrading between CakePHP 5.x versions

When upgrading between CakePHP 5.x versions, use the appropriate ruleset for
the target version:

```bash
cd /path/to/upgrade

# To apply upgrade rules from 5.2 to 5.3
bin/cake upgrade rector --rules cakephp53 /path/to/your/app/src

# To apply upgrade rules from 5.3 to 5.4
bin/cake upgrade rector --rules cakephp54 /path/to/your/app/src
```

There are rules included for:

- cakephp50
- cakephp51
- cakephp52
- cakephp53
- cakephp54

## Additional Rulesets

The upgrade tool also includes rulesets for related tools and libraries:

- **chronos3** - Upgrade to Chronos 3.x
- **migrations45** - Upgrade to Migrations 4.5
- **migrations50** - Upgrade to Migrations 5.0
- **phpunit80** - Upgrade to PHPUnit 8.0

```bash
cd /path/to/upgrade

# Apply Chronos 3 upgrade rules
bin/cake upgrade rector --rules chronos3 /path/to/your/app/src

# Apply Migrations 4.5 upgrade rules
bin/cake upgrade rector --rules migrations45 /path/to/your/app/config

# Apply Migrations 5.0 upgrade rules
bin/cake upgrade rector --rules migrations50 /path/to/your/app/config

# Apply PHPUnit 8.0 upgrade rules
bin/cake upgrade rector --rules phpunit80 /path/to/your/app/tests
```

## Upgrading from CakePHP 3.x to CakePHP 4.x

The upgrade tool is intended to be run *before* you update your application's
dependencies to 4.0. The rector based tasks will not run correctly if your
application already has its dependencies updated to 4.x.

Once you have installed the upgrade tool dependencies there are several commands
you should run:

```bash
cd /path/to/upgrade

# Run all upgrade tasks at once.
bin/cake upgrade /home/mark/Sites/my-app

# OR run upgrade tasks individually.
# Rename locale files
bin/cake upgrade file_rename locales /home/mark/Sites/my-app

# Rename template files
bin/cake upgrade file_rename templates /home/mark/Sites/my-app

# Run rector rules.
bin/cake upgrade rector /home/mark/Sites/my-app/src
bin/cake upgrade rector /home/mark/Sites/my-app/tests
bin/cake upgrade rector /home/mark/Sites/my-app/config
```

## Development

Run `composer setup` on PHP 8.3 or later to install the test dependencies.
Use `composer test` and `composer cs-check` for subsequent runs.

Setup copies the production manifest to `composer.dev.json` and resolves the
full framework, migrations and PHPUnit there. This keeps `composer.json` and
`composer.lock` unchanged. Both installations share `vendor/`. After switching
back to a production install, run setup again before testing.

See also `Makefile` for more shortcut commands.

### Building the phar

`make phar` builds `dist/cakephp-upgrade.phar` from the current working tree,
installing only the production dependencies in `build/phar-src`. Publishing a
GitHub release runs the `Release` workflow, which builds the phar and attaches
it, along with a SHA-256 checksum, to that release.

### CakePHP 6 condition predicates

The `cakephp60` ruleset replaces operator-bearing query condition keys with
namespaced predicates, for example `'id >' => $minimum` becomes
`'id' => greaterThan($minimum)` with a grouped `use function` declaration. Plain equality and boolean
arrays remain supported, as does the fluent expression builder.

Conversions are limited to known CakePHP condition consumers. Inline conditions,
callback return arrays, and local arrays whose reads are exclusively condition
arguments can be converted. Repeated fields are kept in separate nested arrays.
Nullable `IS` and `IS NOT` use `equals()` and `notEquals()`, preserving their runtime choice
between a null check and an ordinary comparison. Custom recognized operators use
`comparison()`, whose operator argument remains trusted SQL.

Review dynamically constructed keys, shared condition/configuration arrays,
arrays assembled incrementally, and custom condition consumers manually. The rule
leaves ambiguous arrays unchanged rather than changing unrelated application data.
Run the tool before upgrading application dependencies to CakePHP 6.
