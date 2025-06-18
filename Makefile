SYMFONY_VERSION   = 7.0.*
SDIR              = source

COMPOSE           = docker-compose

LDAP_SERVICE      = openldap
ALL_SERVICES      = openldap php phpmyadmin database nginx_webserver
LDAP_BIND_DN      = "cn=admin,dc=ldaplocal,dc=com"
LDAP_PASS         = admin_pass
LDIF_DIR          = var/container/config
BASE_DN           = dc=ldaplocal,dc=com

.PHONY: start stop build enter ps init \
        install-packages ensure-containers clean-ldap import-ldap install \
        update-schema load-fixtures install-database fixtures-ldap

start:
	$(COMPOSE) up -d --no-recreate --remove-orphans

stop:
	@docker container stop $$(docker container ps -qa)

build:
	$(COMPOSE) build --force-rm

enter:
	$(COMPOSE) exec server bash

ps:
	$(COMPOSE) ps

init: stop start
	$(COMPOSE) exec server composer self-update
	rm -Rf $(SDIR)
	mkdir $(SDIR)
	$(COMPOSE) exec server composer create-project symfony/skeleton:$(SYMFONY_VERSION) .
	$(COMPOSE) exec server composer require webapp

install-packages:
	@echo "Installing PHP dependencies in server container ..."
	$(COMPOSE) exec server composer install

ensure-containers:
	@echo "Ensuring Docker containers are running ..."
	$(COMPOSE) up -d $(ALL_SERVICES)
	@echo "Waiting for OpenLDAP to be healthy ..."
	@until $(COMPOSE) exec $(LDAP_SERVICE) ldapwhoami -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) > /dev/null 2>&1; do \
	  echo "  waiting for LDAP ..."; \
	  sleep 2; \
	done

clean-ldap:
	@echo "Purging ou=groups ..."
	$(COMPOSE) exec $(LDAP_SERVICE) \
	  ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \
	  -r "ou=groups,$(BASE_DN)" || true
	@echo "Purging ou=users ..."
	$(COMPOSE) exec $(LDAP_SERVICE) \
	  ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \
	  -r "ou=users,$(BASE_DN)" || true

import-ldap:
	@echo "Loading roles.ldif ..."
	$(COMPOSE) exec $(LDAP_SERVICE) \
	  ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \
	  -f $(LDIF_DIR)/roles.ldif
	@echo "Loading users.ldif ..."
	$(COMPOSE) exec $(LDAP_SERVICE) \
	  ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \
	  -f $(LDIF_DIR)/users.ldif

install: ensure-containers install-packages clean-ldap import-ldap
	@echo "Install complete: PHP deps installed and OpenLDAP populated."

update-schema:
	$(COMPOSE) exec server php bin/console doctrine:schema:update --force

load-fixtures:
	$(COMPOSE) exec php php bin/console doctrine:fixtures:load   --group=ldap   --no-interaction 

install-database: update-schema load-fixtures

fixtures-ldap:
	@echo "Purging & reloading LDAP from LDIF fixtures ..."
    docker-compose exec php php bin/console app:load-ldap-fixtures \fixtures/ldap/roles.ldif \fixtures/ldap/users.ldif
