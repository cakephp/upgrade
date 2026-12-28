.PHONY: install-dev install-dev-lowest install-dev-ignore-reqs test cs-check phar

# The full framework replaces cakephp/console during dependency resolution,
# even for --no-dev. Keep that resolution out of the production lock file.
DEV_DEPENDENCIES = cakephp/cakephp:5.x-dev \
  mikey179/vfsstream:^1.6.8 \
  phpunit/phpunit:^12.1.3 \
  cakephp/migrations:^5.0.0

install-dev-lowest: DEV_FLAGS = --prefer-lowest
install-dev-ignore-reqs: DEV_FLAGS = --ignore-platform-reqs
install-dev install-dev-lowest install-dev-ignore-reqs:
	cp composer.json composer.dev.json
	COMPOSER=composer.dev.json composer require --dev $(DEV_FLAGS) $(DEV_DEPENDENCIES)

vendor/bin/phpunit:
	$(MAKE) install-dev

test: vendor/bin/phpunit
	composer test

cs-check: vendor/bin/phpunit
	composer cs-check

PHAR_VERSION ?= $(shell git describe --tags --always 2>/dev/null || echo dev)
PHAR_SRC = build/phar-src

# Build dist/cakephp-upgrade.phar from the current working tree with only
# the production dependencies installed.
phar:
	rm -rf $(PHAR_SRC) && mkdir -p $(PHAR_SRC)
	git ls-files -z --cached --others --exclude-standard | xargs -0 tar -cf - | tar -xf - -C $(PHAR_SRC)
	cd $(PHAR_SRC) && composer install --no-dev --optimize-autoloader --no-interaction --no-progress
	php -d phar.readonly=0 phar/build.php $(PHAR_SRC) dist/cakephp-upgrade.phar $(PHAR_VERSION)
