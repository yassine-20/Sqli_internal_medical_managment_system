COMPOSE         = docker compose
ALL_SERVICES    = openldap php phpmyadmin database nginx_webserver
LDAP_CONTAINER  = internal_medical_managment_system-openldap-1
LDAP_BIND_DN    = "cn=admin,dc=ldaplocal,dc=com"
LDAP_PASS       = admin_pass
LDIF_DIR        = var/container/config

# PHP container execution shortcut
PHP_EXEC = $(COMPOSE) exec php

.PHONY: start stop build enter ps init \
		install-packages ensure-containers clean-ldap import-ldap install \
		update-schema load-fixtures install-database fixtures-ldap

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

install: install-packages install-database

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
	@echo "Loading roles.ldif ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-f $(LDIF_DIR)/roles.ldif
	@echo "Done successfully"
	@echo "Loading users.ldif ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-f $(LDIF_DIR)/users.ldif
	@echo "Done successfully"

clean-ldap:
	@echo "Purging existing roles ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-r "ou=groups,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"
	@echo "Purging existing users ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-r "ou=users,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"


install:
	composer install
	$(MAKE) ensure-containers
	$(MAKE) clean-ldap
	$(MAKE) import-ldap

update-schema:
	docker-compose exec server php bin/console doctrine:schema:update --force

install: install-packages clean-ldap import-ldap install-database ## Full installation process

install-packages:
	@echo "Installing PHP dependencies in server container ..."
	$(COMPOSE) exec server composer install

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

install-database: update-schema load-fixtures

ensure-containers:
	@echo "Ensuring Docker containers are running ..."
	$(COMPOSE) up -d $(ALL_SERVICES)
	@echo "Waiting for OpenLDAP to be healthy ..."
	@until $(COMPOSE) exec $(LDAP_SERVICE) ldapwhoami -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) > /dev/null 2>&1; do \
	  echo "  waiting for LDAP ..."; \
	  sleep 2; \
	done

stan:
	$(PHP_EXEC) ./vendor/bin/phpstan analyze

cs-fixer:
	$(PHP_EXEC) ./vendor/bin/php-cs-fixer fix src --diff

security:
	$(PHP_EXEC) sh -c 'symfony check:security'

qa: security cs-fixer stan

install-database: drop-database create-database migrations load-fixtures ## Install and populate the database

fixtures-ldap:
	@echo "Purging & reloading LDAP from LDIF fixtures ..."
    docker-compose exec php php bin/console app:load-ldap-fixtures \fixtures/ldap/roles.ldif \fixtures/ldap/users.ldif
