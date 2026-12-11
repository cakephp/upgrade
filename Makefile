.PHONY: install-dev test check-cs phar

DEV_DEPENDENCIES = cakephp/cakephp:5.x-dev \
  cakephp/cakephp-codesniffer:^5.0 \
  mikey179/vfsstream:^1.6.8 \
  phpunit/phpunit:^12.1.3 \
  cakephp/migrations:^5.0.0

install-dev:
	composer require --dev $(DEV_DEPENDENCIES)

install-dev-lowest:
	composer require --dev --prefer-lowest $(DEV_DEPENDENCIES)

install-dev-ignore-reqs:
	composer require --dev --ignore-platform-reqs $(DEV_DEPENDENCIES)

test: install-dev
	composer test

cs-check: install-dev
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
