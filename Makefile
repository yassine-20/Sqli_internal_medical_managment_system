COMPOSE         = docker compose
ALL_SERVICES    = openldap php phpmyadmin database nginx_webserver
LDAP_CONTAINER  = internal_medical_managment_system-openldap-1
LDAP_BIND_DN    = "cn=admin,dc=ldaplocal,dc=com"
LDAP_PASS       = admin_pass
LDIF_DIR        = var/container/config

# PHP container execution shortcut
PHP_EXEC = $(COMPOSE) exec php

.PHONY: all start stop build enter ps install-packages import-ldap clean-ldap install load-fixtures install-database ensure-containers migrations drop-database create-database clean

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

down:
	$(COMPOSE) down

install-packages: ## Install PHP composer packages
	$(PHP_EXEC) composer install

import-ldap: ## Import LDAP roles and users from LDIF files
	@echo "Loading roles.ldif ..."
	$(COMPOSE) exec openldap ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) -f $(LDIF_DIR)/roles.ldif
	@echo "Done successfully"
	@echo "Loading users.ldif ..."
	$(COMPOSE) exec openldap ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) -f $(LDIF_DIR)/users.ldif
	@echo "Done successfully"

clean-ldap: ## Purge existing LDAP roles and users
	@echo "Purging existing roles ..."
	$(COMPOSE) exec openldap ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) -r "ou=groups,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"
	@echo "Purging existing users ..."
	$(COMPOSE) exec openldap ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) -r "ou=users,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"

import-ldap:
	@docker exec -i internal_medical_managment_system-openldap-1 sh -c "ldapadd -c -x -D 'cn=admin,dc=ldaplocal,dc=com' -w admin_pass -f /var/container/config/roles.ldif" || true
	@docker exec -i internal_medical_managment_system-openldap-1 sh -c "ldapadd -c -x -D 'cn=admin,dc=ldaplocal,dc=com' -w admin_pass -f /var/container/config/users.ldif" || true

update-schema:
	docker-compose exec server php bin/console doctrine:schema:update --force

install: install-packages clean-ldap import-ldap install-database ## Full installation process

load-fixtures: ## Load Doctrine ORM fixtures
	$(PHP_EXEC) php bin/console doctrine:fixtures:load --no-interaction

install-database: drop-database create-database migrations load-fixtures ## Install and populate the database

migrations: ## Run Doctrine database migrations
	$(PHP_EXEC) php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

drop-database: ## Drop the database
	$(PHP_EXEC) bin/console doctrine:database:drop -f

create-database: ## Create the database
	$(PHP_EXEC) bin/console doctrine:database:create

clean: stop down ## Stop and remove all Docker containers, networks, and volumes
	docker network prune -f
	docker system prune -f

stan:
	$(PHP_EXEC) ./vendor/bin/phpstan analyze

cs-fixer:
	$(PHP_EXEC) ./vendor/bin/php-cs-fixer fix src --diff

security:
	$(PHP_EXEC) sh -c 'symfony check:security'

qa: security cs-fixer stan
