COMPOSE         = docker compose
LDAP_CONTAINER  = internal_medical_managment_system-openldap-1
LDAP_BIND_DN    = "cn=admin,dc=ldaplocal,dc=com"
LDAP_PASS       = admin_pass
LDIF_DIR        = var/container/config

# PHP container execution shortcut
PHP_EXEC = $(COMPOSE) exec php
PHP_COVERAGE = $(COMPOSE) exec php php -d xdebug.mode=coverage

.PHONY: up init start stop build enter ps init \
		install-packages install \
		update-schema load-fixtures install-database fixtures-ldap \
		down drop-database create-database migrations clean stan cs-fixer security qa \
		install-git-hooks generate-dev-local-file generate-local-qa-files \
		coverage cache-clear

all: install

start: ## Start all Docker services in detached mode
	$(COMPOSE) up -d --no-recreate --remove-orphans

stop: ## Stop all Docker services
	$(COMPOSE) stop

build: ## Build Docker images with --force-rm
	$(COMPOSE) build --force-rm

enter: ## Enter a running service container (e.g., make enter service=php)
	@if [ -n "$(service)" ]; then \
		$(COMPOSE) exec $(service) bash; \
	fi

ps: ## List Docker container processes
	$(COMPOSE) ps

down: ## Stop and remove all Docker containers, networks, and volumes
	$(COMPOSE) down

install: install-packages install-database install-git-hooks generate-qa-files ## Full installation process

install-packages:
	@echo "Installing PHP dependencies in server container ..."
	$(PHP_EXEC) composer install

load-fixtures: ## Load Doctrine ORM fixtures
	@echo "Loading fixtures in the database ..."
	$(PHP_EXEC) php bin/console doctrine:fixtures:load --no-interaction --append

install-database: drop-database create-database migrations load-fixtures ## Install and populate the database

migrations: ## Run Doctrine database migrations
	@echo "Apply migrations ..."
	$(PHP_EXEC) php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

drop-database: ## Drop the database
	@echo "Dropping the database ..."
	$(PHP_EXEC) php bin/console doctrine:database:drop -f

create-database: ## Create the database
	@echo "Creating new database instance ..."
	$(PHP_EXEC) php bin/console doctrine:database:create

clean: stop down ## Stop and remove all Docker containers, networks, and volumes
	docker network prune -f
	docker system prune -f

stan:
	$(PHP_EXEC) ./vendor/bin/phpstan analyze

cs-fixer:
	$(PHP_EXEC) sh -c "git diff --cached --name-only  | grep '\.php$$' | xargs -r -n1 test -f | xargs ./vendor/bin/php-cs-fixer fix --diff --allow-risky=yes --config=.php-cs-fixer.php"

security:
	$(PHP_EXEC) sh -c 'symfony check:security'

qa: security cs-fixer stan

generate-qa-files: generate-local-qa-files generate-dev-local-file

install-git-hooks:
	$(PHP_EXEC) cp ./git-hooks/pre-commit .git/hooks
	$(PHP_EXEC) chmod +x .git/hooks/pre-commit

up:
	$(COMPOSE) up -d --force-recreate --remove-orphans

generate-dev-local-file:
	$(PHP_EXEC) cp .env.dev .env.dev.local

generate-local-qa-files:
	$(PHP_EXEC) cp .php-cs-fixer.dist.php .php-cs-fixer.php
	$(PHP_EXEC) cp phpstan.dist.neon phpstan.neon

init: build up install ## Run this only the first time you install the project.

cs-fixer-single-file:
	@if [ -n "$(file)" ]; then \
		$(PHP_EXEC) sh -c './vendor/bin/php-cs-fixer fix "$(file)" --diff --config=.php-cs-fixer.php'; \
	fi

compile-assets:
	$(PHP_EXEC) sh -c 'php bin/console asset-map:compile'

coverage:
	$(PHP_COVERAGE) ./vendor/bin/phpunit --coverage-html var/coverage

open-coverage:
	xdg-open var/coverage/index.html || open var/coverage/index.html || start var/coverage/index.html

cache-clear:
	$(PHP_EXEC) php bin/console cache:clear
	$(PHP_EXEC) php bin/console cache:pool:clear cache.global_clearer

restart: ## Restart a running service container (e.g., make restart service=php)
	@if [ -n "$(service)" ]; then \
		$(COMPOSE) restart $(service) ; \
	fi

consume-mail:
	$(PHP_EXEC) sh -c 'php bin/console messenger:consume async'

rebuild:
	@if [ -n "$(service)" ]; then \
		$(COMPOSE) up -d $(service) --build; \
	fi

panachi: clean build up install 